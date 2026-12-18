<?php
/** Konto: Registrierung, Login, Logout (UC07, UC08). */

function register_form(array $query, array $post): string
{
    return render('register', ['errors' => [], 'name' => '', 'email' => '']);
}

function register(array $query, array $post): array|string
{
    if (!csrf_valid($post)) {
        return [400, [], 'Ungültige Anfrage'];
    }
    $name = param($post, 'name', 100);
    $email = mb_strtolower(param($post, 'email', 200));
    $password = is_string($post['password'] ?? null) ? $post['password'] : '';
    $errors = [];

    if ($name === '') {
        $errors [] = 'Bitte gib deinen Namen ein.';
     }

     if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Bitte gib eine gültige E-Mail-Adresse ein.';
    }

    if (mb_strlen($password) < 10) {
        $errors[] = 'Das Passwort muss mindestens 10 Zeichen lang sein.';
    }
    if (user_by_email($email) !== null) {
        $errors[] = 'Zu dieser E-Mail-Adresse gibt es schon ein Konto.';
    }
    if ($errors) {
        return render('register', ['errors' => $errors, 'name' => $name, 'email' => $email]);
    }

    $userId = create_user($name, $email, password_hash($password, PASSWORD_DEFAULT));
    login_user($userId);
    return [303, ['Location' => '/'], ''];
}

function login_form(array $query, array $post): string
{
    return render('login', ['error' => '', 'email' => '']);
}

function login(array $query, array $post): array|string
{
    if (!csrf_valid($post)) {
        return [400, [], 'Ungültige Anfrage'];
    }
    $email = mb_strtolower(param($post, 'email', 200));
    $password = is_string($post['password'] ?? null) ? $post['password'] : '';

    $user = user_by_email($email);
    if ($user === null || !password_verify($password, $user['password_hash'])) {
        return render('login', ['error' => 'E-Mail oder Passwort ist falsch.', 'email' => $email]);
    }

    login_user($user['id']);
    return [303, ['Location' => '/'], ''];
}

function logout(array $query, array $post): array
{
    if (!csrf_valid($post)) {
        return [400, [], 'Ungültige Anfrage'];
    }
    unset($_SESSION['user_id']);
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
    return [303, ['Location' => '/'], ''];
}


/** Meldet einen Nutzer an. Die neue Session-ID schützt vor Session-Fixation. */
function login_user(int $userId): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
    $_SESSION['user_id'] = $userId;
}

/**
 * ID der angemeldeten Person oder null. Gibt es das Konto nicht mehr
 * (z. B. nach dem Neuanlegen der Datenbank), wird die Anmeldung verworfen.
 */
function current_user_id(): ?int
{
    $id = $_SESSION['user_id'] ?? null;
    if ($id !== null && user_by_id((int) $id) === null) {
        unset($_SESSION['user_id']);
        return null;
    }
    return $id === null ? null : (int) $id;
}

/** Nur für Admins: sonst zur Anmeldung (nicht angemeldet) oder 403 (kein Admin). */
function require_admin(): ?array
{
    $id = current_user_id();
    if ($id === null) {
        return [303, ['Location' => '/anmelden'], ''];
    }
    if (user_by_id($id)['role'] !== 'admin') {
        return [403, [], 'Kein Zugriff'];
    }
    return null;
}

/** true, wenn die angemeldete Person Admin ist. */
function is_admin(): bool
{
    $id = current_user_id();
    return $id !== null && user_by_id($id)['role'] === 'admin';
}
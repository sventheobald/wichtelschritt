<?php
/**
 * Hilfsfunktionen: Konfiguration, Ausgabe-Maskierung, Preis- und Größenformat,
 * URLs, Templates und CSRF-Schutz.
 */

const NBSP = "\u{00A0}";

function config(string $key): mixed
{
    static $config = null;
    $config ??= require __DIR__ . '/../config.php';
    return $config[$key];
}

/** Maskiert Text für die HTML-Ausgabe (Schutz vor XSS). Jede Ausgabe läuft hierüber. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** 4995 -> "49,95 €" (deutsches Format mit Tausenderpunkt). */
function format_euro(int $cents): string
{
    return number_format($cents / 100, 2, ',', '.') . NBSP . '€';
}

/** Grundpreis nach Preisangabenverordnung: Preis je 1 l bzw. 1 kg, sonst null. */
function base_price(int $priceCents, ?int $contentQty, ?string $unit): ?string
{
    if (!$contentQty || !in_array($unit, ['ml', 'g'], true)) {
        return null;
    }
    $perUnit = (int) round($priceCents * 1000 / $contentQty);
    $label = $unit === 'ml' ? '1' . NBSP . 'l' : '1' . NBSP . 'kg';
    return format_euro($perUnit) . ' / ' . $label;
}

/** ["19", "20", "24"] -> "Gr. 19–24". Andere Größen werden aufgezählt. */
function size_range(array $sizes): string
{
    $sizes = array_values(array_filter(array_map('strval', $sizes), fn ($s) => $s !== ''));
    if (!$sizes) {
        return '';
    }
    if (count(array_filter($sizes, 'ctype_digit')) === count($sizes)) {
        $numbers = array_map('intval', $sizes);
        sort($numbers);
        $min = $numbers[0];
        $max = end($numbers);
        return $min === $max ? "Gr. {$min}" : "Gr. {$min}–{$max}";
    }
    return implode(', ', $sizes);
}

/** Baut eine URL mit Query-Parametern; leere Werte fallen weg. */
function url(string $path, array $params = []): string
{
    $params = array_filter($params, fn ($v) => $v !== null && $v !== '');
    return $path . ($params ? '?' . http_build_query($params) : '');
}

/**
 * Rendert ein Template in das Seitenlayout. Templates setzen $title selbst.
 * Die Hauptkategorien stehen auf jeder Seite in der Navigation.
 */
function render(string $template, array $vars = []): string
{
    $vars['nav_categories'] = top_categories();
    $vars += ['active_slug' => null, 'q' => ''];
    extract($vars, EXTR_SKIP);
    $title = '';

    ob_start();
    require __DIR__ . '/../templates/' . $template . '.php';
    $content = ob_get_clean();

    ob_start();
    require __DIR__ . '/../templates/layout.php';
    return ob_get_clean();
}

/** Bindet ein Teil-Template ein (z. B. das Produktraster). */
function partial(string $template, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    require __DIR__ . '/../templates/' . $template . '.php';
}

// --- CSRF-Schutz für alle POST-Formulare (Warenkorb, Login, Check-out, Admin) ---

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Verstecktes Formularfeld mit dem Token: <?= csrf_field() ?> in jedes POST-Formular. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Prüft das Token eines POST-Requests; vergleicht zeitkonstant. */
function csrf_valid(array $post): bool
{
    return isset($_SESSION['csrf_token'], $post['csrf_token'])
        && is_string($post['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $post['csrf_token']);
}

/** Zeitstempel aus SQLite (UTC) als deutsche Zeit: "18.12.2026, 17:35" */
function format_datetime(string $utc): string
{
    $zeit = new DateTime($utc, new DateTimeZone('UTC'));
    return $zeit->setTimezone(new DateTimeZone('Europe/Berlin'))->format('d.m.Y, H:i');
}

/** Empfohlene Schuhgröße (Pariser Stich) für eine Fußlänge in Millimetern. */
function recommended_size(int $footMm): int
{
    $innen = $footMm + config('size_allowance_mm');
    return (int) ceil($innen / 10 * 1.5);
}
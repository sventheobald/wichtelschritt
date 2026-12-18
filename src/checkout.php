<?php
/**
 * Check-out (UC09) und simulierte Zahlung (UC10).
 *
 * Ablauf: Kasse (Adresse, Übersicht) -> Bestellung anlegen -> Zahlungsseite
 * -> Zahlung bestätigen oder abbrechen -> Bestätigungsseite.
 *
 * Die Zahlung ist eine Simulation. Mit echtem PayPal (Orders API v2) würde der Shop
 * an dieser Stelle eine PayPal-Bestellung anlegen, die Kundschaft zu PayPal weiterleiten
 * und die Zahlung nach der Rückkehr „capturen“. Zahlungsdaten erreichen den Shop nie;
 * gespeichert wird nur die Referenz des Anbieters.
 */

const CHECKOUT_FIELDS = ['email', 'name', 'street', 'zip', 'city'];

function checkout_form(array $query, array $post): array|string
{
    $warenkorb = cart_summary();
    if (!$warenkorb['positionen']) {
        return [303, ['Location' => '/warenkorb'], ''];
    }
    // Angemeldete Kundschaft: Name und E-Mail vorausfüllen.
    $user = isset($_SESSION['user_id']) ? user_by_id($_SESSION['user_id']) : null;
    $daten = array_fill_keys(CHECKOUT_FIELDS, '');
    if ($user) {
        $daten['email'] = $user['email'];
        $daten['name'] = $user['name'];
    }
    return render('checkout', $warenkorb + ['daten' => $daten, 'errors' => []]);
}

function checkout(array $query, array $post): array|string
{
    if (!csrf_valid($post)) {
        return [400, [], 'Ungültige Anfrage'];
    }
    $warenkorb = cart_summary();
    if (!$warenkorb['positionen']) {
        return [303, ['Location' => '/warenkorb'], ''];
    }

    $daten = [];
    foreach (CHECKOUT_FIELDS as $feld) {
        $daten[$feld] = param($post, $feld, 200);
    }
    $daten['email'] = mb_strtolower($daten['email']);

    $errors = [];
    if (filter_var($daten['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Bitte gib eine gültige E-Mail-Adresse ein.';
    }
    if ($daten['name'] === '' || $daten['street'] === '' || $daten['city'] === '') {
        $errors[] = 'Bitte fülle Name, Straße und Ort aus.';
    }
    if (!preg_match('/^\d{5}$/', $daten['zip'])) {
        $errors[] = 'Bitte gib eine fünfstellige Postleitzahl ein.';
    }
    if (($post['agb'] ?? '') !== '1') {
        $errors[] = 'Bitte bestätige die AGB und die Widerrufsbelehrung.';
    }
    if ($errors) {
        return render('checkout', $warenkorb + ['daten' => $daten, 'errors' => $errors]);
    }

    $total = $warenkorb['summe'] + $warenkorb['versand'];
    try {
        $orderId = create_order($daten + ['user_id' => $_SESSION['user_id'] ?? null], $warenkorb['positionen'], $total);
    } catch (OutOfStock $e) {
        $errors[] = 'Leider nicht mehr genug auf Lager: ' . $e->getMessage() . '. Bitte passe den Warenkorb an.';
        return render('checkout', $warenkorb + ['daten' => $daten, 'errors' => $errors]);
    }

    // Die Bestellung gehört zu dieser Session; nur sie darf Zahlung und Bestätigung sehen.
    $_SESSION['orders'][] = $orderId;
    $_SESSION['cart'] = [];
    return [303, ['Location' => '/zahlung/' . $orderId], ''];
}

/** Liefert die Bestellung nur, wenn sie zu dieser Session gehört; sonst 404. */
function own_order(string $id): array
{
    $orderId = (int) $id;
    if (!in_array($orderId, $_SESSION['orders'] ?? [], true)) {
        throw new NotFound();
    }
    return order_by_id($orderId) ?? throw new NotFound();
}

function payment_page(array $query, array $post, string $id): array|string
{
    $order = own_order($id);
    if ($order['status'] !== 'pending_payment') {
        return [303, ['Location' => '/bestellung/' . $order['id']], ''];
    }
    return render('payment', ['order' => $order]);
}

function payment_submit(array $query, array $post, string $id): array
{
    if (!csrf_valid($post)) {
        return [400, [], 'Ungültige Anfrage'];
    }
    $order = own_order($id);
    if ($order['status'] === 'pending_payment') {
        if (($post['aktion'] ?? '') === 'bezahlen') {
            mark_order_paid($order['id'], 'SIM-' . strtoupper(bin2hex(random_bytes(6))));
        } else {
            cancel_order($order['id']);
        }
    }
    return [303, ['Location' => '/bestellung/' . $order['id']], ''];
}

function order_confirmation(array $query, array $post, string $id): string
{
    $order = own_order($id);
    return render('order', ['order' => $order, 'items' => order_items($order['id'])]);
}

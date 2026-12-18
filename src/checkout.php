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

/**
 * Zahlarten der Demo. 'online' heißt: Die Kundschaft bestätigt die Zahlung sofort
 * (bei echtem Betrieb auf der Seite des Zahlungsdienstleisters). Rechnung und Vorkasse
 * werden erst bezahlt, wenn das Geld eingeht; das markiert der Admin-Bereich.
 */
const ZAHLARTEN = [
    'paypal'   => ['name' => 'PayPal',              'hinweis' => 'Weiterleitung zu PayPal (simuliert)',            'online' => true],
    'karte'    => ['name' => 'Kreditkarte',         'hinweis' => 'Visa, Mastercard (simuliert, keine Kartendaten)', 'online' => true],
    'rechnung' => ['name' => 'Rechnung',            'hinweis' => 'Zahlbar innerhalb von 14 Tagen nach Erhalt',      'online' => false],
    'vorkasse' => ['name' => 'Vorkasse',            'hinweis' => 'Überweisung, Versand nach Zahlungseingang',       'online' => false],
];

function checkout_form(array $query, array $post): array|string
{
    $warenkorb = cart_summary();
    if (!$warenkorb['positionen']) {
        return [303, ['Location' => '/warenkorb'], ''];
    }
    // Angemeldete Kundschaft: Name und E-Mail vorausfüllen.
    $userId = current_user_id();
    $user = $userId !== null ? user_by_id($userId) : null;
    $daten = array_fill_keys(CHECKOUT_FIELDS, '');
    if ($user) {
        $daten['email'] = $user['email'];
        $daten['name'] = $user['name'];
    }
    $daten['zahlart'] = 'paypal';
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
    $daten['zahlart'] = (string) ($post['zahlart'] ?? '');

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
    if (!isset(ZAHLARTEN[$daten['zahlart']])) {
        $errors[] = 'Bitte wähle eine Zahlart.';
        $daten['zahlart'] = 'paypal';
    }
    if (($post['agb'] ?? '') !== '1') {
        $errors[] = 'Bitte bestätige die AGB und die Widerrufsbelehrung.';
    }
    if ($errors) {
        return render('checkout', $warenkorb + ['daten' => $daten, 'errors' => $errors]);
    }

    $total = $warenkorb['summe'] + $warenkorb['versand'];
    try {
        $orderId = create_order($daten + ['user_id' => current_user_id()], $warenkorb['positionen'], $total);
    } catch (OutOfStock $e) {
        $errors[] = 'Leider nicht mehr genug auf Lager: ' . $e->getMessage() . '. Bitte passe den Warenkorb an.';
        return render('checkout', $warenkorb + ['daten' => $daten, 'errors' => $errors]);
    }

    // Die Bestellung gehört zu dieser Session; nur sie darf Zahlung und Bestätigung sehen.
    $_SESSION['orders'][] = $orderId;
    $_SESSION['cart'] = [];

    // Online-Zahlarten gehen zur Zahlungsseite, Rechnung und Vorkasse direkt zur Bestätigung.
    $ziel = ZAHLARTEN[$daten['zahlart']]['online'] ? '/zahlung/' : '/bestellung/';
    return [303, ['Location' => $ziel . $orderId], ''];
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
    $zahlart = ZAHLARTEN[$order['provider']] ?? null;
    if ($order['status'] !== 'pending_payment' || !($zahlart['online'] ?? false)) {
        return [303, ['Location' => '/bestellung/' . $order['id']], ''];
    }
    return render('payment', ['order' => $order, 'zahlart' => $zahlart, 'art' => $order['provider']]);
}

function payment_submit(array $query, array $post, string $id): array
{
    if (!csrf_valid($post)) {
        return [400, [], 'Ungültige Anfrage'];
    }
    $order = own_order($id);
    $online = ZAHLARTEN[$order['provider']]['online'] ?? false;
    if ($order['status'] === 'pending_payment' && $online) {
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
    return render('order', ['order' => $order, 'items' => order_items($order['id']),
                            'zahlart' => ZAHLARTEN[$order['provider']] ?? null]);
}

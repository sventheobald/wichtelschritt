<?php
/**
 * Rechtstexte (Impressum, Datenschutz, AGB, Widerrufsbelehrung, Versand) und
 * die elektronische Widerrufsfunktion nach § 356a BGB („Vertrag widerrufen“).
 * Alle Firmendaten sind erfunden.
 */

const SHOP = [
    'firma'     => 'Wichtelschritt GmbH (fiktiv)',
    'strasse'   => 'Musterstraße 1',
    'ort'       => '12345 Musterstadt',
    'vertreten' => 'Erika Muster (fiktiv)',
    'telefon'   => '+49 000 0000000 (fiktiv)',
    'email'     => 'kontakt@wichtelschritt.example',
    'register'  => 'Amtsgericht Musterstadt, HRB 00000 (fiktiv)',
    'ustid'     => 'DE000000000 (fiktiv)',
    'stand'     => 'Dezember 2026',
];

const RECHTSSEITEN = ['impressum', 'datenschutz', 'agb', 'widerrufsbelehrung', 'versand'];

function legal_page(array $query, array $post, string $seite): string
{
    if (!in_array($seite, RECHTSSEITEN, true)) {
        throw new NotFound();
    }
    return render('recht/' . $seite);
}

/** Schritt 1: Bestellnummer und E-Mail eingeben. */
function withdrawal_form(array $query, array $post): string
{
    return render('withdrawal', ['schritt' => 'eingabe', 'daten' => ['bestellung' => '', 'email' => '', 'name' => ''],
                                 'errors' => []]);
}

/** Prüft die Angaben. Gleiche Fehlermeldung für „gibt es nicht“ und „falsche E-Mail“, damit niemand fremde Bestellungen ausprobieren kann. */
function withdrawal_check(array $post): array
{
    $daten = [
        'bestellung' => trim((string) ($post['bestellung'] ?? '')),
        'email'      => mb_strtolower(param($post, 'email', 200)),
        'name'       => param($post, 'name', 200),
    ];
    $errors = [];
    $order = ctype_digit($daten['bestellung']) ? order_by_id((int) $daten['bestellung']) : null;
    if ($daten['name'] === '') {
        $errors[] = 'Bitte gib deinen Namen an.';
    }
    if ($order === null || $order['email'] !== $daten['email']) {
        $errors[] = 'Wir haben keine Bestellung mit dieser Nummer und E-Mail-Adresse gefunden.';
    } elseif ($order['status'] === 'cancelled') {
        $errors[] = 'Diese Bestellung ist bereits storniert. Ein Widerruf ist nicht nötig.';
    } elseif (withdrawal_by_order($order['id'])) {
        $errors[] = 'Für diese Bestellung liegt bereits ein Widerruf vor.';
    }
    return [$daten, $order, $errors];
}

/** Schritt 2: Angaben zur Bestätigung anzeigen („Widerruf bestätigen“). */
function withdrawal_review(array $query, array $post): array|string
{
    if (!csrf_valid($post)) {
        return [400, [], 'Ungültige Anfrage'];
    }
    [$daten, $order, $errors] = withdrawal_check($post);
    return render('withdrawal', [
        'schritt' => $errors ? 'eingabe' : 'pruefen', 'daten' => $daten, 'errors' => $errors,
        'order' => $order, 'items' => $errors ? [] : order_items($order['id']),
    ]);
}

/** Schritt 3: Widerruf speichern und den Eingang mit Datum und Uhrzeit bestätigen. */
function withdrawal_submit(array $query, array $post): array|string
{
    if (!csrf_valid($post)) {
        return [400, [], 'Ungültige Anfrage'];
    }
    [$daten, $order, $errors] = withdrawal_check($post);
    if ($errors) {
        return render('withdrawal', ['schritt' => 'eingabe', 'daten' => $daten, 'errors' => $errors]);
    }
    create_withdrawal($order['id'], $daten['email'], $daten['name']);
    return render('withdrawal', [
        'schritt' => 'fertig', 'daten' => $daten, 'errors' => [],
        'order' => $order, 'widerruf' => withdrawal_by_order($order['id']),
    ]);
}

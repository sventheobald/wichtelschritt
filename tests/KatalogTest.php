<?php
/**
 * Funktions- und Sicherheitstests für den Katalog (UC01–UC05).
 * Aufruf:  php tests/KatalogTest.php
 *
 * Kleiner eigener Testlauf ohne zusätzliche Bibliothek: Jede Funktion test_*
 * bekommt eine frische Testdatenbank im Arbeitsspeicher.
 */
require_once __DIR__ . '/../src/app.php';

$_SESSION = [];

// Warnungen und Hinweise gelten im Test als Fehler.
set_error_handler(function (int $no, string $msg, string $file, int $line) {
    throw new ErrorException($msg, 0, $no, $file, $line);
});

function get(string $path, array $query = []): array

{
    [$status, $headers, $body] = handle_request('GET', $path, $query);
    return ['status' => $status, 'headers' => $headers, 'html' => $body];
}

function post(string $path, array $data): array
{
    [$status, $headers, $body] = handle_request('POST', $path, [], $data);
    return ['status' => $status, 'headers' => $headers, 'html' => $body];
}

/** ID einer Variante über ihre Artikelnummer, z. B. 'WS-1001-23'. */
function variant_id(string $sku): int
{
    return (int) query('SELECT id FROM product_variants WHERE sku = ?', [$sku])->fetchColumn();
}

function check(bool $condition, string $message = ''): void
{
    if (!$condition) {
        throw new AssertionError($message ?: 'Bedingung nicht erfüllt');
    }
}

function contains(string $needle, string $haystack): void
{
    check(str_contains($haystack, $needle), "„{$needle}“ fehlt in der Ausgabe");
}

// --- Funktionen -------------------------------------------------------------

function test_startseite_zeigt_angebote_und_kategorien(): void
{
    $r = get('/');
    check($r['status'] === 200);
    contains('Lauflernschuh Wichtel', $r['html']);
    contains('Krabbelschuhe', $r['html']);
}



function test_kategorie_enthaelt_produkte_der_unterkategorien(): void
{
    contains('9 Artikel', get('/kategorie/lauflernschuhe')['html']);
}

function test_unterkategorie_filtert(): void
{
    $html = get('/kategorie/lauflernschuhe', ['art' => 'lauflern-barfuss'])['html'];
    contains('2 Artikel', $html);
    contains('Barfußschuh Däumelinchen', $html);
}

function test_seitenaufteilung(): void
{
    contains('Seite 2 von 2', get('/kategorie/lauflernschuhe', ['seite' => '2'])['html']);
    check(get('/kategorie/lauflernschuhe', ['seite' => '9'])['status'] === 404);
}

function test_groessenfilter_blendet_ausverkaufte_groessen_aus(): void
{
    // Von den 9 Lauflernschuhen ist nur "Wichtel" in Größe 22 ausverkauft.
    contains('8 Artikel', get('/kategorie/lauflernschuhe', ['groesse' => '22'])['html']);
}

function test_sortierung_nach_preis(): void
{
    $html = get('/kategorie/sandalen', ['sort' => 'preis_auf'])['html'];
    check(strpos($html, 'Sandale Muschel') < strpos($html, 'Sandale Fröschchen'));
}

function test_unbekannte_kategorie_liefert_404(): void
{
    check(get('/kategorie/gibt-es-nicht')['status'] === 404);
}

function test_inaktives_produkt_ist_nicht_sichtbar(): void
{
    check(get('/produkt/hausschuh-schlafmuetze')['status'] === 404);
}

function test_grundpreis_auf_produktseite(): void
{
    contains('92,67' . NBSP . '€ / 1' . NBSP . 'l', get('/produkt/lederpflege-sanft')['html']);
}

function test_ausverkaufte_groesse_ist_nicht_waehlbar(): void
{
    contains('Größe 19: auf Lager', get('/produkt/lauflernschuh-wichtel', ['groesse' => '22'])['html']);
}

function test_suche_findet_produkt(): void
{
    contains('Sandale Fröschchen', get('/suche', ['q' => 'fröschchen'])['html']);
}

// --- Sicherheit -------------------------------------------------------------

function test_suche_maskiert_html(): void
{
    $html = get('/suche', ['q' => '<script>alert(1)</script>'])['html'];
    check(!str_contains($html, '<script>alert(1)</script>'), 'Skript wurde nicht maskiert');
    contains('&lt;script&gt;', $html);
}

function test_sql_injection_in_der_suche_ist_wirkungslos(): void
{
    $r = get('/suche', ['q' => "' OR 1=1 --"]);
    check($r['status'] === 200);
    contains('0 Treffer', $r['html']);
}

function test_like_platzhalter_werden_maskiert(): void
{
    contains('0 Treffer', get('/suche', ['q' => '%'])['html']);
}

function test_ungueltige_sortierung_faellt_auf_standard_zurueck(): void
{
    check(get('/kategorie/sandalen', ['sort' => '1; DROP TABLE products'])['status'] === 200);
    check(get('/kategorie/sandalen')['status'] === 200);
}

function test_parameter_als_array_fuehren_nicht_zum_fehler(): void
{
    // ?q[]=x liefert in PHP ein Array statt Text; das darf nichts kaputt machen.
    check(get('/suche', ['q' => ['x']])['status'] === 200);
}

function test_post_auf_katalogseite_ist_nicht_erlaubt(): void
{
    [$status] = handle_request('POST', '/suche');
    check($status === 405);
}

function test_sicherheitsheader(): void
{
    $headers = get('/')['headers'];
    check($headers['X-Content-Type-Options'] === 'nosniff');
    check(str_contains($headers['Content-Security-Policy'], "frame-ancestors 'none'"));
}

function test_csrf_token_wird_geprueft(): void
{
    $token = csrf_token();
    check(csrf_valid(['csrf_token' => $token]));
    check(!csrf_valid(['csrf_token' => 'falsch']));
    check(!csrf_valid([]));
}


// --- Hilfsfunktionen ----------------------------------------------------------

function test_euro_format(): void
{
    check(format_euro(4995) === '49,95' . NBSP . '€');
    check(format_euro(123456) === '1.234,56' . NBSP . '€');
}

function test_grundpreis_nur_mit_inhaltsangabe(): void
{
    check(base_price(695, 75, 'ml') === '92,67' . NBSP . '€ / 1' . NBSP . 'l');
    check(base_price(4995, null, null) === null);
}

function test_groessenbereich(): void
{
    check(size_range(['19', '20', '24']) === 'Gr. 19–24');
    check(size_range(['Einheitsgröße']) === 'Einheitsgröße');
}

function test_produktseite_zeigt_galerie(): void
{
    $html = get('/produkt/krabbelschuh-igelchen')['html'];
    contains('galerie__vorschau', $html);
    contains('/img/WS-0101_2.webp', $html);
    // ?bild=3 zeigt das dritte Bild groß, eine ungültige Nummer fällt auf Bild 1 zurück
    contains('<img src="/img/WS-0101_3.webp"', get('/produkt/krabbelschuh-igelchen', ['bild' => '3'])['html']);
    contains('<img src="/img/WS-0101.webp"', get('/produkt/krabbelschuh-igelchen', ['bild' => '99'])['html']);
}

// --- Warenkorb ------------------------------------------------------------

function test_warenkorb_menge_bleibt_beim_bestand(): void
{
    // Lauflernschuh Wichtel, Größe 23, hat 2 Stück auf Lager.
    $id = variant_id('WS-1001-23');
    for ($i = 0; $i < 3; $i++) {
        post('/warenkorb/hinzufuegen', ['csrf_token' => csrf_token(), 'variant_id' => $id]);
    }
    check($_SESSION['cart'][$id] === 2, 'Menge darf nicht über den Bestand gehen');
}

function test_ohne_csrf_token_bleibt_warenkorb_leer(): void
{
    $id = variant_id('WS-1001-23');
    $r = post('/warenkorb/hinzufuegen', ['variant_id' => $id]);
    check($r['status'] === 400, 'Ohne Token muss die Anfrage abgelehnt werden');
    check(!isset($_SESSION['cart']), 'Ohne Token darf nichts im Warenkorb landen');
}

function test_menge_null_entfernt_artikel(): void
{
    $id = variant_id('WS-1001-23');
    post('/warenkorb/hinzufuegen', ['csrf_token' => csrf_token(), 'variant_id' => $id]);
    post('/warenkorb/aendern', ['csrf_token' => csrf_token(), 'variant_id' => $id, 'menge' => 0]);
    check(!isset($_SESSION['cart'][$id]), 'Menge 0 muss den Artikel entfernen');
}

// --- Konto ----------------------------------------------------------------

function test_registrierung_speichert_nur_hash(): void
{
    post('/registrieren', ['csrf_token' => csrf_token(), 'name' => 'Test',
        'email' => 'Test@Example.org', 'password' => 'sehrgeheim123']);
    $user = user_by_email('test@example.org');
    check($user !== null, 'Konto muss angelegt sein (E-Mail klein geschrieben)');
    check($user['password_hash'] !== 'sehrgeheim123', 'Passwort darf nicht im Klartext stehen');
    check(password_verify('sehrgeheim123', $user['password_hash']), 'Hash muss zum Passwort passen');
}

function test_login_mit_falschem_passwort_scheitert(): void
{
    create_user('Test', 'test@example.org', password_hash('sehrgeheim123', PASSWORD_DEFAULT));
    $r = post('/anmelden', ['csrf_token' => csrf_token(), 'email' => 'test@example.org', 'password' => 'falsch']);
    contains('E-Mail oder Passwort ist falsch.', $r['html']);
    check(!isset($_SESSION['user_id']), 'Nutzer darf nicht angemeldet sein');
}

function test_login_mit_richtigem_passwort(): void
{
    $id = create_user('Test', 'test@example.org', password_hash('sehrgeheim123', PASSWORD_DEFAULT));
    post('/anmelden', ['csrf_token' => csrf_token(), 'email' => 'test@example.org', 'password' => 'sehrgeheim123']);
    check(($_SESSION['user_id'] ?? null) === $id, 'Nutzer muss angemeldet sein');
}
// --- Check-out und Zahlung -----------------------------------------------

/** Legt Ware in den Warenkorb und schickt das Kassenformular ab. */
function bestellen(string $sku = 'WS-1001-23', int $menge = 1, array $aenderungen = []): array
{
    $id = variant_id($sku);
    post('/warenkorb/hinzufuegen', ['csrf_token' => csrf_token(), 'variant_id' => $id, 'menge' => $menge]);
    $r = adresse_eingeben($aenderungen);
    if (($r['headers']['Location'] ?? '') !== '/kasse/zahlung') {
        return $r;   // Adresse fehlerhaft: Formular kommt zurück
    }
    return post('/kasse/zahlung', $aenderungen + ['csrf_token' => csrf_token(), 'zahlart' => 'paypal', 'agb' => '1']);
}

/** Schritt 2 der Kasse: Adresse abschicken. */
function adresse_eingeben(array $aenderungen = []): array
{
    return post('/kasse', $aenderungen + [
        'csrf_token' => csrf_token(), 'email' => 'gast@example.org', 'name' => 'Erika Muster',
        'street' => 'Musterweg 1', 'zip' => '12345', 'city' => 'Musterstadt',
    ]);
}

function test_warenkorb_empfiehlt_zubehoer_ohne_kaufdaten(): void
{
    post('/warenkorb/hinzufuegen', ['csrf_token' => csrf_token(), 'variant_id' => variant_id('WS-1001-23')]);
    $html = get('/warenkorb')['html'];
    contains('Passt dazu', $html);
    check(!str_contains($html, 'Kunden kauften auch'), 'Ohne Bestellungen darf das nicht behauptet werden');
    contains('Lederpflege sanft', $html);
}

function test_warenkorb_zeigt_kunden_kauften_auch_aus_bezahlten_bestellungen(): void
{
    // Eine bezahlte Bestellung mit Schuh und Socken
    post('/warenkorb/hinzufuegen', ['csrf_token' => csrf_token(), 'variant_id' => variant_id('WS-4003-01')]);
    $orderId = (int) substr(bestellen('WS-1001-23')['headers']['Location'], strlen('/zahlung/'));
    post('/zahlung/' . $orderId, ['csrf_token' => csrf_token(), 'aktion' => 'bezahlen']);

    post('/warenkorb/hinzufuegen', ['csrf_token' => csrf_token(), 'variant_id' => variant_id('WS-1001-21')]);
    $html = get('/warenkorb')['html'];
    contains('Kunden kauften auch', $html);
    contains('Stoppersocken', $html);
}

function test_hinzufuegen_aus_empfehlung_fuehrt_zurueck_zum_warenkorb(): void
{
    $r = post('/warenkorb/hinzufuegen', ['csrf_token' => csrf_token(), 'variant_id' => variant_id('WS-4002-01'),
                                         'zurueck' => 'warenkorb']);
    check($r['headers']['Location'] === '/warenkorb');
    $r = post('/warenkorb/hinzufuegen', ['csrf_token' => csrf_token(), 'variant_id' => variant_id('WS-4002-01'),
                                         'zurueck' => 'https://boese.example']);
    check(str_starts_with($r['headers']['Location'], '/produkt/'), 'Fremde Ziele werden ignoriert');
}

function lagerbestand(string $sku): int
{
    return (int) query('SELECT stock FROM product_variants WHERE sku = ?', [$sku])->fetchColumn();
}

function test_gastbestellung_legt_bestellung_an_und_verringert_bestand(): void
{
    $r = bestellen('WS-1001-23', 2);
    check($r['status'] === 303 && str_starts_with($r['headers']['Location'], '/zahlung/'), 'Weiterleitung zur Zahlung');
    check(lagerbestand('WS-1001-23') === 0, 'Bestand muss um 2 sinken');
    check(($_SESSION['cart'] ?? []) === [], 'Warenkorb muss danach leer sein');
}

function test_kasse_prueft_pflichtfelder(): void
{
    $r = bestellen(aenderungen: ['zip' => '12']);
    contains('fünfstellige Postleitzahl', $r['html']);
    check(!isset($_SESSION['checkout']), 'Ungültige Adresse darf nicht gemerkt werden');
}

function test_zahlart_kommt_erst_nach_der_adresse(): void
{
    post('/warenkorb/hinzufuegen', ['csrf_token' => csrf_token(), 'variant_id' => variant_id('WS-1001-23')]);
    $kasse = get('/kasse')['html'];
    check(!str_contains($kasse, 'name="zahlart"'), 'Auf der Adressseite darf keine Zahlart stehen');
    check(get('/kasse/zahlung')['headers']['Location'] === '/kasse', 'Ohne Adresse zurück zu Schritt 2');

    check(adresse_eingeben()['headers']['Location'] === '/kasse/zahlung');
    check((int) query('SELECT COUNT(*) FROM orders')->fetchColumn() === 0, 'Die Adresse allein legt keine Bestellung an');
    $html = get('/kasse/zahlung')['html'];
    contains('name="zahlart"', $html);
    contains('Zahlungspflichtig bestellen', $html);
}

function test_bestellen_verlangt_agb(): void
{
    $r = bestellen(aenderungen: ['agb' => '']);
    contains('AGB', $r['html']);
    check(lagerbestand('WS-1001-23') === 2, 'Ohne AGB darf nichts gebucht werden');
}

function test_zahlung_bestaetigen_setzt_status_bezahlt(): void
{
    $orderId = (int) substr(bestellen()['headers']['Location'], strlen('/zahlung/'));
    post('/zahlung/' . $orderId, ['csrf_token' => csrf_token(), 'aktion' => 'bezahlen']);
    $order = order_by_id($orderId);
    check($order['status'] === 'paid' && $order['payment_status'] === 'completed', 'Bestellung muss bezahlt sein');
    contains('Danke für deine Bestellung', get('/bestellung/' . $orderId)['html']);
}

function test_vorkasse_geht_direkt_zur_bestaetigung_und_admin_bucht_eingang(): void
{
    $r = bestellen('WS-1001-23', 1, ['zahlart' => 'vorkasse']);
    check(str_starts_with($r['headers']['Location'], '/bestellung/'), 'Vorkasse braucht keine Zahlungsseite');
    $orderId = (int) substr($r['headers']['Location'], strlen('/bestellung/'));
    contains('Verwendungszweck', get('/bestellung/' . $orderId)['html']);
    check(get('/zahlung/' . $orderId)['status'] === 303, 'Zahlungsseite leitet bei Vorkasse um');

    als_admin_anmelden();
    post('/admin/bestellung/' . $orderId . '/bezahlt', ['csrf_token' => csrf_token()]);
    check(order_by_id($orderId)['status'] === 'paid', 'Zahlungseingang muss die Bestellung auf bezahlt setzen');
}

function test_unbekannte_zahlart_wird_abgelehnt(): void
{
    $r = bestellen('WS-1001-23', 1, ['zahlart' => 'bitcoin']);
    check($r['status'] === 200, 'Formular wird erneut angezeigt');
    contains('Bitte wähle eine Zahlart.', $r['html']);
}

function test_zahlung_abbrechen_bucht_bestand_zurueck(): void
{
    $orderId = (int) substr(bestellen('WS-1001-23', 2)['headers']['Location'], strlen('/zahlung/'));
    post('/zahlung/' . $orderId, ['csrf_token' => csrf_token(), 'aktion' => 'abbrechen']);
    check(order_by_id($orderId)['status'] === 'cancelled', 'Bestellung muss storniert sein');
    check(lagerbestand('WS-1001-23') === 2, 'Bestand muss zurückgebucht sein');
}

function test_fremde_bestellung_ist_nicht_sichtbar(): void
{
    $orderId = (int) substr(bestellen()['headers']['Location'], strlen('/zahlung/'));
    $_SESSION = [];   // andere Person, andere Session
    check(get('/bestellung/' . $orderId)['status'] === 404, 'Fremde Bestellungen dürfen nicht abrufbar sein');
    check(get('/zahlung/' . $orderId)['status'] === 404);
}

function test_ueberverkauf_wird_verhindert(): void
{
    $id = variant_id('WS-1001-23');
    post('/warenkorb/hinzufuegen', ['csrf_token' => csrf_token(), 'variant_id' => $id, 'menge' => 2]);
    adresse_eingeben();
    query('UPDATE product_variants SET stock = 1 WHERE id = ?', [$id]);   // jemand anderes hat inzwischen gekauft
    $r = post('/kasse/zahlung', ['csrf_token' => csrf_token(), 'zahlart' => 'paypal', 'agb' => '1']);
    contains('nicht mehr genug auf Lager', $r['html']);
    check((int) query('SELECT COUNT(*) FROM orders')->fetchColumn() === 0, 'Es darf keine halbe Bestellung entstehen');
}

function test_veraltete_anmeldung_fuehrt_zu_gastbestellung(): void
{
    $_SESSION['user_id'] = 999;   // Konto gibt es nicht (mehr), z. B. nach dem Neuanlegen der Datenbank
    $r = bestellen();
    check($r['status'] === 303, 'Bestellung muss trotzdem klappen');
    check(!isset($_SESSION['user_id']), 'Veraltete Anmeldung muss verworfen werden');
}


// --- Admin ----------------------------------------------------------------

function als_admin_anmelden(): void
{
    $id = create_user('Admin', 'admin@example.org', password_hash('sehrgeheim123', PASSWORD_DEFAULT));
    query("UPDATE users SET role = 'admin' WHERE id = ?", [$id]);
    $_SESSION['user_id'] = $id;
}

function test_admin_ohne_anmeldung_leitet_zur_anmeldung(): void
{
    $r = get('/admin');
    check($r['status'] === 303 && $r['headers']['Location'] === '/anmelden');
}

function test_admin_fuer_normale_kunden_verboten(): void
{
    $_SESSION['user_id'] = create_user('Kunde', 'kunde@example.org', password_hash('sehrgeheim123', PASSWORD_DEFAULT));
    check(get('/admin')['status'] === 403, 'Kunden dürfen nicht in den Admin-Bereich');
}

function test_admin_markiert_bestellung_als_versendet(): void
{
    $orderId = (int) substr(bestellen()['headers']['Location'], strlen('/zahlung/'));
    post('/zahlung/' . $orderId, ['csrf_token' => csrf_token(), 'aktion' => 'bezahlen']);
    als_admin_anmelden();
    post('/admin/bestellung/' . $orderId . '/versendet', ['csrf_token' => csrf_token()]);
    check(order_by_id($orderId)['status'] === 'shipped', 'Bestellung muss versendet sein');
}

function test_admin_setzt_bestand_und_lehnt_negative_werte_ab(): void
{
    als_admin_anmelden();
    $id = variant_id('WS-1001-23');
    post('/admin/bestand', ['csrf_token' => csrf_token(), 'variant_id' => $id, 'stock' => 7]);
    check(lagerbestand('WS-1001-23') === 7, 'Bestand muss 7 sein');
    $r = post('/admin/bestand', ['csrf_token' => csrf_token(), 'variant_id' => $id, 'stock' => -5]);
    check($r['status'] === 400 && lagerbestand('WS-1001-23') === 7, 'Negativer Bestand muss abgelehnt werden');
}

// --- Größenberater ----------------------------------------------------------

function test_groessenberater_rechnet_mit_zugabe(): void
{
    check(recommended_size(120) === 20, '120 mm + 12 mm Zugabe = Größe 20');
    check(recommended_size(128) === 21, '128 mm + 12 mm Zugabe = Größe 21');
}

function test_groessenberater_waehlt_empfohlene_groesse(): void
{
    $html = get('/produkt/lauflernschuh-wichtel', ['fuss' => '128'])['html'];
    contains('empfehlen wir <strong>Größe 21</strong>', $html);
    contains('Größe 21: auf Lager', $html);
}

function test_groessenberater_meldet_ausverkaufte_groesse(): void
{
    contains('nicht lieferbar', get('/produkt/lauflernschuh-wichtel', ['fuss' => '134'])['html']);
}

// --- Angebote ---------------------------------------------------------------

function test_angebot_zeigt_streichpreis_und_angebotspreis(): void
{
    $html = get('/')['html'];
    contains('<del class="preis--alt"><span class="sr">statt </span>59,95' . NBSP . '€</del>', $html);
    contains('<span class="preis--angebot">49,95' . NBSP . '€</span>', $html);
}

function test_angebot_nennt_niedrigsten_preis_der_letzten_30_tage(): void
{
    $html = get('/produkt/lauflernschuh-wichtel')['html'];
    contains('Niedrigster Preis der letzten 30 Tage', $html);
    contains('(−17 %)', $html);
}

// --- Rechtstexte und Widerruf ------------------------------------------------

function test_rechtsseiten_sind_erreichbar_und_verlinkt(): void
{
    foreach (['impressum' => '§ 5 DDG', 'datenschutz' => 'Art. 15 DSGVO', 'agb' => 'Zahlungspflichtig bestellen',
              'widerrufsbelehrung' => 'Muster-Widerrufsformular', 'versand' => 'Lieferzeit'] as $seite => $text) {
        $r = get('/' . $seite);
        check($r['status'] === 200, "/$seite muss erreichbar sein");
        contains($text, $r['html']);
        contains('fiktiven Demo-Shop', $r['html']);
    }
    $start = get('/')['html'];
    contains('href="/impressum"', $start);
    contains('Vertrag widerrufen', $start);   // Widerrufsbutton auf jeder Seite (§ 356a BGB)
}

function test_widerruf_in_zwei_schritten_mit_eingangsbestaetigung(): void
{
    $orderId = (int) substr(bestellen()['headers']['Location'], strlen('/zahlung/'));
    $daten = ['csrf_token' => csrf_token(), 'bestellung' => (string) $orderId,
              'email' => 'GAST@example.org', 'name' => 'Erika Muster'];

    contains('Widerruf bestätigen', post('/widerruf', $daten)['html']);
    check(withdrawal_by_order($orderId) === null, 'Schritt 1 allein speichert noch nichts');

    $html = post('/widerruf/bestaetigen', $daten)['html'];
    contains('Widerruf eingegangen', $html);
    check(withdrawal_by_order($orderId) !== null, 'Widerruf muss gespeichert sein');
    contains('bereits ein Widerruf', post('/widerruf', $daten)['html']);
}

function test_widerruf_verraet_keine_fremden_bestellungen(): void
{
    $orderId = (int) substr(bestellen()['headers']['Location'], strlen('/zahlung/'));
    $falsch = post('/widerruf', ['csrf_token' => csrf_token(), 'bestellung' => (string) $orderId,
                                 'email' => 'jemand@example.org', 'name' => 'X'])['html'];
    $unbekannt = post('/widerruf', ['csrf_token' => csrf_token(), 'bestellung' => '999',
                                    'email' => 'gast@example.org', 'name' => 'X'])['html'];
    contains('keine Bestellung mit dieser Nummer', $falsch);
    contains('keine Bestellung mit dieser Nummer', $unbekannt);
    check(!str_contains($falsch, 'Widerruf bestätigen'));
}

// --- Testlauf -------------------------------------------------------------------

$tests = array_filter(get_defined_functions()['user'], fn ($f) => str_starts_with($f, 'test_'));
$failed = 0;
foreach ($tests as $test) {
    $_SESSION = [];
    db(db_connect(':memory:'));   // frische Datenbank für jeden Test
    init_db();
    seed_db();
    try {
        $test();
        echo "  ok    $test\n";
    } catch (Throwable $e) {
        $failed++;
        echo "  FEHLER $test: {$e->getMessage()}\n";
    }
}
printf("\n%d Tests, %d bestanden, %d fehlgeschlagen\n", count($tests), count($tests) - $failed, $failed);
exit($failed ? 1 : 0);

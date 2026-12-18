<?php $title = 'Allgemeine Geschäftsbedingungen'; include __DIR__ . '/_kopf.php'; ?>
<p class="nur-bildschirm"><a href="/downloads/agb.pdf" download>AGB als PDF herunterladen</a></p>

<h2>§ 1 Geltungsbereich</h2>
<p>Diese AGB gelten für alle Bestellungen, die Verbraucherinnen und Verbraucher über den Online-Shop
Wichtelschritt bei der <?= e(SHOP['firma']) ?>, <?= e(SHOP['strasse']) ?>, <?= e(SHOP['ort']) ?>, aufgeben.</p>

<h2>§ 2 Vertragsschluss</h2>
<p>(1) Die Darstellung der Produkte im Shop ist kein verbindliches Angebot, sondern eine Aufforderung zur Bestellung.</p>
<p>(2) Der Bestellvorgang hat vier Schritte: Warenkorb, Lieferadresse, Zahlart, Bestätigung. Bis zum Klick auf
„Zahlungspflichtig bestellen“ können Sie alle Angaben prüfen und über „Zurück“ oder „Ändern“ korrigieren.</p>
<p>(3) Mit dem Klick auf „Zahlungspflichtig bestellen“ geben Sie ein verbindliches Angebot ab. Wir bestätigen den
Eingang der Bestellung unmittelbar. Der Vertrag kommt zustande, wenn wir die Bestellung per E-Mail annehmen oder
die Ware versenden.</p>

<h2>§ 3 Speicherung des Vertragstextes</h2>
<p>Wir speichern Ihre Bestelldaten. Diese AGB können Sie jederzeit auf dieser Seite abrufen, ausdrucken oder als
PDF herunterladen.</p>

<h2>§ 4 Preise und Versandkosten</h2>
<p>Alle Preise enthalten die gesetzliche Umsatzsteuer. Wir liefern nur innerhalb Deutschlands. Der Versand kostet
<?= e(format_euro(config('shipping_cents'))) ?>, ab einem Bestellwert von
<?= e(format_euro(config('free_shipping_from_cents'))) ?> ist er kostenlos.</p>

<h2>§ 5 Lieferung</h2>
<p>Die Lieferzeit beträgt 2 bis 4 Werktage. Bei Vorkasse beginnt sie mit dem Eingang der Zahlung.</p>

<h2>§ 6 Zahlung</h2>
<p>Sie können mit PayPal, Kreditkarte, auf Rechnung oder per Vorkasse bezahlen. Rechnungen sind innerhalb von
14 Tagen nach Erhalt der Ware ohne Abzug fällig.</p>

<h2>§ 7 Eigentumsvorbehalt</h2>
<p>Die Ware bleibt bis zur vollständigen Bezahlung unser Eigentum.</p>

<h2>§ 8 Widerrufsrecht</h2>
<p>Verbraucherinnen und Verbrauchern steht ein gesetzliches Widerrufsrecht zu. Einzelheiten stehen in der
<a href="/widerrufsbelehrung">Widerrufsbelehrung</a>. Den Widerruf können Sie auch über die Schaltfläche
„Vertrag widerrufen“ unten auf jeder Seite erklären.</p>

<h2>§ 9 Gewährleistung</h2>
<p>Es gilt das gesetzliche Mängelhaftungsrecht.</p>

<h2>§ 10 Streitbeilegung</h2>
<p>Wir sind nicht bereit und nicht verpflichtet, an Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle teilzunehmen.</p>
<?php include __DIR__ . '/_fuss.php'; ?>

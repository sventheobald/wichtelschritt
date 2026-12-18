<?php $title = 'Datenschutzerklärung'; include __DIR__ . '/_kopf.php'; ?>
<h2>1. Verantwortlicher</h2>
<p><?= e(SHOP['firma']) ?>, <?= e(SHOP['strasse']) ?>, <?= e(SHOP['ort']) ?>, E-Mail: <?= e(SHOP['email']) ?></p>

<h2>2. Grundsätze</h2>
<p>Wir verarbeiten nur die Daten, die für den Betrieb des Shops und die Abwicklung von Bestellungen nötig sind.
Der Shop bindet keine Analyse- oder Werbedienste, keine Social-Media-Plugins und keine Schriften oder Skripte
fremder Server ein. Alle Inhalte werden von unserem eigenen Server geladen.</p>

<h2>3. Aufruf der Website</h2>
<p>Beim Aufruf jeder Seite verarbeitet der Server technisch notwendige Daten: IP-Adresse, Datum und Uhrzeit,
aufgerufene Adresse und Browser-Kennung. Das ist nötig, um die Seite auszuliefern und den Betrieb abzusichern
(Art. 6 Abs. 1 lit. f DSGVO). Protokolldaten löschen wir spätestens nach 7 Tagen.</p>

<h2>4. Cookie</h2>
<p>Wir setzen genau ein Cookie mit dem Namen „wichtelschritt“. Es enthält nur eine zufällige Sitzungskennung,
damit der Shop den Warenkorb und eine Anmeldung zuordnen kann. Es ist technisch unbedingt erforderlich
(§ 25 Abs. 2 Nr. 2 TDDDG) und wird beim Schließen des Browsers gelöscht. Eine Einwilligung ist dafür nicht nötig,
deshalb gibt es auch kein Cookie-Banner.</p>

<h2>5. Kundenkonto</h2>
<p>Wenn Sie ein Konto anlegen, speichern wir Name, E-Mail-Adresse und Ihr Passwort. Das Passwort speichern wir
nicht im Klartext, sondern nur als sicheren Hashwert (bcrypt). Rechtsgrundlage ist Art. 6 Abs. 1 lit. b DSGVO.
Ein Konto ist für Bestellungen nicht nötig; Sie können auch als Gast bestellen.</p>

<h2>6. Bestellung</h2>
<p>Für eine Bestellung verarbeiten wir E-Mail-Adresse, Name, Lieferadresse, die bestellten Artikel und die gewählte
Zahlart (Art. 6 Abs. 1 lit. b DSGVO). Handels- und steuerrechtliche Pflichten verlangen, Bestellunterlagen
bis zu 10 Jahre aufzubewahren (§ 257 HGB, § 147 AO; Art. 6 Abs. 1 lit. c DSGVO).</p>
<p>Die Empfehlungen „Kunden kauften auch“ im Warenkorb werden aus zusammengefassten Bestelldaten berechnet.
Dabei werden keine Namen oder Adressen anderer Kundinnen und Kunden angezeigt oder ausgewertet.</p>

<h2>7. Zahlung</h2>
<p>Zahlungsdaten wie Karten- oder Kontonummern erreichen unseren Shop nie. Wir speichern nur Zahlart, Betrag und
die Referenz des Zahlungsdienstes. Bei PayPal oder Kreditkarte würden die für die Zahlung nötigen Daten an den
jeweiligen Zahlungsdienstleister übermittelt (Art. 6 Abs. 1 lit. b DSGVO). Im Demo-Shop ist die Zahlung nur
simuliert; es werden keine Daten übermittelt.</p>

<h2>8. Widerruf über die Website</h2>
<p>Wenn Sie über „Vertrag widerrufen“ einen Widerruf erklären, speichern wir Bestellnummer, E-Mail-Adresse,
die Erklärung sowie Datum und Uhrzeit des Eingangs (Art. 6 Abs. 1 lit. c DSGVO in Verbindung mit § 356a BGB).</p>

<h2>9. Ihre Rechte</h2>
<p>Sie haben das Recht auf Auskunft (Art. 15 DSGVO), Berichtigung (Art. 16), Löschung (Art. 17), Einschränkung der
Verarbeitung (Art. 18), Datenübertragbarkeit (Art. 20) und Widerspruch gegen Verarbeitungen auf Grundlage
berechtigter Interessen (Art. 21). Sie können sich außerdem bei einer Datenschutz-Aufsichtsbehörde beschweren
(Art. 77 DSGVO). Schreiben Sie uns dazu einfach an <?= e(SHOP['email']) ?>.</p>
<?php include __DIR__ . '/_fuss.php'; ?>

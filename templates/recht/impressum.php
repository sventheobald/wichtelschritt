<?php $title = 'Impressum'; include __DIR__ . '/_kopf.php'; ?>
<h2>Angaben gemäß § 5 DDG</h2>
<p><?= e(SHOP['firma']) ?><br><?= e(SHOP['strasse']) ?><br><?= e(SHOP['ort']) ?><br>Deutschland</p>
<p>Vertreten durch die Geschäftsführerin <?= e(SHOP['vertreten']) ?></p>
<h2>Kontakt</h2>
<p>Telefon: <?= e(SHOP['telefon']) ?><br>E-Mail: <?= e(SHOP['email']) ?></p>
<h2>Registereintrag</h2>
<p>Eingetragen im Handelsregister.<br>Registergericht: <?= e(SHOP['register']) ?></p>
<h2>Umsatzsteuer-Identifikationsnummer</h2>
<p>gemäß § 27a Umsatzsteuergesetz: <?= e(SHOP['ustid']) ?></p>
<h2>Verbraucherstreitbeilegung</h2>
<p>Wir sind nicht bereit und nicht verpflichtet, an Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle teilzunehmen.</p>
<?php include __DIR__ . '/_fuss.php'; ?>

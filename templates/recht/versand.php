<?php $title = 'Versand und Zahlung'; include __DIR__ . '/_kopf.php'; ?>
<h2>Versand</h2>
<ul>
  <li>Lieferung nur innerhalb Deutschlands</li>
  <li>Versandkosten <?= e(format_euro(config('shipping_cents'))) ?>, ab <?= e(format_euro(config('free_shipping_from_cents'))) ?> Bestellwert kostenlos</li>
  <li>Lieferzeit 2 bis 4 Werktage, bei Vorkasse ab Zahlungseingang</li>
</ul>
<h2>Zahlarten</h2>
<ul>
  <?php foreach (ZAHLARTEN as $z): ?><li><strong><?= e($z['name']) ?>:</strong> <?= e($z['hinweis']) ?></li><?php endforeach; ?>
</ul>
<p>Alle Zahlungen sind im Demo-Shop simuliert. Es wird kein Geld bewegt.</p>
<h2>Rücksendung</h2>
<p>Sie haben ein gesetzliches Widerrufsrecht von 14 Tagen, siehe <a href="/widerrufsbelehrung">Widerrufsbelehrung</a>.</p>
<?php include __DIR__ . '/_fuss.php'; ?>

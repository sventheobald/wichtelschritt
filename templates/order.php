<?php
$title = 'Bestellung ' . $order['id'];
$statusText = [
    'pending_payment' => 'Zahlung offen',
    'paid'            => 'Bezahlt – wird verpackt',
    'shipped'         => 'Versendet',
    'cancelled'       => 'Storniert',
][$order['status']] ?? $order['status'];
?>
<?php if ($order['status'] === 'paid'): ?>
<h1>Danke für deine Bestellung!</h1>
<p>Eine Bestätigung geht an <?= e($order['email']) ?> (im Demo-Shop wird keine E-Mail verschickt).</p>
<?php elseif ($order['status'] === 'cancelled'): ?>
<h1>Bestellung storniert</h1>
<p>Die Zahlung wurde abgebrochen. Es wurde nichts berechnet.</p>
<?php else: ?>
<h1>Bestellung <?= (int) $order['id'] ?></h1>
<?php endif; ?>

<p>Bestellnummer: <strong><?= (int) $order['id'] ?></strong> · Status: <?= e($statusText) ?></p>
<table class="liste">
  <thead><tr><th>Artikel</th><th>Größe</th><th>Menge</th><th>Preis</th></tr></thead>
  <tbody>
  <?php foreach ($items as $item): ?>
    <tr>
      <td data-label="Artikel"><?= e($item['product_name']) ?></td>
      <td data-label="Größe"><?= e($item['size']) ?></td>
      <td data-label="Menge"><?= (int) $item['quantity'] ?></td>
      <td data-label="Preis"><?= e(format_euro($item['unit_price_cents'] * $item['quantity'])) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<p><strong>Gesamt inkl. Versand: <?= e(format_euro($order['total_cents'])) ?></strong></p>
<p>Lieferadresse: <?= e($order['ship_name']) ?>, <?= e($order['ship_street']) ?>, <?= e($order['ship_zip']) ?> <?= e($order['ship_city']) ?></p>
<p><a href="/">Weiter einkaufen</a></p>

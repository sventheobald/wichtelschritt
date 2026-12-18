<?php
$title = 'Bestellung ' . $order['id'];
[$statusText, $statusKlasse] = [
    'pending_payment' => ['Zahlung offen', 'status--offen'],  // bei Rechnung und Vorkasse normal
    'paid'            => ['Bezahlt, wird verpackt', 'status--ok'],
    'shipped'         => ['Versendet', 'status--ok'],
    'cancelled'       => ['Storniert', 'status--aus'],
][$order['status']] ?? [$order['status'], ''];
$posten = array_map(fn ($i) => [
    'bild' => $i['image_path'], 'name' => $i['product_name'], 'size' => $i['size'],
    'menge' => $i['quantity'], 'gesamt' => $i['unit_price_cents'] * $i['quantity'],
], $items);
?>
<?php if ($order['status'] !== 'cancelled'): $schritt = 4; include __DIR__ . '/_schritte.php'; endif; ?>

<section class="mitte">
  <?php if ($order['status'] === 'cancelled'): ?>
  <div class="ergebnis ergebnis--aus" aria-hidden="true">×</div>
  <h1>Bestellung storniert</h1>
  <p class="lead">Die Zahlung wurde abgebrochen. Es wurde nichts berechnet, die Ware ist wieder freigegeben.</p>
  <?php elseif ($order['status'] === 'pending_payment' && !($zahlart['online'] ?? true)): ?>
  <div class="ergebnis" aria-hidden="true">✓</div>
  <h1>Danke für deine Bestellung!</h1>
  <p class="lead">Eine Bestätigung geht an <?= e($order['email']) ?>. Im Demo-Shop wird keine E-Mail verschickt.</p>
  <?php elseif ($order['status'] === 'pending_payment'): ?>
  <h1>Bestellung <?= (int) $order['id'] ?></h1>
  <p class="lead">Die Zahlung steht noch aus.</p>
  <?php else: ?>
  <div class="ergebnis" aria-hidden="true">✓</div>
  <h1>Danke für deine Bestellung!</h1>
  <p class="lead">Eine Bestätigung geht an <?= e($order['email']) ?>. Im Demo-Shop wird keine E-Mail verschickt.</p>
  <?php endif; ?>
</section>

<div class="bestellung">
  <section class="box">
    <div class="bestellung__kopf">
      <div><span class="klein">Bestellnummer</span><br><strong class="gross"><?= (int) $order['id'] ?></strong></div>
      <span class="status <?= $statusKlasse ?>"><?= e($statusText) ?></span>
    </div>
    <?php include __DIR__ . '/_posten_klein.php'; ?>
    <dl class="summe">
      <dt class="summe__gesamt">Gesamt inkl. Versand</dt><dd class="summe__gesamt"><?= e(format_euro($order['total_cents'])) ?></dd>
    </dl>
  </section>
  <section class="box">
    <?php if ($zahlart): ?>
    <h2 class="h-klein">Zahlart</h2>
    <p><?= e($zahlart['name']) ?></p>
    <?php if ($order['status'] === 'pending_payment' && $order['provider'] === 'vorkasse'): ?>
    <div class="hinweis klein">Bitte überweise <strong><?= e(format_euro($order['total_cents'])) ?></strong>
      mit dem Verwendungszweck <strong>WS-<?= (int) $order['id'] ?></strong>.
      Die Bankverbindung stünde hier; der Demo-Shop nennt bewusst keine.</div>
    <?php elseif ($order['status'] === 'pending_payment' && $order['provider'] === 'rechnung'): ?>
    <div class="hinweis klein">Die Rechnung liegt dem Paket bei. Zahlbar innerhalb von 14 Tagen.</div>
    <?php endif; ?>
    <?php endif; ?>
    <h2 class="h-klein">Lieferadresse</h2>
    <address><?= e($order['ship_name']) ?><br><?= e($order['ship_street']) ?><br><?= e($order['ship_zip']) ?> <?= e($order['ship_city']) ?></address>
    <p class="klein"><a href="/downloads/agb.pdf" download>AGB als PDF speichern</a> ·
      <a href="/widerrufsbelehrung">Widerrufsbelehrung</a></p>
    <a class="btn btn--breit" href="/">Weiter einkaufen</a>
  </section>
</div>

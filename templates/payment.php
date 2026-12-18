<?php $title = 'Zahlung'; ?>
<h1>Bezahlen mit PayPal</h1>
<div class="hinweis">
  <p><strong>Simulation:</strong> In einem echten Shop würdest du jetzt zu PayPal weitergeleitet.
  Hier wird kein Geld bewegt und es werden keine Zahlungsdaten abgefragt.</p>
</div>
<p>Bestellung Nr. <?= (int) $order['id'] ?> · Betrag: <strong><?= e(format_euro($order['total_cents'])) ?></strong></p>
<form method="post" action="/zahlung/<?= (int) $order['id'] ?>">
  <?= csrf_field() ?>
  <button class="btn" type="submit" name="aktion" value="bezahlen">Zahlung bestätigen</button>
  <button class="btn btn--rand" type="submit" name="aktion" value="abbrechen">Zahlung abbrechen</button>
</form>

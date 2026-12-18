<?php $title = 'Zahlung'; $schritt = 3; include __DIR__ . '/_schritte.php'; ?>
<section class="mitte box">
  <p class="kicker">Bezahlen mit <?= e($zahlart['name']) ?></p>
  <h1>Zahlung bestätigen</h1>
  <p class="betrag"><?= e(format_euro($order['total_cents'])) ?></p>
  <p class="klein">Bestellung Nr. <?= (int) $order['id'] ?></p>
  <div class="hinweis">
    <strong>Simulation:</strong>
    <?php if ($art === 'paypal'): ?>
    In einem echten Shop würdest du jetzt zu PayPal weitergeleitet und kämst nach der Freigabe hierher zurück.
    <?php else: ?>
    In einem echten Shop gäbest du die Kartendaten im Formular des Zahlungsdienstleisters ein. Sie würden diesen Shop nie erreichen.
    <?php endif; ?>
    Hier wird kein Geld bewegt.
  </div>
  <form class="knopfreihe" method="post" action="/zahlung/<?= (int) $order['id'] ?>">
    <?= csrf_field() ?>
    <button class="btn" type="submit" name="aktion" value="bezahlen">Zahlung bestätigen</button>
    <button class="btn btn--rand" type="submit" name="aktion" value="abbrechen">Zahlung abbrechen</button>
  </form>
</section>

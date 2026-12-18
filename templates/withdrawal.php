<?php $title = 'Vertrag widerrufen'; ?>
<section class="mitte box widerruf">
<?php if ($schritt === 'fertig'): ?>
  <div class="ergebnis" aria-hidden="true">✓</div>
  <h1>Widerruf eingegangen</h1>
  <p class="lead">Dein Widerruf für die Bestellung <strong><?= (int) $order['id'] ?></strong> ist am
    <strong><?= e(format_datetime($widerruf['created_at'])) ?> Uhr</strong> bei uns eingegangen.</p>
  <p class="klein">Eine Eingangsbestätigung mit diesen Angaben geht an <?= e($widerruf['email']) ?>
    (im Demo-Shop wird keine E-Mail verschickt). Bitte schicke die Ware innerhalb von 14 Tagen zurück.</p>
  <a class="btn" href="/">Zur Startseite</a>

<?php elseif ($schritt === 'pruefen'): ?>
  <p class="kicker">Schritt 2 von 2</p>
  <h1>Widerruf bestätigen</h1>
  <p>Du widerrufst den Vertrag über die Bestellung <strong><?= (int) $order['id'] ?></strong>:</p>
  <ul class="liste-einfach">
    <?php foreach ($items as $i): ?><li><?= (int) $i['quantity'] ?> × <?= e($i['product_name']) ?>, Größe <?= e($i['size']) ?></li><?php endforeach; ?>
  </ul>
  <p class="klein">Name: <?= e($daten['name']) ?> · E-Mail: <?= e($daten['email']) ?></p>
  <form method="post" action="/widerruf/bestaetigen" class="knopfreihe">
    <?= csrf_field() ?>
    <?php foreach ($daten as $feld => $wert): ?><input type="hidden" name="<?= e($feld) ?>" value="<?= e($wert) ?>"><?php endforeach; ?>
    <button class="btn" type="submit">Widerruf bestätigen</button>
    <a class="btn btn--rand" href="/widerruf">Abbrechen</a>
  </form>

<?php else: ?>
  <p class="kicker">Schritt 1 von 2</p>
  <h1>Vertrag widerrufen</h1>
  <p>Hier kannst du deine Bestellung innerhalb von 14 Tagen nach Erhalt der Ware ohne Angabe von Gründen widerrufen.
    Details stehen in der <a href="/widerrufsbelehrung">Widerrufsbelehrung</a>.</p>
  <?php if ($errors): ?>
  <div class="fehlerbox" role="alert"><ul><?php foreach ($errors as $f): ?><li><?= e($f) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <form method="post" action="/widerruf" class="links">
    <?= csrf_field() ?>
    <div class="feld"><label for="name">Name</label>
      <input id="name" name="name" required maxlength="200" value="<?= e($daten['name']) ?>" autocomplete="name"></div>
    <div class="feld"><label for="bestellung">Bestellnummer</label>
      <input id="bestellung" name="bestellung" required inputmode="numeric" pattern="\d+" maxlength="10" value="<?= e($daten['bestellung']) ?>"></div>
    <div class="feld"><label for="email">E-Mail-Adresse der Bestellung</label>
      <input id="email" name="email" type="email" required maxlength="200" value="<?= e($daten['email']) ?>" autocomplete="email"></div>
    <button class="btn btn--breit" type="submit">Weiter</button>
  </form>
<?php endif; ?>
</section>

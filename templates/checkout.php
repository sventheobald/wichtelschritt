<?php $title = 'Kasse'; $schritt = 2; include __DIR__ . '/_schritte.php'; ?>
<h1>Kasse</h1>
<?php if ($errors): ?>
<div class="fehlerbox" role="alert">
  <strong>Bitte prüfe deine Angaben:</strong>
  <ul><?php foreach ($errors as $fehler): ?><li><?= e($fehler) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<form class="korb" method="post" action="/kasse">
  <?= csrf_field() ?>
  <div class="kasse">
    <section class="box">
      <h2 class="h-klein">Kontakt</h2>
      <?php if (!isset($_SESSION['user_id'])): ?>
      <p class="klein">Du bestellst als Gast. Ein Kundenkonto ist nicht nötig. <a href="/anmelden">Anmelden</a></p>
      <?php endif; ?>
      <div class="feld"><label for="email">E-Mail (für die Bestellbestätigung)</label>
        <input id="email" name="email" type="email" required maxlength="200" value="<?= e($daten['email']) ?>" autocomplete="email"></div>
    </section>

    <section class="box">
      <h2 class="h-klein">Lieferadresse</h2>
      <div class="feld"><label for="name">Vor- und Nachname</label>
        <input id="name" name="name" required maxlength="200" value="<?= e($daten['name']) ?>" autocomplete="name"></div>
      <div class="feld"><label for="street">Straße und Hausnummer</label>
        <input id="street" name="street" required maxlength="200" value="<?= e($daten['street']) ?>" autocomplete="street-address"></div>
      <div class="felder-reihe">
        <div class="feld feld--plz"><label for="zip">PLZ</label>
          <input id="zip" name="zip" required inputmode="numeric" pattern="\d{5}" maxlength="5" value="<?= e($daten['zip']) ?>" autocomplete="postal-code"></div>
        <div class="feld"><label for="city">Ort</label>
          <input id="city" name="city" required maxlength="200" value="<?= e($daten['city']) ?>" autocomplete="address-level2"></div>
      </div>
    </section>

    <section class="box">
      <h2 class="h-klein">Zahlungsart</h2>
      <fieldset class="zahlarten">
        <legend class="sr">Zahlart wählen</legend>
        <?php foreach (ZAHLARTEN as $schluessel => $z): ?>
        <label class="zahlart">
          <input type="radio" name="zahlart" value="<?= e($schluessel) ?>"<?= $daten['zahlart'] === $schluessel ? ' checked' : '' ?> required>
          <span><strong><?= e($z['name']) ?></strong><br><span class="klein"><?= e($z['hinweis']) ?></span></span>
        </label>
        <?php endforeach; ?>
      </fieldset>
      <p class="klein">Demo-Shop: Es wird kein Geld bewegt und es werden keine Zahlungsdaten abgefragt.</p>
    </section>
  </div>

  <aside class="korb__summe" aria-label="Deine Bestellung">
    <h2 class="h-klein">Deine Bestellung</h2>
    <?php $posten = $positionen; include __DIR__ . '/_posten_klein.php'; ?>
    <dl class="summe">
      <dt>Zwischensumme</dt><dd><?= e(format_euro($summe)) ?></dd>
      <dt>Versand</dt><dd><?= $versand ? e(format_euro($versand)) : 'kostenlos' ?></dd>
      <dt class="summe__gesamt">Gesamt</dt><dd class="summe__gesamt"><?= e(format_euro($summe + $versand)) ?></dd>
    </dl>
    <p class="klein">inkl. MwSt.</p>
    <label class="haken"><input type="checkbox" name="agb" value="1" required>
      <span>Ich habe die <a href="#">AGB</a> und die <a href="#">Widerrufsbelehrung</a> gelesen.</span></label>
    <button class="btn btn--breit" type="submit">Zahlungspflichtig bestellen</button>
    <a class="weiter" href="/warenkorb">← Zurück zum Warenkorb</a>
  </aside>
</form>

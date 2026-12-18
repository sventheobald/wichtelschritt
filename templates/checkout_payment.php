<?php $title = 'Zahlung'; $schritt = 3; include __DIR__ . '/_schritte.php'; ?>
<h1>Zahlung</h1>
<?php if ($errors): ?>
<div class="fehlerbox" role="alert">
  <strong>Bitte prüfe deine Angaben:</strong>
  <ul><?php foreach ($errors as $fehler): ?><li><?= e($fehler) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<form class="korb" method="post" action="/kasse/zahlung">
  <?= csrf_field() ?>
  <div class="kasse">
    <section class="box">
      <h2 class="h-klein">Zahlart wählen</h2>
      <fieldset class="zahlarten">
        <legend class="sr">Zahlart wählen</legend>
        <?php foreach (ZAHLARTEN as $schluessel => $z): ?>
        <label class="zahlart">
          <input type="radio" name="zahlart" value="<?= e($schluessel) ?>"<?= $zahlart === $schluessel ? ' checked' : '' ?> required>
          <span><strong><?= e($z['name']) ?></strong><br><span class="klein"><?= e($z['hinweis']) ?></span></span>
        </label>
        <?php endforeach; ?>
      </fieldset>
      <p class="klein">Demo-Shop: Es wird kein Geld bewegt und es werden keine Zahlungsdaten abgefragt.</p>
    </section>

    <section class="box">
      <div class="box__kopf">
        <h2 class="h-klein">Lieferadresse</h2>
        <a class="klein" href="/kasse">Ändern</a>
      </div>
      <address><?= e($adresse['name']) ?><br><?= e($adresse['street']) ?><br><?= e($adresse['zip']) ?> <?= e($adresse['city']) ?></address>
      <p class="klein">Bestätigung an <?= e($adresse['email']) ?></p>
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
      <span>Ich habe die <a href="/agb" target="_blank" rel="noopener">AGB</a> und die <a href="/widerrufsbelehrung" target="_blank" rel="noopener">Widerrufsbelehrung</a> gelesen.</span></label>
    <button class="btn btn--breit" type="submit">Zahlungspflichtig bestellen</button>
    <a class="weiter" href="/kasse">← Zurück zur Adresse</a>
  </aside>
</form>

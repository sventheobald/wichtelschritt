<?php $title = 'Kasse'; ?>
<h1>Kasse</h1>
<?php if ($errors): ?>
<div class="hinweis" role="alert">
  <ul><?php foreach ($errors as $fehler): ?><li><?= e($fehler) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<form method="post" action="/kasse">
  <?= csrf_field() ?>
  <h2>Lieferadresse</h2>
  <?php if (!isset($_SESSION['user_id'])): ?>
  <p class="klein">Du bestellst als Gast. <a href="/anmelden">Anmelden</a> ist nicht nötig.</p>
  <?php endif; ?>
  <div class="feld"><label for="email">E-Mail (für die Bestellbestätigung)</label>
    <input id="email" name="email" type="email" required maxlength="200" value="<?= e($daten['email']) ?>" autocomplete="email"></div>
  <div class="feld"><label for="name">Vor- und Nachname</label>
    <input id="name" name="name" required maxlength="200" value="<?= e($daten['name']) ?>" autocomplete="name"></div>
  <div class="feld"><label for="street">Straße und Hausnummer</label>
    <input id="street" name="street" required maxlength="200" value="<?= e($daten['street']) ?>" autocomplete="street-address"></div>
  <div class="feld"><label for="zip">Postleitzahl</label>
    <input id="zip" name="zip" required inputmode="numeric" pattern="\d{5}" maxlength="5" value="<?= e($daten['zip']) ?>" autocomplete="postal-code"></div>
  <div class="feld"><label for="city">Ort</label>
    <input id="city" name="city" required maxlength="200" value="<?= e($daten['city']) ?>" autocomplete="address-level2"></div>

  <h2>Deine Bestellung</h2>
  <table class="liste">
    <thead><tr><th>Artikel</th><th>Größe</th><th>Menge</th><th>Preis</th></tr></thead>
    <tbody>
    <?php foreach ($positionen as $pos): ?>
      <tr>
        <td data-label="Artikel"><?= e($pos['name']) ?></td>
        <td data-label="Größe"><?= e($pos['size']) ?></td>
        <td data-label="Menge"><?= (int) $pos['menge'] ?></td>
        <td data-label="Preis"><?= e(format_euro($pos['gesamt'])) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <p>Zwischensumme: <?= e(format_euro($summe)) ?><br>
  Versand: <?= $versand ? e(format_euro($versand)) : 'kostenlos' ?><br>
  <strong>Gesamt: <?= e(format_euro($summe + $versand)) ?></strong> (inkl. MwSt.)</p>
  <p>Zahlungsart: PayPal (Simulation, es wird kein Geld bewegt)</p>

  <label><input type="checkbox" name="agb" value="1" required>
    Ich habe die <a href="#">AGB</a> und die <a href="#">Widerrufsbelehrung</a> gelesen.</label>
  <p><button class="btn btn--breit" type="submit">Zahlungspflichtig bestellen</button></p>
</form>

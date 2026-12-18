<?php $title = 'Warenkorb'; ?>
<h1>Warenkorb</h1>
<?php if (!$positionen): ?>
<p>Dein Warenkorb ist leer. <a href="/">Weiter einkaufen</a></p>
<?php else: ?>
<table class="liste">
  <thead><tr><th>Artikel</th><th>Größe</th><th>Menge</th><th>Preis</th></tr></thead>
  <tbody>
  <?php foreach ($positionen as $pos): ?>
    <tr>
      <td data-label="Artikel"><a href="<?= e(url('/produkt/' . $pos['slug'])) ?>"><?= e($pos['name']) ?></a></td>
      <td data-label="Größe"><?= e($pos['size']) ?></td>
      <td data-label="Menge">
        <form method="post" action="/warenkorb/aendern">
          <?= csrf_field() ?>
          <input type="hidden" name="variant_id" value="<?= (int) $pos['id'] ?>">
          <label class="sr" for="menge-<?= (int) $pos['id'] ?>">Menge</label>
          <input id="menge-<?= (int) $pos['id'] ?>" type="number" name="menge"
                 min="0" max="<?= (int) $pos['stock'] ?>" value="<?= (int) $pos['menge'] ?>">
          <button type="submit">Ändern</button>
        </form>
        <form method="post" action="/warenkorb/aendern">
          <?= csrf_field() ?>
          <input type="hidden" name="variant_id" value="<?= (int) $pos['id'] ?>">
          <input type="hidden" name="menge" value="0">
          <button type="submit">Entfernen</button>
        </form>
      </td>
      <td data-label="Preis"><?= e(format_euro($pos['gesamt'])) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<p>Zwischensumme: <?= e(format_euro($summe)) ?><br>
Versand: <?= $versand ? e(format_euro($versand)) : 'kostenlos' ?><br>
<strong>Gesamt: <?= e(format_euro($summe + $versand)) ?></strong></p>
<p class="klein">Alle Preise inkl. MwSt.</p>
<p><a class="btn" href="/kasse">Zur Kasse</a></p>
<?php endif; ?>
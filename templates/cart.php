<?php
$title = 'Warenkorb';
$anzahl = array_sum(array_column($positionen, 'menge'));
$icon = fn (string $d) => '<svg class="icon" aria-hidden="true" viewBox="0 0 24 24">' . $d . '</svg>';
?>
<?php if (!$positionen): ?>
<section class="leer">
  <?= $icon('<path d="M5 8h14l-1 13H6z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>') ?>
  <h1>Dein Warenkorb ist noch leer</h1>
  <p class="lead">Kleine Füße warten auf große Schritte. Stöbere in unseren Lauflernschuhen.</p>
  <a class="btn" href="/kategorie/lauflernschuhe">Lauflernschuhe entdecken</a>
</section>
<?php include __DIR__ . '/_empfehlungen.php'; ?>
<?php else: $schritt = 1; include __DIR__ . '/_schritte.php'; ?>
<h1>Warenkorb <span class="leise">(<?= $anzahl ?> Artikel)</span></h1>

<div class="korb">
  <ul class="korb__liste">
    <?php foreach ($positionen as $pos): ?>
    <li class="posten">
      <a class="posten__bild bild--<?= $pos['id'] % 4 ?>" href="<?= e(url('/produkt/' . $pos['slug'], ['groesse' => $pos['size']])) ?>" tabindex="-1" aria-hidden="true">
        <?php if ($pos['bild']): ?><img src="<?= e($pos['bild']) ?>" alt="" width="120" height="90"><?php endif; ?>
      </a>
      <div class="posten__text">
        <a class="posten__name" href="<?= e(url('/produkt/' . $pos['slug'], ['groesse' => $pos['size']])) ?>"><?= e($pos['name']) ?></a>
        <span class="klein"><?php if ($pos['size'] === 'Einheitsgröße'): ?><?= e(format_euro($pos['price'])) ?> pro Stück<?php else: ?>Größe <?= e($pos['size']) ?> · <?= e(format_euro($pos['price'])) ?> pro Paar<?php endif; ?></span>
        <?php if ($pos['menge'] >= $pos['stock']): ?><span class="klein posten__knapp">Nur noch <?= (int) $pos['stock'] ?> auf Lager</span><?php endif; ?>
      </div>

      <form class="posten__aktion" method="post" action="/warenkorb/aendern">
        <?= csrf_field() ?>
        <input type="hidden" name="variant_id" value="<?= (int) $pos['id'] ?>">
        <div class="stepper" role="group" aria-label="Menge für <?= e($pos['name']) ?>, Größe <?= e($pos['size']) ?>">
          <button type="submit" name="menge" value="<?= (int) $pos['menge'] - 1 ?>" aria-label="Eins weniger">−</button>
          <span aria-live="polite"><?= (int) $pos['menge'] ?></span>
          <button type="submit" name="menge" value="<?= (int) $pos['menge'] + 1 ?>" aria-label="Eins mehr"<?= $pos['menge'] >= $pos['stock'] ? ' disabled' : '' ?>>+</button>
        </div>
        <button class="posten__weg" type="submit" name="menge" value="0" aria-label="<?= e($pos['name']) ?> entfernen" title="Entfernen">
          <?= $icon('<path d="M4 7h16"/><path d="M10 11v6M14 11v6"/><path d="M6 7l1 13h10l1-13"/><path d="M9 7V4h6v3"/>') ?>
        </button>
      </form>

      <div class="posten__preis">
        <?php if ($pos['alt']): ?><del class="preis--alt"><span class="sr">statt </span><?= e(format_euro($pos['alt'] * $pos['menge'])) ?></del><?php endif; ?>
        <strong<?= $pos['alt'] ? ' class="preis--angebot"' : '' ?>><?= e(format_euro($pos['gesamt'])) ?></strong>
      </div>
    </li>
    <?php endforeach; ?>
  </ul>

  <aside class="korb__summe" aria-label="Zusammenfassung">
    <h2 class="h-klein">Zusammenfassung</h2>
    <div class="versandbalken">
      <?php if ($fehlt > 0): ?>
      <p>Noch <strong><?= e(format_euro($fehlt)) ?></strong> bis zum kostenlosen Versand</p>
      <?php else: ?>
      <p><strong>Du versendest kostenlos!</strong></p>
      <?php endif; ?>
      <progress max="<?= (int) $grenze ?>" value="<?= (int) min($summe, $grenze) ?>"><?= (int) round(min($summe, $grenze) * 100 / $grenze) ?> %</progress>
    </div>
    <dl class="summe">
      <dt>Zwischensumme</dt><dd><?= e(format_euro($summe)) ?></dd>
      <dt>Versand</dt><dd><?= $versand ? e(format_euro($versand)) : 'kostenlos' ?></dd>
      <dt class="summe__gesamt">Gesamt</dt><dd class="summe__gesamt"><?= e(format_euro($summe + $versand)) ?></dd>
    </dl>
    <p class="klein">inkl. MwSt.</p>
    <a class="btn btn--breit" href="/kasse">Zur Kasse</a>
    <ul class="vorteile klein">
      <li>Bestellen auch ohne Kundenkonto</li>
      <li>Bezahlen mit PayPal (simuliert)</li>
      <li>Kostenloser Versand ab <?= e(format_euro($grenze)) ?></li>
    </ul>
    <a class="weiter" href="/">← Weiter einkaufen</a>
  </aside>
</div>
<?php include __DIR__ . '/_empfehlungen.php'; ?>
<?php endif; ?>

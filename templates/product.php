<?php $title = $product['name']; $multi = count($variants) > 1; ?>
<nav class="krumen" aria-label="Brotkrumen">
  <a href="/">Startseite</a> /
  <?php if ($parent): ?><a href="<?= e(url('/kategorie/' . $parent['slug'])) ?>"><?= e($parent['name']) ?></a> /<?php endif; ?>
  <a href="<?= e(url('/kategorie/' . $category['slug'])) ?>"><?= e($category['name']) ?></a> /
  <span aria-current="page"><?= e($product['name']) ?></span>
</nav>

<div class="produkt">
  <div class="galerie">
    <div class="bild bild--gross bild--<?= $product['id'] % 4 ?>">
      <?php if ($galerie): ?>
      <img src="<?= e($galerie[$bild - 1]['src']) ?>" alt="<?= e($galerie[$bild - 1]['alt']) ?>">
      <?php endif; ?>
    </div>
    <?php if (count($galerie) > 1): ?>
    <ul class="galerie__liste" aria-label="Weitere Ansichten">
      <?php foreach ($galerie as $i => $g): ?>
      <li>
        <a class="galerie__vorschau" href="<?= e(url('/produkt/' . $product['slug'], ['groesse' => $selected['size'] ?? null, 'bild' => $i + 1])) ?>"
           data-bild="<?= e($g['src']) ?>" data-alt="<?= e($g['alt']) ?>"<?= $i + 1 === $bild ? ' aria-current="true"' : '' ?>>
          <img src="<?= e($g['src']) ?>" alt="<?= e($g['alt']) ?>" width="96" height="72" loading="lazy">
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </div>
  <div class="produkt__info">
    <?php if ($product['is_featured']): ?><span class="badge">Angebot</span><?php endif; ?>
    <h1><?= e($product['name']) ?></h1>
    <p class="lead"><?= e($product['description']) ?></p>
    <?php if ($product['old_price_cents']): ?>
    <p class="preis preis--gross"><span class="preis--angebot">Angebotspreis <?= e(format_euro($product['price_cents'])) ?></span></p>
    <p class="klein">Niedrigster Preis der letzten 30 Tage: <del><?= e(format_euro($product['old_price_cents'])) ?></del>
      (−<?= (int) round(100 - $product['price_cents'] * 100 / $product['old_price_cents']) ?> %)</p>
    <?php else: ?>
    <p class="preis preis--gross"><?= e(format_euro($product['price_cents'])) ?></p>
    <?php endif; ?>
    <?php $grundpreis = base_price($product['price_cents'], $product['content_qty'], $product['unit']); ?>
    <p class="klein"><?php if ($grundpreis): ?>Grundpreis <?= e($grundpreis) ?> · <?php endif; ?>inkl. MwSt., zzgl. Versand</p>

    <?php if ($multi): ?>
    <h2 class="h-klein" id="groesse-titel">Größe wählen</h2>
    <ul class="groessen" aria-labelledby="groesse-titel">
      <?php foreach ($variants as $v): ?>
      <li>
        <?php if ($v['stock'] == 0): ?><span class="groesse groesse--aus" title="ausverkauft"><?= e($v['size']) ?><span class="sr"> (ausverkauft)</span></span>
        <?php elseif ($selected && $v['size'] === $selected['size']): ?><span class="groesse groesse--an" aria-current="true"><?= e($v['size']) ?></span>
        <?php else: ?><a class="groesse" href="<?= e(url('/produkt/' . $product['slug'], ['groesse' => $v['size']])) ?>"><?= e($v['size']) ?></a><?php endif; ?>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>

    <p class="verfuegbar"><?php
      if (!$selected) {
          echo 'Zurzeit ausverkauft.';
      } else {
          echo $multi ? 'Größe ' . e($selected['size']) . ': ' : '';
          echo $selected['stock'] > 3 ? 'auf Lager' : 'nur noch ' . (int) $selected['stock'] . ' auf Lager';
      }
    ?></p>

    <?php if ($multi): ?>
      <form method="get" class="feld">
      <label for="fuss">Größenberater: Fußlänge in mm</label>
      <input id="fuss" name="fuss" type="number" min="80" max="200" placeholder="z. B. 120" value="<?= $fuss ?: '' ?>">
      <button class="btn btn--rand" type="submit">Größe berechnen</button>
    </form>
    <?php if ($empfehlung): ?>
    <p class="hinweis">Bei <?= (int) $fuss ?> mm Fußlänge empfehlen wir <strong>Größe <?= e($empfehlung) ?></strong>
      (inklusive <?= (int) config('size_allowance_mm') ?> mm Platz zum Wachsen).
      <?php if (!$selected || $selected['size'] !== $empfehlung): ?>Diese Größe ist leider gerade nicht lieferbar.<?php endif; ?>
    </p>
    <?php else: ?>
    <p class="klein">Fuß im Stehen messen, von der Ferse bis zum längsten Zeh. Die Zugabe rechnen wir automatisch dazu.</p>
    <?php endif; ?>
    <?php endif; ?>
    <?php if ($selected): ?>
<form method="post" action="/warenkorb/hinzufuegen" data-warenkorb>
  <?= csrf_field() ?>
  <input type="hidden" name="variant_id" value="<?= (int) $selected['id'] ?>">
  <button class="btn btn--breit" type="submit">In den Warenkorb</button>
</form>
<?php endif; ?>
    <?php if ($selected): ?><p class="klein">Art.-Nr. <?= e($selected['sku']) ?></p><?php endif; ?>
  </div>
</div>

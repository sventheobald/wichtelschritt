<?php if ($products): ?>
<ul class="raster">
  <?php foreach ($products as $p): ?>
  <li class="karte">
    <a href="<?= e(url('/produkt/' . $p['slug'])) ?>">
      <div class="bild bild--<?= $p['id'] % 4 ?>" aria-hidden="true">
        <?php if ($p['image_path']): ?><img src="<?= e($p['image_path']) ?>" alt="" loading="lazy"><?php endif; ?>
      </div>
      <?php if ($p['is_featured']): ?><span class="badge">Angebot</span><?php elseif ($p['few_sizes']): ?><span class="badge badge--lila">Nur noch wenige Größen</span><?php endif; ?>
      <span class="karte__name"><?= e($p['name']) ?></span>
      <span class="klein"><?= e(size_range($p['sizes'])) ?></span>
      <?php if ($p['old_price_cents']): ?>
      <span class="preis"><del class="preis--alt"><span class="sr">statt </span><?= e(format_euro($p['old_price_cents'])) ?></del>
        <span class="preis--angebot"><?= e(format_euro($p['price_cents'])) ?></span></span>
      <?php else: ?>
      <span class="preis"><?= e(format_euro($p['price_cents'])) ?></span>
      <?php endif; ?>
      <?php $grundpreis = base_price($p['price_cents'], $p['content_qty'], $p['unit']); ?>
      <?php if ($grundpreis): ?><span class="klein">Grundpreis <?= e($grundpreis) ?></span><?php endif; ?>
    </a>
  </li>
  <?php endforeach; ?>
</ul>
<p class="klein">Alle Preise inkl. MwSt., zzgl. Versand.</p>
<?php else: ?>
<p>Keine passenden Produkte gefunden.</p>
<?php endif; ?>

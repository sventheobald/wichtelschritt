<?php // Kompakte Artikelliste für Kasse und Bestellbestätigung. Erwartet $posten mit bild, name, size, menge, gesamt. ?>
<ul class="mini">
  <?php foreach ($posten as $p): ?>
  <li>
    <span class="mini__bild">
      <?php if ($p['bild']): ?><img src="<?= e($p['bild']) ?>" alt="" width="64" height="48"><?php endif; ?>
      <span class="mini__menge" aria-hidden="true"><?= (int) $p['menge'] ?></span>
    </span>
    <span class="mini__text"><strong><?= e($p['name']) ?></strong>
      <span class="klein"><?= $p['size'] === 'Einheitsgröße' ? '' : 'Größe ' . e($p['size']) . ' · ' ?><?= (int) $p['menge'] ?> Stück</span></span>
    <span class="mini__preis"><?= e(format_euro($p['gesamt'])) ?></span>
  </li>
  <?php endforeach; ?>
</ul>

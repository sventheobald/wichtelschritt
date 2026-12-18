<?php // Empfehlungen im Warenkorb. Erwartet $empfehlungen und $empfehlungen_titel. ?>
<?php if ($empfehlungen): ?>
<section class="empfehlungen" aria-labelledby="empfehlungen-titel">
  <h2 id="empfehlungen-titel"><?= e($empfehlungen_titel) ?></h2>
  <ul class="empfehlungen__liste">
    <?php foreach ($empfehlungen as $p): ?>
    <li class="tipp">
      <a class="tipp__link" href="<?= e(url('/produkt/' . $p['slug'])) ?>">
        <span class="tipp__bild bild--<?= $p['id'] % 4 ?>">
          <?php if ($p['image_path']): ?><img src="<?= e($p['image_path']) ?>" alt="" loading="lazy"><?php endif; ?>
        </span>
        <?php if ($p['old_price_cents']): ?><span class="badge">Angebot</span><?php endif; ?>
        <span class="tipp__name"><?= e($p['name']) ?></span>
        <span class="preis">
          <?php if ($p['old_price_cents']): ?><del class="preis--alt"><span class="sr">statt </span><?= e(format_euro($p['old_price_cents'])) ?></del>
          <span class="preis--angebot"><?= e(format_euro($p['price_cents'])) ?></span>
          <?php else: ?><?= e(format_euro($p['price_cents'])) ?><?php endif; ?>
        </span>
      </a>
      <?php if ($p['quick_variant']): ?>
      <form method="post" action="/warenkorb/hinzufuegen">
        <?= csrf_field() ?>
        <input type="hidden" name="variant_id" value="<?= (int) $p['quick_variant'] ?>">
        <input type="hidden" name="zurueck" value="warenkorb">
        <button class="btn btn--rand btn--klein" type="submit" aria-label="<?= e($p['name']) ?> in den Warenkorb">+ Hinzufügen</button>
      </form>
      <?php else: ?>
      <a class="btn btn--rand btn--klein" href="<?= e(url('/produkt/' . $p['slug'])) ?>" tabindex="-1" aria-hidden="true">Größe wählen</a>
      <?php endif; ?>
    </li>
    <?php endforeach; ?>
  </ul>
</section>
<?php endif; ?>

<?php $title = $category['name']; ?>
<nav class="krumen" aria-label="Brotkrumen">
  <a href="/">Startseite</a> /
  <?php if ($parent): ?><a href="<?= e(url('/kategorie/' . $parent['slug'])) ?>"><?= e($parent['name']) ?></a> /<?php endif; ?>
  <span aria-current="page"><?= e($category['name']) ?></span>
</nav>
<h1><?= e($category['name']) ?></h1>
<?php if ($category['description']): ?><p class="lead"><?= e($category['description']) ?></p><?php endif; ?>

<div class="spalten">
  <aside class="filter" aria-label="Filter">
    <input type="checkbox" id="filter-umschalter" class="sr"<?= ($art !== '' || $size !== '') ? ' checked' : '' ?>>
    <label for="filter-umschalter" class="filter__knopf btn btn--rand">Filter und Sortierung</label>
    <form method="get">
      <?php if ($children): ?>
      <fieldset>
        <legend>Art</legend>
        <label><input type="radio" name="art" value=""<?= $art === '' ? ' checked' : '' ?>> Alle</label>
        <?php foreach ($children as $c): ?>
        <label><input type="radio" name="art" value="<?= e($c['slug']) ?>"<?= $art === $c['slug'] ? ' checked' : '' ?>> <?= e($c['name']) ?></label>
        <?php endforeach; ?>
      </fieldset>
      <?php endif; ?>
      <fieldset class="chips">
        <legend>Größe</legend>
        <label><input type="radio" name="groesse" value=""<?= $size === '' ? ' checked' : '' ?>> Alle</label>
        <?php foreach ($sizes as $s): ?>
        <label><input type="radio" name="groesse" value="<?= e($s) ?>"<?= $size === $s ? ' checked' : '' ?>> <?= e($s) ?></label>
        <?php endforeach; ?>
      </fieldset>
      <div class="feld">
        <label for="sort">Sortieren</label>
        <select id="sort" name="sort">
          <?php foreach (SORT_OPTIONS as $key => [$label]): ?>
          <option value="<?= e($key) ?>"<?= $key === $sort ? ' selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button class="btn" type="submit">Anwenden</button>
    </form>
  </aside>

  <section class="inhalt" aria-label="Produkte">
    <p><strong><?= $total ?> Artikel</strong><?php if ($size !== ''): ?> in Größe <?= e($size) ?><?php endif; ?></p>
    <?php partial('_product_grid', ['products' => $products]); ?>
    <?php if ($pages > 1): ?>
    <nav class="seiten" aria-label="Seiten">
      <?php for ($n = 1; $n <= $pages; $n++): ?>
        <?php if ($n === $page): ?><span aria-current="page"><?= $n ?></span>
        <?php else: ?><a href="<?= e(url('/kategorie/' . $category['slug'], ['seite' => $n, 'sort' => $sort, 'groesse' => $size, 'art' => $art])) ?>"><?= $n ?></a><?php endif; ?>
      <?php endfor; ?>
      <span class="klein">Seite <?= $page ?> von <?= $pages ?></span>
    </nav>
    <?php endif; ?>
  </section>
</div>

<?php $title = 'Suche'; ?>
<h1>Suche</h1>
<?php if ($q !== ''): ?>
<p><?= $total ?> Treffer für „<?= e($q) ?>“</p>
<?php partial('_product_grid', ['products' => $products]); ?>
<?php else: ?>
<p>Bitte gib einen Suchbegriff ein.</p>
<?php endif; ?>

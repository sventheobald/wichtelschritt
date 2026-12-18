<?php $title = 'Lauflernschuhe für kleine Füße'; ?>
<section class="hero">
  <div class="hero__text">
    <p class="kicker">Für die ersten Schritte</p>
    <h1>Kleine Schuhe für große erste Schritte</h1>
    <p class="lead">Weiche Krabbelschuhe, flexible Lauflernschuhe und Sandalen für Kleinkinder in den Größen 17 bis 26.</p>
    <p class="aktionen">
      <a class="btn" href="/kategorie/lauflernschuhe">Lauflernschuhe ansehen</a>
      <a class="btn btn--rand" href="/kategorie/krabbelschuhe">Krabbelschuhe entdecken</a>
    </p>
  </div>
  <div class="bild bild--gross bild--1">
    <img src="/img/WS-1001.webp" alt="Lauflernschuh Wichtel: blauer Lederschuh mit Wichtel-Motiv">
  </div>
</section>

<section aria-labelledby="kat">
  <h2 id="kat">Kategorien</h2>
  <ul class="kacheln">
    <?php foreach ($categories as $i => $c): ?>
    <li><a class="kachel kachel--<?= $i % 4 ?>" href="<?= e(url('/kategorie/' . $c['slug'])) ?>">
      <span class="kachel__name"><?= e($c['name']) ?></span>
      <span class="klein"><?= (int) $c['product_count'] ?> Artikel</span>
    </a></li>
    <?php endforeach; ?>
  </ul>
</section>

<section aria-labelledby="ang">
  <h2 id="ang">Aktuelle Angebote</h2>
  <?php partial('_product_grid', ['products' => $featured]); ?>
</section>

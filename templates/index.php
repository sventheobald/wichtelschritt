<?php $title = 'Lauflernschuhe für kleine Füße'; ?>
<section class="hero">
  <img class="hero__bild" src="/img/hero-1536.webp"
       srcset="/img/hero-768.webp 768w, /img/hero-1536.webp 1536w" sizes="(max-width: 760px) 100vw, 70vw"
       width="1536" height="1024" fetchpriority="high"
       alt="Lauflernschuh Wichtel und Sandale Fröschchen auf einer Strickdecke im Garten">
  <div class="hero__text">
    <p class="kicker">Größen 17 bis 26</p>
    <h1>Kleine Schuhe für große erste Schritte</h1>
    <p class="lead">Weiche Krabbelschuhe, flexible Lauflernschuhe und Sandalen für die ersten Abenteuer.</p>
    <p class="aktionen">
      <a class="btn" href="/kategorie/lauflernschuhe">Jetzt entdecken <span aria-hidden="true">›</span></a>
      <a class="btn btn--rand btn--hell" href="/kategorie/krabbelschuhe">Krabbelschuhe</a>
    </p>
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

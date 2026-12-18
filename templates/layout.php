<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> – Wichtelschritt</title>
  <link rel="icon" href="/img/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<a class="skip" href="#inhalt">Zum Inhalt springen</a>
<header class="kopf">
  <div class="wrap kopf__inner">
    <a class="logo" href="/">
      <img src="/img/logo.svg" alt="" width="33" height="42">
      <span>Wichtelschritt</span>
    </a>
    <nav class="nav" aria-label="Hauptnavigation">
      <?php foreach ($nav_categories as $c): ?>
      <a href="<?= e(url('/kategorie/' . $c['slug'])) ?>"<?= $active_slug === $c['slug'] ? ' aria-current="page"' : '' ?>><?= e($c['name']) ?></a>
      <?php endforeach; ?>
    </nav>
    <form class="suche" action="/suche" method="get" role="search">
      <label for="q" class="sr">Produkte suchen</label>
      <input id="q" name="q" type="search" placeholder="Schuhe suchen" value="<?= e($q) ?>" maxlength="100">
    </form>
    <div class="kopf__konto">
    <?php if (is_admin()): ?><a href="/admin">Admin</a><?php endif; ?>  
    <a href="/warenkorb">Warenkorb (<?= array_sum($_SESSION['cart'] ?? []) ?>)</a>
      <?php if (isset($_SESSION['user_id'])): ?>
        <form method="post" action="/abmelden">
          <?= csrf_field() ?>
          <button class="btn btn--rand" type="submit">Abmelden</button>
        </form>
      <?php else: ?>
        <a href="/anmelden">Anmelden</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<main id="inhalt" class="wrap">
<?= $content ?>
</main>
<footer class="fuss">
  <div class="wrap fuss__inner">
    <span>© Wichtelschritt · fiktiver Demo-Shop, keine echten Bestellungen</span>
    <nav aria-label="Rechtliches"><a href="#">Impressum</a> <a href="#">Datenschutz</a> <a href="#">Widerrufsbelehrung</a></nav>
  </div>
</footer>
</body>
</html>

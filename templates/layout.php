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
<div class="vorteilsleiste">
  <ul class="wrap">
    <li><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M3 7h11v9H3z"/><path d="M14 10h4l3 3v3h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/></svg>Kostenloser Versand ab <?= e(format_euro(config('free_shipping_from_cents'))) ?></li>
    <li><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3 2"/></svg>Lieferung in 2 bis 4 Werktagen</li>
    <li><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M7 4h10l3 5-8 11L4 9z"/><path d="M4 9h16"/></svg>Größenberater nach Fußlänge</li>
  </ul>
</div>
<header class="kopf">
  <div class="wrap kopf__inner">
    <a class="logo" href="/">
      <img src="/img/logo.svg" alt="" width="33" height="42">
      <svg class="logo__schrift" aria-hidden="true" viewBox="-30 305 7049 765"><path d="M863 492 712 1050H523L435 688L344 1050H156L4 492H175L254 891L348 492H529L624 889L702 492Z M902 342Q902 302 930.5 275.5Q959 249 1004 249Q1048 249 1076.5 275.5Q1105 302 1105 342Q1105 381 1076.5 407.5Q1048 434 1004 434Q959 434 930.5 407.5Q902 381 902 342ZM1089 492V1050H918V492Z M1449 484Q1554 484 1624.5 539.0Q1695 594 1717 694H1535Q1512 630 1446 630Q1399 630 1371.0 666.5Q1343 703 1343 771Q1343 839 1371.0 875.5Q1399 912 1446 912Q1512 912 1535 848H1717Q1695 946 1624.0 1002.0Q1553 1058 1449 1058Q1367 1058 1303.5 1023.0Q1240 988 1204.5 923.0Q1169 858 1169 771Q1169 684 1204.5 619.0Q1240 554 1303.5 519.0Q1367 484 1449 484Z M2353 724V1050H2183V747Q2183 691 2154.0 660.0Q2125 629 2076 629Q2027 629 1998.0 660.0Q1969 691 1969 747V1050H1798V310H1969V567Q1995 530 2040.0 508.0Q2085 486 2141 486Q2237 486 2295.0 549.5Q2353 613 2353 724Z M2773 905V1050H2686Q2593 1050 2541.0 1004.5Q2489 959 2489 856V634H2421V492H2489V356H2660V492H2772V634H2660V858Q2660 883 2672.0 894.0Q2684 905 2712 905Z M3381 812H2994Q2998 864 3027.5 891.5Q3057 919 3100 919Q3164 919 3189 865H3371Q3357 920 3320.5 964.0Q3284 1008 3229.0 1033.0Q3174 1058 3106 1058Q3024 1058 2960.0 1023.0Q2896 988 2860.0 923.0Q2824 858 2824 771Q2824 684 2859.5 619.0Q2895 554 2959.0 519.0Q3023 484 3106 484Q3187 484 3250.0 518.0Q3313 552 3348.5 615.0Q3384 678 3384 762Q3384 786 3381 812ZM3209 717Q3209 673 3179.0 647.0Q3149 621 3104 621Q3061 621 3031.5 646.0Q3002 671 2995 717Z M3635 310V1050H3464V310Z M3719 867H3888Q3891 896 3915.0 914.0Q3939 932 3974 932Q4006 932 4023.5 919.5Q4041 907 4041 887Q4041 863 4016.0 851.5Q3991 840 3935 826Q3875 812 3835.0 796.5Q3795 781 3766.0 747.5Q3737 714 3737 657Q3737 609 3763.5 569.5Q3790 530 3841.5 507.0Q3893 484 3964 484Q4069 484 4129.5 536.0Q4190 588 4199 674H4041Q4037 645 4015.5 628.0Q3994 611 3959 611Q3929 611 3913.0 622.5Q3897 634 3897 654Q3897 678 3922.5 690.0Q3948 702 4002 714Q4064 730 4103.0 745.5Q4142 761 4171.5 795.5Q4201 830 4202 888Q4202 937 4174.5 975.5Q4147 1014 4095.5 1036.0Q4044 1058 3976 1058Q3903 1058 3846.0 1033.0Q3789 1008 3756.0 964.5Q3723 921 3719 867Z M4543 484Q4648 484 4718.5 539.0Q4789 594 4811 694H4629Q4606 630 4540 630Q4493 630 4465.0 666.5Q4437 703 4437 771Q4437 839 4465.0 875.5Q4493 912 4540 912Q4606 912 4629 848H4811Q4789 946 4718.0 1002.0Q4647 1058 4543 1058Q4461 1058 4397.5 1023.0Q4334 988 4298.5 923.0Q4263 858 4263 771Q4263 684 4298.5 619.0Q4334 554 4397.5 519.0Q4461 484 4543 484Z M5447 724V1050H5277V747Q5277 691 5248.0 660.0Q5219 629 5170 629Q5121 629 5092.0 660.0Q5063 691 5063 747V1050H4892V310H5063V567Q5089 530 5134.0 508.0Q5179 486 5235 486Q5331 486 5389.0 549.5Q5447 613 5447 724Z M5902 486V667H5855Q5791 667 5759.0 694.5Q5727 722 5727 791V1050H5556V492H5727V585Q5757 539 5802.0 512.5Q5847 486 5902 486Z M5958 342Q5958 302 5986.5 275.5Q6015 249 6060 249Q6104 249 6132.5 275.5Q6161 302 6161 342Q6161 381 6132.5 407.5Q6104 434 6060 434Q6015 434 5986.5 407.5Q5958 381 5958 342ZM6145 492V1050H5974V492Z M6570 905V1050H6483Q6390 1050 6338.0 1004.5Q6286 959 6286 856V634H6218V492H6286V356H6457V492H6569V634H6457V858Q6457 883 6469.0 894.0Q6481 905 6509 905Z M6966 905V1050H6879Q6786 1050 6734.0 1004.5Q6682 959 6682 856V634H6614V492H6682V356H6853V492H6965V634H6853V858Q6853 883 6865.0 894.0Q6877 905 6905 905Z" fill="currentColor" stroke="currentColor" stroke-width="28" stroke-linejoin="round"/></svg>
      <span class="sr">Wichtelschritt</span>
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
      <?php if (is_admin()): ?>
        <a class="kopf__knopf" href="/admin"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 4.5-3.4 8-8 9-4.6-1-8-4.5-8-9V6z"/></svg><span>Admin</span></a>
      <?php endif; ?>
      <?php if (isset($_SESSION['user_id'])): ?>
        <form method="post" action="/abmelden">
          <?= csrf_field() ?>
          <button class="kopf__knopf" type="submit"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg><span>Abmelden</span></button>
        </form>
      <?php else: ?>
        <a class="kopf__knopf" href="/anmelden"><svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg><span>Anmelden</span></a>
      <?php endif; ?>
      <?php $anzahl = array_sum($_SESSION['cart'] ?? []); ?>
      <a class="kopf__knopf warenkorb" href="/warenkorb" aria-label="Warenkorb, <?= $anzahl ?> Artikel">
        <svg class="icon" aria-hidden="true" viewBox="0 0 24 24"><path d="M5 8h14l-1 13H6z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg><span>Warenkorb</span>
        <span class="warenkorb__zahl"<?= $anzahl === 0 ? ' hidden' : '' ?>><?= $anzahl ?></span>
      </a>
    </div>
  </div>
</header>
<main id="inhalt" class="wrap">
<?= $content ?>
</main>
<footer class="fuss">
  <div class="wrap fuss__inner">
    <span>© Wichtelschritt · fiktiver Demo-Shop, keine echten Bestellungen</span>
    <nav aria-label="Rechtliches">
      <a href="/impressum">Impressum</a> <a href="/datenschutz">Datenschutz</a> <a href="/agb">AGB</a>
      <a href="/widerrufsbelehrung">Widerrufsbelehrung</a> <a href="/versand">Versand und Zahlung</a>
    </nav>
    <a class="widerrufknopf" href="/widerruf">Vertrag widerrufen</a>
  </div>
</footer>
<div class="meldung" role="status" aria-live="polite" hidden></div>
<script src="/js/warenkorb.js" defer></script>
<script src="/js/drucken.js" defer></script>
</body>
</html>

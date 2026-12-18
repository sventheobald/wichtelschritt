<?php
/**
 * Routen des Shops. handle_request() nimmt Methode, Pfad und Parameter entgegen
 * und gibt [Statuscode, Header, HTML] zurück. Dadurch lässt sich jede Seite
 * auch ohne Webserver testen.
 *
 * Katalog: Startseite, Kategorien, Produktdetail und Suche (Use Cases UC01–UC05).
 */

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/repository.php';
require_once __DIR__ . '/cart.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/checkout.php';
require_once __DIR__ . '/admin.php';
require_once __DIR__ . '/legal.php';


final class NotFound extends Exception {}

function security_headers(): array
{
    return [
        'X-Content-Type-Options'  => 'nosniff',
        'Referrer-Policy'         => 'same-origin',
        'Content-Security-Policy' => "default-src 'self'; img-src 'self' data:; style-src 'self'; "
            . "script-src 'self'; form-action 'self'; frame-ancestors 'none'",
    ];
}

function handle_request(string $method, string $path, array $query = [], array $post = []): array
{
    $routes = [
        ['GET', '#^/$#',                         'page_index'],
        ['GET', '#^/kategorie/([a-z0-9-]+)$#',   'page_category'],
        ['GET', '#^/produkt/([a-z0-9-]+)$#',     'page_product'],
        ['GET', '#^/suche$#',                    'page_search'],
        ['POST', '#^/warenkorb/hinzufuegen$#',   'cart_add'],
        ['POST', '#^/warenkorb/aendern$#',       'cart_update'],
        ['GET', '#^/warenkorb$#',                 'cart_show'],
        ['GET',  '#^/registrieren$#',            'register_form'],
        ['POST', '#^/registrieren$#',            'register'],
        ['GET',  '#^/anmelden$#',                'login_form'],
        ['POST', '#^/anmelden$#',                'login'],
        ['POST', '#^/abmelden$#',                'logout'],
        ['GET',  '#^/kasse$#',                   'checkout_form'],
        ['POST', '#^/kasse$#',                   'checkout'],
        ['GET',  '#^/kasse/zahlung$#',           'checkout_payment_form'],
        ['POST', '#^/kasse/zahlung$#',           'checkout_place'],
        ['GET',  '#^/zahlung/(\d+)$#',           'payment_page'],
        ['POST', '#^/zahlung/(\d+)$#',           'payment_submit'],
        ['GET',  '#^/bestellung/(\d+)$#',        'order_confirmation'],
        ['GET',  '#^/(impressum|datenschutz|agb|widerrufsbelehrung|versand)$#', 'legal_page'],
        ['GET',  '#^/widerruf$#',                'withdrawal_form'],
        ['POST', '#^/widerruf$#',                'withdrawal_review'],
        ['POST', '#^/widerruf/bestaetigen$#',    'withdrawal_submit'],
        ['GET',  '#^/admin$#',                   'admin_orders'],
        ['POST', '#^/admin/bestellung/(\d+)/versendet$#', 'admin_ship'],
        ['POST', '#^/admin/bestellung/(\d+)/bezahlt$#', 'admin_paid'],
        ['GET',  '#^/admin/bestand$#',           'admin_stock'],
        ['POST', '#^/admin/bestand$#',           'admin_stock_update'],
    ];

    try {
        // Eine Adresse kann mehrere Routen haben, z. B. GET und POST für /registrieren.
        $allowed = [];
        foreach ($routes as [$routeMethod, $pattern, $handler]) {
            if (!preg_match($pattern, $path, $m)) {
                continue;
            }
            if ($method !== $routeMethod) {
                $allowed[] = $routeMethod;
                continue;
            }
            $result = $handler($query, $post, ...array_slice($m, 1));
            // Handler geben entweder HTML oder [Status, Header, HTML] zurück (z. B. Weiterleitungen).
            if (is_string($result)) {
                return [200, security_headers(), $result];
            }
            [$status, $headers, $body] = $result;
            return [$status, security_headers() + $headers, $body];
        }
        if ($allowed) {
            return [405, security_headers() + ['Allow' => implode(', ', $allowed)], 'Methode nicht erlaubt'];
        }
        throw new NotFound();
    } catch (NotFound) {
        return [404, security_headers(), render('404')];
    }
}

/** Liest einen Text-Parameter, gekürzt auf eine Höchstlänge. */
function param(array $source, string $key, int $maxLength = 100): string
{
    $value = $source[$key] ?? '';
    return is_string($value) ? mb_substr(trim($value), 0, $maxLength) : '';
}

// --- Seiten ---------------------------------------------------------------

function page_index(array $query, array $post): string
{
    [$featured] = find_products(perPage: 4, featuredOnly: true);
    return render('index', ['categories' => top_categories(), 'featured' => $featured]);
}

function page_category(array $query, array $post, string $slug): string
{
    $category = category_by_slug($slug) ?? throw new NotFound();
    $parent = $category['parent_id'] ? category_by_id($category['parent_id']) : null;
    $children = subcategories($category['id']);

    // Filter "Art": nur Unterkategorien dieser Kategorie sind erlaubt.
    $childIds = array_column($children, 'id', 'slug');
    $art = param($query, 'art', 60);
    if (isset($childIds[$art])) {
        $categoryIds = [$childIds[$art]];
    } else {
        $art = '';
        $categoryIds = [$category['id'], ...array_values($childIds)];
    }

    $size = param($query, 'groesse', 12);
    $sort = param($query, 'sort', 20);
    if (!isset(SORT_OPTIONS[$sort])) {
        $sort = DEFAULT_SORT;
    }
    $page = max((int) ($query['seite'] ?? 1), 1);
    $perPage = config('products_per_page');

    [$products, $total] = find_products($categoryIds, $size, null, $sort, $page, $perPage);
    $pages = max((int) ceil($total / $perPage), 1);
    if ($page > $pages) {
        throw new NotFound();
    }

    return render('category', [
        'category' => $category, 'parent' => $parent, 'children' => $children, 'art' => $art,
        'products' => $products, 'total' => $total, 'page' => $page, 'pages' => $pages,
        'size' => $size, 'sizes' => sizes_in_categories([$category['id'], ...array_values($childIds)]),
        'sort' => $sort,
        'active_slug' => $parent['slug'] ?? $category['slug'],
    ]);
}

function page_product(array $query, array $post, string $slug): string
{
    $product = product_by_slug($slug) ?? throw new NotFound();
    $variants = variants($product['id']);

    // Gewünschte Größe nur, wenn es sie gibt und sie vorrätig ist,
    // sonst die erste lieferbare Größe.
    $wanted = param($query, 'groesse', 12);

        // Größenberater: aus der Fußlänge (80 bis 200 mm) die passende Größe berechnen
        $fuss = (int) ($query['fuss'] ?? 0);
        $empfehlung = null;
        if ($fuss >= 80 && $fuss <= 200) {
            $empfehlung = (string) recommended_size($fuss);
            $wanted = $empfehlung;
        }

    $selected = null;
    foreach ($variants as $v) {
        if ($v['size'] === $wanted && $v['stock'] > 0) {
            $selected = $v;
        }
    }
    if ($selected === null) {
        foreach ($variants as $v) {
            if ($v['stock'] > 0) {
                $selected = $v;
                break;
            }
        }
    }

    // Galerie: ?bild=2 zeigt das zweite Bild groß (auch ohne JavaScript)
    $galerie = product_gallery($product);
    $bild = (int) ($query['bild'] ?? 1);
    if ($bild < 1 || $bild > count($galerie)) {
        $bild = 1;
    }

    $category = category_by_id($product['category_id']);
    $parent = $category['parent_id'] ? category_by_id($category['parent_id']) : null;
    return render('product', [
        'galerie' => $galerie, 'bild' => $bild,
        'product' => $product, 'variants' => $variants, 'selected' => $selected,
        'fuss' => $fuss, 'empfehlung' => $empfehlung,
        'category' => $category, 'parent' => $parent,
        'active_slug' => $parent['slug'] ?? $category['slug'],
    ]);
}

function page_search(array $query, array $post): string
{
    $q = param($query, 'q', 100);
    [$products, $total] = $q !== '' ? find_products(search: $q, perPage: 24) : [[], 0];
    return render('search', ['q' => $q, 'products' => $products, 'total' => $total]);
}

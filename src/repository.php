<?php
/**
 * Datenzugriffsschicht: alle SQL-Abfragen des Katalogs an einer Stelle.
 *
 * Werte gehen immer als Parameter (?) an SQLite, nie per String-Verkettung.
 * Nur die Sortierung wird aus einer festen Liste gewählt, weil ORDER BY
 * keine Parameter erlaubt.
 */

const SORT_OPTIONS = [
    'name'      => ['Name A–Z', 'p.name COLLATE NOCASE ASC'],
    'preis_auf' => ['Preis aufsteigend', 'p.price_cents ASC, p.name COLLATE NOCASE ASC'],
    'preis_ab'  => ['Preis absteigend', 'p.price_cents DESC, p.name COLLATE NOCASE ASC'],
];
const DEFAULT_SORT = 'name';

function placeholders(array $values): string
{
    return implode(', ', array_fill(0, count($values), '?'));
}

/** Macht % und _ in Suchbegriffen zu normalen Zeichen. */
function escape_like(string $text): string
{
    return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $text);
}

/** Hauptkategorien mit der Zahl aktiver Produkte, Unterkategorien eingeschlossen. */
function top_categories(): array
{
    return query(
        'SELECT c.id, c.name, c.slug, c.description,
                (SELECT COUNT(*) FROM products p
                   JOIN categories pc ON pc.id = p.category_id
                  WHERE p.is_active = 1 AND (pc.id = c.id OR pc.parent_id = c.id)) AS product_count
           FROM categories c
          WHERE c.parent_id IS NULL
          ORDER BY c.sort_order, c.name'
    )->fetchAll();
}

function category_by_slug(string $slug): ?array
{
    return query('SELECT id, parent_id, name, slug, description FROM categories WHERE slug = ?', [$slug])
        ->fetch() ?: null;
}

function category_by_id(int $id): ?array
{
    return query('SELECT id, parent_id, name, slug, description FROM categories WHERE id = ?', [$id])
        ->fetch() ?: null;
}

function subcategories(int $categoryId): array
{
    return query('SELECT id, name, slug FROM categories WHERE parent_id = ? ORDER BY sort_order, name', [$categoryId])
        ->fetchAll();
}

/** Alle Größen, die es in diesen Kategorien gibt: erst Zahlen aufsteigend, dann Text. */
function sizes_in_categories(array $categoryIds): array
{
    $sizes = query(
        'SELECT DISTINCT v.size FROM product_variants v
           JOIN products p ON p.id = v.product_id
          WHERE p.is_active = 1 AND p.category_id IN (' . placeholders($categoryIds) . ')',
        $categoryIds
    )->fetchAll(PDO::FETCH_COLUMN);
    usort($sizes, function ($a, $b) {
        $aNum = ctype_digit($a);
        $bNum = ctype_digit($b);
        if ($aNum !== $bNum) {
            return $aNum ? -1 : 1;
        }
        return $aNum ? (int) $a <=> (int) $b : strcmp($a, $b);
    });
    return $sizes;
}

/**
 * Aktive Produkte filtern, sortieren und seitenweise liefern.
 * Gibt [produkte, gesamtanzahl] zurück; jedes Produkt kennt seine Größen.
 */
function find_products(array $categoryIds = [], ?string $size = null, ?string $search = null,
                       string $sort = DEFAULT_SORT, int $page = 1, int $perPage = 6,
                       bool $featuredOnly = false): array
{
    $where = ['p.is_active = 1'];
    $params = [];
    if ($categoryIds) {
        $where[] = 'p.category_id IN (' . placeholders($categoryIds) . ')';
        array_push($params, ...$categoryIds);
    }
    if ($size !== null && $size !== '') {
        $where[] = 'EXISTS (SELECT 1 FROM product_variants v WHERE v.product_id = p.id AND v.size = ? AND v.stock > 0)';
        $params[] = $size;
    }
    if ($search !== null && $search !== '') {
        $where[] = "(p.name LIKE ? ESCAPE '\\' OR p.description LIKE ? ESCAPE '\\')";
        $pattern = '%' . escape_like($search) . '%';
        array_push($params, $pattern, $pattern);
    }
    if ($featuredOnly) {
        $where[] = 'p.is_featured = 1';
    }

    // $whereSql enthält nur feste Textbausteine und Platzhalter, $orderBy stammt aus SORT_OPTIONS.
    $whereSql = implode(' AND ', $where);
    $orderBy = (SORT_OPTIONS[$sort] ?? SORT_OPTIONS[DEFAULT_SORT])[1];

    $total = (int) query("SELECT COUNT(*) FROM products p WHERE $whereSql", $params)->fetchColumn();
    $rows = query(
        "SELECT p.id, p.name, p.slug, p.price_cents, p.is_featured, p.content_qty, p.unit,
                c.name AS category_name
           FROM products p JOIN categories c ON c.id = p.category_id
          WHERE $whereSql
          ORDER BY $orderBy
          LIMIT ? OFFSET ?",
        [...$params, $perPage, ($page - 1) * $perPage]
    )->fetchAll();

    return [attach_sizes($rows), $total];
}

/** Ergänzt Größen und Verfügbarkeit mit einer einzigen Abfrage für alle Produkte der Seite. */
function attach_sizes(array $products): array
{
    if (!$products) {
        return $products;
    }
    $ids = array_column($products, 'id');
    $rows = query(
        'SELECT product_id, size, stock FROM product_variants WHERE product_id IN (' . placeholders($ids) . ') ORDER BY id',
        $ids
    )->fetchAll();

    $byProduct = [];
    foreach ($rows as $row) {
        $byProduct[$row['product_id']][] = $row;
    }
    foreach ($products as &$product) {
        $variants = $byProduct[$product['id']] ?? [];
        $available = count(array_filter($variants, fn ($v) => $v['stock'] > 0));
        $product['sizes'] = array_column($variants, 'size');
        $product['few_sizes'] = count($variants) > 2 && $available > 0 && $available <= 2;
    }
    return $products;
}

/** Ein aktives Produkt mit seiner Kategorie, sonst null. */
function product_by_slug(string $slug): ?array
{
    return query(
        'SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.parent_id AS category_parent_id
           FROM products p JOIN categories c ON c.id = p.category_id
          WHERE p.slug = ? AND p.is_active = 1',
        [$slug]
    )->fetch() ?: null;
}

/** Eine Variante mit dem Slug ihres Produkts, nur für aktive Produkte, sonst null. */
function variant_by_id(int $id): ?array
{
    return query(
        'SELECT v.id, v.size, v.stock, p.slug
           FROM product_variants v JOIN products p ON p.id = v.product_id
          WHERE v.id = ? AND p.is_active = 1',
        [$id]
    )->fetch() ?: null;
}
function variants(int $productId): array
{
    return query('SELECT id, size, sku, stock FROM product_variants WHERE product_id = ? ORDER BY id', [$productId])
        ->fetchAll();
}

/** Varianten mit Name, Slug und Preis ihres Produkts, nur aktive Produkte. */
function variants_by_ids(array $ids): array
{
    if (!$ids) {
        return [];
    }
    return query(
        'SELECT v.id, v.size, v.stock, p.name, p.slug, p.price_cents
           FROM product_variants v JOIN products p ON p.id = v.product_id
          WHERE v.id IN (' . placeholders($ids) . ') AND p.is_active = 1',
        $ids
    )->fetchAll();
}

/** Ein Nutzer über seine E-Mail-Adresse, sonst null. */
function user_by_email(string $email): ?array
{
    return query('SELECT id, email, password_hash, name, role FROM users WHERE email = ?', [$email])
        ->fetch() ?: null;
}

/** Legt einen Kunden an und gibt seine neue ID zurück. */
function create_user(string $name, string $email, string $passwordHash): int
{
    query('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)',
        [$name, $email, $passwordHash]);
    return (int) db()->lastInsertId();
}
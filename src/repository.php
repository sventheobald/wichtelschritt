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
        "SELECT p.id, p.name, p.slug, p.price_cents, p.old_price_cents, p.is_featured, p.content_qty, p.unit, p.image_path,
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
        'SELECT v.id, v.product_id, v.size, v.stock, p.name, p.slug, p.price_cents, p.old_price_cents, p.image_path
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
function user_by_id(int $id): ?array
{
    return query('SELECT id, email, name, role FROM users WHERE id = ?', [$id])->fetch() ?: null;
}

// --- Bestellungen (UC09, UC10) ---------------------------------------------

final class OutOfStock extends Exception {}

/**
 * Legt eine Bestellung mit Positionen und offener Zahlung an und verringert den Bestand.
 * Alles läuft in einer Transaktion: Reicht der Bestand bei einer Position nicht,
 * wird nichts gespeichert (OutOfStock).
 *
 * @param array $kunde      email, name, street, zip, city, user_id (oder null bei Gastbestellung)
 * @param array $positionen aus cart_summary(): id, name, size, price, menge
 */
function create_order(array $kunde, array $positionen, int $totalCents): int
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        query(
            'INSERT INTO orders (user_id, email, ship_name, ship_street, ship_zip, ship_city, total_cents)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$kunde['user_id'], $kunde['email'], $kunde['name'], $kunde['street'],
             $kunde['zip'], $kunde['city'], $totalCents]
        );
        $orderId = (int) $pdo->lastInsertId();

        foreach ($positionen as $pos) {
            // Bestand nur verringern, wenn genug da ist. Die Bedingung steht in derselben
            // Abfrage, damit zwei gleichzeitige Bestellungen nicht beide das letzte Paar bekommen.
            $updated = query(
                'UPDATE product_variants SET stock = stock - ? WHERE id = ? AND stock >= ?',
                [$pos['menge'], $pos['id'], $pos['menge']]
            )->rowCount();
            if ($updated !== 1) {
                throw new OutOfStock($pos['name'] . ' (Größe ' . $pos['size'] . ')');
            }
            // Name, Größe und Preis werden kopiert, damit spätere Änderungen die Bestellung nicht verändern.
            query(
                'INSERT INTO order_items (order_id, variant_id, product_name, size, unit_price_cents, quantity)
                 VALUES (?, ?, ?, ?, ?, ?)',
                [$orderId, $pos['id'], $pos['name'], $pos['size'], $pos['price'], $pos['menge']]
            );
        }

        // Gespeichert wird nur die Zahlart, nie Zahlungsdaten.
        query('INSERT INTO payments (order_id, provider, amount_cents) VALUES (?, ?, ?)',
            [$orderId, $kunde['zahlart'], $totalCents]);

        $pdo->commit();
        return $orderId;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function order_by_id(int $id): ?array
{
    return query(
        'SELECT o.*, p.status AS payment_status, p.provider, p.provider_ref
           FROM orders o LEFT JOIN payments p ON p.order_id = o.id
          WHERE o.id = ?',
        [$id]
    )->fetch() ?: null;
}

function order_items(int $orderId): array
{
    // Das Bild kommt über die Variante dazu; fehlt sie inzwischen, bleibt es leer (LEFT JOIN)
    return query('SELECT i.product_name, i.size, i.unit_price_cents, i.quantity, p.image_path
                    FROM order_items i
                    LEFT JOIN product_variants v ON v.id = i.variant_id
                    LEFT JOIN products p ON p.id = v.product_id
                   WHERE i.order_id = ? ORDER BY i.id',
        [$orderId])->fetchAll();
}

/** Zahlungseingang für Rechnung oder Vorkasse, vom Admin bestätigt. */
function mark_payment_received(int $orderId): void
{
    mark_order_paid($orderId, 'EINGANG-' . date('Ymd'));
}

/** Zahlung bestätigt: Bestellung und Zahlung auf „bezahlt“ setzen. */
function mark_order_paid(int $orderId, string $providerRef): void
{
    $pdo = db();
    $pdo->beginTransaction();
    query("UPDATE payments SET status = 'completed', provider_ref = ? WHERE order_id = ?", [$providerRef, $orderId]);
    query("UPDATE orders SET status = 'paid' WHERE id = ? AND status = 'pending_payment'", [$orderId]);
    $pdo->commit();
}

/** Zahlung abgebrochen: Bestellung stornieren und den Bestand zurückbuchen. */
function cancel_order(int $orderId): void
{
    $pdo = db();
    $pdo->beginTransaction();
    $changed = query("UPDATE orders SET status = 'cancelled' WHERE id = ? AND status = 'pending_payment'", [$orderId])
        ->rowCount();
    if ($changed === 1) {
        query(
            'UPDATE product_variants
                SET stock = stock + (SELECT SUM(quantity) FROM order_items i
                                      WHERE i.order_id = ? AND i.variant_id = product_variants.id)
              WHERE id IN (SELECT variant_id FROM order_items WHERE order_id = ?)',
            [$orderId, $orderId]
        );
        query("UPDATE payments SET status = 'failed' WHERE order_id = ?", [$orderId]);
    }
    $pdo->commit();
}

/** Alle Bestellungen, neueste zuerst (für den Admin-Bereich). */
function all_orders(): array
{
    return query('SELECT o.id, o.created_at, o.email, o.ship_name, o.total_cents, o.status, p.provider,
                         w.created_at AS widerrufen_am
                    FROM orders o
                    LEFT JOIN payments p ON p.order_id = o.id
                    LEFT JOIN withdrawals w ON w.order_id = o.id
                   ORDER BY o.id DESC')->fetchAll();
}

/** Markiert eine bezahlte Bestellung als versendet. */
function mark_order_shipped(int $orderId): void
{
    query("UPDATE orders SET status = 'shipped' WHERE id = ? AND status = 'paid'", [$orderId]);
}

/** Alle Varianten mit Produktname, für die Bestandspflege. */
function all_variants(): array
{
    return query('SELECT v.id, v.sku, v.size, v.stock, p.name
                    FROM product_variants v JOIN products p ON p.id = v.product_id
                   ORDER BY p.name, v.id')->fetchAll();
}

/** Setzt den Bestand einer Variante. */
function set_stock(int $variantId, int $stock): void
{
    query('UPDATE product_variants SET stock = ? WHERE id = ?', [$stock, $variantId]);
}

// --- Empfehlungen im Warenkorb ----------------------------------------------

/** Spalten, die eine Empfehlungskarte braucht. */
const EMPFEHLUNG_SPALTEN = 'p.id, p.name, p.slug, p.price_cents, p.old_price_cents, p.is_featured,
                            p.content_qty, p.unit, p.image_path';

/**
 * „Kunden kauften auch“: Artikel, die in bezahlten Bestellungen zusammen mit den
 * Artikeln im Warenkorb gekauft wurden, die häufigsten zuerst.
 */
function also_bought(array $productIds, int $limit): array
{
    $ph = placeholders($productIds);
    $rows = query(
        "SELECT " . EMPFEHLUNG_SPALTEN . ", COUNT(DISTINCT andere.order_id) AS anzahl
           FROM order_items eigene
           JOIN product_variants ev ON ev.id = eigene.variant_id
           JOIN order_items andere ON andere.order_id = eigene.order_id
           JOIN product_variants av ON av.id = andere.variant_id
           JOIN products p ON p.id = av.product_id
           JOIN orders o ON o.id = eigene.order_id
          WHERE ev.product_id IN ($ph) AND p.id NOT IN ($ph)
            AND o.status IN ('paid', 'shipped') AND p.is_active = 1
          GROUP BY p.id
          ORDER BY anzahl DESC, p.name
          LIMIT ?",
        [...$productIds, ...$productIds, $limit]
    )->fetchAll();
    return attach_quick_add($rows);
}

/** „Passt dazu“: Zubehör, das noch nicht im Warenkorb liegt, Angebote zuerst. */
function accessories(array $excludeIds, int $limit): array
{
    $params = $excludeIds;
    $ohne = $excludeIds ? 'AND p.id NOT IN (' . placeholders($excludeIds) . ')' : '';
    $rows = query(
        "SELECT " . EMPFEHLUNG_SPALTEN . "
           FROM products p JOIN categories c ON c.id = p.category_id
          WHERE c.slug = 'zubehoer' AND p.is_active = 1 $ohne
          ORDER BY p.is_featured DESC, p.price_cents
          LIMIT ?",
        [...$params, $limit]
    )->fetchAll();
    return attach_quick_add($rows);
}

/** Aktuelle Angebote, z. B. für den leeren Warenkorb. */
function offers(int $limit): array
{
    return attach_quick_add(query(
        "SELECT " . EMPFEHLUNG_SPALTEN . " FROM products p
          WHERE p.is_active = 1 AND p.is_featured = 1 ORDER BY p.name LIMIT ?",
        [$limit]
    )->fetchAll());
}

/**
 * Artikel mit nur einer Variante (Zubehör) bekommen deren ID, damit sie direkt
 * in den Warenkorb gelegt werden können. Schuhe brauchen erst eine Größe.
 */
function attach_quick_add(array $products): array
{
    $products = attach_sizes($products);
    foreach ($products as &$p) {
        $p['quick_variant'] = null;
        if (count($p['sizes']) === 1) {
            $v = query('SELECT id FROM product_variants WHERE product_id = ? AND stock > 0', [$p['id']])->fetch();
            $p['quick_variant'] = $v ? (int) $v['id'] : null;
        }
    }
    return $products;
}

// --- Widerruf (§ 356a BGB) ---------------------------------------------------

function create_withdrawal(int $orderId, string $email, string $name): void
{
    query('INSERT INTO withdrawals (order_id, email, name) VALUES (?, ?, ?)', [$orderId, $email, $name]);
}

function withdrawal_by_order(int $orderId): ?array
{
    return query('SELECT * FROM withdrawals WHERE order_id = ?', [$orderId])->fetch() ?: null;
}

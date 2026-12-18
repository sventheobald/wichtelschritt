<?php
/**
 * Datenbankzugriff: eine PDO-Verbindung pro Request, Schema anlegen, Testdaten laden.
 */

/** Gibt die Verbindung zurück und öffnet sie beim ersten Aufruf. */
function db(?PDO $replace = null): PDO
{
    static $pdo = null;
    if ($replace !== null) {          // nur für Tests: andere Datenbank setzen
        $pdo = $replace;
    }
    if ($pdo === null) {
        $pdo = db_connect(config('database'));
    }
    return $pdo;
}

function db_connect(string $file): PDO
{
    $dir = dirname($file);
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    $pdo = new PDO('sqlite:' . $file, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
}

/**
 * Führt eine Abfrage mit Parametern aus. Werte gehen immer als Platzhalter (?)
 * an die Datenbank, nie per String-Verkettung.
 */
function query(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    foreach (array_values($params) as $i => $value) {
        $type = is_int($value) ? PDO::PARAM_INT : (is_null($value) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue($i + 1, $value, $type);
    }
    $stmt->execute();
    return $stmt;
}

/** Legt alle Tabellen neu an. Vorhandene Daten gehen dabei verloren. */
function init_db(): void
{
    db()->exec(file_get_contents(__DIR__ . '/../data/schema.sql'));
}

/** Lädt die synthetischen Kategorien und Produkte aus der JSON-Datei. */
function seed_db(?string $file = null): void
{
    $file ??= __DIR__ . '/../data/seed_products.json';
    $data = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
    $pdo = db();
    $pdo->beginTransaction();
    $categoryIds = [];

    $insertCategory = 'INSERT INTO categories (parent_id, name, slug, description, sort_order) VALUES (?, ?, ?, ?, ?)';
    foreach ($data['categories'] as $i => $cat) {
        query($insertCategory, [null, $cat['name'], $cat['slug'], $cat['description'] ?? '', $i + 1]);
        $categoryIds[$cat['slug']] = (int) $pdo->lastInsertId();
        foreach ($cat['children'] ?? [] as $j => $child) {
            query($insertCategory, [$categoryIds[$cat['slug']], $child['name'], $child['slug'], $child['description'] ?? '', $j + 1]);
            $categoryIds[$child['slug']] = (int) $pdo->lastInsertId();
        }
    }

    foreach ($data['products'] as $prod) {
        query(
            'INSERT INTO products (category_id, name, slug, brand, description, price_cents, old_price_cents,
                                   is_active, is_featured, content_qty, unit, image_path)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $categoryIds[$prod['category']], $prod['name'], $prod['slug'], $data['brand'],
                $prod['description'], $prod['price_cents'], $prod['old_price_cents'] ?? null,
                (int) ($prod['active'] ?? true),
                (int) ($prod['featured'] ?? false), $prod['content_qty'] ?? null, $prod['unit'] ?? null,
                product_image_path($prod['sku']),
            ]
        );
        $productId = (int) $pdo->lastInsertId();
        $index = 0;
        foreach ($prod['stock'] as $size => $stock) {
            $index++;
            $size = (string) $size;
            $suffix = ctype_digit($size) ? $size : sprintf('%02d', $index);
            query('INSERT INTO product_variants (product_id, size, sku, stock) VALUES (?, ?, ?, ?)',
                [$productId, $size, $prod['sku'] . '-' . $suffix, (int) $stock]);
        }
    }
    $pdo->commit();
}

/** Pfad zum Produktbild public/img/<Artikelnummer>.webp, falls es die Datei gibt. */
/**
 * Alle Bilder eines Artikels: zuerst das Hauptbild, dann die Galerie aus data/galerie.json.
 * Jeder Eintrag hat 'src' und 'alt'. Fehlende Dateien werden übersprungen.
 */
function product_gallery(array $product): array
{
    static $galerie = null;
    $galerie ??= json_decode((string) @file_get_contents(__DIR__ . '/../data/galerie.json'), true) ?: [];

    $bilder = [];
    if ($product['image_path']) {
        $bilder[] = ['src' => $product['image_path'], 'alt' => $product['name']];
    }
    // Die Artikelnummer steckt im Dateinamen des Hauptbilds (WS-0101.webp)
    $sku = $product['image_path'] ? basename($product['image_path'], '.webp') : '';
    foreach ($galerie[$sku] ?? [] as $eintrag) {
        if (is_file(__DIR__ . '/../public' . $eintrag['bild'])) {
            $bilder[] = ['src' => $eintrag['bild'], 'alt' => $product['name'] . ', ' . $eintrag['ansicht']];
        }
    }
    return $bilder;
}

function product_image_path(string $sku): ?string
{
    return is_file(__DIR__ . '/../public/img/' . $sku . '.webp') ? '/img/' . $sku . '.webp' : null;
}

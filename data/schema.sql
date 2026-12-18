-- Datenmodell Wichtelschritt (8 Tabellen). Beträge immer als Ganzzahl in Cent.
PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS withdrawals;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS product_variants;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    email         TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    name          TEXT NOT NULL,
    role          TEXT NOT NULL DEFAULT 'customer' CHECK (role IN ('customer', 'admin')),
    created_at    TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    parent_id   INTEGER REFERENCES categories (id) ON DELETE SET NULL,
    name        TEXT NOT NULL,
    slug        TEXT NOT NULL UNIQUE,
    description TEXT NOT NULL DEFAULT '',
    sort_order  INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE products (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    category_id INTEGER NOT NULL REFERENCES categories (id),
    name        TEXT NOT NULL,
    slug        TEXT NOT NULL UNIQUE,
    brand       TEXT NOT NULL,
    description TEXT NOT NULL,
    price_cents INTEGER NOT NULL CHECK (price_cents >= 0),
    -- Streichpreis bei Angeboten: niedrigster Preis der letzten 30 Tage (§ 11 PAngV)
    old_price_cents INTEGER CHECK (old_price_cents IS NULL OR old_price_cents > price_cents),
    image_path  TEXT,
    is_active   INTEGER NOT NULL DEFAULT 1 CHECK (is_active IN (0, 1)),
    is_featured INTEGER NOT NULL DEFAULT 0 CHECK (is_featured IN (0, 1)),
    -- Inhalt für den Grundpreis nach Preisangabenverordnung, z. B. 75 ml
    content_qty INTEGER CHECK (content_qty IS NULL OR content_qty > 0),
    unit        TEXT CHECK (unit IS NULL OR unit IN ('ml', 'g')),
    created_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE product_variants (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    product_id INTEGER NOT NULL REFERENCES products (id) ON DELETE CASCADE,
    size       TEXT NOT NULL,
    sku        TEXT NOT NULL UNIQUE,
    stock      INTEGER NOT NULL DEFAULT 0 CHECK (stock >= 0),
    UNIQUE (product_id, size)
);

-- Gastbestellung: user_id bleibt leer, die E-Mail steht an der Bestellung.
-- Wird ein Konto gelöscht, bleibt die Bestellung wegen Aufbewahrungspflichten erhalten.
CREATE TABLE orders (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id      INTEGER REFERENCES users (id) ON DELETE SET NULL,
    email        TEXT NOT NULL,
    ship_name    TEXT NOT NULL,
    ship_street  TEXT NOT NULL,
    ship_zip     TEXT NOT NULL,
    ship_city    TEXT NOT NULL,
    ship_country TEXT NOT NULL DEFAULT 'DE',
    status       TEXT NOT NULL DEFAULT 'pending_payment'
                 CHECK (status IN ('pending_payment', 'paid', 'shipped', 'cancelled')),
    total_cents  INTEGER NOT NULL CHECK (total_cents >= 0),
    created_at   TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Name, Größe und Preis werden kopiert, damit spätere Änderungen alte Bestellungen nicht verfälschen.
CREATE TABLE order_items (
    id               INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id         INTEGER NOT NULL REFERENCES orders (id) ON DELETE CASCADE,
    variant_id       INTEGER REFERENCES product_variants (id) ON DELETE SET NULL,
    product_name     TEXT NOT NULL,
    size             TEXT NOT NULL,
    unit_price_cents INTEGER NOT NULL CHECK (unit_price_cents >= 0),
    quantity         INTEGER NOT NULL CHECK (quantity > 0)
);

-- Keine Zahlungsdaten: nur Anbieter, dessen Referenz, Betrag und Status.
CREATE TABLE payments (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id     INTEGER NOT NULL REFERENCES orders (id) ON DELETE CASCADE,
    provider     TEXT NOT NULL,
    provider_ref TEXT,
    amount_cents INTEGER NOT NULL CHECK (amount_cents >= 0),
    currency     TEXT NOT NULL DEFAULT 'EUR',
    status       TEXT NOT NULL DEFAULT 'pending'
                 CHECK (status IN ('pending', 'completed', 'failed', 'refunded')),
    created_at   TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Widerruf über die Website (§ 356a BGB): Eingang mit Datum und Uhrzeit festhalten.
CREATE TABLE withdrawals (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id   INTEGER NOT NULL UNIQUE REFERENCES orders (id) ON DELETE CASCADE,
    email      TEXT NOT NULL,
    name       TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_products_category ON products (category_id);
CREATE INDEX idx_variants_product ON product_variants (product_id);
CREATE INDEX idx_orders_user ON orders (user_id);

<?php
/**
 * Zentrale Konfiguration. Werte, die im Betrieb anders sein müssen,
 * kommen aus Umgebungsvariablen.
 */
return [
    // Ort der SQLite-Datei; liegt außerhalb von public/, damit sie nicht abrufbar ist.
    'database'          => getenv('SHOP_DB') ?: __DIR__ . '/var/shop.sqlite',
    'products_per_page' => 6,
    'shipping_cents'    => 490,
    'free_shipping_from_cents' => 5000,
    // Secure-Flag für das Session-Cookie nur bei HTTPS setzen (SHOP_COOKIE_SECURE=1).
    'cookie_secure'     => getenv('SHOP_COOKIE_SECURE') === '1',
];

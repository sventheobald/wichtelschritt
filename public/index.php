<?php
/**
 * Einstiegspunkt (Front Controller): Jede Anfrage landet hier.
 * Lokal starten:  php -S 127.0.0.1:8000 -t public public/index.php
 */

// Der eingebaute PHP-Server liefert vorhandene Dateien (z. B. CSS) direkt aus.
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file)) {
        return false;
    }
}

require_once __DIR__ . '/../src/app.php';

// Session-Cookie: nicht per JavaScript lesbar, nicht bei fremden Seiten mitgeschickt.
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => config('cookie_secure'),
]);
session_name('wichtelschritt');
session_start();

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
[$status, $headers, $body] = handle_request($_SERVER['REQUEST_METHOD'], $path, $_GET, $_POST);

http_response_code($status);
header('Content-Type: text/html; charset=utf-8');
foreach ($headers as $name => $value) {
    header("$name: $value");
}
echo $body;

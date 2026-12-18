<?php
/**
 * Macht ein bestehendes Konto zum Admin.
 * Aufruf:  php bin/make-admin.php name@example.org
 */
require_once __DIR__ . '/../src/app.php';

$email = mb_strtolower($argv[1] ?? '');
$changed = query("UPDATE users SET role = 'admin' WHERE email = ?", [$email])->rowCount();
echo $changed === 1 ? "$email ist jetzt Admin." . PHP_EOL : "Kein Konto mit $email gefunden." . PHP_EOL;
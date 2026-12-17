<?php
/**
 * Datenbank neu anlegen und mit synthetischen Testdaten füllen.
 * Aufruf:  php bin/init-db.php
 */
require_once __DIR__ . '/../src/app.php';

init_db();
seed_db();
echo "Datenbank angelegt und mit synthetischen Testdaten gefüllt: " . config('database') . PHP_EOL;

<?php

declare(strict_types=1);

use AskonaLesson\Autoloader;
use AskonaLesson\Database\Connection;

require __DIR__ . '/src/Autoloader.php';
Autoloader::register();

$pdo = (new Connection())->getPDO();

$migrationFiles = [
    __DIR__ . '/migrations/create_table_user.sql',
    __DIR__ . '/migrations/create_table_rate_limits.sql',
];

foreach ($migrationFiles as $migrationFile) {
    if (!is_file($migrationFile)) {
        throw new RuntimeException("Migration not found: {$migrationFile}");
    }

    $pdo->exec(file_get_contents($migrationFile));
}

echo 'Migration applied';
<?php

declare(strict_types=1);

use AskonaLesson\Autoloader;
use AskonaLesson\Database\Connection;

require __DIR__ . '/src/Autoloader.php';
Autoloader::register();

$pdo = (new Connection())->getPDO();

$userMigrationFile = __DIR__ . '/migrations/create_table_user.sql';

if (!is_file($userMigrationFile)) {
    throw new RuntimeException('User migration not found');
}

$pdo->exec(file_get_contents($userMigrationFile));
echo 'Migration applied';
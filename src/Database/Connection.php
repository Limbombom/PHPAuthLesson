<?php
declare(strict_types=1);

namespace AskonaLesson\Database;

use AskonaLesson\Env;
use PDO;

final class Database
{
    private PDO $pdo;

    public function __construct()
    {
        Env::load();

        $host = Env::get('DB_HOST') ?: '';
        $port = Env::get('DB_PORT') ?: '';
        $dbName = Env::get('DB_NAME') ?: '';
        $user = Env::get('DB_USER') ?: '';
        $password = Env::get('DB_PASSWORD') ?: '';

        if($host === '' || $port == '' || $dbName == '' || $user == ''){
            throw new \RuntimeException('DB fields in .env is required');
        }

        //TODO перенести кодирову в класс конфига, возможно внедрить поддерку чего то кроме MySQL
        $connectionCred="mysql:host={$host};port={$port};dbname={$dbName};charset=utf8mb4";

        $this->pdo = new PDO($connectionCred, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public function getPDO(): PDO
    {
       return $this->pdo;
    }
}
<?php
declare(strict_types=1);

use AskonaLesson\Autoloader;

const BASE_PATH = __DIR__;
const TEMPLATES_PATH = BASE_PATH . '/templates';

require_once BASE_PATH . '/src/Autoloader.php';
Autoloader::register();

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => false,
]);

session_start();
<?php

use App\Auth;
use App\Database;

require_once __DIR__ . '/helpers.php';

// Minimal PSR-4-ish autoloader for the App namespace.
spl_autoload_register(function (string $class) {
    if (str_starts_with($class, 'App\\')) {
        $relative = substr($class, 4);
        $file = __DIR__ . '/' . str_replace('\\', '/', $relative) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

$config = require __DIR__ . '/../config/config.php';

Database::connect($config['db_path']);
Auth::start($config['session_name']);

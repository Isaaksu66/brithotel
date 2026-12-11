<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

ini_set('display_errors', '1');
error_reporting(E_ALL);

try {
    require __DIR__ . '/../vendor/autoload.php';

    $app = require_once __DIR__ . '/../bootstrap/app.php';

    // Vercel est en lecture seule : on déplace storage vers /tmp
    $storage = '/tmp/storage';
    foreach (['app', 'framework/cache', 'framework/sessions', 'framework/views', 'logs'] as $dir) {
        if (!is_dir("$storage/$dir")) {
            mkdir("$storage/$dir", 0777, true);
        }
    }
    $app->useStoragePath($storage);

    $app->handleRequest(Request::capture());
} catch (\Throwable $e) {
    http_response_code(500);
    echo '<pre>' . htmlspecialchars(
        get_class($e) . "\n" . $e->getMessage() . "\n" . $e->getFile() . ':' . $e->getLine()
    ) . '</pre>';
}

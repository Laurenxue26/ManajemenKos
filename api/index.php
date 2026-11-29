<?php

$storageDirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/bootstrap/cache',
];

foreach ($storageDirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

foreach ($_SERVER as $key => $value) {
    if (is_string($value) && getenv($key) === false) {
        putenv("$key=$value");
    }
}

chdir(__DIR__ . '/..');
require __DIR__ . '/../public/index.php';
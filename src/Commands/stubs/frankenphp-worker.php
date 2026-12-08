<?php

// Set a default for the application base path and public path if they are missing...
$_SERVER['APP_BASE_PATH'] = $_ENV['APP_BASE_PATH'] ?? $_SERVER['APP_BASE_PATH'] ?? __DIR__.'/..';
$_SERVER['APP_PUBLIC_PATH'] = $_ENV['APP_PUBLIC_PATH'] ?? $_SERVER['APP_PUBLIC_PATH'] ?? __DIR__;

$vendorDir = $_ENV['COMPOSER_VENDOR_DIR'] ?? $_SERVER['APP_BASE_PATH'].'/vendor';

require_once $vendorDir.'/autoload.php';

require dirname((new ReflectionClass(\Laravel\Octane\Worker::class))->getFileName(), 2).'/bin/frankenphp-worker.php';

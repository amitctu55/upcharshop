<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Normalize SCRIPT_NAME when Apache root .htaccess forwards /<subdir>/* to /<subdir>/public/index.php
if (isset($_SERVER['SCRIPT_NAME']) && str_ends_with($_SERVER['SCRIPT_NAME'], '/public/index.php')) {
    $rootPrefix = substr($_SERVER['SCRIPT_NAME'], 0, -strlen('/public/index.php'));
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    if ($rootPrefix !== '' && str_starts_with($requestUri, $rootPrefix) && ! str_starts_with($requestUri, $rootPrefix . '/public')) {
        $_SERVER['SCRIPT_NAME'] = $rootPrefix . '/index.php';
        $_SERVER['PHP_SELF'] = $rootPrefix . '/index.php';
    }
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());

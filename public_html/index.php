<?php

/**
 * Laravel - cPanel Docroot Bridge
 *
 * The app lives at /home/semereob/hospital-site/
 * but cPanel serves from public_html/.
 * This file bridges the two without moving the app.
 */

define('LARAVEL_START', microtime(true));

// Point to the real Laravel public/ folder
$publicPath = dirname(__DIR__) . '/hospital-site/public';

// Maintenance mode check
if (file_exists($maintenance = dirname($publicPath) . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Rewrite $_SERVER paths so Laravel sees the correct paths
$_SERVER['SCRIPT_FILENAME'] = $publicPath . '/index.php';
$_SERVER['SCRIPT_NAME']     = '/index.php';
$_SERVER['PHP_SELF']        = '/index.php';

// Change working directory to the real public/ folder
chdir($publicPath);

// Bootstrap Laravel
require $publicPath . '/../vendor/autoload.php';

$app = require_once $publicPath . '/../bootstrap/app.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

/** @var Application $app */
$app->handleRequest(Request::capture());

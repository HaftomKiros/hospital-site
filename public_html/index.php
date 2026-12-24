<?php

/**
 * Laravel - cPanel Docroot Bridge
 *
 * The app lives at /home/semereob/hospital-site/
 * but cPanel serves from public_html/.
 * This file bridges the two without moving the app.
 */

define('LARAVEL_START', microtime(true));

// App lives at /home/semereob/repositories/hospital-site/
$publicPath = '/home/semereob/repositories/hospital-site/public';

// Maintenance mode check
if (file_exists($maintenance = '/home/semereob/repositories/hospital-site/storage/framework/maintenance.php')) {
    require $maintenance;
}

$_SERVER['SCRIPT_FILENAME'] = $publicPath . '/index.php';
$_SERVER['SCRIPT_NAME']     = '/index.php';
$_SERVER['PHP_SELF']        = '/index.php';

chdir($publicPath);

require $publicPath . '/../vendor/autoload.php';

$app = require_once $publicPath . '/../bootstrap/app.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

$app->handleRequest(Request::capture());

<?php

/*
 * Entry point for cPanel layout B: the Laravel app lives OUTSIDE public_html (e.g. /home/USER/orisa)
 * and the contents of the app's "public" folder are copied into public_html.
 * Rename this file to index.php inside public_html and set APP_DIR below.
 */

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Folder (relative to public_html) that contains artisan, app/, vendor/ ...
$appDir = __DIR__ . '/../orisa';

if (file_exists($maintenance = $appDir . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $appDir . '/vendor/autoload.php';

/** @var \Illuminate\Foundation\Application $app */
$app = require_once $appDir . '/bootstrap/app.php';
$app->usePublicPath(__DIR__);               // uploads, assets and cms-assets are served from public_html

$app->handleRequest(Request::capture());

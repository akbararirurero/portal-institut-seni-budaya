<?php

/**
 * Entry point serverless function untuk deployment ke Vercel.
 *
 * Runtime Vercel hanya menyediakan filesystem read-only (kecuali /tmp),
 * sehingga storage Laravel, cache, dan view terkompilasi diarahkan ke /tmp.
 * Unggahan gambar produksi disimpan di Supabase Storage (UPLOADS_DISK=supabase).
 */

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$storagePath = '/tmp/storage';

foreach ([
    'app/public',
    'framework/cache/data',
    'framework/sessions',
    'framework/views',
    'logs',
] as $directory) {
    if (! is_dir($storagePath.'/'.$directory)) {
        @mkdir($storagePath.'/'.$directory, 0775, true);
    }
}

foreach ([
    'LARAVEL_STORAGE_PATH' => $storagePath,
    'VIEW_COMPILED_PATH' => $storagePath.'/framework/views',
    'APP_CONFIG_CACHE' => $storagePath.'/framework/cache/config.php',
    'APP_ROUTES_CACHE' => $storagePath.'/framework/cache/routes-v7.php',
    'APP_EVENTS_CACHE' => $storagePath.'/framework/cache/events.php',
    'APP_SERVICES_CACHE' => $storagePath.'/framework/cache/services.php',
    'APP_PACKAGES_CACHE' => $storagePath.'/framework/cache/packages.php',
] as $key => $value) {
    putenv("{$key}={$value}");
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

// Sajikan aset statis dari public/ bila belum dilayani oleh CDN/static Vercel.
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$publicPath = realpath(__DIR__.'/../public');

if ($publicPath !== false && $uri !== '/' && ! str_contains($uri, '..')) {
    $candidate = realpath($publicPath.DIRECTORY_SEPARATOR.ltrim(str_replace('/', DIRECTORY_SEPARATOR, $uri), DIRECTORY_SEPARATOR));

    if ($candidate !== false
        && is_file($candidate)
        && str_starts_with($candidate, $publicPath.DIRECTORY_SEPARATOR)
        && strtolower(pathinfo($candidate, PATHINFO_EXTENSION)) !== 'php') {
        $mimeTypes = [
            'css' => 'text/css; charset=utf-8',
            'js' => 'text/javascript; charset=utf-8',
            'mjs' => 'text/javascript; charset=utf-8',
            'json' => 'application/json; charset=utf-8',
            'svg' => 'image/svg+xml',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'ico' => 'image/x-icon',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf' => 'font/ttf',
            'txt' => 'text/plain; charset=utf-8',
        ];

        $extension = strtolower(pathinfo($candidate, PATHINFO_EXTENSION));

        header('Content-Type: '.($mimeTypes[$extension] ?? 'application/octet-stream'));
        header('Content-Length: '.filesize($candidate));
        header('Cache-Control: '.(
            str_starts_with($uri, '/build/')
                ? 'public, max-age=31536000, immutable'
                : 'public, max-age=86400'
        ));
        readfile($candidate);
        exit;
    }
}

// Daftarkan autoloader Composer...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap aplikasi Laravel...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());

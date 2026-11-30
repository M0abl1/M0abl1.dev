<?php

/**
 * Entrada da função serverless na Vercel (runtime vercel-php).
 *
 * O site não usa banco de dados: sessões vão em cookie e os caches do
 * Laravel em /tmp (a única pasta gravável na Vercel), via vercel.json.
 */

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());

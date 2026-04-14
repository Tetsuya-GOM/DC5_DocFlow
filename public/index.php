<?php

/*
|--------------------------------------------------------------------------
| Laravel's Front Controller
|--------------------------------------------------------------------------
|
| This file is the entry point for all requests into an Illuminate
| application. The TrustProxies middleware is the first middleware
| hit by requests, as such it should be the very first include file
| required in this index.php file.
|
*/

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader
| for our application. We just need to utilize it! We'll require it
| into the script here so that we do not have to worry about the
| loading of any our classes "manually". Feels great to relax.
|
*/

require __DIR__.'/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Bootstrap Laravel And Handle The Request
|--------------------------------------------------------------------------
|
| Now we need to load the illuminate packages into the container so
| we can run the application and send the response back to the browser
| and delight our users.
|
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);
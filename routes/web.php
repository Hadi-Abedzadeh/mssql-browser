<?php

use HadiAbedzadeh\MssqlBrowser\Http\Controllers\DatabaseBrowserController;
use HadiAbedzadeh\MssqlBrowser\Http\Middleware\EnsureDatabaseBrowserAccess;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;

$middleware = array_merge(
    (array) config('database-browser.middleware', ['web']),
    [EnsureDatabaseBrowserAccess::class]
);

Route::middleware($middleware)
    ->withoutMiddleware([
        ValidateCsrfToken::class,
    ])
    ->prefix((string) config('database-browser.route_prefix', 'database-browser'))
    ->name('database-browser.')
    ->group(function () {
        Route::get('/', [DatabaseBrowserController::class, 'index'])
            ->name('index');

        Route::get('/export', [DatabaseBrowserController::class, 'export'])
            ->name('export');

        Route::post('/query', [DatabaseBrowserController::class, 'executeQuery'])
            ->name('query');

        Route::post('/update', [DatabaseBrowserController::class, 'update'])
            ->name('update');

        Route::delete('/destroy', [DatabaseBrowserController::class, 'destroy'])
            ->name('destroy');
    });
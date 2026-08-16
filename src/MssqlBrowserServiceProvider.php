<?php

namespace HadiAbedzadeh\MssqlBrowser;

use Illuminate\Support\ServiceProvider;

class MssqlBrowserServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/database-browser.php',
            'database-browser'
        );
    }

    public function boot(): void
    {
        $this->loadViewsFrom(
            __DIR__ . '/../resources/views',
            'database-browser'
        );

        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/database-browser.php' => config_path('database-browser.php'),
            ], 'database-browser-config');

            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/database-browser'),
            ], 'database-browser-views');
        }
    }
}

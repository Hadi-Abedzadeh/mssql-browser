<?php

namespace HadiAbedzadeh\MssqlBrowser\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDatabaseBrowserAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!(bool) config('database-browser.enabled', true)) {
            abort(404);
        }

        $key = (string) config('database-browser.access_query_key', 'dev_as');
        $expected = (string) config('database-browser.access_query_value', '1');

        if ((string) $request->query($key) !== $expected) {
            abort(404);
        }

        return $next($request);
    }
}

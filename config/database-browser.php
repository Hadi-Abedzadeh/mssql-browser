<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Package switch
    |--------------------------------------------------------------------------
    */
    'enabled' => env('DATABASE_BROWSER_ENABLED', true),

    /* URL: /database-browser?dev_as=1 */
    'access_query_key' => env('DATABASE_BROWSER_ACCESS_KEY', 'dev_as'),
    'access_query_value' => env('DATABASE_BROWSER_ACCESS_VALUE', '1'),

    'route_prefix' => env('DATABASE_BROWSER_ROUTE_PREFIX', 'database-browser'),
    'middleware' => ['web'],

    /* Browser settings */
    'per_page' => (int) env('DATABASE_BROWSER_PER_PAGE', 200),
    'query_preview_limit' => (int) env('DATABASE_BROWSER_QUERY_PREVIEW_LIMIT', 500),

    /* Features */
    'allow_query_editor' => (bool) env('DATABASE_BROWSER_ALLOW_QUERY_EDITOR', true),
    'allow_export' => (bool) env('DATABASE_BROWSER_ALLOW_EXPORT', true),
];

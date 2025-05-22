<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Base URL for External API
    |--------------------------------------------------------------------------
    |
    | This value is the base URL for the external API service.
    | It should be set in your .env file as API_BASE_URL.
    |
    */

    'base_url' => env('API_BASE_URL', 'http://127.0.0.1'),

    // Tambahan konfigurasi jika nanti diperlukan (misalnya token auth)
    'token' => env('API_AUTH_TOKEN', null),
];

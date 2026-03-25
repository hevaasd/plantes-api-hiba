<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    */

    // paths li ghadi tkhalli CORS ykhdem 3lihom (مثلا API routes)
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    // tout les HTTP methods 
    'allowed_methods' => ['*'],
    // domain dyal React frontend
    'allowed_origins' => ['http://localhost:5173'], // port dyal React
    // tout headers
    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    // max age (cache)
    'max_age' => 0,

    // true hit khdmna b Sanctum / cookies authentication
    'supports_credentials' => true,

];
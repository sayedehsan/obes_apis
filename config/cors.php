<?php
//dd("CORS configuration loaded") ;
//return [
//    'paths' => ['*'],
//    'allowed_origins' => [
//        'https://my.obesitybes.com',
//        'https://portal.obesitybes.com',
//        'https://web.obesitybes.com' ,
//        'https://api.obesitybes.com',
//        'http://localhost:3000',
//        'http://localhost:5173'
//     ], // your frontend domain
//    'allowed_origins_patterns' => [
//        //'*.obesitybes.com',
//        '#^https://([a-z0-9-]+\.)?obesitybes\.com$#',
//        'localhost:3000',
//        'localhost:3000',
//        'localhost:5173'
//    ], // pattern to match subdomains
//    'allowed_methods' => ['*'],
//    'allowed_headers' => ['*'],
//    'exposed_headers' => [],
//    'max_age' => 24*60*60,
//    'supports_credentials' => true,
//];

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
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['*'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'https://my.obesitybes.com',
        'https://portal.obesitybes.com',
        'https://web.obesitybes.com',
        'https://api.obesitybes.com',
        'http://localhost:3000',
        'http://localhost:5173',
    ],

    'allowed_origins_patterns' => [
        '#^https://([a-z0-9-]+\.)?obesitybes\.com$#',
        '#^http://localhost:\d+$#',
    ],

    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 86400, // 24 hours
    'supports_credentials' => true,
];




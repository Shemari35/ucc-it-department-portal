<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Install Button
    |--------------------------------------------------------------------------
    */

    'install-button' => true,

    /*
    |--------------------------------------------------------------------------
    | PWA Manifest Configuration
    |--------------------------------------------------------------------------
    */

    'manifest' => [
        'name' => 'UCC IT Portal',
        'short_name' => 'UCC Portal',
        'background_color' => '#ffffff',
        'display' => 'standalone',
        'description' => 'University of the Commonwealth Caribbean IT Department Portal.',
        'theme_color' => '#003366',

        'icons' => [
            [
                'src' => 'icons/icon-192.png',
                'sizes' => '192x192',
                'type' => 'image/png',
            ],
            [
                'src' => 'icons/icon-512.png',
                'sizes' => '512x512',
                'type' => 'image/png',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Debug Configuration
    |--------------------------------------------------------------------------
    */

    'debug' => env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Livewire Integration
    |--------------------------------------------------------------------------
    */

    'livewire-app' => false,

];

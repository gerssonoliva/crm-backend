<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie', 'login', 'logout'],

    'allowed_methods' => ['*'],
    // 'allowed_origins' => ['*'],  // Permite todos los orígenes en desarrollo

    'allowed_origins' => [
        'http://localhost:5173',  // Vite dev server (Vue3) LOCAL
        'http://localhost:3000',  // Alternativo
        'http://127.0.0.1:5173',
        'http://localhost:8000',  // Para Flutter
        'http://127.0.0.1:8000',  // Para Flutter
        // Agrega tu dominio de producción cuando despliegues:
        // 'https://ipdnsac.ipdnsac.com',
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,  // CRÍTICO para Sanctum con cookies

];
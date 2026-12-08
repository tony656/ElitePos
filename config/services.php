<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'groq' => [
        'api_key' => env('GROQ_API_KEY'),
    ],

    'mainstore' => [
        'url' => env('MAINSTORE_API_URL', 'https://mainstore.co.tz/api'),
        'username' => env('MAINSTORE_API_USERNAME'),
        'password' => env('MAINSTORE_API_PASSWORD'),
        'token_ttl' => env('MAINSTORE_API_TOKEN_TTL', 50),
        'token_service_url' => env('MAINSTORE_TOKEN_SERVICE_URL', 'http://localhost:3000'),
    ],

];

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

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'fedapay' => [
        'public_key' => env('FEDAPAY_PUBLIC_KEY', 'pk_sandbox_dummy'),
        'secret_key' => env('FEDAPAY_SECRET_KEY', 'sk_sandbox_dummy'),
        'environment' => env('FEDAPAY_ENVIRONMENT', 'sandbox'),
    ],

    'opticom' => [
        'base_url' => env('OPTI_BASE_URL', 'http://localhost:8000'),
        'api_key' => env('OPTI_API_KEY', 'OPTISCHOOL'),
        'api_secret' => env('OPTI_API_SECRET'),
        'application' => env('OPTI_APPLICATION', env('OPTI_API_KEY', 'OPTISCHOOL')),
        'timeout' => (int) env('OPTI_HTTP_TIMEOUT', 20),
    ],

];

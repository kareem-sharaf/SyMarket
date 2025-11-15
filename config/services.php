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
        'token' => env('POSTMARK_TOKEN'),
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

    'fmp' => [
        'key' => env('FMP_API_KEY'),
    ],

    'alpha_vantage' => [
        'key' => env('ALPHA_VANTAGE_KEY', 'demo'),
        'base_url' => env('ALPHA_VANTAGE_BASE_URL', 'https://www.alphavantage.co'),
        'timeout' => env('ALPHA_VANTAGE_TIMEOUT', 10),
    ],

    'unirate' => [
        'key' => env('UNIRATE_API_KEY'),
    ],

    'goldapi' => [
        'key' => env('GOLDAPI_KEY', 'goldapi-4cozqxsmhq4ie1m-io'),
        'base_url' => env('GOLDAPI_BASE_URL', 'https://www.goldapi.io/api'),
    ],

    'newsapi' => [
        'key' => env('NEWSAPI_KEY'),
    ],

];

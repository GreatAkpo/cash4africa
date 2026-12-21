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

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'kazang' => [
        'url'      => env('KAZANG_URL', 'https://testapi.kazang.net/apimanager/api_rest/v1'),
        'username' => env('KAZANG_USERNAME', ''),
        'password' => env('KAZANG_PASSWORD', ''),
        'channel'  => env('KAZANG_CHANNEL', 'Cash4AfricaTest'),
    ],

    'face' => [
        'url'    => env('FACE_API_URL', 'http://127.0.0.1:8002'),
        'org_id' => env('FACE_API_ORG_ID', 'cash4africa'),
        'key'    => env('FACE_API_KEY', ''),
    ],

];

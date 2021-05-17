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
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],


    'tokensecurity' => [
        'encryptionKey' => 'ABCDEF12!ER&456EA*CDEF1&3ERD45@#',
        'ivKey' => '1#345as887io%32@',
    ],

    'fcm' => [
        'key' => env('FCM_SERVER_KEY'),
        'url' => env('FCM_URL', 'https://fcm.googleapis.com/fcm/send'),
        'test_device_token' => env('FCM_TEST_DEVICE_TOKEN')
    ]

    

];

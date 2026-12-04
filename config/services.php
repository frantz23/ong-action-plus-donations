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

    'actionplus' => [
    'admin_email' => env('DONATION_ADMIN_EMAIL', 'contact@ongactionplus.org'),
    'main_url' => env('ONG_MAIN_URL', 'https://ongactionplus.org/'),
    'boa' => [
        'account_name' => env('BOA_ACCOUNT_NAME'),
        'bank_name' => env('BOA_BANK_NAME'),
        'swift' => env('BOA_SWIFT_BIC'),
        'account_number' => env('BOA_IBAN_OR_ACCOUNT'),
    ],
],

// 'paydunya' => [
//     'mode'        => env('PAYDUNYA_MODE', 'test'),
//     'master_key'  => env('PAYDUNYA_MASTER_KEY'),
//     'private_key' => env('PAYDUNYA_PRIVATE_KEY'),
//     'token'       => env('PAYDUNYA_TOKEN'),
//     'rates' => [
//         'EUR' => (float) env('RATE_EUR_TO_XOF', 655.957),
//         'USD' => (float) env('RATE_USD_TO_XOF', 600),
//         'XOF' => 1,
//     ],
// ],

'fedapay' => [
    'environment'    => env('FEDAPAY_ENVIRONMENT', 'sandbox'),
    'public_key'     => env('FEDAPAY_PUBLIC_KEY'),
    'secret_key'     => env('FEDAPAY_SECRET_KEY'),
    'webhook_secret' => env('FEDAPAY_WEBHOOK_SECRET'),
    'rates' => [
        'EUR' => (float) env('RATE_EUR_TO_XOF', 655.957),
        'USD' => (float) env('RATE_USD_TO_XOF', 600),
        'XOF' => 1,
    ],
],
];

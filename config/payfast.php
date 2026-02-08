<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Payfast Mode
    |--------------------------------------------------------------------------
    |
    | Set to 'sandbox' for testing or 'live' for production.
    |
    */
    'mode' => env('PAYFAST_MODE', 'sandbox'),

    /*
    |--------------------------------------------------------------------------
    | Sandbox Credentials
    |--------------------------------------------------------------------------
    */
    'sandbox' => [
        'merchant_id' => env('PAYFAST_SANDBOX_MERCHANT_ID', '10000100'),
        'merchant_key' => env('PAYFAST_SANDBOX_MERCHANT_KEY', '46f0cd694581a'),
        'passphrase' => env('PAYFAST_SANDBOX_PASSPHRASE', ''),
        'url' => 'https://sandbox.payfast.co.za/eng/process',
    ],

    /*
    |--------------------------------------------------------------------------
    | Live Credentials
    |--------------------------------------------------------------------------
    */
    'live' => [
        'merchant_id' => env('PAYFAST_MERCHANT_ID'),
        'merchant_key' => env('PAYFAST_MERCHANT_KEY'),
        'passphrase' => env('PAYFAST_PASSPHRASE', ''),
        'url' => 'https://www.payfast.co.za/eng/process',
    ],

    /*
    |--------------------------------------------------------------------------
    | Currency
    |--------------------------------------------------------------------------
    |
    | Payfast only supports ZAR (South African Rand)
    |
    */
    'currency' => 'ZAR',
];

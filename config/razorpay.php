<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Razorpay API Key
    |--------------------------------------------------------------------------
    |
    | The Razorpay Key ID from your Razorpay Dashboard.
    | Get it from: https://dashboard.razorpay.com/app/website-app-settings/api-keys
    |
    */

    'key' => env('RAZORPAY_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Razorpay API Secret
    |--------------------------------------------------------------------------
    |
    | The Razorpay Key Secret from your Razorpay Dashboard.
    | Keep this secret and never commit it to version control.
    |
    */

    'secret' => env('RAZORPAY_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | Currency
    |--------------------------------------------------------------------------
    |
    | The currency code for transactions. Razorpay primarily supports INR.
    | For international transactions, check Razorpay's supported currencies.
    |
    */

    'currency' => env('RAZORPAY_CURRENCY', 'INR'),

    /*
    |--------------------------------------------------------------------------
    | Payment Methods
    |--------------------------------------------------------------------------
    |
    | Enable/disable specific payment methods in Razorpay checkout.
    | Options: card, netbanking, wallet, upi, emi, paylater
    |
    */

    'payment_methods' => [
        'card' => true,
        'netbanking' => true,
        'wallet' => true,
        'upi' => true,
        'emi' => false,
        'paylater' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Webhook Secret
    |--------------------------------------------------------------------------
    |
    | Secret key for verifying webhook signatures from Razorpay.
    | Set this up in your Razorpay Dashboard under Webhooks.
    |
    */

    'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | Test Mode
    |--------------------------------------------------------------------------
    |
    | Set to true to use test mode credentials. In production, set to false.
    |
    */

    'test_mode' => env('RAZORPAY_TEST_MODE', true),

];

<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default OTP Provider
    |--------------------------------------------------------------------------
    |
    | 'log'    - Writes the OTP to the Laravel log (local development / stub).
    |            Swap for a real SMS provider (Twilio, Reaktivate, etc.) by
    |            implementing App\Services\Otp\OtpProvider and updating this value.
    |
    */

    'default' => env('OTP_PROVIDER', 'log'),

    /*
    |--------------------------------------------------------------------------
    | OTP Settings
    |--------------------------------------------------------------------------
    */

    'length' => 6,
    'expiry_minutes' => 10,
    'resend_seconds' => 60,
];

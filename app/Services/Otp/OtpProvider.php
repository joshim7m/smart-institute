<?php

namespace App\Services\Otp;

interface OtpProvider
{
    /**
     * Send a one-time password to the given phone number.
     */
    public function send(string $phone, string $code, string $purpose): void;
}

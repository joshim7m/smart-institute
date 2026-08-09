<?php

namespace App\Services\Otp;

use Illuminate\Support\Facades\Log;

class LogOtpProvider implements OtpProvider
{
    public function send(string $phone, string $code, string $purpose): void
    {
        Log::info("OTP sent to {$phone} for {$purpose}: {$code}");
    }
}

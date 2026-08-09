<?php

namespace Tests\Support;

use App\Services\Otp\OtpProvider;

class FakeOtpProvider implements OtpProvider
{
    public ?string $lastPhone = null;

    public ?string $lastCode = null;

    public ?string $lastPurpose = null;

    public function send(string $phone, string $code, string $purpose): void
    {
        $this->lastPhone = $phone;
        $this->lastCode = $code;
        $this->lastPurpose = $purpose;
    }
}

<?php

namespace App\Services\Otp;

use App\Models\OtpCode;
use Illuminate\Support\Facades\Hash;

class OtpService
{
    public function __construct(protected OtpProvider $provider) {}

    /**
     * Generate and send an OTP for the given phone number and purpose.
     *
     * @throws \RuntimeException When a resent request comes too quickly.
     */
    public function send(string $phone, string $purpose = 'general'): string
    {
        $last = OtpCode::where('phone', $phone)
            ->where('purpose', $purpose)
            ->latest('created_at')
            ->first();

        $cooldown = (int) config('otp.resend_seconds', 60);

        if ($last && $last->created_at?->gt(now()->subSeconds($cooldown))) {
            $wait = $last->created_at->addSeconds($cooldown)->diffInSeconds(now());

            throw new \RuntimeException("Please wait {$wait} seconds before requesting another code.");
        }

        $code = (string) random_int(10 ** ((int) config('otp.length', 6) - 1), (10 ** (int) config('otp.length', 6)) - 1);

        OtpCode::create([
            'phone' => $phone,
            'purpose' => $purpose,
            'code' => Hash::make($code),
            'expires_at' => now()->addMinutes((int) config('otp.expiry_minutes', 10)),
        ]);

        $this->provider->send($phone, $code, $purpose);

        return $code;
    }

    /**
     * Verify an OTP. Consumes the code on success.
     */
    public function verify(string $phone, string $purpose, string $code): bool
    {
        $otp = OtpCode::where('phone', $phone)
            ->where('purpose', $purpose)
            ->latest('created_at')
            ->first();

        if (! $otp || $otp->expires_at->lt(now()) || ! Hash::check($code, $otp->code)) {
            return false;
        }

        $otp->delete();

        return true;
    }

    /**
     * Discard all pending codes for a phone number / purpose pair.
     */
    public function purge(string $phone, string $purpose = 'general'): void
    {
        OtpCode::where('phone', $phone)->where('purpose', $purpose)->delete();
    }
}

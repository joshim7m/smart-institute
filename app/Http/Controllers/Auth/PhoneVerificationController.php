<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Otp\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class PhoneVerificationController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Auth/VerifyPhone', [
            'status' => session('status'),
        ]);
    }

    public function store(Request $request, OtpService $otp): RedirectResponse
    {
        $request->validate([
            'phone' => ['required', 'regex:/^(013|014|015|016|017|018|019)\d{8}$/'],
            'code' => ['required', 'digits:6'],
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'phone' => 'No account found with this phone number.',
            ]);
        }

        if (! $otp->verify($user->phone, 'register', $request->code)) {
            throw ValidationException::withMessages([
                'code' => 'The verification code is invalid or has expired.',
            ]);
        }

        $user->forceFill(['phone_verified_at' => now()])->save();

        return redirect()->route('app.login')->with('status', 'Your phone number has been verified. Please sign in.');
    }
}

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

class PasswordResetLinkController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Auth/ForgotPassword', [
            'status' => session('status'),
        ]);
    }

    public function store(Request $request, OtpService $otp): RedirectResponse
    {
        $request->validate([
            'phone' => ['required', 'regex:/^(013|014|015|016|017|018|019)\d{8}$/'],
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'phone' => 'No account found with this phone number.',
            ]);
        }

        try {
            $otp->send($user->phone, 'reset');
        } catch (\RuntimeException $e) {
            throw ValidationException::withMessages([
                'phone' => $e->getMessage(),
            ]);
        }

        return redirect()->route('app.password.reset', ['phone' => $user->phone])
            ->with('status', 'We sent a verification code to your phone.');
    }
}

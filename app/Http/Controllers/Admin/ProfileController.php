<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function edit(): Response
    {
        return Inertia::render('App/Profile/Edit', [
            'user' => auth()->user()->load('userDetail'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^(013|014|015|016|017|018|019)\d{8}$/', 'unique:users,phone,'.$user->id],
            'current_password' => ['nullable', 'required_with:password'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'photo' => ['nullable', 'string', 'max:255'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
        ]);

        if (! empty($validated['password'])) {
            abort_if(! Hash::check($validated['current_password'], $user->password), 403, 'Current password is incorrect.');

            $user->update(['password' => Hash::make($validated['password'])]);
        }

        if (isset($validated['photo'])) {
            $user->userDetail()->updateOrCreate(['user_id' => $user->id], ['photo' => $validated['photo']]);
        }

        return redirect()->route('app.profile.edit')->with('success', 'Profile updated successfully.');
    }
}

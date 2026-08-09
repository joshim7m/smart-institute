<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function index(): Response
    {
        $institute = Institute::with(['detail', 'bankInformation'])->first();

        return Inertia::render('App/Settings/Index', [
            'institute' => $institute,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $institute = Institute::first();

        abort_unless($institute, 404, 'Create an institute profile first.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'regex:/^(013|014|015|016|017|018|019)\d{8}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'website' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string'],
            'registration_number' => ['nullable', 'string', 'max:100'],
        ]);

        $institute->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'website' => $validated['website'] ?? null,
        ]);

        $institute->detail()->updateOrCreate(['institute_id' => $institute->id], [
            'description' => $validated['description'] ?? null,
            'registration_number' => $validated['registration_number'] ?? null,
        ]);

        return redirect()->route('app.settings.index')->with('success', 'Settings updated successfully.');
    }
}

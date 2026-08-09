<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Trade;
use App\Models\TrainerForm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TrainerApplicationController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Forms/Trainer', [
            'trades' => Trade::where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'trade_id' => ['required', 'exists:trades,id'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^(013|014|015|016|017|018|019)\d{8}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string'],
            'qualification' => ['required', 'string', 'max:500'],
            'experience' => ['nullable', 'string', 'max:500'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'nid' => ['nullable', 'string', 'max:30'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nid_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'signature' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        TrainerForm::create([
            'trade_id' => $validated['trade_id'],
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'],
            'qualification' => $validated['qualification'],
            'experience' => $validated['experience'] ?? null,
            'date_of_birth' => $validated['date_of_birth'],
            'nid' => $validated['nid'] ?? null,
            'photo_path' => $request->file('photo')?->store('forms/trainers/photo', 'public'),
            'nid_path' => $request->file('nid_image')?->store('forms/trainers/nid', 'public'),
            'signature_path' => $request->file('signature')?->store('forms/trainers/signature', 'public'),
            'status' => 'pending',
        ]);

        return redirect()->route('front.forms.trainer')->with('success', 'Your trainer application has been submitted successfully.');
    }
}

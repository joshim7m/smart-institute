<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\StudentAdmissionForm;
use App\Models\Trade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdmissionFormController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Forms/Admission', [
            'trades' => Trade::where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'trade_id' => ['required', 'exists:trades,id'],
            'name' => ['required', 'string', 'max:255'],
            'name_bn' => ['nullable', 'string', 'max:255'],
            'father_name' => ['required', 'string', 'max:255'],
            'father_bn' => ['nullable', 'string', 'max:255'],
            'mother_name' => ['required', 'string', 'max:255'],
            'mother_bn' => ['nullable', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'religion' => ['nullable', 'string', 'max:100'],
            'nationality' => ['nullable', 'string', 'max:100'],
            'guardian_mobile' => ['required', 'regex:/^(013|014|015|016|017|018|019)\d{8}$/'],
            'nid' => ['nullable', 'string', 'max:30'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nid_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'signature' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        StudentAdmissionForm::create([
            'trade_id' => $validated['trade_id'],
            'name' => $validated['name'],
            'name_bn' => $validated['name_bn'] ?? null,
            'father_name' => $validated['father_name'],
            'father_bn' => $validated['father_bn'] ?? null,
            'mother_name' => $validated['mother_name'],
            'mother_bn' => $validated['mother_bn'] ?? null,
            'address' => $validated['address'],
            'date_of_birth' => $validated['date_of_birth'],
            'religion' => $validated['religion'] ?? null,
            'nationality' => $validated['nationality'] ?? null,
            'guardian_mobile' => $validated['guardian_mobile'],
            'nid' => $validated['nid'] ?? null,
            'photo_path' => $request->file('photo')?->store('forms/admissions/photo', 'public'),
            'nid_path' => $request->file('nid_image')?->store('forms/admissions/nid', 'public'),
            'signature_path' => $request->file('signature')?->store('forms/admissions/signature', 'public'),
            'status' => 'pending',
        ]);

        return redirect()->route('front.forms.admission')->with('success', 'Your admission application has been submitted successfully.');
    }
}

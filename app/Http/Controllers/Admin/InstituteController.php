<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institute;
use App\Models\InstituteBankInformation;
use App\Models\InstituteDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class InstituteController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('App/Institute/Index', [
            'institutes' => Institute::with(['detail', 'bankInformation'])->paginate(15),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('App/Institute/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:institutes,slug'],
            'phone' => ['nullable', 'regex:/^(013|014|015|016|017|018|019)\d{8}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'logo' => $request->hasFile('logo')
                ? ['nullable', 'image', 'mimes:jpeg,png,jpg,svg,webp', 'max:2048']
                : ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'detail' => ['nullable', 'array'],
            'bank' => ['nullable', 'array'],
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['name']);

        $institute = Institute::create($validated);

        if ($request->hasFile('logo')) {
            $institute->update(['logo' => $this->storeLogo($request->file('logo'), $institute)]);
        }

        if ($request->filled('detail')) {
            InstituteDetail::create(['institute_id' => $institute->id, ...$request->input('detail')]);
        }

        if ($request->filled('bank')) {
            InstituteBankInformation::create(['institute_id' => $institute->id, ...$request->input('bank')]);
        }

        return redirect()->route('app.institute.index')->with('success', 'Institute created successfully.');
    }

    public function show(Institute $institute): Response
    {
        $institute->load(['detail', 'bankInformation', 'legalDocuments']);

        return Inertia::render('App/Institute/Show', [
            'institute' => $institute,
        ]);
    }

    public function edit(Institute $institute): Response
    {
        $institute->load(['detail', 'bankInformation']);

        return Inertia::render('App/Institute/Edit', [
            'institute' => $institute,
        ]);
    }

    public function update(Request $request, Institute $institute): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:institutes,slug,'.$institute->id],
            'phone' => ['nullable', 'regex:/^(013|014|015|016|017|018|019)\d{8}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'logo' => $request->hasFile('logo')
                ? ['nullable', 'image', 'mimes:jpeg,png,jpg,svg,webp', 'max:2048']
                : ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'detail' => ['nullable', 'array'],
            'bank' => ['nullable', 'array'],
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['name']);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $this->storeLogo($request->file('logo'), $institute);
        } elseif (! $request->filled('logo')) {
            unset($validated['logo']);
        }

        $institute->update($validated);

        if ($request->filled('detail')) {
            $institute->detail()->updateOrCreate(['institute_id' => $institute->id], $request->input('detail'));
        }

        if ($request->filled('bank')) {
            $institute->bankInformation()->updateOrCreate(['institute_id' => $institute->id], $request->input('bank'));
        }

        return redirect()->route('app.institute.index')->with('success', 'Institute updated successfully.');
    }

    public function destroy(Institute $institute): RedirectResponse
    {
        $institute->delete();

        return redirect()->route('app.institute.index')->with('success', 'Institute deleted successfully.');
    }

    private function storeLogo(UploadedFile $file, Institute $institute): string
    {
        $directory = public_path('uploads/institute');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        if ($institute->logo) {
            $oldPath = public_path(ltrim($institute->logo, '/'));
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $filename = 'institute-'.$institute->id.'-'.Str::random(10).'.'.$file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return '/uploads/institute/'.$filename;
    }
}

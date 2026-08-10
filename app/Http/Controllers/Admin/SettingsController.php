<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('App/Settings/Index', [
            'settings' => Setting::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'settings' => ['nullable', 'array'],
            'settings.*.id' => ['nullable', 'integer'],
            'settings.*.name' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9_]+$/'],
            'settings.*.value' => ['nullable', 'string'],
            'settings.*.removed' => ['sometimes', 'boolean'],
            'logo' => ['nullable', 'file', 'mimes:jpeg,png,jpg,svg,webp', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:jpeg,png,jpg,svg,webp,ico', 'max:512'],
        ]);

        $submitted = array_values($validated['settings'] ?? []);

        $submittedNames = array_map('strtolower', array_column($submitted, 'name'));

        if (count($submittedNames) !== count(array_unique($submittedNames))) {
            return back()->withErrors(['settings' => 'Setting names must be unique.']);
        }

        foreach ($submitted as $item) {
            if (! empty($item['removed'])) {
                Setting::where('name', $item['name'])->delete();

                continue;
            }

            Setting::updateOrCreate(
                ['name' => $item['name']],
                ['value' => $item['value'] ?? ''],
            );
        }

        if ($request->hasFile('logo')) {
            Setting::updateOrCreate(['name' => 'site_logo'], ['value' => $this->storeBrandingFile($request->file('logo'), 'logo')]);
        }

        if ($request->hasFile('favicon')) {
            Setting::updateOrCreate(['name' => 'site_favicon'], ['value' => $this->storeBrandingFile($request->file('favicon'), 'favicon')]);
        }

        return redirect()->route('app.settings.index')->with('success', 'Settings updated successfully.');
    }

    private function storeBrandingFile(UploadedFile $file, string $key): string
    {
        $settingName = 'site_'.($key === 'logo' ? 'logo' : 'favicon');

        $directory = public_path('uploads/settings');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $current = Setting::where('name', $settingName)->value('value');

        if ($current) {
            $oldPath = public_path(ltrim($current, '/'));
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $filename = $key.'-'.Str::random(10).'.'.$file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return '/uploads/settings/'.$filename;
    }
}

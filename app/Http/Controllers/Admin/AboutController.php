<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class AboutController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('App/Web/About/Index', [
            'abouts' => About::when($request->search, fn ($q) => $q->where('title', 'like', "%{$request->search}%"))
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->only(['search']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('App/Web/About/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,svg,webp', 'max:2048'],
        ]);

        $about = About::create($validated);

        if ($request->hasFile('image')) {
            $about->update(['image' => $this->storeImage($request->file('image'), $about)]);
        }

        return redirect()->route('app.web.about.index')->with('success', 'About content created successfully.');
    }

    public function edit(About $about): Response
    {
        return Inertia::render('App/Web/About/Edit', [
            'about' => $about,
        ]);
    }

    public function update(Request $request, About $about): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,svg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeImage($request->file('image'), $about);
        }

        $about->update($validated);

        return redirect()->route('app.web.about.index')->with('success', 'About content updated successfully.');
    }

    public function destroy(About $about): RedirectResponse
    {
        $about->delete();

        return redirect()->route('app.web.about.index')->with('success', 'About content deleted successfully.');
    }

    private function storeImage(UploadedFile $file, ?About $about = null): string
    {
        $directory = public_path('uploads/hero');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        if ($about?->image) {
            $oldPath = public_path(ltrim($about->image, '/'));
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $filename = 'about-'.($about?->id ?? uniqid()).'-'.Str::random(10).'.'.$file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return '/uploads/hero/'.$filename;
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class GalleryController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('App/Web/Gallery/Index', [
            'galleries' => Gallery::with('category')
                ->when($request->search, fn ($q) => $q->where('title', 'like', "%{$request->search}%"))
                ->orderByDesc('created_at')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->only(['search']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('App/Web/Gallery/Create', [
            'categories' => GalleryCategory::all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,svg,webp'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:gallery_categories,id'],
        ]);

        $validated['image'] = $this->storeImage($request->file('image'));

        Gallery::create($validated);

        return redirect()->route('app.web.gallery.index')->with('success', 'Gallery image added successfully.');
    }

    public function edit(Gallery $gallery): Response
    {
        return Inertia::render('App/Web/Gallery/Edit', [
            'gallery' => $gallery,
            'categories' => GalleryCategory::all(),
        ]);
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,svg,webp'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:gallery_categories,id'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeImage($request->file('image'));
        } else {
            unset($validated['image']);
        }

        $gallery->update($validated);

        return redirect()->route('app.web.gallery.index')->with('success', 'Gallery image updated successfully.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $gallery->delete();

        return redirect()->route('app.web.gallery.index')->with('success', 'Gallery image deleted successfully.');
    }

    private function storeImage(UploadedFile $file): string
    {
        $directory = public_path('uploads/hero');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = 'gallery-'.uniqid().'-'.Str::random(10).'.'.$file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return '/uploads/hero/'.$filename;
    }
}

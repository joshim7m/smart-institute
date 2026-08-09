<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class GalleryCategoryController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('App/Web/GalleryCategories/Index', [
            'categories' => GalleryCategory::withCount('galleries')
                ->when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%"))
                ->orderBy('name')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->only(['search']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('App/Web/GalleryCategories/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        GalleryCategory::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()->route('app.web.gallery-categories.index')->with('success', 'Gallery category created successfully.');
    }

    public function edit(GalleryCategory $gallery_category): Response
    {
        return Inertia::render('App/Web/GalleryCategories/Edit', [
            'category' => $gallery_category,
        ]);
    }

    public function update(Request $request, GalleryCategory $gallery_category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $gallery_category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()->route('app.web.gallery-categories.index')->with('success', 'Gallery category updated successfully.');
    }

    public function destroy(GalleryCategory $gallery_category): RedirectResponse
    {
        $gallery_category->delete();

        return redirect()->route('app.web.gallery-categories.index')->with('success', 'Gallery category deleted successfully.');
    }
}

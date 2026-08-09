<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HeroSliderController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('App/Web/Hero/Index', [
            'sliders' => HeroSlider::when($request->search, fn ($q) => $q->where('title', 'like', "%{$request->search}%"))
                ->orderBy('sort_order')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->only(['search']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('App/Web/Hero/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['required', 'string', 'max:255'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active', true);

        HeroSlider::create($validated);

        return redirect()->route('app.web.hero.index')->with('success', 'Hero slider created successfully.');
    }

    public function edit(HeroSlider $hero): Response
    {
        return Inertia::render('App/Web/Hero/Edit', [
            'slider' => $hero,
        ]);
    }

    public function update(Request $request, HeroSlider $hero): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['required', 'string', 'max:255'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active', true);

        $hero->update($validated);

        return redirect()->route('app.web.hero.index')->with('success', 'Hero slider updated successfully.');
    }

    public function destroy(HeroSlider $hero): RedirectResponse
    {
        $hero->delete();

        return redirect()->route('app.web.hero.index')->with('success', 'Hero slider deleted successfully.');
    }
}

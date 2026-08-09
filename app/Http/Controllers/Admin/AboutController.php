<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
            'image' => ['nullable', 'string', 'max:255'],
        ]);

        About::create($validated);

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
            'image' => ['nullable', 'string', 'max:255'],
        ]);

        $about->update($validated);

        return redirect()->route('app.web.about.index')->with('success', 'About content updated successfully.');
    }

    public function destroy(About $about): RedirectResponse
    {
        $about->delete();

        return redirect()->route('app.web.about.index')->with('success', 'About content deleted successfully.');
    }
}

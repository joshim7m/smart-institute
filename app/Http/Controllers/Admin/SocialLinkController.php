<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialLinkSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SocialLinkController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('App/Web/SocialLinks/Index', [
            'links' => SocialLinkSetting::when($request->search, fn ($q) => $q->where('platform', 'like', "%{$request->search}%"))
                ->orderBy('platform')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->only(['search']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('App/Web/SocialLinks/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'platform' => ['required', 'string', 'max:100'],
            'url' => ['required', 'url', 'max:255'],
            'icon' => ['nullable', 'string', 'max:100'],
        ]);

        SocialLinkSetting::create($validated);

        return redirect()->route('app.web.social-links.index')->with('success', 'Social link added successfully.');
    }

    public function destroy(SocialLinkSetting $social_link): RedirectResponse
    {
        $social_link->delete();

        return redirect()->route('app.web.social-links.index')->with('success', 'Social link deleted successfully.');
    }
}

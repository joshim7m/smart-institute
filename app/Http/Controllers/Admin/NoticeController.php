<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class NoticeController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('App/Web/Notice/Index', [
            'notices' => Notice::when($request->search, fn ($q) => $q->where('title', 'like', "%{$request->search}%"))
                ->orderByDesc('published_date')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->only(['search']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('App/Web/Notice/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:notices,slug'],
            'description' => ['nullable', 'string'],
            'published_date' => ['nullable', 'date'],
            'is_active' => ['boolean'],
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        $validated['is_active'] = $request->boolean('is_active', true);

        Notice::create($validated);

        return redirect()->route('app.web.notice.index')->with('success', 'Notice created successfully.');
    }

    public function edit(Notice $notice): Response
    {
        return Inertia::render('App/Web/Notice/Edit', [
            'notice' => $notice,
        ]);
    }

    public function update(Request $request, Notice $notice): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:notices,slug,'.$notice->id],
            'description' => ['nullable', 'string'],
            'published_date' => ['nullable', 'date'],
            'is_active' => ['boolean'],
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $notice->update($validated);

        return redirect()->route('app.web.notice.index')->with('success', 'Notice updated successfully.');
    }

    public function destroy(Notice $notice): RedirectResponse
    {
        $notice->delete();

        return redirect()->route('app.web.notice.index')->with('success', 'Notice deleted successfully.');
    }
}

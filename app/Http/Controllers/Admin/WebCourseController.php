<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebCourse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class WebCourseController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('App/Web/Courses/Index', [
            'courses' => WebCourse::when($request->search, fn ($q) => $q->where('title', 'like', "%{$request->search}%"))
                ->orderByDesc('created_at')
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->only(['search']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('App/Web/Courses/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:courses,slug'],
            'description' => ['nullable', 'string'],
            'duration' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        $validated['is_active'] = $request->boolean('is_active', true);

        WebCourse::create($validated);

        return redirect()->route('app.web.courses.index')->with('success', 'Course created successfully.');
    }

    public function edit(WebCourse $course): Response
    {
        return Inertia::render('App/Web/Courses/Edit', [
            'course' => $course,
        ]);
    }

    public function update(Request $request, WebCourse $course): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:courses,slug,'.$course->id],
            'description' => ['nullable', 'string'],
            'duration' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $course->update($validated);

        return redirect()->route('app.web.courses.index')->with('success', 'Course updated successfully.');
    }

    public function destroy(WebCourse $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('app.web.courses.index')->with('success', 'Course deleted successfully.');
    }
}

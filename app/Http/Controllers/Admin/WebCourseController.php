<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseModule;
use App\Models\WebCourse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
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
            'level' => ['nullable', 'string', 'max:100'],
            'cycle' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,svg,webp'],
            'is_active' => ['boolean'],
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $course = WebCourse::create($validated);

        if ($request->hasFile('image')) {
            $course->update(['image' => $this->storeImage($request->file('image'), $course)]);
        }

        return redirect()->route('app.web.courses.index')->with('success', 'Course created successfully.');
    }

    public function edit(WebCourse $course): Response
    {
        $course->load('modules.topics');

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
            'level' => ['nullable', 'string', 'max:100'],
            'cycle' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,svg,webp'],
            'is_active' => ['boolean'],
            'modules' => ['nullable', 'array'],
            'modules.*.title' => ['nullable', 'string', 'max:255'],
            'modules.*.topics' => ['nullable', 'array'],
            'modules.*.topics.*.title' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeImage($request->file('image'), $course);
        } else {
            unset($validated['image']);
        }

        $course->update($validated);

        $this->syncOutline($course, $request->input('modules', []));

        return redirect()->route('app.web.courses.index')->with('success', 'Course updated successfully.');
    }

    private function syncOutline(WebCourse $course, array $modules): void
    {
        DB::transaction(function () use ($course, $modules) {
            $course->modules()->delete();

            foreach (array_values(array_filter($modules ?? [], fn ($m) => ! empty(trim($m['title'] ?? '')))) as $i => $module) {
                $moduleModel = CourseModule::create([
                    'course_id' => $course->id,
                    'title' => $module['title'],
                    'sort_order' => $i,
                ]);

                $topics = array_values(array_filter($module['topics'] ?? [], fn ($t) => ! empty(trim($t['title'] ?? ''))));
                foreach ($topics as $j => $topic) {
                    $moduleModel->topics()->create([
                        'title' => $topic['title'],
                        'sort_order' => $j,
                    ]);
                }
            }
        });
    }

    public function destroy(WebCourse $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('app.web.courses.index')->with('success', 'Course deleted successfully.');
    }

    private function storeImage(UploadedFile $file, ?WebCourse $course = null): string
    {
        $directory = public_path('uploads/hero');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        if ($course?->image) {
            $oldPath = public_path(ltrim($course->image, '/'));
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $filename = 'course-'.($course?->id ?? uniqid()).'-'.Str::random(10).'.'.$file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return '/uploads/hero/'.$filename;
    }
}

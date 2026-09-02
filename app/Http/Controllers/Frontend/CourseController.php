<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\WebCourse;
use Inertia\Inertia;
use Inertia\Response;

class CourseController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Courses', [
            'courses' => WebCourse::where('is_active', true)->paginate(12),
        ]);
    }

    public function show(WebCourse $course): Response
    {
        abort_unless($course->is_active, 404);

        $course->load('modules.topics');

        return Inertia::render('Courses/Show', [
            'course' => $course,
            'related' => WebCourse::where('is_active', true)->whereKeyNot($course->id)->limit(3)->get(),
        ]);
    }
}

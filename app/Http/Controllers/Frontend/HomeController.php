<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Event;
use App\Models\HeroSlider;
use App\Models\Notice;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Trade;
use App\Models\Trainer;
use App\Models\WebCourse;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $institute = Setting::profile();

        return Inertia::render('Home', [
            'sliders' => HeroSlider::where('is_active', true)->orderBy('sort_order')->get(),
            'trades' => Trade::where('is_active', true)->limit(6)->get(),
            'courses' => WebCourse::where('is_active', true)->withCount('modules')->get(),
            'about' => About::first(),
            'institute' => $institute,
            'notices' => Notice::where('is_active', true)->latest('published_date')->limit(5)->get(),
            'events' => Event::where('is_active', true)->where('date', '>=', now()->startOfDay())->latest('date')->limit(3)->get(),
            'stats' => [
                'trades' => Trade::where('is_active', true)->count(),
                'trainers' => Trainer::where('is_active', true)->count(),
                'students' => Student::where('is_active', true)->count(),
                'established' => $institute['detail']['established_date'] ? substr($institute['detail']['established_date'], 0, 4) : null,
            ],
        ]);
    }
}

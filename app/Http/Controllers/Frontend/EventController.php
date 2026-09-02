<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Inertia\Inertia;
use Inertia\Response;

class EventController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Events', [
            'upcoming' => Event::where('is_active', true)->where('date', '>=', now()->startOfDay())->latest('date')->paginate(6),
            'past' => Event::where('is_active', true)->where('date', '<', now()->startOfDay())->latest('date')->limit(4)->get(),
        ]);
    }
}

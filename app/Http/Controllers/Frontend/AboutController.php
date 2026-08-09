<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Institute;
use App\Models\Trade;
use Inertia\Inertia;
use Inertia\Response;

class AboutController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('About', [
            'about' => About::first(),
            'institute' => Institute::with('detail')->first(),
            'trades' => Trade::where('is_active', true)->limit(8)->get(),
        ]);
    }
}

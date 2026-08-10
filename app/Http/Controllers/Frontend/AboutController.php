<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Setting;
use App\Models\Trade;
use Inertia\Inertia;
use Inertia\Response;

class AboutController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('About', [
            'about' => About::first(),
            'institute' => Setting::profile(),
            'trades' => Trade::where('is_active', true)->limit(8)->get(),
        ]);
    }
}

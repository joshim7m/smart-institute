<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Institute;
use App\Models\SocialLinkSetting;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Contact', [
            'institute' => Institute::with('detail')->first(),
            'socialLinks' => SocialLinkSetting::all(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use Inertia\Inertia;
use Inertia\Response;

class NoticeController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Notice', [
            'notices' => Notice::where('is_active', true)
                ->latest('published_date')
                ->paginate(12)
                ->withQueryString(),
        ]);
    }
}

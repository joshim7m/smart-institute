<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use Inertia\Inertia;
use Inertia\Response;

class GalleryController extends Controller
{
    public function index(): Response
    {
        $category = request('category');

        return Inertia::render('Gallery', [
            'categories' => GalleryCategory::withCount('galleries')->get(),
            'photos' => Gallery::with('category')
                ->when($category, fn ($q) => $q->where('category_id', $category))
                ->orderByDesc('created_at')
                ->paginate(18)
                ->withQueryString(),
        ]);
    }
}

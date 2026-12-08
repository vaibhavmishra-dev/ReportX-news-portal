<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = News::with('category')
            ->where('is_published', true);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $news = $query->orderByDesc('is_pinned')
              ->latest()
              ->paginate(9)
              ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('home', compact('news', 'categories'));
    }
}

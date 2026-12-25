<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $term = trim((string) $request->query('q', ''));

        $news = News::published()
            ->search($term)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        return view('news.index', compact('news', 'term'));
    }

    public function show(News $news): View
    {
        abort_unless($news->isPublished(), 404);

        $related = News::published()
            ->whereKeyNot($news->getKey())
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('news.show', compact('news', 'related'));
    }
}

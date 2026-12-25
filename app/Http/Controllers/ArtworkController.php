<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArtworkController extends Controller
{
    public function index(Request $request): View
    {
        $term = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', '');

        if (! in_array($category, Artwork::CATEGORIES, true)) {
            $category = '';
        }

        $artworks = Artwork::published()
            ->search($term)
            ->category($category)
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        $categories = Artwork::CATEGORIES;

        return view('artworks.index', compact('artworks', 'categories', 'term', 'category'));
    }

    public function show(Artwork $artwork): View
    {
        abort_unless($artwork->isPublished(), 404);

        $related = Artwork::published()
            ->whereKeyNot($artwork->getKey())
            ->where('category', $artwork->category)
            ->latest('id')
            ->limit(3)
            ->get();

        return view('artworks.show', compact('artwork', 'related'));
    }
}

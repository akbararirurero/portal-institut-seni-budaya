<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExhibitionController extends Controller
{
    public function index(Request $request): View
    {
        $term = trim((string) $request->query('q', ''));
        $status = strtolower((string) $request->query('status', ''));

        if (! in_array($status, Exhibition::TIME_STATUSES, true)) {
            $status = '';
        }

        $exhibitions = Exhibition::published()
            ->search($term)
            ->timeStatus($status)
            ->orderBy('start_date')
            ->paginate(9)
            ->withQueryString();

        return view('exhibitions.index', compact('exhibitions', 'term', 'status'));
    }

    public function show(Exhibition $exhibition): View
    {
        abort_unless($exhibition->isPublished(), 404);

        $related = Exhibition::published()
            ->whereKeyNot($exhibition->getKey())
            ->orderBy('start_date')
            ->limit(3)
            ->get();

        return view('exhibitions.show', compact('exhibition', 'related'));
    }
}

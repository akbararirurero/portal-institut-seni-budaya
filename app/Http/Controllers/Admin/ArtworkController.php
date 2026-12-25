<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArtworkRequest;
use App\Models\Artwork;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArtworkController extends Controller
{
    public function index(Request $request): View
    {
        $term = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $category = (string) $request->query('category', '');

        $artworks = Artwork::query()
            ->search($term)
            ->when(in_array($status, Artwork::STATUSES, true), fn ($query) => $query->where('status', $status))
            ->category(in_array($category, Artwork::CATEGORIES, true) ? $category : null)
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        $categories = Artwork::CATEGORIES;

        return view('admin.artworks.index', compact('artworks', 'categories', 'term', 'status', 'category'));
    }

    public function create(): View
    {
        $artwork = new Artwork([
            'status' => 'published',
            'year' => now()->year,
        ]);

        $categories = Artwork::CATEGORIES;

        return view('admin.artworks.create', compact('artwork', 'categories'));
    }

    public function store(ArtworkRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = Media::store($request->file('image'), 'artworks');
        }

        $artwork = Artwork::create($data);

        return redirect()->route('admin.artworks.show', $artwork)->with('success', 'Karya seni berhasil ditambahkan.');
    }

    public function show(Artwork $artwork): View
    {
        return view('admin.artworks.show', compact('artwork'));
    }

    public function edit(Artwork $artwork): View
    {
        $categories = Artwork::CATEGORIES;

        return view('admin.artworks.edit', compact('artwork', 'categories'));
    }

    public function update(ArtworkRequest $request, Artwork $artwork): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = Media::store($request->file('image'), 'artworks', $artwork->image);
        } else {
            unset($data['image']);
        }

        $artwork->update($data);

        return redirect()->route('admin.artworks.show', $artwork)->with('success', 'Karya seni berhasil diperbarui.');
    }

    public function destroy(Artwork $artwork): RedirectResponse
    {
        Media::delete($artwork->image);
        $artwork->delete();

        return redirect()->route('admin.artworks.index')->with('success', 'Karya seni berhasil dihapus.');
    }
}

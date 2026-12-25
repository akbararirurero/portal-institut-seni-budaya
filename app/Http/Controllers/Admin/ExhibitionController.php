<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ExhibitionRequest;
use App\Models\Exhibition;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExhibitionController extends Controller
{
    public function index(Request $request): View
    {
        $term = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $exhibitions = Exhibition::query()
            ->search($term)
            ->when(in_array($status, Exhibition::STATUSES, true), fn ($query) => $query->where('status', $status))
            ->orderByDesc('start_date')
            ->paginate(8)
            ->withQueryString();

        return view('admin.exhibitions.index', compact('exhibitions', 'term', 'status'));
    }

    public function create(): View
    {
        $exhibition = new Exhibition([
            'status' => 'draft',
            'start_date' => now()->addWeek()->toDateString(),
            'end_date' => now()->addWeeks(2)->toDateString(),
        ]);

        return view('admin.exhibitions.create', compact('exhibition'));
    }

    public function store(ExhibitionRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('poster')) {
            $data['poster'] = Media::store($request->file('poster'), 'exhibitions');
        }

        $exhibition = Exhibition::create($data);

        return redirect()->route('admin.exhibitions.show', $exhibition)->with('success', 'Agenda pameran berhasil ditambahkan.');
    }

    public function show(Exhibition $exhibition): View
    {
        return view('admin.exhibitions.show', compact('exhibition'));
    }

    public function edit(Exhibition $exhibition): View
    {
        return view('admin.exhibitions.edit', compact('exhibition'));
    }

    public function update(ExhibitionRequest $request, Exhibition $exhibition): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('poster')) {
            $data['poster'] = Media::store($request->file('poster'), 'exhibitions', $exhibition->poster);
        } else {
            unset($data['poster']);
        }

        $exhibition->update($data);

        return redirect()->route('admin.exhibitions.show', $exhibition)->with('success', 'Agenda pameran berhasil diperbarui.');
    }

    public function destroy(Exhibition $exhibition): RedirectResponse
    {
        Media::delete($exhibition->poster);
        $exhibition->delete();

        return redirect()->route('admin.exhibitions.index')->with('success', 'Agenda pameran berhasil dihapus.');
    }
}

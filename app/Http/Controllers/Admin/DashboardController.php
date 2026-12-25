<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'artworks' => Artwork::count(),
            'artworks_published' => Artwork::published()->count(),
            'exhibitions' => Exhibition::count(),
            'exhibitions_published' => Exhibition::published()->count(),
            'news' => News::count(),
            'news_published' => News::published()->count(),
            'announcements' => Announcement::count(),
            'study_programs' => StudyProgram::count(),
            'facilities' => Facility::count(),
            'users' => User::count(),
        ];

        $recentArtworks = Artwork::query()->latest('id')->limit(5)->get();
        $recentExhibitions = Exhibition::latest()->limit(5)->get();
        $upcomingExhibitions = Exhibition::published()
            ->whereDate('end_date', '>=', now()->toDateString())
            ->orderBy('start_date')
            ->limit(4)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentArtworks', 'recentExhibitions', 'upcomingExhibitions'));
    }
}

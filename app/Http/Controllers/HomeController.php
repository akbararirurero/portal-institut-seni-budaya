<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteProfile;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $profile = SiteProfile::current();

        $latestNews = News::published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $announcements = Announcement::published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        $featuredArtworks = Artwork::published()
            ->latest('id')
            ->limit(4)
            ->get();

        $upcomingExhibitions = Exhibition::published()
            ->whereDate('end_date', '>=', now()->toDateString())
            ->orderBy('start_date')
            ->limit(3)
            ->get();

        $studyPrograms = StudyProgram::query()->orderBy('name')->limit(4)->get();

        $stats = [
            'artworks' => Artwork::published()->count(),
            'exhibitions' => Exhibition::published()->count(),
            'study_programs' => StudyProgram::count(),
            'facilities' => Facility::count(),
        ];

        return view('home', compact(
            'profile',
            'latestNews',
            'announcements',
            'featuredArtworks',
            'upcomingExhibitions',
            'studyPrograms',
            'stats',
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\SiteProfile;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $profile = SiteProfile::current();

        return view('profile', compact('profile'));
    }
}

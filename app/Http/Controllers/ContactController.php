<?php

namespace App\Http\Controllers;

use App\Models\SiteProfile;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $profile = SiteProfile::current();

        return view('contact', compact('profile'));
    }
}

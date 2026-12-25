<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProfileRequest;
use App\Models\SiteProfile;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $profile = SiteProfile::current() ?? new SiteProfile([
            'institution_name' => 'Institut Seni dan Budaya',
        ]);

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(ProfileRequest $request): RedirectResponse
    {
        $profile = SiteProfile::current() ?? new SiteProfile;
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = Media::store($request->file('logo'), 'profile', $profile->logo);
        } else {
            unset($data['logo']);
        }

        $profile->fill($data)->save();

        return redirect()->route('admin.profile.edit')->with('success', 'Profil institusi berhasil diperbarui.');
    }
}

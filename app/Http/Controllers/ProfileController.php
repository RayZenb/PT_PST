<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\SiteSetting;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $profile = CompanyProfile::current();
        $siteSetting = SiteSetting::current();

        return view('public.profile', compact('profile', 'siteSetting'));
    }
}

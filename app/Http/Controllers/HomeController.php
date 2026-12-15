<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\SiteSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $siteSetting = SiteSetting::current();

        $latestNews = News::published()
            ->with('category')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('public.home', compact('siteSetting', 'latestNews'));
    }
}

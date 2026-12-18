<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\News;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'news_total' => News::count(),
            'news_published' => News::where('status', 'published')->count(),
            'news_draft' => News::where('status', 'draft')->count(),
            'categories_total' => Category::count(),
            'galleries_total' => Gallery::count(),
            'galleries_photo' => Gallery::where('type', 'photo')->count(),
            'galleries_video' => Gallery::where('type', 'video')->count(),
            'messages_total' => ContactMessage::count(),
            'messages_unread' => ContactMessage::unread()->count(),
            'users_total' => User::count(),
        ];

        $recentNews = News::query()
            ->with(['category', 'user'])
            ->latest('id')
            ->limit(5)
            ->get();

        $recentMessages = ContactMessage::query()
            ->latest('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentNews', 'recentMessages'));
    }
}

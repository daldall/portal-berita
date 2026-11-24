<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categories;
use App\Models\News;
use App\Models\Page;
use App\Models\Tag;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_news' => News::count(),
            'published_news' => News::where('status', 'published')->count(),
            'pending_news' => News::where('status', 'pending')->count(),
            'draft_news' => News::where('status', 'draft')->count(),
            'scheduled_news' => News::where('status', 'scheduled')->count(),
            'total_views' => News::sum('views'),
            'total_categories' => Categories::count(),
            'total_tags' => Tag::count(),
            'total_pages' => Page::count(),
            'total_users' => User::count(),
        ];

        $pendingArticles = News::with(['category', 'author'])
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        $recentNews = News::with(['category', 'author'])
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentNews', 'pendingArticles'));
    }
}

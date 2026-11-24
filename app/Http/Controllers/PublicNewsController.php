<?php

namespace App\Http\Controllers;

use App\Models\AdSlot;
use App\Models\Categories;
use App\Models\News;
use App\Models\Page;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Response;

class PublicNewsController extends Controller
{
    /**
     * Homepage with editorial broadsheet grid and caching.
     */
    public function home()
    {
        $leadArticle = Cache::remember('home_lead_article', 3600, function () {
            return News::published()
                ->with(['category', 'author.profile', 'tags'])
                ->latest('published_at')
                ->first();
        });

        $leadId = $leadArticle?->id ?? 0;

        $wireArticles = Cache::remember('home_wire_articles', 3600, function () use ($leadId) {
            return News::published()
                ->with(['category', 'author.profile'])
                ->where('id', '!=', $leadId)
                ->latest('published_at')
                ->limit(4)
                ->get();
        });

        $popularArticles = Cache::remember('home_popular_articles', 3600, function () {
            return News::popular(5)
                ->with(['category', 'author.profile'])
                ->get();
        });

        $categories = Cache::remember('site_active_categories', 3600, function () {
            return Categories::withCount(['news' => function ($q) {
                $q->published();
            }])->get();
        });

        // Group recent articles by category for broadsheet sections
        $categorySections = Cache::remember('home_categories_articles', 3600, function () {
            $cats = Categories::all();
            $sections = [];
            foreach ($cats as $cat) {
                $news = News::published()
                    ->with(['author.profile', 'category'])
                    ->where('category_id', $cat->id)
                    ->latest('published_at')
                    ->limit(3)
                    ->get();
                if ($news->isNotEmpty()) {
                    $sections[] = [
                        'category' => $cat,
                        'articles' => $news,
                    ];
                }
            }
            return $sections;
        });

        $headerAd = AdSlot::getSlot('header_leaderboard');

        return view('welcome', compact(
            'leadArticle',
            'wireArticles',
            'popularArticles',
            'categories',
            'categorySections',
            'headerAd'
        ));
    }

    /**
     * Article detail page with E-E-A-T author details and structured data.
     */
    public function show($slug)
    {
        $query = News::with([
            'category',
            'author.profile',
            'tags',
            'comments' => function ($q) {
                $q->latest()->with('user.profile');
            },
        ])->where('slug', $slug);

        // Allow previewing draft if author or admin
        if (!auth()->check() || !auth()->user()->isEditor()) {
            $query->published();
        }

        $news = $query->firstOrFail();

        // Increment views counter
        $news->increment('views');

        // Fetch related articles
        $relatedArticles = News::published()
            ->with(['category', 'author.profile'])
            ->where('category_id', $news->category_id)
            ->where('id', '!=', $news->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        $headerAd = AdSlot::getSlot('header_leaderboard');
        $inArticleAd1 = AdSlot::getSlot('in_article_1');
        $inArticleAd2 = AdSlot::getSlot('in_article_2');
        $sidebarAd = AdSlot::getSlot('sidebar_sticky');

        return view('detail', compact(
            'news',
            'relatedArticles',
            'headerAd',
            'inArticleAd1',
            'inArticleAd2',
            'sidebarAd'
        ));
    }

    /**
     * Backward compatibility redirect for old /news/detail/{id} URLs.
     */
    public function legacyDetail($id)
    {
        $news = News::find($id);
        if ($news && $news->slug) {
            return redirect()->route('news.show', $news->slug, 301);
        }
        return redirect()->route('home');
    }

    /**
     * Category archive.
     */
    public function category($slug)
    {
        // Backward compatibility if ID is passed
        if (is_numeric($slug)) {
            $cat = Categories::find($slug);
            if ($cat && $cat->slug) {
                return redirect()->route('category.archive', $cat->slug, 301);
            }
        }

        $category = Categories::where('slug', $slug)->firstOrFail();

        $articles = News::published()
            ->with(['category', 'author.profile', 'tags'])
            ->where('category_id', $category->id)
            ->latest('published_at')
            ->paginate(9);

        $categories = Categories::all();
        $headerAd = AdSlot::getSlot('header_leaderboard');
        $sidebarAd = AdSlot::getSlot('sidebar_sticky');

        return view('category.archive', compact('category', 'articles', 'categories', 'headerAd', 'sidebarAd'));
    }

    /**
     * Tag archive.
     */
    public function tag($slug)
    {
        $tag = Tag::where('slug', $slug)->firstOrFail();

        $articles = $tag->news()
            ->published()
            ->with(['category', 'author.profile', 'tags'])
            ->latest('published_at')
            ->paginate(9);

        $categories = Categories::all();
        $headerAd = AdSlot::getSlot('header_leaderboard');
        $sidebarAd = AdSlot::getSlot('sidebar_sticky');

        return view('tag.archive', compact('tag', 'articles', 'categories', 'headerAd', 'sidebarAd'));
    }

    /**
     * Search news articles.
     */
    public function search(Request $request)
    {
        $keyword = trim($request->input('q', ''));

        $articles = collect();
        if (!empty($keyword)) {
            $articles = News::published()
                ->with(['category', 'author.profile', 'tags'])
                ->where(function ($q) use ($keyword) {
                    $q->where('title', 'LIKE', "%{$keyword}%")
                      ->orWhere('content', 'LIKE', "%{$keyword}%")
                      ->orWhere('meta_description', 'LIKE', "%{$keyword}%");
                })
                ->latest('published_at')
                ->paginate(9)
                ->withQueryString();
        }

        $categories = Categories::all();
        $headerAd = AdSlot::getSlot('header_leaderboard');

        return view('search', compact('keyword', 'articles', 'categories', 'headerAd'));
    }

    /**
     * Static page view (About, Contact, Privacy, Editorial).
     */
    public function page($slug)
    {
        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $headerAd = AdSlot::getSlot('header_leaderboard');

        return view('page.show', compact('page', 'headerAd'));
    }

    /**
     * Dynamic sitemap.xml.
     */
    public function sitemap()
    {
        $articles = News::published()->latest('published_at')->get();
        $categories = Categories::all();
        $pages = Page::where('is_published', true)->get();

        $xml = view('sitemap', compact('articles', 'categories', 'pages'))->render();

        return Response::make($xml, 200, [
            'Content-Type' => 'text/xml',
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContributorNewsRequest;
use App\Http\Requests\UpdateContributorNewsRequest;
use App\Models\Categories;
use App\Models\News;
use App\Models\Tag;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ContributorNewsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * List user's own submitted articles.
     */
    public function index()
    {
        $articles = News::with(['category', 'tags'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('contributor.index', compact('articles'));
    }

    /**
     * Form to write and submit a new article.
     */
    public function create()
    {
        $categories = Categories::all();
        $tags = Tag::all();

        return view('contributor.create', compact('categories', 'tags'));
    }

    /**
     * Store submitted article with 'pending' status waiting for admin approval.
     */
    public function store(StoreContributorNewsRequest $request)
    {
        $validated = $request->validated();

        if ($request->filled('new_category')) {
            $catName = trim($request->new_category);
            $category = Categories::firstOrCreate(
                ['slug' => Str::slug($catName)],
                ['name' => $catName, 'description' => 'Rubrik berita ' . $catName]
            );
            $validated['category_id'] = $category->id;
        }
        unset($validated['new_category']);

        // Convert thumbnail to WebP
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = ImageService::uploadAsWebp($request->file('thumbnail'));
        }

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending'; // Always pending review for regular contributors
        $validated['published_at'] = null;
        $validated['slug'] = Str::slug($validated['title']);

        $tagsInput = $validated['tags'] ?? [];
        if (!empty($validated['custom_tags'])) {
            $customItems = explode(',', $validated['custom_tags']);
            foreach ($customItems as $item) {
                $trimmedItem = trim($item);
                if (!empty($trimmedItem)) {
                    $tagsInput[] = $trimmedItem;
                }
            }
        }
        unset($validated['tags'], $validated['custom_tags']);

        $news = News::create($validated);

        // Sync or create tags
        $tagIds = [];
        foreach ($tagsInput as $tagName) {
            $trimmed = trim($tagName);
            if (!empty($trimmed)) {
                $tag = Tag::firstOrCreate(
                    ['slug' => Str::slug($trimmed)],
                    ['name' => $trimmed]
                );
                $tagIds[] = $tag->id;
            }
        }
        $news->tags()->sync($tagIds);

        return redirect()->route('contributor.news.index')
            ->with('success', 'Naskah artikel Anda berhasil dikirim dan saat ini sedang menunggu peninjauan serta persetujuan dari tim redaksi.');
    }

    /**
     * Edit own submitted article.
     */
    public function edit($id)
    {
        $news = News::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $categories = Categories::all();
        $tags = Tag::all();

        return view('contributor.edit', compact('news', 'categories', 'tags'));
    }

    /**
     * Update own submitted article (resets status to 'pending' if it was draft or modified).
     */
    public function update(UpdateContributorNewsRequest $request, $id)
    {
        $news = News::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $validated = $request->validated();

        if ($request->filled('new_category')) {
            $catName = trim($request->new_category);
            $category = Categories::firstOrCreate(
                ['slug' => Str::slug($catName)],
                ['name' => $catName, 'description' => 'Rubrik berita ' . $catName]
            );
            $validated['category_id'] = $category->id;
        }
        unset($validated['new_category']);

        if ($request->hasFile('thumbnail')) {
            ImageService::delete($news->thumbnail);
            $validated['thumbnail'] = ImageService::uploadAsWebp($request->file('thumbnail'));
        } else {
            unset($validated['thumbnail']);
        }

        $validated['slug'] = Str::slug($validated['title']);
        $validated['status'] = 'pending'; // Re-review needed after edits

        $tagsInput = $validated['tags'] ?? [];
        if (!empty($validated['custom_tags'])) {
            $customItems = explode(',', $validated['custom_tags']);
            foreach ($customItems as $item) {
                $trimmedItem = trim($item);
                if (!empty($trimmedItem)) {
                    $tagsInput[] = $trimmedItem;
                }
            }
        }
        unset($validated['tags'], $validated['custom_tags']);

        $news->update($validated);

        $tagIds = [];
        foreach ($tagsInput as $tagName) {
            $trimmed = trim($tagName);
            if (!empty($trimmed)) {
                $tag = Tag::firstOrCreate(
                    ['slug' => Str::slug($trimmed)],
                    ['name' => $trimmed]
                );
                $tagIds[] = $tag->id;
            }
        }
        $news->tags()->sync($tagIds);

        return redirect()->route('contributor.news.index')
            ->with('success', 'Pembaruan naskah artikel Anda berhasil disimpan dan diajukan kembali untuk persetujuan admin.');
    }

    /**
     * Delete own submitted article.
     */
    public function destroy($id)
    {
        $news = News::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        ImageService::delete($news->thumbnail);
        $news->delete();

        return redirect()->route('contributor.news.index')
            ->with('success', 'Naskah artikel Anda telah dihapus.');
    }
}

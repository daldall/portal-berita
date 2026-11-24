<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNewsRequest;
use App\Http\Requests\UpdateNewsRequest;
use App\Models\Categories;
use App\Models\News;
use App\Models\Tag;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminNewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::with(['category', 'author', 'tags']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('title', 'LIKE', "%{$s}%");
        }

        $news = $query->latest()->paginate(15)->withQueryString();
        $categories = Categories::all();
        $pendingCount = News::where('status', 'pending')->count();

        return view('admin.news.index', compact('news', 'categories', 'pendingCount'));
    }

    public function create()
    {
        $categories = Categories::all();
        $tags = Tag::all();

        return view('admin.news.create', compact('categories', 'tags'));
    }

    public function store(StoreNewsRequest $request)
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

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = ImageService::uploadAsWebp($request->file('thumbnail'));
        }

        $validated['user_id'] = auth()->id();

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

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

        return redirect()->route('admin.news.index')
            ->with('success', 'Artikel berita berhasil disimpan.');
    }

    public function edit($id)
    {
        $news = News::with('tags')->findOrFail($id);
        $categories = Categories::all();
        $tags = Tag::all();

        return view('admin.news.edit', compact('news', 'categories', 'tags'));
    }

    public function update(UpdateNewsRequest $request, $id)
    {
        $news = News::findOrFail($id);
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

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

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

        return redirect()->route('admin.news.index')
            ->with('success', 'Artikel berita berhasil diperbarui.');
    }

    /**
     * Approve article submitted by a contributor.
     */
    public function approve($id)
    {
        $news = News::findOrFail($id);
        $news->status = 'published';
        if (empty($news->published_at)) {
            $news->published_at = now();
        }
        $news->save();

        return redirect()->back()
            ->with('success', "Artikel '{$news->title}' telah disetujui dan resmi diterbitkan.");
    }

    /**
     * Reject or return article to draft with reason.
     */
    public function reject($id)
    {
        $news = News::findOrFail($id);
        $news->status = 'draft';
        $news->save();

        return redirect()->back()
            ->with('success', "Artikel '{$news->title}' dikembalikan ke status draf / belum disetujui.");
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);
        ImageService::delete($news->thumbnail);
        $news->delete();

        return redirect()->route('admin.news.index')
            ->with('success', 'Artikel berita berhasil dihapus.');
    }
}

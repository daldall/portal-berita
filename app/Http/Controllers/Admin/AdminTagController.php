<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminTagController extends Controller
{
    public function index(Request $request)
    {
        $query = Tag::withCount('news');

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('slug', 'like', "%{$q}%");
            });
        }

        $tags = $query->orderBy('name')->paginate(30)->withQueryString();

        return view('admin.tags.index', compact('tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
        ]);

        $name = trim($request->name);
        $slug = Str::slug($name);

        if ($slug === '') {
            return redirect()->route('admin.tags.index')
                ->withErrors(['name' => 'Nama tagar harus mengandung karakter yang dapat dijadikan slug.']);
        }

        $existing = Tag::where('slug', $slug)->first();
        if ($existing) {
            return redirect()->route('admin.tags.index')
                ->withErrors(['name' => 'Tagar dengan nama atau slug tersebut sudah ada.']);
        }

        Tag::create([
            'name' => $name,
            'slug' => $slug,
        ]);

        return redirect()->route('admin.tags.index')
            ->with('success', 'Tagar berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $tag = Tag::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:50',
            'slug' => 'nullable|string|max:60|unique:tags,slug,' . $tag->id,
        ]);

        $name = trim($request->name);
        $slug = $request->filled('slug') ? Str::slug($request->slug) : Str::slug($name);

        $tag->update([
            'name' => $name,
            'slug' => $slug,
        ]);

        return redirect()->route('admin.tags.index')
            ->with('success', 'Tagar berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $tag = Tag::findOrFail($id);
        $tag->delete();

        return redirect()->route('admin.tags.index')
            ->with('success', 'Tagar berhasil dihapus.');
    }
}

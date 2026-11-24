<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store($newsId, Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $news = News::findOrFail($newsId);

        Comment::create([
            'content' => trim($request->input('content')),
            'user_id' => Auth::id(),
            'news_id' => $news->id,
        ]);

        return redirect()->back()->with('success', 'Komentar Anda berhasil dipublikasikan.');
    }
}

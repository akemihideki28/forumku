<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Thread $thread)
    {
        $request->validate([
            'body' => 'required|string',
        ]);

        Comment::create([
            'body' => $request->body,
            'user_id' => auth()->id(),
            'thread_id' => $thread->id,
        ]);

        return redirect()->route('forum.show', $thread)->with('success', 'Komentar berhasil ditambahkan!');
    }
}

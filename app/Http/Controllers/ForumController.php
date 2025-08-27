<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use App\Models\Category;
use Illuminate\Http\Request;

class ForumController extends Controller
{
    public function index()
    {
        $threads = Thread::with(['user', 'category'])->latest()->paginate(10);
        return view('forum.index', compact('threads'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('forum.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'body'        => 'required',
            'category_id' => 'required|exists:categories,id',
        ]);

        Thread::create([
            'title'       => $request->title,
            'body'        => $request->body,
            'category_id' => $request->category_id,
            'user_id'     => auth()->id(),
        ]);

        return redirect()->route('forum.index')->with('success', 'Thread berhasil dibuat!');
    }

    public function show(Thread $thread)
    {
        return view('forum.show', compact('thread'));
    }
}

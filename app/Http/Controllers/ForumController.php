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
        'body'        => 'nullable|string',
        'category_id' => 'required|exists:categories,id',
        'file'        => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xlsx,pptx|max:2048',
    ]);

    $data = [
        'title'       => $request->title,
        'body'        => $request->body,
        'category_id' => $request->category_id,
        'user_id'     => auth()->id(),
    ];

    // Simpan file kalau ada
    if ($request->hasFile('file')) {
        $path = $request->file('file')->store('threads', 'public');
        $data['file'] = $path;
    }

    Thread::create($data);

    return redirect()->route('forum.index')->with('success', 'Thread berhasil dibuat!');
}


    public function show(Thread $thread)
    {
        return view('forum.show', compact('thread'));
    }
}

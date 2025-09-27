<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function store(Thread $thread)
    {
        auth()->user()->favorites()->syncWithoutDetaching([$thread->id]);
        return back()->with('success', 'Thread ditambahkan ke favorit.');
    }

    public function destroy(Thread $thread)
    {
        auth()->user()->favorites()->detach($thread->id);
        return back()->with('success', 'Thread dihapus dari favorit.');
    }
}

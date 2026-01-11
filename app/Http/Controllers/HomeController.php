<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use App\Models\Category;
use App\Models\User;
use App\Models\Comment;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome', [
            'threads' => Thread::count(),
            'posts' => Comment::count(),
            'users' => User::count(),
            'categories' => Category::count(),
        ]);
    }
}

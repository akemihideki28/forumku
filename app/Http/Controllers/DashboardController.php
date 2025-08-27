<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use App\Models\Category;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $threads = Thread::count();
        $categories = Category::count();
        $users = User::count();

        return view('dashboard.index', compact('threads', 'categories', 'users'));
    }
}

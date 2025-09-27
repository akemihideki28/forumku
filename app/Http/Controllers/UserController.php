<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
     public function show(User $user)
    {
        // Ambil semua thread yg dibuat oleh user ini
        $threads = $user->threads()->latest()->get();

        return view('users.show', compact('user', 'threads'));
    }
}

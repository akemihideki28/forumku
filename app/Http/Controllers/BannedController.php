<?php

namespace App\Http\Controllers;

class BannedController extends Controller
{
    public function show()
    {
        $user = auth()->user();

        $ban = $user->sanctions()
            ->whereIn('type', ['ban_temporary', 'ban_permanent'])
            ->where('is_active', true)
            ->latest()
            ->first();

        if (!$ban) {
            return redirect('/');
        }

        return view('banned', compact('ban'));
    }
}
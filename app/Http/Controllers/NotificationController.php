<?php

namespace App\Http\Controllers;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->notifications;
        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $notification = auth()->user()->notifications()->find($id);

        if ($notification) {
            $notification->markAsRead();
        }

        return back();
    }

    /**
     * Tandai SEMUA notifikasi sebagai sudah dibaca sekaligus.
     */
    public function markAllAsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return back();
    }

    public function unreadCount()
    {
        $count = auth()->user()->unreadNotifications()->count();

        return response()->json([
            'count' => $count,
        ]);
    }
}
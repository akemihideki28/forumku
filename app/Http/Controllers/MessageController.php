<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NewMessageNotification; // 🔔 penting

class MessageController extends Controller
{
    /**
     * Menampilkan halaman chat antara user login dan user lain
     */
    public function index(User $user)
    {
        // Ambil semua pesan antara user login dan target user
        $messages = Message::where(function($q) use ($user) {
            $q->where('sender_id', Auth::id())
              ->where('receiver_id', $user->id);
        })->orWhere(function($q) use ($user) {
            $q->where('sender_id', $user->id)
              ->where('receiver_id', Auth::id());
        })->orderBy('created_at')->get();

        return view('messages.chat', compact('user', 'messages'));
    }

    /**
     * Menyimpan pesan baru dan mengirim notifikasi ke penerima
     */
    public function store(Request $request, User $user)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        // Simpan pesan
        $message = Message::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => $user->id,
            'message'     => $request->message,
        ]);

        // 🔔 Kirim notifikasi ke penerima
        $user->notify(new NewMessageNotification(auth()->user()));

        // Redirect balik ke halaman chat
        return redirect()->route('chat.show', $user->id);
    }

    /**
     * Menampilkan daftar user untuk memulai chat
     */
    public function list()
    {
        $users = User::where('id', '!=', Auth::id())->get();
        return view('messages.index', compact('users'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Notifications\NewMessageNotification;

class MessageController extends Controller
{
    /**
     * Menampilkan halaman chat antara user login dan user lain
     */
    public function index(User $user)
    {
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
     * Menyimpan pesan baru (teks / file)
     */
   public function store(Request $request, User $user)
{
    $request->validate([
        'message' => 'nullable|string|max:1000',
        'file' => 'nullable|file|max:51200', // 50MB
    ]);

    // Jika tidak ada teks dan tidak ada file, tolak
    if (!$request->message && !$request->hasFile('file')) {
        return back()->with('error', 'Pesan tidak boleh kosong tanpa teks atau file.');
    }

    $filePath = null;
    $fileType = null;

    // Simpan file jika ada
    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $filePath = $file->store('chat_files', 'public');
        $fileType = $file->getMimeType();
    }

    // Simpan pesan (boleh tanpa teks)
    Message::create([
        'sender_id'   => Auth::id(),
        'receiver_id' => $user->id,
        'message'     => $request->message, // boleh null
        'file_path'   => $filePath,
        'file_type'   => $fileType,
        'is_read'     => false,
    ]);

    // Kirim notifikasi ke penerima (opsional)
    $user->notify(new \App\Notifications\NewMessageNotification(auth()->user()));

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

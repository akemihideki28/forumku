<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use App\Models\Comment;
use App\Models\User;
use App\Services\SentimentService;
use App\Notifications\AmbiguousCommentNotification;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Thread $thread)
    {
         // Cek apakah user sedang di-mute
    $activeMute = auth()->user()->sanctions()
        ->where('type', 'mute')
        ->where('is_active', true)
        ->latest()
        ->first();

    if ($activeMute) {
        // Kalau sudah lewat waktu mute-nya, otomatis non-aktifkan
        if ($activeMute->isExpired()) {
            $activeMute->update(['is_active' => false]);
        } else {
            return response()->json([
                'status'  => 'rejected',
                'message' => 'Kamu sedang di-mute dan tidak bisa mengirim komentar. Alasan: ' . $activeMute->reason
                    . ' (berakhir: ' . $activeMute->expires_at->translatedFormat('d F Y, H:i') . ')',
            ], 403);
        }
    }
        $request->validate([
            'body' => 'required|string|max:500',
        ]);

        // 1. Analisis sentimen
        $sentiment = new SentimentService();
        $analysis  = $sentiment->analyze($request->body);

        // 2. Jika negatif → tolak, jangan simpan, tapi tetap notif owner
        if ($analysis['status'] === 'rejected') {
            $tempComment = new Comment([
                'body'      => $request->body,
                'user_id'   => auth()->id(),
                'thread_id' => $thread->id,
            ]);
            $tempComment->setRelation('user', auth()->user());
            $tempComment->setRelation('thread', $thread);

            $this->notifikasiOwner($tempComment, 'negative');

            return response()->json([
                'status'  => 'rejected',
                'message' => $analysis['message'],
            ], 422);
        }

        // 3. Simpan komentar — sama seperti semula
        $comment = Comment::create([
            'body'      => $request->body,
            'user_id'   => auth()->id(),
            'thread_id' => $thread->id,
        ]);

        $comment->load('user');

        // 4. Kirim notifikasi ke owner jika komentar ambigu
        if ($analysis['status'] === 'review') {
            $comment->setRelation('thread', $thread);
            $this->notifikasiOwner($comment, 'ambiguous');
        }

        // 5. Return JSON ke AJAX
        return response()->json([
            'status'  => $analysis['status'],
            'message' => $analysis['status'] === 'review'
                ? 'Komentar kamu bersifat ambigu dan sedang ditinjau moderator.'
                : null,
            'comment' => [
                'id'         => $comment->id,
                'body'       => $comment->body,
                'created_at' => $comment->created_at->diffForHumans(),
                'user' => [
                    'name'    => $comment->user->name,
                    'avatar'  => $comment->user->avatar
                                    ? asset('storage/' . $comment->user->avatar)
                                    : null,
                    'initial' => strtoupper(substr($comment->user->name, 0, 1)),
                ],
            ],
        ], 201);
    }

    public function destroy(Comment $comment)
    {
        $thread = $comment->thread;

        $isCommentOwner = auth()->id() === $comment->user_id;
        $isThreadOwner  = auth()->id() === $thread->user_id;
        $isForumOwner   = auth()->user()->role === 'owner';

        if (!$isCommentOwner && !$isThreadOwner && !$isForumOwner) {
            return response()->json(['error' => 'Tidak diizinkan.'], 403);
        }

        $comment->delete();

        return response()->json(['status' => 'deleted'], 200);
    }

    /**
     * Kirim notifikasi ke semua user dengan role owner.
     * Dipanggil saat komentar ambigu (review) atau negatif yang lolos filter.
     */
    private function notifikasiOwner(Comment $comment, string $type): void
    {
        $owners = User::where('role', 'owner')->get();

        foreach ($owners as $owner) {
            $owner->notify(new AmbiguousCommentNotification($comment, $type));
        }
    }
}
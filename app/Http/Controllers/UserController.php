<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserSanction;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(User $user)
    {
        // Ambil semua thread yg dibuat oleh user ini
        $threads = $user->threads()->latest()->get();

        // Ambil sanksi aktif user ini (kalau ada) — untuk ditampilkan ke owner
        $activeSanction = $user->sanctions()
            ->where('is_active', true)
            ->latest()
            ->first();

        return view('users.show', compact('user', 'threads', 'activeSanction'));
    }

    /**
     * Owner memberi sanksi (mute / ban_temporary / ban_permanent) ke user.
     */
    public function sanction(Request $request, User $user)
    {
        // Hanya owner yang boleh
        if (auth()->user()->role !== 'owner') {
            return back()->with('error', 'Hanya owner yang bisa memberi sanksi.');
        }

        // Owner tidak bisa sanksi diri sendiri
        if (auth()->id() === $user->id) {
            return back()->with('error', 'Tidak bisa memberi sanksi ke diri sendiri.');
        }

        $request->validate([
            'type'     => 'required|in:mute,ban_temporary,ban_permanent',
            'reason'   => 'required|string|min:5|max:500',
            'duration' => 'nullable|integer|min:1', // dalam jam, khusus mute & ban_temporary
        ]);

        // Non-aktifkan sanksi lama yang sejenis kalau ada (supaya tidak dobel)
        $user->sanctions()
            ->where('type', $request->type)
            ->where('is_active', true)
            ->update(['is_active' => false]);

        $expiresAt = null;
        $scheduledDeletionAt = null;

        if ($request->type !== 'ban_permanent') {
            // mute & ban_temporary butuh durasi
        $hours = (int) ($request->duration ?? 24);
        $expiresAt = now()->addHours($hours);
        } else {
            // ban_permanent: jadwalkan auto-delete 7 hari dari sekarang
            $scheduledDeletionAt = now()->addDays(7);

            // Nonaktifkan akun user
            $user->update(['is_active' => false]);
        }

        UserSanction::create([
            'user_id'               => $user->id,
            'issued_by'             => auth()->id(),
            'type'                  => $request->type,
            'reason'                => $request->reason,
            'started_at'            => now(),
            'expires_at'            => $expiresAt,
            'is_active'             => true,
            'scheduled_deletion_at' => $scheduledDeletionAt,
        ]);

     if ($request->wantsJson()) {
    return response()->json(['success' => true, 'message' => 'Sanksi berhasil diberikan ke ' . $user->name . '.']);
    }

    return back()->with('success', 'Sanksi berhasil diberikan ke ' . $user->name . '.');
    }

    /**
     * Owner mencabut sanksi aktif (mute/ban) dari user.
     */
    public function revokeSanction(Request $request, User $user)
    {
        if (auth()->user()->role !== 'owner') {
            return back()->with('error', 'Hanya owner yang bisa mencabut sanksi.');
        }

        $user->sanctions()->where('is_active', true)->update(['is_active' => false]);

        // Aktifkan kembali akun kalau sebelumnya nonaktif karena ban permanen
        if (!$user->is_active) {
            $user->update(['is_active' => true]);
        }

        return back()->with('success', 'Sanksi untuk ' . $user->name . ' telah dicabut.');
    }
}
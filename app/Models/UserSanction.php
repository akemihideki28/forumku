<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSanction extends Model
{
    protected $fillable = [
        'user_id', 'issued_by', 'type', 'reason',
        'started_at', 'expires_at', 'is_active', 'scheduled_deletion_at',
    ];

    protected $casts = [
        'started_at'            => 'datetime',
        'expires_at'            => 'datetime',
        'scheduled_deletion_at' => 'datetime',
        'is_active'             => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function issuedBy()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function isExpired(): bool
    {
        if ($this->type === 'ban_permanent') return false;
        if (!$this->expires_at) return false;
        return now()->greaterThan($this->expires_at);
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'mute'          => 'Mute (Tidak Bisa Komentar)',
            'ban_temporary' => 'Banned Sementara',
            'ban_permanent' => 'Banned Permanen',
            default         => $this->type,
        };
    }
}
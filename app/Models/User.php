<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'bio',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // 🔹 Relasi ke Thread
    public function threads()
    {
        return $this->hasMany(Thread::class);
    }

    // 🔹 Relasi ke Comment
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    // 🔹 Relasi ke favorit
    public function favorites()
    {
        return $this->belongsToMany(Thread::class, 'favorites')->withTimestamps();
    }
    public function sanctions()
{
    return $this->hasMany(UserSanction::class);
}

public function activeMute()
{
    return $this->sanctions()->where('type', 'mute')->where('is_active', true)->latest()->first();
}

public function activeBan()
{
    return $this->sanctions()
        ->whereIn('type', ['ban_temporary', 'ban_permanent'])
        ->where('is_active', true)
        ->latest()->first();
}
}

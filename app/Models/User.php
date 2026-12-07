<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'phone', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // Laravel otomatis me-hash password saat diisi (Laravel 12).
            'password' => 'hashed',
        ];
    }

    /** True kalau user ini admin. */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Semua pesanan milik user ini. */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'username',
        'email',
        'email_verified_at',
        'whatsapp',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Compatibility accessor for Laravel's default $user->name usage.
     */
    public function getNameAttribute(): string
    {
        return (string) $this->nama;
    }

    public function initials(): string
    {
        return Str::of((string) $this->nama)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'super_admin' => 'Super Admin',
            'admin_pembayaran' => 'Admin Pembayaran',
            'admin_pendaftaran' => 'Admin Pendaftaran',
            default => ucfirst(str_replace('_', ' ', (string) $this->role)),
        };
    }

    public function dashboardRouteName(): string
    {
        return match ($this->role) {
            'admin_pembayaran' => 'admin-pembayaran.transaksi.index',
            'admin_pendaftaran' => 'admin-pendaftaran.dashboard',
            default => 'super-admin.dashboard',
        };
    }

    public static function normalizeRole(string $input): string
    {
        $normalized = strtolower(trim($input));

        return match (true) {
            str_contains($normalized, 'pembayaran') => 'admin_pembayaran',
            str_contains($normalized, 'pendaftaran') => 'admin_pendaftaran',
            default => 'super_admin',
        };
    }
}

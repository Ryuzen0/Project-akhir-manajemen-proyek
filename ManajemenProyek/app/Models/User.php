<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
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

    public static function adminEmails(): array
    {
        return array_map(
            'strtolower',
            config('auth.admin_emails', ['admin@masjid.id'])
        );
    }

    public static function emailHasAdminAccess(?string $email): bool
    {
        return in_array(strtolower(trim((string) $email)), static::adminEmails(), true);
    }

    public function isAdmin(): bool
    {
        return static::emailHasAdminAccess($this->email);
    }
}

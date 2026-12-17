<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * User aplikasi KOL: password tersimpan di kolom password_hash,
 * role lewat role_id, nonaktif ditandai is_active = 0.
 */
class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $table = 'users';

    protected $fillable = [
        'role_id',
        'username',
        'email',
        'password_hash',
        'nama_lengkap',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    /** Laravel membaca hash password dari sini, bukan kolom password. */
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function hasPermission(string $code): bool
    {
        if ($this->role?->role_name === 'super_admin') {
            return true;
        }

        return $this->role !== null
            && $this->role->permissions()->where('permission_code', $code)->exists();
    }
}

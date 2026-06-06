<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the role display label.
     */
    public function getRoleLabelAttribute(): string
    {
        return match($this->role) {
            'admin_gudang' => 'Admin Gudang',
            'karyawan' => 'Karyawan',
            'pemilik' => 'Pemilik',
            default => 'User',
        };
    }

    public function isAdminGudang(): bool
    {
        return $this->role === 'admin_gudang';
    }

    public function isKaryawan(): bool
    {
        return $this->role === 'karyawan';
    }

    public function isPemilik(): bool
    {
        return $this->role === 'pemilik';
    }

    // Accessors — allow property-style access: $user->isAdmin_gudang
    public function getIsAdminGudangAttribute(): bool
    {
        return $this->isAdminGudang();
    }

    public function getIsKaryawanAttribute(): bool
    {
        return $this->isKaryawan();
    }

    public function getIsPemilikAttribute(): bool
    {
        return $this->isPemilik();
    }
}

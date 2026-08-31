<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'nik',
        'gender',
        'birth_place',
        'birth_date',
        'occupation',
        'address',
        'ktp_image',
        'avatar',
        'is_active',
    ];
    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'is_active' => 'boolean',
        'birth_date' => 'date',
    ];

    public function getAvatarUrlAttribute(): ?string
    {
        if (!$this->avatar) return null;
        if (str_starts_with($this->avatar, 'http')) return $this->avatar;
        return asset($this->avatar);
    }

    public function getKtpImageUrlAttribute(): ?string
    {
        if (!$this->ktp_image) return null;
        if (str_starts_with($this->ktp_image, 'http')) return $this->ktp_image;
        return asset($this->ktp_image);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
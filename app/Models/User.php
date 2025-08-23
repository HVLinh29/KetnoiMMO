<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'fullname',
        'email',
        'phone',
        'password',
        'ten_shop',
        'mo_ta',
        'lien_he',
        'role_id',
        'status',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * User thuộc về Role nào
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    // Hàm helper kiểm tra quyền

    public function isAdmin(): bool
    {
        return $this->role && $this->role->name === 'admin';
    }

    public function isSpa(): bool
    {
        return $this->role && $this->role->name === 'spa';
    }

    public function isDental(): bool
    {
        return $this->role && $this->role->name === 'dental';
    }

    public function isAffiliate(): bool
    {
        return $this->role && $this->role->name === 'affiliate';
    }
}

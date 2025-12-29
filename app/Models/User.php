<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
        'otp',
        'is_verified',
        'payment_status',
        'profile_pic',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // ------------------ RELATIONSHIPS ------------------
    public function publisherProfile()
    {
        return $this->hasOne(\App\Models\Publisher::class, 'user_id');
    }

    public function purchases()
    {
        return $this->hasMany(\App\Models\Purchase::class);
    }

    public function downloads()
    {
        return $this->hasMany(\App\Models\Download::class);
    }

    public function uploads()
    {
        return $this->hasMany(\App\Models\Upload::class, 'publisher_id');
    }

    // ------------------ REMOVE ROLE RELATION ------------------
    // public function roleRelation() { return $this->belongsTo(\Spatie\Permission\Models\Role::class, 'role_id'); }
}

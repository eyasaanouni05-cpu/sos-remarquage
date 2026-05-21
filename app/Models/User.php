<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Passwords\CanResetPassword as CanResetPasswordTrait;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;

class User extends Authenticatable implements CanResetPasswordContract
{
    use HasFactory, Notifiable, CanResetPasswordTrait;

    protected $fillable = [
    'name',
    'email',
    'password',
    'role',
];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'phone_verified_at' => 'datetime',
        'email_verified_at' => 'datetime',
    ];

    public function towingProfile()
    {
        return $this->hasOne(TowingProfile::class);
    }

    public function clientInterventions()
    {
        return $this->hasMany(Intervention::class, 'client_id');
    }

    public function towingInterventions()
    {
        return $this->hasMany(Intervention::class, 'towing_id');
    }

    public function ratingsGiven()
    {
        return $this->hasMany(Rating::class, 'client_id');
    }

    public function ratingsReceived()
    {
        return $this->hasMany(Rating::class, 'towing_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'client_id');
    }

    public function isClient()
    {
        return $this->role === 'client';
    }

    public function isTowing()
    {
        return $this->role === 'towing';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}
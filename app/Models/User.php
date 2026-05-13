<?php

namespace App\Models;
use App\Models\RefRole;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

// use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use HasUuids;

    /**
     * UUID settings
     */
    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Mass assignable
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'id_role',
        'no_induk_pegawai',
    ];

    /**
     * Hidden attributes
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * Appended accessors
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Attribute casting
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // =========================================
    // RELATION
    // =========================================

    public function role()
    {
        return $this->belongsTo(
            RefRole::class,
            'id_role'
        );
    }

    public function rkh()
    {
        return $this->hasMany(
            Rkh::class,
            'id_user'
        );
    }

    public function daprok()
    {
        return $this->hasMany(
            DaprokMaster::class,
            'id_user'
        );
    }
}
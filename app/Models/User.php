<?php

namespace App\Models;

use App\Support\Role;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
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

    use HasUuid;

    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    protected $table = 'users';

    /*
    |--------------------------------------------------------------------------
    | UUID
    |--------------------------------------------------------------------------
    */

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'name',

        'email',

        'password',

        'id_role',

        'supervisor_id',

        'no_induk_pegawai',

        'is_active',
    ];

    /*
    |--------------------------------------------------------------------------
    | HIDDEN
    |--------------------------------------------------------------------------
    */

    protected $hidden = [

        'password',

        'remember_token',

        'two_factor_recovery_codes',

        'two_factor_secret',
    ];

    /*
    |--------------------------------------------------------------------------
    | APPENDS
    |--------------------------------------------------------------------------
    */

    protected $appends = [

        'profile_photo_url',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [

            'email_verified_at'
            => 'datetime',

            'password'
            => 'hashed',

            'is_active'
            => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function role()
    {
        return $this->belongsTo(
            RefRole::class,
            'id_role'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SUPERVISOR HIERARCHY
    |--------------------------------------------------------------------------
    */

    public function supervisor()
    {
        return $this->belongsTo(
            User::class,
            'supervisor_id'
        );
    }

    public function salesMembers()
    {
        return $this->hasMany(
            User::class,
            'supervisor_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RKH
    |--------------------------------------------------------------------------
    */

    public function rkhs()
    {
        return $this->hasMany(
            Rkh::class,
            'id_user'
        );
    }

    public function approvedRkhs()
    {
        return $this->hasMany(
            Rkh::class,
            'approved_by'
        );
    }

    public function closedRkhs()
    {
        return $this->hasMany(
            Rkh::class,
            'closed_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LKH VALIDATION
    |--------------------------------------------------------------------------
    */

    public function validatedLkhs()
    {
        return $this->hasMany(
            Lkh::class,
            'validated_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVAL HISTORIES
    |--------------------------------------------------------------------------
    */

    public function approvalHistories()
    {
        return $this->hasMany(
            ApprovalHistory::class,
            'id_user'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVITY LOGS
    |--------------------------------------------------------------------------
    */

    public function activityLogs()
    {
        return $this->hasMany(
            ActivityLog::class,
            'id_user'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATION RECIPIENTS
    |--------------------------------------------------------------------------
    */

    public function notificationRecipients()
    {
        return $this->hasMany(
            NotificationRecipient::class,
            'id_user'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ROLE HELPERS
    |--------------------------------------------------------------------------
    */

    public function isSupervisor(): bool
    {
        return $this->role?->nama_role
            === Role::SUPERVISOR;
    }

    public function isSales(): bool
    {
        return in_array(

            $this->role?->nama_role,

            Role::salesRoles()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | AUTHORIZATION HELPERS
    |--------------------------------------------------------------------------
    */

    public function canApproveRkh(): bool
    {
        return $this->isSupervisor();
    }

    public function canManageSales(): bool
    {
        return $this->isSupervisor();
    }

    public function canSubmitLkh(): bool
    {
        return $this->isSales();
    }

    /*
    |--------------------------------------------------------------------------
    | ACCOUNT STATUS
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActive(
        Builder $query
    ): Builder {

        return $query->where(
            'is_active',
            true
        );
    }

    public function scopeSupervisor(
        Builder $query
    ): Builder {

        return $query->whereHas(
            'role',
            fn($q)
            => $q->where(
                'nama_role',
                Role::SUPERVISOR
            )
        );
    }
}
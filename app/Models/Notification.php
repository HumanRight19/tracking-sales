<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasUuid;

    protected $table = 'notifications';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    /*
    |--------------------------------------------------------------------------
    | IMMUTABLE EVENT
    |--------------------------------------------------------------------------
    */

    public $timestamps = false;

    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | ACTIVITY CONTEXT
        |--------------------------------------------------------------------------
        */

        'id_activity_log',

        /*
        |--------------------------------------------------------------------------
        | CONTENT
        |--------------------------------------------------------------------------
        */

        'title',

        'message',

        /*
        |--------------------------------------------------------------------------
        | CLASSIFICATION
        |--------------------------------------------------------------------------
        */

        'notification_type',

        'severity_level',

        /*
        |--------------------------------------------------------------------------
        | NAVIGATION
        |--------------------------------------------------------------------------
        */

        'action_url',

        /*
        |--------------------------------------------------------------------------
        | BUSINESS CONTEXT
        |--------------------------------------------------------------------------
        */

        'id_rkh',

        'id_lkh',

        'id_daprok',

        /*
        |--------------------------------------------------------------------------
        | DISTRIBUTION
        |--------------------------------------------------------------------------
        */

        'is_broadcast',

        /*
        |--------------------------------------------------------------------------
        | TIMELINE
        |--------------------------------------------------------------------------
        */

        'published_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        'is_broadcast'
        => 'boolean',

        'published_at'
        => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function activityLog()
    {
        return $this->belongsTo(
            ActivityLog::class,
            'id_activity_log'
        );
    }

    public function recipients()
    {
        return $this->hasMany(
            NotificationRecipient::class,
            'id_notification'
        );
    }

    public function rkh()
    {
        return $this->belongsTo(
            Rkh::class,
            'id_rkh'
        );
    }

    public function lkh()
    {
        return $this->belongsTo(
            Lkh::class,
            'id_lkh'
        );
    }

    public function daprok()
    {
        return $this->belongsTo(
            DaprokMaster::class,
            'id_daprok'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeLatest(
        Builder $query
    ): Builder {

        return $query->orderByDesc(
            'published_at'
        );
    }

    public function scopeBroadcast(
        Builder $query
    ): Builder {

        return $query->where(
            'is_broadcast',
            true
        );
    }

    public function scopePersonal(
        Builder $query
    ): Builder {

        return $query->where(
            'is_broadcast',
            false
        );
    }

    public function scopeCritical(
        Builder $query
    ): Builder {

        return $query->where(
            'severity_level',
            'CRITICAL'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function isBroadcast(): bool
    {
        return $this->is_broadcast;
    }

    public function isCritical(): bool
    {
        return $this->severity_level === 'CRITICAL';
    }
}
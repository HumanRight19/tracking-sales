<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

class ActivityLog extends Model
{
    use HasUuid;

    protected $table = 'activity_logs';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    /*
    |--------------------------------------------------------------------------
    | IMMUTABLE EVENT LOG
    |--------------------------------------------------------------------------
    */

    public $timestamps = false;

    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | ACTOR
        |--------------------------------------------------------------------------
        */

        'id_user',

        /*
        |--------------------------------------------------------------------------
        | EVENT
        |--------------------------------------------------------------------------
        */

        'event_code',

        /*
        |--------------------------------------------------------------------------
        | POLYMORPHIC SUBJECT
        |--------------------------------------------------------------------------
        */

        'subject_type',

        'subject_id',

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
        | PAYLOAD
        |--------------------------------------------------------------------------
        */

        'payload',

        'metadata',

        /*
        |--------------------------------------------------------------------------
        | SEVERITY
        |--------------------------------------------------------------------------
        */

        'severity_level',

        /*
        |--------------------------------------------------------------------------
        | TIMELINE
        |--------------------------------------------------------------------------
        */

        'occurred_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        'payload'
        => 'array',

        'metadata'
        => 'array',

        'occurred_at'
        => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'id_user'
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
    | POLYMORPHIC
    |--------------------------------------------------------------------------
    */

    public function subject()
    {
        return $this->morphTo();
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
            'occurred_at'
        );
    }

    public function scopeSeverity(
        Builder $query,
        string $severity
    ): Builder {

        return $query->where(
            'severity_level',
            $severity
        );
    }

    public function scopeByEvent(
        Builder $query,
        string $eventCode
    ): Builder {

        return $query->where(
            'event_code',
            $eventCode
        );
    }

    public function scopeByUser(
        Builder $query,
        string $idUser
    ): Builder {

        return $query->where(
            'id_user',
            $idUser
        );
    }

    /*
    |--------------------------------------------------------------------------
    | IMMUTABLE PROTECTION
    |--------------------------------------------------------------------------
    */

    public function update(
        array $attributes = [],
        array $options = []
    ): bool {

        throw new RuntimeException(
            'Activity log bersifat immutable.'
        );
    }

    public function delete(): ?bool
    {
        throw new RuntimeException(
            'Activity log tidak boleh dihapus.'
        );
    }
}
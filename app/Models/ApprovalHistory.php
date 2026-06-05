<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Support\ApprovalStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ApprovalHistory extends Model
{
    use HasUuid;

    protected $table =
        'approval_histories';

    protected $primaryKey =
        'id';

    public $incrementing =
        false;

    protected $keyType =
        'string';

    /*
    |--------------------------------------------------------------------------
    | TIMESTAMPS
    |--------------------------------------------------------------------------
    */

    public $timestamps = true;

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'id_rkh',

        'id_user',

        'approval_action',

        'approval_note',

        'snapshot_payload',

        'acted_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        'snapshot_payload'
        => 'array',

        'acted_at'
        => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function rkh()
    {
        return $this->belongsTo(
            Rkh::class,
            'id_rkh'
        );
    }

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'id_user'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeApproved(
        Builder $query
    ): Builder {

        return $query->where(
            'approval_action',
            ApprovalStatus::APPROVED
        );
    }

    public function scopeRejected(
        Builder $query
    ): Builder {

        return $query->where(
            'approval_action',
            ApprovalStatus::REJECTED
        );
    }

    public function scopeRevision(
        Builder $query
    ): Builder {

        return $query->where(
            'approval_action',
            ApprovalStatus::REVISION
        );
    }

    public function scopeLatest(
        Builder $query
    ): Builder {

        return $query->orderByDesc(
            'acted_at'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function isApproved(): bool
    {
        return $this->approval_action
            === ApprovalStatus::APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->approval_action
            === ApprovalStatus::REJECTED;
    }

    public function isRevision(): bool
    {
        return $this->approval_action
            === ApprovalStatus::REVISION;
    }
}
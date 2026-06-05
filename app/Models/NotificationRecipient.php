<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class NotificationRecipient extends Model
{
    use HasUuid;

    protected $table = 'notification_recipients';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | RELATION
        |--------------------------------------------------------------------------
        */

        'id_notification',

        'id_user',

        /*
        |--------------------------------------------------------------------------
        | READ STATE
        |--------------------------------------------------------------------------
        */

        'is_read',

        'read_at',

        /*
        |--------------------------------------------------------------------------
        | DELIVERY STATE
        |--------------------------------------------------------------------------
        */

        'is_delivered',

        'delivered_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        'is_read'
        => 'boolean',

        'is_delivered'
        => 'boolean',

        'read_at'
        => 'datetime',

        'delivered_at'
        => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function notification()
    {
        return $this->belongsTo(
            Notification::class,
            'id_notification'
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

    public function scopeUnread(
        Builder $query
    ): Builder {

        return $query->where(
            'is_read',
            false
        );
    }

    public function scopeRead(
        Builder $query
    ): Builder {

        return $query->where(
            'is_read',
            true
        );
    }

    public function scopeDelivered(
        Builder $query
    ): Builder {

        return $query->where(
            'is_delivered',
            true
        );
    }

    public function scopeUndelivered(
        Builder $query
    ): Builder {

        return $query->where(
            'is_delivered',
            false
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function isRead(): bool
    {
        return $this->is_read;
    }

    public function isUnread(): bool
    {
        return !$this->is_read;
    }

    public function isDelivered(): bool
    {
        return $this->is_delivered;
    }
}
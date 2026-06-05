<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DaprokMaster extends Model
{
    use HasUuid;
    use SoftDeletes;

    protected $table = 'daprok_master';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [

        'kode_daprok',

        'id_ref_tipe_daprok',

        'id_user',

        'is_active',

        'last_activity_at',

        'archived_at',

        'created_by',

        'updated_by',
    ];

    protected $casts = [

        'is_active' => 'boolean',

        'last_activity_at' => 'datetime',

        'archived_at' => 'datetime',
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

    public function tipe()
    {
        return $this->belongsTo(
            RefTipeDaprok::class,
            'id_ref_tipe_daprok'
        );
    }

    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function updater()
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }

    public function dinasSwasta()
    {
        return $this->hasOne(
            DaprokDinasSwasta::class,
            'id_daprok'
        );
    }

    public function developer()
    {
        return $this->hasOne(
            DaprokDeveloper::class,
            'id_daprok'
        );
    }

    public function dealer()
    {
        return $this->hasOne(
            DaprokDealer::class,
            'id_daprok'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | GPS HELPER
    |--------------------------------------------------------------------------
    */

    public function getLatLng(): array
    {
        $kode = $this->tipe?->kode_tipe;

        return match ($kode) {

            'DINAS_SWASTA' => [

                $this->dinasSwasta?->latitude,

                $this->dinasSwasta?->longitude,
            ],

            'DEVELOPER' => [

                $this->developer?->latitude,

                $this->developer?->longitude,
            ],

            'DEALER' => [

                $this->dealer?->latitude,

                $this->dealer?->longitude,
            ],

            default => [null, null],
        };
    }
}
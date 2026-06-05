<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class RefTipeDaprok extends Model
{
    use HasUuid;

    protected $table = 'ref_tipe_daprok';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [

        'kode_tipe',

        'nama_tipe',

        'is_active',
    ];

    protected $casts = [

        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function daprok()
    {
        return $this->hasMany(
            DaprokMaster::class,
            'id_ref_tipe_daprok'
        );
    }
}
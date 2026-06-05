<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class RefStatusProses extends Model
{
    use HasUuid;

    protected $table = 'ref_status_proses';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [

        'kode_status',

        'nama_status',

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

    public function rkh()
    {
        return $this->hasMany(
            Rkh::class,
            'id_ref_status_proses'
        );
    }
}
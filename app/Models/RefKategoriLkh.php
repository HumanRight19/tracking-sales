<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class RefKategoriLkh extends Model
{
    use HasUuid;

    protected $table = 'ref_kategori_lkh';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [

        'kode_kategori',

        'nama_kategori',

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

    public function lkh()
    {
        return $this->hasMany(
            Lkh::class,
            'id_ref_kategori_lkh'
        );
    }
}
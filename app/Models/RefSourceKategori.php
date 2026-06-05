<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class RefSourceKategori extends Model
{
    use HasUuid;

    protected $table = 'ref_source_kategori';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [

        'kode_source',

        'nama_source',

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
            'id_ref_source_kategori'
        );
    }
}
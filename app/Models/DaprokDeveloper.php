<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class DaprokDeveloper extends Model
{
    use HasUuid;

    protected $table = 'daprok_developer';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [

        'id_daprok',

        'nama_developer',

        'lokasi',

        'tipe_unit',

        'jumlah_unit',

        'harga_unit',

        'status_legalitas',

        'tanggal_update_harga',

        'nama_pic',

        'no_telp_pic',

        'status',

        'keterangan',

        'latitude',

        'longitude',
    ];

    protected $casts = [

        'tanggal_update_harga' => 'date',

        'latitude' => 'decimal:8',

        'longitude' => 'decimal:8',
    ];

    public function master()
    {
        return $this->belongsTo(
            DaprokMaster::class,
            'id_daprok'
        );
    }
}
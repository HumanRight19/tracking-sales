<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class DaprokDinasSwasta extends Model
{
    use HasUuid;

    protected $table = 'daprok_dinas_swasta';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [

        'id_daprok',

        'nama_instansi',

        'nama_pic',

        'no_telp_pic',

        'jumlah_karyawan',

        'segment',

        'sistem_payroll',

        'lokasi',

        'potensi_kredit',

        'potensi_dana',

        'range_gaji',

        'status_potensi',

        'latitude',

        'longitude',
    ];

    protected $casts = [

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
<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class DaprokDinasSwasta extends Model
{
    use HasUuid;

    protected $table = 'daprok_dinas_swasta';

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
    ];

    public function master()
    {
        return $this->belongsTo(DaprokMaster::class, 'id_daprok');
    }
}

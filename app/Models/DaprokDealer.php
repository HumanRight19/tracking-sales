<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\HasUuid;

class DaprokDealer extends Model
{
    use HasUuid;

    protected $table = 'daprok_dealer';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_daprok',
        'nama_dealer',
        'nama_pic',
        'no_telp_pic',
        'jenis_kendaraan',
        'jumlah_potensi',
        'lokasi',
        'program_promo',
        'status_potensi',
        'keterangan',
    ];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUuid;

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
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUuid;

class BuktiKunjunganLkh extends Model
{
    use HasUuid;

    protected $table = 'bukti_kunjungan_lkh';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id_lkh',
        'foto_path',
        'latitude',
        'longitude',
        'akurasi_gps',
        'timestamp',
    ];

    public function lkh()
    {
        return $this->belongsTo(Lkh::class, 'id_lkh');
    }
}
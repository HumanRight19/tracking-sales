<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUuid;

class Lkh extends Model
{
    use HasUuid;

    protected $table = 'lkh';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id_rkh',
        'tanggal_waktu',
        'jenis_aktivitas',
        'hasil_kunjungan',
        'kategori',
        'jumlah_prospek',
        'estimasi_booking_rp',
        'is_closing',
    ];

    public function rkh()
    {
        return $this->belongsTo(Rkh::class, 'id_rkh');
    }

    public function bukti()
    {
        return $this->hasOne(BuktiKunjunganLkh::class, 'id_lkh');
    }
}

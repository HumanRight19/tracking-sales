<?php

namespace App\Models;

use App\Traits\HasUuid;

use Illuminate\Database\Eloquent\Model;

class FuUlangReject extends Model
{
    use HasUuid;

    protected $table = 'fu_ulang_reject';

    protected $fillable = [
        'id_lkh',
        'tanggal_waktu',
        'tanggal_follow_up',
        'tindak_lanjut_fu_ulang',
        'alasan_penolakan'
    ];

    public function lkh()
    {
        return $this->belongsTo(
            Lkh::class,
            'id_lkh'
        );
    }
}

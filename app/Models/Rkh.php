<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Traits\HasUuid;


class Rkh extends Model
{
    use HasUuid;

    protected $table = 'rkh';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_user',
        'id_daprok',
        'id_parent_rkh',
        'tanggal_rencana_pelaksanaan',
        'target_kunjungan',
        'id_ref_tujuan_visit',
        'target_output',
        'estimasi_prospek',
        'tipe_nilai_estimasi_prospek',
        'id_ref_status_proses',
        'id_ref_status_outcome',
        'source_kategori',
        'level_follow_up',
        'is_active',
    ];

    public function lkh()
    {
        return $this->hasOne(Lkh::class, 'id_rkh');
    }
}

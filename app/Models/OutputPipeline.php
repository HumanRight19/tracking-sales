<?php

namespace App\Models;

use App\Traits\HasUuid;

use Illuminate\Database\Eloquent\Model;

class OutputPipeline extends Model
{
    use HasUuid;

    protected $table = 'output_pipeline';

    protected $fillable = [
        'id_lkh',
        'tanggal_waktu',
        'tanggal_follow_up',
        'id_ref_tindak_lanjut_pipeline'
    ];

    public function lkh()
    {
        return $this->belongsTo(Lkh::class, 'id_lkh');
    }

    public function tindakLanjut()
    {
        return $this->belongsTo(
            RefTindakLanjutProsesPipeline::class,
            'id_ref_tindak_lanjut_pipeline'
        );
    }
}

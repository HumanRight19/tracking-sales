<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class RefTindakLanjutProsesPipeline extends Model
{
    use HasUuid;

    protected $table =
        'ref_tindak_lanjut_proses_pipeline';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [

        'nama_tindak_lanjut',
    ];

    public function pipelines()
    {
        return $this->hasMany(
            OutputPipeline::class,
            'id_ref_tindak_lanjut_pipeline'
        );
    }
}
<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class RefStatusProses extends Model
{
    use HasUuid;

    protected $table = 'ref_status_proses';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nama_status',
    ];

    public $timestamps = false;
}

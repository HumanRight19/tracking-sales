<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class RefTujuanVisit extends Model
{
    use HasUuid;

    protected $table = 'ref_tujuan_visit';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_tujuan',
    ];

    public $timestamps = false; // jika memang tidak pakai timestamps
}

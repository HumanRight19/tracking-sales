<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class RefStatusOutcome extends Model
{
    use HasUuid;

    protected $table = 'ref_status_outcome';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'status_outcome',
    ];

    public $timestamps = false;
}

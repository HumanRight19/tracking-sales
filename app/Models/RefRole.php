<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class RefRole extends Model
{
    use HasUuids;

    protected $table = 'ref_role';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'nama_role',
    ];

    // =========================================
    // RELATION
    // =========================================

    public function users()
    {
        return $this->hasMany(
            User::class,
            'id_role'
        );
    }
}
<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DaprokMaster extends Model
{
    use HasUuid, SoftDeletes;

    protected $table = 'daprok_master';

    protected $primaryKey = 'id';        // ✅ WAJIB
    public $incrementing = false;        // ✅ WAJIB
    protected $keyType = 'string';       // ✅ WAJIB

    protected $fillable = [
        'id_user',
        'tipe_daprok',
    ];

    public function dinasSwasta()
    {
        return $this->hasOne(DaprokDinasSwasta::class, 'id_daprok');
    }

    public function developer()
    {
        return $this->hasOne(DaprokDeveloper::class, 'id_daprok');
    }

    public function dealer()
    {
        return $this->hasOne(DaprokDealer::class, 'id_daprok');
    }

    public function getLatLng(): array
    {
        return match ($this->tipe_daprok) {
            'dinas_swasta' => [
                $this->dinasSwasta?->latitude,
                $this->dinasSwasta?->longitude
            ],
            'developer' => [
                $this->developer?->latitude,
                $this->developer?->longitude
            ],
            'dealer' => [
                $this->dealer?->latitude,
                $this->dealer?->longitude
            ],
            default => [null, null]
        };
    }
}

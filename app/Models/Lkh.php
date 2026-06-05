<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Lkh extends Model
{
    use HasUuid;

    protected $table = 'lkh';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    |
    | Hanya field yang benar-benar diinput saat submit.
    | Validation/system field diupdate via service internal.
    |
    */

    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | RELATION
        |--------------------------------------------------------------------------
        */

        'id_rkh',

        /*
        |--------------------------------------------------------------------------
        | EXECUTION
        |--------------------------------------------------------------------------
        */

        'visited_at',

        'submitted_at',

        /*
        |--------------------------------------------------------------------------
        | CATEGORY
        |--------------------------------------------------------------------------
        */

        'id_ref_kategori_lkh',

        /*
        |--------------------------------------------------------------------------
        | RESULT
        |--------------------------------------------------------------------------
        */

        'hasil_kunjungan',

        /*
        |--------------------------------------------------------------------------
        | BUSINESS METRIC
        |--------------------------------------------------------------------------
        */

        'jumlah_prospek',

        'estimasi_booking_rp',

        /*
        |--------------------------------------------------------------------------
        | GEO SNAPSHOT
        |--------------------------------------------------------------------------
        */

        'latitude',

        'longitude',

        'akurasi_gps_meter',

        'jarak_dari_target_meter',

        /*
        |--------------------------------------------------------------------------
        | DEVICE
        |--------------------------------------------------------------------------
        */

        'device_platform',

        'device_model',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        /*
        |--------------------------------------------------------------------------
        | DATETIME
        |--------------------------------------------------------------------------
        */

        'visited_at'
        => 'datetime',

        'submitted_at'
        => 'datetime',

        'validated_at'
        => 'datetime',

        /*
        |--------------------------------------------------------------------------
        | BOOLEAN
        |--------------------------------------------------------------------------
        */

        'is_mock_location'
        => 'boolean',

        'is_validated'
        => 'boolean',

        'is_locked'
        => 'boolean',

        /*
        |--------------------------------------------------------------------------
        | GPS
        |--------------------------------------------------------------------------
        */

        'latitude'
        => 'decimal:8',

        'longitude'
        => 'decimal:8',

        'akurasi_gps_meter'
        => 'decimal:2',

        'jarak_dari_target_meter'
        => 'decimal:2',

        /*
        |--------------------------------------------------------------------------
        | FRAUD FLAGS
        |--------------------------------------------------------------------------
        */

        'fraud_flags'
        => 'array',

        'validation_metadata'
        => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function rkh()
    {
        return $this->belongsTo(
            Rkh::class,
            'id_rkh'
        );
    }

    public function kategori()
    {
        return $this->belongsTo(
            RefKategoriLkh::class,
            'id_ref_kategori_lkh'
        );
    }

    public function validator()
    {
        return $this->belongsTo(
            User::class,
            'validated_by'
        );
    }

    public function buktiKunjungan()
    {
        return $this->hasMany(
            BuktiKunjunganLkh::class,
            'id_lkh'
        );
    }

    public function pipeline()
    {
        return $this->hasOne(
            OutputPipeline::class,
            'id_lkh'
        );
    }

    public function fuUlangReject()
    {
        return $this->hasOne(
            FuUlangReject::class,
            'id_lkh'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeValidated(
        Builder $query
    ): Builder {

        return $query->where(
            'is_validated',
            true
        );
    }

    public function scopeNotValidated(
        Builder $query
    ): Builder {

        return $query->where(
            'is_validated',
            false
        );
    }

    public function scopeLocked(
        Builder $query
    ): Builder {

        return $query->where(
            'is_locked',
            true
        );
    }

    public function scopeToday(
        Builder $query
    ): Builder {

        return $query->whereDate(
            'submitted_at',
            today()
        );
    }

    public function scopeByKategori(
        Builder $query,
        string $kategori
    ): Builder {

        return $query->where(
            'id_ref_kategori_lkh',
            $kategori
        );
    }

    public function scopeSuspicious(
        Builder $query
    ): Builder {

        return $query->whereNotNull(
            'fraud_flags'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function isHot(): bool
    {
        return $this->kategori?->kode_kategori === 'HOT';
    }

    public function isWarm(): bool
    {
        return $this->kategori?->kode_kategori === 'WARM';
    }

    public function isCold(): bool
    {
        return $this->kategori?->kode_kategori === 'COLD';
    }

    public function isSuspicious(): bool
    {
        return !empty(
            $this->fraud_flags
        );
    }

    public function hasPipeline(): bool
    {
        return $this->pipeline()->exists();
    }

    public function hasFuUlangReject(): bool
    {
        return $this->fuUlangReject()->exists();
    }
}
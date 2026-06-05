<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class BuktiKunjunganLkh extends Model
{
    use HasUuid;

    protected $table = 'bukti_kunjungan_lkh';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    |
    | Hanya field upload murni.
    | Validation/fraud field diupdate internal service.
    |
    */

    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | RELATION
        |--------------------------------------------------------------------------
        */

        'id_lkh',

        /*
        |--------------------------------------------------------------------------
        | STORAGE
        |--------------------------------------------------------------------------
        */

        'file_disk',

        'file_directory',

        'file_name',

        'file_extension',

        'mime_type',

        'file_size',

        'original_file_name',

        'sha256_hash',

        /*
        |--------------------------------------------------------------------------
        | IMAGE
        |--------------------------------------------------------------------------
        */

        'image_width',

        'image_height',

        /*
        |--------------------------------------------------------------------------
        | GPS SNAPSHOT
        |--------------------------------------------------------------------------
        */

        'latitude',

        'longitude',

        'akurasi_gps_meter',

        /*
        |--------------------------------------------------------------------------
        | TIMESTAMP
        |--------------------------------------------------------------------------
        */

        'captured_at',

        'uploaded_at',

        /*
        |--------------------------------------------------------------------------
        | DEVICE
        |--------------------------------------------------------------------------
        */

        'device_platform',

        'device_model',

        'device_browser',

        'device_ip',

        'user_agent',

        'jarak_dari_daprok_meter',

        /*
        |--------------------------------------------------------------------------
        | EXIF
        |--------------------------------------------------------------------------
        */

        'exif_metadata',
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

        'captured_at'
        => 'datetime',

        'uploaded_at'
        => 'datetime',

        'validated_at'
        => 'datetime',

        /*
        |--------------------------------------------------------------------------
        | BOOLEAN
        |--------------------------------------------------------------------------
        */

        'is_valid'
        => 'boolean',

        'is_suspicious'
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

        /*
        |--------------------------------------------------------------------------
        | JSON
        |--------------------------------------------------------------------------
        */

        'fraud_flags'
        => 'array',

        'validation_metadata'
        => 'array',

        'exif_metadata'
        => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function lkh()
    {
        return $this->belongsTo(
            Lkh::class,
            'id_lkh'
        );
    }

    public function validator()
    {
        return $this->belongsTo(
            User::class,
            'validated_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeValid(
        Builder $query
    ): Builder {

        return $query->where(
            'is_valid',
            true
        );
    }

    public function scopeInvalid(
        Builder $query
    ): Builder {

        return $query->where(
            'is_valid',
            false
        );
    }

    public function scopeSuspicious(
        Builder $query
    ): Builder {

        return $query->where(
            'is_suspicious',
            true
        );
    }

    public function scopeDuplicateHash(
        Builder $query,
        string $hash
    ): Builder {

        return $query->where(
            'sha256_hash',
            $hash
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function isValid(): bool
    {
        return $this->is_valid;
    }

    public function isSuspicious(): bool
    {
        return $this->is_suspicious;
    }

    public function hasExif(): bool
    {
        return !empty(
            $this->exif_metadata
        );
    }

    public function hasFraudFlags(): bool
    {
        return !empty(
            $this->fraud_flags
        );
    }
}
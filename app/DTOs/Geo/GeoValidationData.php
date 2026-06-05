<?php

namespace App\DTOs\Geo;

use App\Models\DaprokMaster;

class GeoValidationData
{
    public function __construct(

        public DaprokMaster $daprok,

        public float $latitude,

        public float $longitude,

        public ?array $exif = null,
    ) {
    }
}
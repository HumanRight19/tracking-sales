<?php

namespace App\Services\Geo;

class CoordinateNormalizerService
{
    public static function normalize(
        float|string $coordinate
    ): float {

        return round(
            (float) $coordinate,
            7
        );
    }
}
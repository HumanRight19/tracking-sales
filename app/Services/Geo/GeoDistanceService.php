<?php

namespace App\Services\Geo;

class GeoDistanceService
{
    /**
     * Calculate distance between coordinates using Haversine formula.
     */
    public static function calculate(
        float $fromLatitude,
        float $fromLongitude,
        float $toLatitude,
        float $toLongitude,
    ): float {

        $earthRadius = 6371000;

        $latFrom = deg2rad(
            $fromLatitude
        );

        $lonFrom = deg2rad(
            $fromLongitude
        );

        $latTo = deg2rad(
            $toLatitude
        );

        $lonTo = deg2rad(
            $toLongitude
        );

        $latDelta =
            $latTo - $latFrom;

        $lonDelta =
            $lonTo - $lonFrom;

        $angle =
            2 * asin(

                sqrt(

                    pow(
                        sin($latDelta / 2),
                        2
                    )

                    +

                    cos($latFrom)
                    * cos($latTo)

                    *

                    pow(
                        sin($lonDelta / 2),
                        2
                    )
                )
            );

        return round(
            $earthRadius * $angle,
            2
        );
    }
}
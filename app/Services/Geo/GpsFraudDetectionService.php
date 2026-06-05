<?php

namespace App\Services\Geo;

use App\Models\User;
use App\Support\FraudFlag;

class GpsFraudDetectionService
{
    protected int $maxImpossibleMovement = 10000;

    /**
     * Detect suspicious GPS activity.
     */
    public function detect(
        User $user,
        float $latitude,
        float $longitude,
    ): array {

        /*
        |--------------------------------------------------------------------------
        | BASIC VALIDATION
        |--------------------------------------------------------------------------
        */

        if (

            $latitude < -90
            || $latitude > 90

            || $longitude < -180
            || $longitude > 180
        ) {

            return [

                'is_suspicious'
                => true,

                'flags' => [

                    FraudFlag::INVALID_GPS,
                ],

                'metadata' => [],
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | LOAD LAST LKH
        |--------------------------------------------------------------------------
        */

        $lastLkh = $user->rkhs()

            ->whereHas('lkh')

            ->with('lkh')

            ->get()

            ->pluck('lkh')

            ->filter()

            ->sortByDesc('submitted_at')

            ->first();


        if (!$lastLkh) {

            return [

                'is_suspicious'
                => false,

                'flags' => [],

                'metadata' => [],
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | DISTANCE CHECK
        |--------------------------------------------------------------------------
        */

        $distance =
            GeoDistanceService::calculate(

                (float) $lastLkh->latitude,
                (float) $lastLkh->longitude,

                $latitude,
                $longitude,
            );

        /*
        |--------------------------------------------------------------------------
        | IMPOSSIBLE MOVEMENT
        |--------------------------------------------------------------------------
        */

        if ($distance > $this->maxImpossibleMovement) {

            return [

                'is_suspicious'
                => true,

                'flags' => [

                    FraudFlag::IMPOSSIBLE_MOVEMENT
                ],

                'metadata' => [

                    'distance_meter'
                    => $distance,
                ],
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | SAFE
        |--------------------------------------------------------------------------
        */

        return [

            'is_suspicious'
            => false,

            'flags' => [],

            'metadata' => [

                'distance_meter'
                => $distance,
            ],
        ];
    }
}
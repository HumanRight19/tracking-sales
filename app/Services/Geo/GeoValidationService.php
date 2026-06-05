<?php

namespace App\Services\Geo;

use App\Models\User;
use App\DTOs\Geo\GeoValidationData;
use App\Support\FraudFlag;

class GeoValidationService
{
    /**
     * Maximum allowed radius from DAPROK.
     */
    protected int $maxRadiusMeter = 300;

    public function __construct(

        protected ExifValidationService $exifValidationService,

        protected GpsFraudDetectionService $gpsFraudDetectionService,
    ) {
    }

    public function validate(
        GeoValidationData $dto,
        User $user
    ): array {

        /*
        |--------------------------------------------------------------------------
        | GET DAPROK COORDINATE
        |--------------------------------------------------------------------------
        */

        [$targetLat, $targetLng]
            = $dto->daprok->getLatLng();

        if (
            $targetLat === null ||
            $targetLng === null
        ) {

            return [

                'is_valid' => false,

                'is_suspicious' => true,

                'flags' => [

                    FraudFlag::INVALID_GPS,
                ],

                'distance_meter' => null,

                'max_radius_meter'
                => $this->maxRadiusMeter,

                'metadata' => [],
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | DISTANCE VALIDATION
        |--------------------------------------------------------------------------
        */

        $distance =
            GeoDistanceService::calculate(

                $dto->latitude,
                $dto->longitude,

                $targetLat,
                $targetLng
            );

        /*
        |--------------------------------------------------------------------------
        | EXIF VALIDATION
        |--------------------------------------------------------------------------
        */

        $exifResult =
            $this->exifValidationService
                ->validate(
                    $dto->exif
                );

        /*
        |--------------------------------------------------------------------------
        | MOVEMENT FRAUD VALIDATION
        |--------------------------------------------------------------------------
        */

        $gpsFraudResult =
            $this->gpsFraudDetectionService
                ->detect(

                    $user,

                    $dto->latitude,

                    $dto->longitude
                );

        /*
        |--------------------------------------------------------------------------
        | FRAUD FLAGS
        |--------------------------------------------------------------------------
        */

        $flags = [];

        if (
            $distance >
            $this->maxRadiusMeter
        ) {

            $flags[] =
                FraudFlag::GPS_TOO_FAR;
        }

        if (
            !$exifResult['is_valid']
        ) {

            $flags[] =
                FraudFlag::INVALID_EXIF;
        }

        if (
            !empty(
            $gpsFraudResult['flags']
        )
        ) {

            $flags = array_merge(

                $flags,

                $gpsFraudResult['flags']
            );
        }

        /*
        |--------------------------------------------------------------------------
        | REMOVE DUPLICATE FLAGS
        |--------------------------------------------------------------------------
        */

        $flags =
            array_values(
                array_unique($flags)
            );

        /*
        |--------------------------------------------------------------------------
        | RESULT
        |--------------------------------------------------------------------------
        */

        return [

            'is_valid'
            => empty($flags),

            'is_suspicious'
            => !empty($flags),

            'flags'
            => $flags,

            'distance_meter'
            => $distance,

            'max_radius_meter'
            => $this->maxRadiusMeter,

            'metadata' => [

                'daprok' => [

                    'latitude'
                    => $targetLat,

                    'longitude'
                    => $targetLng,
                ],

                'distance_validation' => [

                    'distance_meter'
                    => $distance,

                    'max_radius_meter'
                    => $this->maxRadiusMeter,
                ],

                'exif'
                => $exifResult,

                'gps_fraud'
                => $gpsFraudResult,
            ],
        ];
    }
}
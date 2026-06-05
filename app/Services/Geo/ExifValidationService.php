<?php

namespace App\Services\Geo;

class ExifValidationService
{
    /**
     * Validate EXIF metadata.
     */
    public function validate(
        ?array $exif = null,
    ): array {

        if (!$exif) {

            return [

                'is_valid' => false,

                'message' =>
                    'EXIF_NOT_FOUND',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | BASIC VALIDATION
        |--------------------------------------------------------------------------
        */

        if (
            empty($exif['DateTimeOriginal'])
        ) {

            return [

                'is_valid' => false,

                'message' =>
                    'INVALID_CAPTURE_TIME',
            ];
        }

        return [

            'is_valid' => true,

            'message' => 'VALID',
        ];
    }
}
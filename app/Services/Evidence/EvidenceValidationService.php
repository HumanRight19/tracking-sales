<?php

namespace App\Services\Evidence;

use App\DTOs\Evidence\EvidenceValidationData;
use App\DTOs\Evidence\EvidenceValidationResult;
use App\Support\FraudFlag;
use App\Support\SuspiciousLevel;

class EvidenceValidationService
{
    public function __construct(

        protected DuplicateEvidenceService $duplicateService,

        protected ImpossibleMovementService $movementService,
    ) {
    }

    public function validate(
        EvidenceValidationData $dto
    ): EvidenceValidationResult {

        $flags = [];

        /*
        |--------------------------------------------------------------------------
        | DUPLICATE IMAGE
        |--------------------------------------------------------------------------
        */

        if (
            $this->duplicateService
                ->isDuplicate(
                    $dto->sha256Hash
                )
        ) {

            $flags[] =
                FraudFlag::DUPLICATE_IMAGE;
        }

        /*
        |--------------------------------------------------------------------------
        | IMPOSSIBLE MOVEMENT
        |--------------------------------------------------------------------------
        */

        if (
            $this->movementService
                ->detect(

                    $dto->user,

                    $dto->latitude,

                    $dto->longitude,
                )
        ) {

            $flags[] =
                FraudFlag::IMPOSSIBLE_MOVEMENT;
        }

        /*
        |--------------------------------------------------------------------------
        | REMOVE DUPLICATE FLAGS
        |--------------------------------------------------------------------------
        */

        $flags = array_unique($flags);

        /*
        |--------------------------------------------------------------------------
        | SUSPICIOUS LEVEL
        |--------------------------------------------------------------------------
        */

        $level = match (true) {

            count($flags) >= 3
            => SuspiciousLevel::CRITICAL,

            count($flags) >= 2
            => SuspiciousLevel::HIGH,

            count($flags) >= 1
            => SuspiciousLevel::MEDIUM,

            default
            => SuspiciousLevel::LOW,
        };

        /*
        |--------------------------------------------------------------------------
        | RESULT
        |--------------------------------------------------------------------------
        */

        return new EvidenceValidationResult(

            isValid:
            empty($flags),

            isSuspicious:
            !empty($flags),

            fraudFlags:
            $flags,

            suspiciousLevel:
            $level,

            metadata: [],

            validationNote:
            empty($flags)
            ? 'VALID'
            : implode(', ', $flags),
        );
    }
}
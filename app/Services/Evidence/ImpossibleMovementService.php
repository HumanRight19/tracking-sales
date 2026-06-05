<?php

namespace App\Services\Evidence;

use App\Models\User;
use App\Models\BuktiKunjunganLkh;
use App\Services\Geo\GeoDistanceService;

class ImpossibleMovementService
{
    /**
     * Detect impossible travel movement.
     */
    public function detect(
        User $user,
        float $latitude,
        float $longitude,
    ): bool {

        /*
        |--------------------------------------------------------------------------
        | LAST EVIDENCE
        |--------------------------------------------------------------------------
        */

        $lastEvidence = BuktiKunjunganLkh::query()

            ->whereHas('lkh.rkh', function ($query) use ($user) {

                $query->where(
                    'id_user',
                    $user->id
                );
            })

            ->latest('uploaded_at')

            ->first();

        if (!$lastEvidence) {

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | DISTANCE
        |--------------------------------------------------------------------------
        */

        $distance =
            GeoDistanceService::calculate(

                $lastEvidence->latitude,
                $lastEvidence->longitude,

                $latitude,
                $longitude,
            );

        /*
        |--------------------------------------------------------------------------
        | TIME DIFF
        |--------------------------------------------------------------------------
        */

        $seconds =
            now()->diffInSeconds(
                $lastEvidence->uploaded_at
            );

        if ($seconds <= 0) {

            return true;
        }

        /*
        |--------------------------------------------------------------------------
        | SPEED KM/H
        |--------------------------------------------------------------------------
        */

        $speedKmh =
            ($distance / 1000)
            /
            ($seconds / 3600);

        /*
        |--------------------------------------------------------------------------
        | IMPOSSIBLE
        |--------------------------------------------------------------------------
        */

        return $speedKmh > 300;
    }
}
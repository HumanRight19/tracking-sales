<?php

namespace App\Services\Activity;

use Illuminate\Database\Eloquent\Model;

class ActivityContextResolverService
{
    public function resolve(
        ?Model $subject,
    ): array {

        $idRkh = null;

        $idLkh = null;

        $idDaprok = null;

        if (!$subject) {

            return [

                'id_rkh' => null,

                'id_lkh' => null,

                'id_daprok' => null,
            ];
        }

        switch (class_basename($subject)) {

            /*
            |--------------------------------------------------------------------------
            | RKH
            |--------------------------------------------------------------------------
            */

            case 'Rkh':

                $idRkh =
                    $subject->id;

                $idDaprok =
                    $subject->id_daprok;

                break;

            /*
            |--------------------------------------------------------------------------
            | LKH
            |--------------------------------------------------------------------------
            */

            case 'Lkh':

                $idLkh =
                    $subject->id;

                $idRkh =
                    $subject->id_rkh;

                $idDaprok =
                    $subject?->rkh?->id_daprok;

                break;

            /*
            |--------------------------------------------------------------------------
            | DAPROK
            |--------------------------------------------------------------------------
            */

            case 'DaprokMaster':

                $idDaprok =
                    $subject->id;

                break;

            /*
            |--------------------------------------------------------------------------
            | BUKTI KUNJUNGAN
            |--------------------------------------------------------------------------
            */

            case 'BuktiKunjunganLkh':

                $idLkh =
                    $subject->id_lkh;

                $idRkh =
                    $subject?->lkh?->id_rkh;

                $idDaprok =
                    $subject?->lkh?->rkh?->id_daprok;

                break;
        }

        return [

            'id_rkh'
            => $idRkh,

            'id_lkh'
            => $idLkh,

            'id_daprok'
            => $idDaprok,
        ];
    }
}
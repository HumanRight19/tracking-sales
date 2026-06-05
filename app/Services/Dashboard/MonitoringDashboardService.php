<?php

namespace App\Services\Dashboard;

use App\Models\Lkh;
use Illuminate\Support\Collection;

class MonitoringDashboardService
{
    /*
    |--------------------------------------------------------------------------
    | ACTIVE SALES MONITORING
    |--------------------------------------------------------------------------
    */

    public function activeSalesMonitoring(
        int $limit = 20
    ): Collection {

        return Lkh::query()

            /*
            |------------------------------------------------------------------
            | SELECT
            |------------------------------------------------------------------
            */

            ->select([

                'id',

                'id_rkh',

                'visited_at',

                'submitted_at',

                'hasil_kunjungan',

                'jumlah_prospek',

                'estimasi_booking_rp',

                'latitude',

                'longitude',

                'is_validated',
            ])

            /*
            |------------------------------------------------------------------
            | RELATIONS
            |------------------------------------------------------------------
            */

            ->with([

                /*
                |--------------------------------------------------------------
                | RKH
                |--------------------------------------------------------------
                */

                'rkh:id,id_user,id_daprok,id_ref_status_outcome',

                /*
                |--------------------------------------------------------------
                | SALES
                |--------------------------------------------------------------
                */

                'rkh.user:id,name',

                /*
                |--------------------------------------------------------------
                | DAPROK MASTER
                |--------------------------------------------------------------
                */

                'rkh.daprok:id,id_ref_tipe_daprok',

                /*
                |--------------------------------------------------------------
                | DAPROK TYPE
                |--------------------------------------------------------------
                */

                'rkh.daprok.tipe:id,kode_tipe',

                /*
                |--------------------------------------------------------------
                | DAPROK DETAIL
                |--------------------------------------------------------------
                */

                'rkh.daprok.dinasSwasta:id,id_daprok,nama_instansi',

                'rkh.daprok.developer:id,id_daprok,nama_developer',

                'rkh.daprok.dealer:id,id_daprok,nama_dealer',
            ])

            /*
            |------------------------------------------------------------------
            | ONLY VALID RKH
            |------------------------------------------------------------------
            */

            ->whereHas('rkh')

            /*
            |------------------------------------------------------------------
            | ORDER
            |------------------------------------------------------------------
            */

            ->latest('submitted_at')

            /*
            |------------------------------------------------------------------
            | LIMIT
            |------------------------------------------------------------------
            */

            ->limit($limit)

            ->get()

            /*
            |------------------------------------------------------------------
            | DTO TRANSFORMATION
            |------------------------------------------------------------------
            */

            ->map(function (Lkh $lkh) {

                return [

                    'id' => $lkh->id,

                    'sales_id' => $lkh->rkh?->user?->id,

                    'sales_name' => $lkh->rkh?->user?->name,

                    'daprok_id' => $lkh->rkh?->daprok?->id,

                    'daprok_name' => $this->resolveDaprokName(
                        $lkh
                    ),

                    'visited_at' => optional(
                        $lkh->visited_at
                    )->format('Y-m-d H:i:s'),

                    'submitted_at' => optional(
                        $lkh->submitted_at
                    )->format('Y-m-d H:i:s'),

                    'hasil_kunjungan' =>
                        $lkh->hasil_kunjungan,

                    'jumlah_prospek' =>
                        $lkh->jumlah_prospek,

                    'estimasi_booking_rp' =>
                        $lkh->estimasi_booking_rp,

                    'latitude' =>
                        $lkh->latitude,

                    'longitude' =>
                        $lkh->longitude,

                    'is_validated' =>
                        $lkh->is_validated,
                ];
            })

            ->values();
    }

    /*
    |--------------------------------------------------------------------------
    | RESOLVE DAPROK NAME
    |--------------------------------------------------------------------------
    */

    protected function resolveDaprokName(
        Lkh $lkh
    ): ?string {

        $daprok =
            $lkh->rkh?->daprok;

        if (!$daprok) {

            return null;
        }

        if ($daprok->dinasSwasta) {

            return $daprok
                ->dinasSwasta
                ->nama_instansi;
        }

        if ($daprok->developer) {

            return $daprok
                ->developer
                ->nama_developer;
        }

        if ($daprok->dealer) {

            return $daprok
                ->dealer
                ->nama_dealer;
        }

        return null;
    }
}
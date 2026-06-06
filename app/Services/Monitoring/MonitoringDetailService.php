<?php

namespace App\Services\Monitoring;

use App\Models\Rkh;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class MonitoringDetailService
{
    /**
     * =========================================================================
     * DETAIL RKH
     * =========================================================================
     */
    public function getDetail(string $id): array
    {
        $rkh = Rkh::query()

            ->with([

                'user',

                'daprok',

                'approvalStatus',

                'statusProses',

                'statusOutcome',

                'sourceKategori',

                'tujuanVisit',

                'approver',

                'closer',

                'parent',

                'children',

                'lkh',
            ])

            ->find($id);

        if (!$rkh) {

            throw new ModelNotFoundException(
                'Data RKH tidak ditemukan.'
            );
        }

        return [

            /*
            |--------------------------------------------------------------------------
            | IDENTITAS
            |--------------------------------------------------------------------------
            */

            'id' => $rkh->id,

            'sales' => [

                'id' => $rkh->user?->id,

                'name' => $rkh->user?->nama_user,

                'email' => $rkh->user?->email_user,
            ],

            'instansi' => [

                'id' => $rkh->daprok?->id,

                'nama' => $rkh->daprok?->nama_instansi,
            ],

            /*
            |--------------------------------------------------------------------------
            | PLANNING
            |--------------------------------------------------------------------------
            */

            'tanggal_rencana' =>
                optional(
                    $rkh->tanggal_rencana_pelaksanaan
                )?->format('Y-m-d'),

            'target_kunjungan' =>
                $rkh->target_kunjungan,

            'target_output' =>
                $rkh->target_output,

            'estimasi_prospek' =>
                $rkh->estimasi_prospek,

            'tipe_estimasi_prospek' =>
                $rkh->tipe_nilai_estimasi_prospek,

            /*
            |--------------------------------------------------------------------------
            | STATUS
            |--------------------------------------------------------------------------
            */

            'approval_status' =>
                $rkh->approvalStatus?->kode_status,

            'approval_label' =>
                $rkh->approvalStatus?->nama_status,

            'status_proses' =>
                $rkh->statusProses?->kode_status,

            'status_proses_label' =>
                $rkh->statusProses?->nama_status,

            'status_outcome' =>
                $rkh->statusOutcome?->kode_status,

            'status_outcome_label' =>
                $rkh->statusOutcome?->nama_status,

            /*
            |--------------------------------------------------------------------------
            | FOLLOW UP
            |--------------------------------------------------------------------------
            */

            'level_follow_up' =>
                $rkh->level_follow_up,

            'revision_count' =>
                $rkh->revision_count,

            'last_revision_note' =>
                $rkh->last_revision_note,

            'last_follow_up_at' =>
                optional(
                    $rkh->last_follow_up_at
                )?->toDateTimeString(),

            /*
            |--------------------------------------------------------------------------
            | APPROVAL
            |--------------------------------------------------------------------------
            */

            'approved_by' =>
                $rkh->approvedBy?->nama_user,

            'approved_at' =>
                optional(
                    $rkh->approved_at
                )?->toDateTimeString(),

            /*
            |--------------------------------------------------------------------------
            | CLOSING
            |--------------------------------------------------------------------------
            */

            'closed_by' =>
                $rkh->closedBy?->nama_user,

            'closed_at' =>
                optional(
                    $rkh->closed_at
                )?->toDateTimeString(),

            /*
            |--------------------------------------------------------------------------
            | RELASI FOLLOW UP
            |--------------------------------------------------------------------------
            */

            'parent_rkh' => $rkh->parent
                ? [

                    'id' => $rkh->parent->id,

                    'tanggal' =>
                        optional(
                            $rkh->parent
                                ->tanggal_rencana_pelaksanaan
                        )?->format('Y-m-d'),

                    'level_follow_up' =>
                        $rkh->parent
                            ->level_follow_up,
                ]
                : null,

            'children_count' =>
                $rkh->children->count(),

            /*
            |--------------------------------------------------------------------------
            | LKH
            |--------------------------------------------------------------------------
            */

            'lkh' => $rkh->lkh
                ? [

                    'id' => $rkh->lkh->id,

                    'visited_at' =>
                        optional(
                            $rkh->lkh->visited_at
                        )?->toDateTimeString(),

                    'submitted_at' =>
                        optional(
                            $rkh->lkh->submitted_at
                        )?->toDateTimeString(),

                    'hasil_kunjungan' =>
                        $rkh->lkh->hasil_kunjungan,

                    'jumlah_prospek' =>
                        $rkh->lkh->jumlah_prospek,

                    'estimasi_booking_rp' =>
                        $rkh->lkh->estimasi_booking_rp,

                    'latitude' =>
                        $rkh->lkh->latitude,

                    'longitude' =>
                        $rkh->lkh->longitude,

                    'jarak_dari_target_meter' =>
                        $rkh->lkh
                            ->jarak_dari_target_meter,

                    'akurasi_gps_meter' =>
                        $rkh->lkh
                            ->akurasi_gps_meter,

                    'is_mock_location' =>
                        $rkh->lkh
                            ->is_mock_location,

                    'is_validated' =>
                        $rkh->lkh
                            ->is_validated,
                ]
                : null,

            /*
            |--------------------------------------------------------------------------
            | SYSTEM
            |--------------------------------------------------------------------------
            */

            'created_at' =>
                optional(
                    $rkh->created_at
                )?->toDateTimeString(),

            'updated_at' =>
                optional(
                    $rkh->updated_at
                )?->toDateTimeString(),
        ];
    }
}
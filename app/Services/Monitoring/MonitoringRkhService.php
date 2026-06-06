<?php

namespace App\Services\Monitoring;

use App\Models\Rkh;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MonitoringRkhService
{
    /**
     * =========================================================================
     * LIST MONITORING RKH
     * =========================================================================
     */
    public function getMonitoringList(
        array $filters = []
    ): LengthAwarePaginator {

        return Rkh::query()

            ->with([

                'user',

                'daprok',

                'approvalStatus',

                'statusProses',

                'statusOutcome',

                'lkh',
            ])

            ->when(
                $filters['search'] ?? null,

                function ($query, $search) {

                    $query->where(function ($query) use ($search) {

                        $query

                            ->whereHas(
                                'user',

                                fn($q) =>

                                $q->where(
                                    'nama_user',
                                    'like',
                                    "%{$search}%"
                                )
                            )

                            ->orWhereHas(
                                'daprok',

                                fn($q) =>

                                $q->where(
                                    'nama_instansi',
                                    'like',
                                    "%{$search}%"
                                )
                            );
                    });
                }
            )

            ->when(
                $filters['sales'] ?? null,

                fn($query, $salesId) =>

                $query->where(
                    'id_user',
                    $salesId
                )
            )

            ->when(
                $filters['approval_status'] ?? null,

                function ($query, $status) {

                    $query->whereHas(

                        'approvalStatus',

                        fn($q) =>

                        $q->where(
                            'kode_status',
                            $status
                        )
                    );
                }
            )

            ->when(
                $filters['status_proses'] ?? null,

                function ($query, $status) {

                    $query->whereHas(

                        'statusProses',

                        fn($q) =>

                        $q->where(
                            'kode_status',
                            $status
                        )
                    );
                }
            )

            ->when(
                $filters['tanggal_awal'] ?? null,

                fn($query, $date) =>

                $query->whereDate(
                    'tanggal_rencana_pelaksanaan',
                    '>=',
                    $date
                )
            )

            ->when(
                $filters['tanggal_akhir'] ?? null,

                fn($query, $date) =>

                $query->whereDate(
                    'tanggal_rencana_pelaksanaan',
                    '<=',
                    $date
                )
            )

            ->latest(
                'tanggal_rencana_pelaksanaan'
            )

            ->paginate(15)

            ->through(
                fn(Rkh $rkh) =>

                $this->transformRow($rkh)
            );
    }

    /**
     * =========================================================================
     * POLLING
     * =========================================================================
     */
    public function getPollingData(): array
    {
        return Rkh::query()

            ->with([

                'user',

                'daprok',

                'approvalStatus',

                'statusProses',

                'statusOutcome',

                'lkh',
            ])

            ->latest('updated_at')

            ->limit(50)

            ->get()

            ->map(
                fn(Rkh $rkh)

                => $this->transformRow($rkh)
            )

            ->values()

            ->toArray();
    }

    /**
     * =========================================================================
     * ROW TRANSFORMER
     * =========================================================================
     */
    protected function transformRow(
        Rkh $rkh
    ): array {

        $isOverdue =

            $rkh->tanggal_rencana_pelaksanaan

            &&

            now()->gt(
                $rkh->tanggal_rencana_pelaksanaan
            )

            &&

            !$rkh->lkh;

        return [

            /*
            |--------------------------------------------------------------------------
            | IDENTITAS
            |--------------------------------------------------------------------------
            */

            'id' => $rkh->id,

            'uuid' => $rkh->id,

            /*
            |--------------------------------------------------------------------------
            | SALES
            |--------------------------------------------------------------------------
            */

            'sales' => [

                'id' =>
                    $rkh->user?->id,

                'name' =>
                    $rkh->user?->nama_user,
            ],

            /*
            |--------------------------------------------------------------------------
            | INSTANSI
            |--------------------------------------------------------------------------
            */

            'instansi' => [

                'id' =>
                    $rkh->daprok?->id,

                'nama' =>
                    $rkh->daprok?->nama_instansi,
            ],

            /*
            |--------------------------------------------------------------------------
            | JADWAL
            |--------------------------------------------------------------------------
            */

            'tanggal_rencana' =>

                optional(
                    $rkh->tanggal_rencana_pelaksanaan
                )
                        ?->format('d M Y'),

            /*
            |--------------------------------------------------------------------------
            | FOLLOW UP
            |--------------------------------------------------------------------------
            */

            'level_follow_up' =>
                $rkh->level_follow_up,

            /*
            |--------------------------------------------------------------------------
            | APPROVAL
            |--------------------------------------------------------------------------
            */

            'approval_status' =>
                $rkh->approvalStatus?->kode_status,

            /*
            |--------------------------------------------------------------------------
            | PROSES
            |--------------------------------------------------------------------------
            */

            'status_proses' =>
                $rkh->statusProses?->kode_status,

            /*
            |--------------------------------------------------------------------------
            | OUTCOME
            |--------------------------------------------------------------------------
            */

            'status_outcome' =>
                $rkh->statusOutcome?->kode_status,

            /*
            |--------------------------------------------------------------------------
            | EXECUTION
            |--------------------------------------------------------------------------
            */

            'has_lkh' =>
                $rkh->lkh !== null,

            'submitted_lkh_at' =>

                optional(
                    $rkh->lkh?->submitted_at
                )
                        ?->format('d M Y H:i'),

            /*
            |--------------------------------------------------------------------------
            | VALIDATION
            |--------------------------------------------------------------------------
            */

            'is_validated' =>
                $rkh->lkh?->is_validated,

            'is_mock_location' =>
                $rkh->lkh?->is_mock_location,

            /*
            |--------------------------------------------------------------------------
            | MONITORING
            |--------------------------------------------------------------------------
            */

            'is_overdue' =>
                $isOverdue,

            'last_follow_up_at' =>

                optional(
                    $rkh->last_follow_up_at
                )
                        ?->format('d M Y H:i'),

            'updated_at' =>

                optional(
                    $rkh->updated_at
                )
                        ?->format('d M Y H:i'),
        ];
    }
}
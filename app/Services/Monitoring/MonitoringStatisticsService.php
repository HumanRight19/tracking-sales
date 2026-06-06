<?php

namespace App\Services\Monitoring;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use App\Support\StatusProses;
use App\Support\ApprovalStatus;

class MonitoringStatisticsService
{
    public function calculate(
        Builder $query,
    ): array {

        $today = Carbon::today();

        return [

            'total' => (clone $query)
                ->count(),

            'today' => (clone $query)

                ->whereDate(
                    'tanggal_rencana_pelaksanaan',
                    $today
                )

                ->count(),

            'upcoming' => (clone $query)

                ->whereDate(
                    'tanggal_rencana_pelaksanaan',
                    '>',
                    $today
                )

                ->count(),

            'overdue' => (clone $query)

                ->whereDate(
                    'tanggal_rencana_pelaksanaan',
                    '<',
                    $today
                )

                ->whereHas(

                    'statusProses',

                    fn($status) =>

                    $status->where(
                        'kode_status',
                        '!=',
                        'SELESAI'
                    )
                )

                ->count(),

            'pending_approval' => (clone $query)

                ->whereHas(

                    'approvalStatus',

                    fn($status) =>

                    $status->where(
                        'kode_status',
                        ApprovalStatus::PENDING
                    )
                )

                ->count(),

            'approved' => (clone $query)

                ->whereHas(

                    'approvalStatus',

                    fn($status) =>

                    $status->where(
                        'kode_status',
                        ApprovalStatus::APPROVED
                    )
                )

                ->count(),

            'revision' => (clone $query)

                ->whereHas(

                    'approvalStatus',

                    fn($status) =>

                    $status->where(
                        'kode_status',
                        ApprovalStatus::REVISION
                    )
                )

                ->count(),

            'rejected' => (clone $query)

                ->whereHas(

                    'approvalStatus',

                    fn($status) =>

                    $status->where(
                        'kode_status',
                        ApprovalStatus::REJECTED
                    )
                )

                ->count(),

            'scheduled' => (clone $query)

                ->whereHas(

                    'statusProses',

                    fn($status) =>

                    $status->where(
                        'kode_status',
                        StatusProses::TERJADWAL
                    )
                )

                ->count(),

            'in_progress' => (clone $query)

                ->whereHas(

                    'statusProses',

                    fn($status) =>

                    $status->where(
                        'kode_status',
                        StatusProses::PROSES
                    )
                )

                ->count(),

            'completed' => (clone $query)

                ->whereHas(

                    'statusProses',

                    fn($status) =>

                    $status->where(
                        'kode_status',
                        StatusProses::SELESAI
                    )
                )

                ->count(),

            'rescheduled' => (clone $query)

                ->whereHas(

                    'statusProses',

                    fn($status) =>

                    $status->where(
                        'kode_status',
                        StatusProses::JADWAL_ULANG
                    )
                )

                ->count(),
        ];
    }
}
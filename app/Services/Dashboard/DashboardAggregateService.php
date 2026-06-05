<?php

namespace App\Services\Dashboard;

use App\Models\DashboardDailySummary;
use App\Models\Lkh;
use App\Models\Rkh;
use App\Support\ApprovalStatus;
use App\Support\LkhKategori;
use App\Support\StatusOutcome;
use Illuminate\Support\Facades\DB;

class DashboardAggregateService
{
    public function rebuildDailySummary(
        ?string $userId = null,
    ): DashboardDailySummary {

        return DB::transaction(function () use ($userId) {

            /*
            |--------------------------------------------------------------------------
            | DATE
            |--------------------------------------------------------------------------
            */

            $today =
                now()->toDateString();

            /*
            |--------------------------------------------------------------------------
            | BASE QUERY
            |--------------------------------------------------------------------------
            */

            $baseRkhQuery =
                Rkh::query()

                    ->whereDate(
                        'created_at',
                        $today
                    );

            $baseLkhQuery =
                Lkh::query()

                    ->whereDate(
                        'created_at',
                        $today
                    );

            /*
            |--------------------------------------------------------------------------
            | USER FILTER
            |--------------------------------------------------------------------------
            */

            if ($userId) {

                $baseRkhQuery
                    ->where(
                        'id_user',
                        $userId
                    );

                $baseLkhQuery
                    ->whereHas(
                        'rkh',
                        fn($q)
                        => $q->where(
                            'id_user',
                            $userId
                        )
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | AGGREGATION
            |--------------------------------------------------------------------------
            */

            $totalRkh =
                (clone $baseRkhQuery)
                    ->count();

            $totalLkh =
                (clone $baseLkhQuery)
                    ->count();

            $totalVisit =
                (clone $baseLkhQuery)

                    ->where(
                        'id_ref_kategori_lkh',
                        LkhKategori::HOT
                    )

                    ->count();

            $totalFollowUp =
                (clone $baseRkhQuery)

                    ->where(
                        'level_follow_up',
                        '>',
                        0
                    )

                    ->count();

            $totalClosing =
                (clone $baseRkhQuery)

                    ->where(
                        'id_ref_status_outcome',
                        StatusOutcome::CLOSING
                    )

                    ->count();

            $totalReject =
                (clone $baseRkhQuery)

                    ->where(
                        'id_ref_status_outcome',
                        StatusOutcome::LIST_MERAH
                    )

                    ->count();

            $totalPendingApproval =
                (clone $baseRkhQuery)

                    ->where(
                        'id_ref_approval_status',
                        ApprovalStatus::PENDING
                    )

                    ->count();

            $totalApproved =
                (clone $baseRkhQuery)

                    ->where(
                        'id_ref_approval_status',
                        ApprovalStatus::APPROVED
                    )

                    ->count();

            $totalRevised =
                (clone $baseRkhQuery)

                    ->where(
                        'id_ref_approval_status',
                        ApprovalStatus::REVISION
                    )

                    ->count();

            $totalEstimasiProspek =
                (clone $baseRkhQuery)
                    ->sum(
                        'estimasi_prospek'
                    );

            $totalBooking =
                (clone $baseLkhQuery)
                    ->sum(
                        'estimasi_booking_rp'
                    );

            /*
            |--------------------------------------------------------------------------
            | UPSERT SUMMARY
            |--------------------------------------------------------------------------
            */

            return DashboardDailySummary::updateOrCreate(

                [

                    'summary_date'
                    => $today,

                    'id_user'
                    => $userId,
                ],

                [

                    'total_rkh'
                    => $totalRkh,

                    'total_lkh'
                    => $totalLkh,

                    'total_visit'
                    => $totalVisit,

                    'total_follow_up'
                    => $totalFollowUp,

                    'total_closing'
                    => $totalClosing,

                    'total_reject'
                    => $totalReject,

                    'total_pending_approval'
                    => $totalPendingApproval,

                    'total_approved'
                    => $totalApproved,

                    'total_revised'
                    => $totalRevised,

                    'total_estimasi_prospek'
                    => $totalEstimasiProspek,

                    'total_booking'
                    => $totalBooking,

                    'aggregated_at'
                    => now(),
                ]
            );
        });
    }
}
<?php

namespace App\Services\Dashboard;

use App\Models\ActivityLog;
use App\Models\Rkh;
use App\Support\ApprovalStatus;

class SupervisorDashboardService
{
    /*
    |--------------------------------------------------------------------------
    | PENDING APPROVALS
    |--------------------------------------------------------------------------
    */

    public function pendingApprovals(
        int $limit = 10
    ) {

        return Rkh::query()

            ->with([

                'user',

                'daprok',

                'approvalStatus',
            ])

            ->whereHas(

                'user',

                fn($query) =>

                $query->where(
                    'supervisor_id',
                    auth()->id()
                )
            )

            ->whereHas(

                'approvalStatus',

                fn($query) =>

                $query->where(
                    'kode_status',
                    ApprovalStatus::PENDING
                )
            )

            ->latest()

            ->limit($limit)

            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | LATEST ACTIVITIES
    |--------------------------------------------------------------------------
    */

    public function latestActivities(
        int $limit = 20
    ) {

        return ActivityLog::query()

            ->with([

                'user',
            ])

            ->latest('occurred_at')

            ->limit($limit)

            ->get();
    }
}
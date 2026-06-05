<?php

namespace App\Services\Dashboard;

use App\Models\Rkh;
use App\Support\ApprovalStatus;

class SupervisorDashboardService
{
    public function pendingApprovals(
        int $limit = 10
    ) {

        return Rkh::query()

            ->with([

                'user',

                'daprok',

                'approvalStatus',
            ])

            ->where(
                'id_ref_approval_status',
                ApprovalStatus::PENDING
            )

            ->latest()

            ->limit($limit)

            ->get();
    }
}
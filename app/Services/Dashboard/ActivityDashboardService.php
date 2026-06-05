<?php

namespace App\Services\Dashboard;

use App\Models\ActivityLog;

class SupervisorDashboardService
{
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
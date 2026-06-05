<?php

namespace App\Services\Dashboard;

use App\Models\DashboardDailySummary;
use Illuminate\Support\Facades\Cache;

class KpiDashboardService
{
    /*
    |--------------------------------------------------------------------------
    | SUPERVISOR KPI
    |--------------------------------------------------------------------------
    */

    public function getSupervisorKpi(): array
    {
        return Cache::remember(

            $this->supervisorCacheKey(),

            now()->addSeconds(60),

            function () {

                $summary =
                    DashboardDailySummary::query()

                        ->whereDate(
                            'summary_date',
                            now()->toDateString()
                        )

                        ->whereNull(
                            'id_user'
                        )

                        ->first();

                return [

                    /*
                    |--------------------------------------------------------------------------
                    | ACTIVITY
                    |--------------------------------------------------------------------------
                    */

                    'total_rkh'
                    => $summary?->total_rkh ?? 0,

                    'total_lkh'
                    => $summary?->total_lkh ?? 0,

                    /*
                    |--------------------------------------------------------------------------
                    | RESULT
                    |--------------------------------------------------------------------------
                    */

                    'total_closing'
                    => $summary?->total_closing ?? 0,

                    'total_booking'
                    => $summary?->total_booking ?? 0,

                    /*
                    |--------------------------------------------------------------------------
                    | APPROVAL
                    |--------------------------------------------------------------------------
                    */

                    'total_pending_approval'
                    => $summary?->total_pending_approval ?? 0,

                    'total_approved'
                    => $summary?->total_approved ?? 0,

                    'total_revised'
                    => $summary?->total_revised ?? 0,

                    'total_reject'
                    => $summary?->total_reject ?? 0,
                ];
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SALES KPI
    |--------------------------------------------------------------------------
    */

    public function getSalesKpi(
        string $userId
    ): array {

        return Cache::remember(

            $this->salesCacheKey($userId),

            now()->addSeconds(30),

            function () use ($userId) {

                $summary =
                    DashboardDailySummary::query()

                        ->whereDate(
                            'summary_date',
                            now()->toDateString()
                        )

                        ->where(
                            'id_user',
                            $userId
                        )

                        ->first();

                return [

                    'total_rkh'
                    => $summary?->total_rkh ?? 0,

                    'total_lkh'
                    => $summary?->total_lkh ?? 0,

                    'total_follow_up'
                    => $summary?->total_follow_up ?? 0,

                    'total_closing'
                    => $summary?->total_closing ?? 0,

                    'total_booking'
                    => $summary?->total_booking ?? 0,

                    'total_pending_approval'
                    => $summary?->total_pending_approval ?? 0,

                    'total_approved'
                    => $summary?->total_approved ?? 0,

                    'total_revised'
                    => $summary?->total_revised ?? 0,

                    'total_reject'
                    => $summary?->total_reject ?? 0,
                ];
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CACHE KEY
    |--------------------------------------------------------------------------
    */

    protected function supervisorCacheKey(): string
    {
        return sprintf(

            'dashboard:kpi:supervisor:%s',

            now()->toDateString()
        );
    }

    protected function salesCacheKey(
        string $userId
    ): string {

        return sprintf(

            'dashboard:kpi:sales:%s:%s',

            $userId,

            now()->toDateString()
        );
    }
}
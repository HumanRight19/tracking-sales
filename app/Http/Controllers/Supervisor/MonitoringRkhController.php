<?php

namespace App\Http\Controllers\Supervisor;
use App\Http\Controllers\Controller;

use App\Models\User;
use Illuminate\Http\Request;
use App\Services\Monitoring\MonitoringRkhService;
use App\Services\Monitoring\MonitoringDetailService;
use App\Services\Monitoring\MonitoringTimelineService;
use App\Services\Monitoring\MonitoringStatisticsService;

class MonitoringRkhController extends Controller
{
    public function __construct(
        private readonly MonitoringRkhService $monitoringService,
        private readonly MonitoringDetailService $detailService,
        private readonly MonitoringTimelineService $timelineService,
        private readonly MonitoringStatisticsService $statisticsService,
    ) {
    }

    public function index(Request $request)
    {
        $filters = $request->only([

            'search',

            'sales',

            'approval_status',

            'status_proses',

            'tanggal_awal',

            'tanggal_akhir',
        ]);

        $monitorings = $this->monitoringService
            ->getMonitoringList($filters);

        $statistics = $this->statisticsService
            ->calculate(
                \App\Models\Rkh::query()
            );

        $selectedId =

            $request->input('selected')

            ??

            ($monitorings->items()[0]['id'] ?? null);

        $selectedMonitoring = null;

        $timeline = [];

        if ($selectedId) {

            $selectedMonitoring =
                $this->detailService
                    ->getDetail($selectedId);

            $timeline =
                $this->timelineService
                    ->getTimeline($selectedId);
        }

        $sales = User::query()

            ->select([
                'id',
                'name'
            ])

            ->orderBy('name')

            ->get();

        return view(
            'supervisor.monitoring.rkh.index',
            [

                'statistics' => $statistics,

                'monitorings' => $monitorings,

                'selectedMonitoring' => $selectedMonitoring,

                'timeline' => $timeline,

                'sales' => $sales,
            ]
        );
    }

    public function show(string $id)
    {
        return response()->json(

            $this->detailService
                ->getDetail($id)
        );
    }

    public function timeline(string $id)
    {
        return response()->json(

            $this->timelineService
                ->getTimeline($id)
        );
    }

    public function statistics()
    {
        return response()->json(

            $this->statisticsService
                ->calculate(
                    \App\Models\Rkh::query()
                )
        );
    }

    public function polling()
    {
        return response()->json([

            'monitorings' =>

                $this->monitoringService
                    ->getPollingData(),

            'statistics' =>

                $this->statisticsService
                    ->calculate(
                        \App\Models\Rkh::query()
                    ),
        ]);
    }
}
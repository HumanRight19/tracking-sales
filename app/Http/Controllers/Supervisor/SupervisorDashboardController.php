<?php

namespace App\Http\Controllers\Supervisor;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Models\Rkh;
use App\Services\Dashboard\KpiDashboardService;
use App\Services\Dashboard\MonitoringDashboardService;
use App\Services\Dashboard\SupervisorDashboardService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Support\ApprovalStatus;

class SupervisorDashboardController extends Controller
{
    public function __construct(

        protected SupervisorDashboardService $supervisorDashboardService,

        protected KpiDashboardService $kpiDashboardService,

        protected MonitoringDashboardService $monitoringDashboardService,
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | MAIN DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function index(): View
    {
        $pendingApprovals =
            $this->supervisorDashboardService
                ->pendingApprovals();

        $activities =
            $this->supervisorDashboardService
                ->latestActivities();

        $kpi =
            $this->kpiDashboardService
                ->getSupervisorKpi();

        $salesMonitoring =
            $this->monitoringDashboardService
                ->activeSalesMonitoring();

        return view(

            'supervisor.dashboard.index',

            compact(

                'pendingApprovals',

                'activities',

                'kpi',

                'salesMonitoring',
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVAL WORKSPACE
    |--------------------------------------------------------------------------
    */

    protected function approvalQuery()
    {
        return Rkh::query()

            ->whereHas(

                'user',

                fn($query) =>

                $query->where(
                    'supervisor_id',
                    auth()->id()
                )
            );
    }

    public function approvalWorkspace(
        Request $request
    ): View {

        $search =
            $request->string('search')->toString();

        $salesId =
            $request->string('sales')->toString();

        $approvalStatus =
            $request->string('status')->toString();

        $query = $this->approvalQuery()

            ->with([

                'user',

                'daprok',

                'approvalStatus',

                'statusProses',

                'statusOutcome',

                'tujuanVisit',

                'parent',

                'approvalHistories',
            ])

            ->latest();

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if ($search) {

            $query->where(function ($q) use ($search) {

                $q->whereHas('user', function ($userQuery) use ($search) {

                    $userQuery->where(
                        'name',
                        'like',
                        "%{$search}%"
                    );
                })

                    ->orWhereHas('daprok', function ($daprokQuery) use ($search) {

                        $daprokQuery->where(
                            'nama_instansi',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER SALES
        |--------------------------------------------------------------------------
        */

        if ($salesId) {

            $query->where(
                'id_user',
                $salesId
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER APPROVAL STATUS
        |--------------------------------------------------------------------------
        */

        if ($approvalStatus) {

            $query->whereHas(

                'approvalStatus',

                fn($query) =>

                $query->where(
                    'kode_status',
                    $approvalStatus
                )
            );
        }

        /*
        |--------------------------------------------------------------------------
        | APPROVAL DATA
        |--------------------------------------------------------------------------
        */

        $approvals =
            $query
                ->paginate(15)
                ->withQueryString();

        $approvalItems =
            $approvals
                ->getCollection()
                ->map(
                    fn($rkh) =>
                    $this->transformApproval($rkh)
                );

        /*
        |--------------------------------------------------------------------------
        | STATS
        |--------------------------------------------------------------------------
        */

        $stats = [

            'pending' =>
                $this->approvalCount(
                    ApprovalStatus::PENDING
                ),

            'approved' =>
                $this->approvalCount(
                    ApprovalStatus::APPROVED
                ),

            'rejected' =>
                $this->approvalCount(
                    ApprovalStatus::REJECTED
                ),

            'revision' =>
                $this->approvalCount(
                    ApprovalStatus::REVISION
                ),
        ];

        /*
        |--------------------------------------------------------------------------
        | SELECTED APPROVAL
        |--------------------------------------------------------------------------
        */

        // $selectedApproval = $approvals->first()

        //     ? $this->transformApproval(
        //         $approvals->first()
        //     )

        //     : null;

        $selectedApproval =

            $approvals->first()

            ? $this->transformApproval(
                $approvals->first()
            )

            : null;

        return view(

            'supervisor.approval.index',

            compact(

                'approvals',

                'approvalItems',

                'selectedApproval',

                'stats',
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TRANSFORM APPROVAL
    |--------------------------------------------------------------------------
    */

    protected function transformApproval(
        Rkh $rkh
    ): array {

        return [

            'id' => $rkh->id,

            'sales' => [

                'id' => $rkh->user?->id,

                'name' => $rkh->user?->name,
            ],

            'daprok' => [

                'id' => $rkh->daprok?->id,

                'name' => $rkh->daprok?->nama_instansi,
            ],

            'approval_status' =>
                $rkh->approvalStatus?->kode_status,

            'status_proses' =>
                $rkh->statusProses?->nama_status,

            'status_outcome' =>
                $rkh->statusOutcome?->nama_status,

            'tanggal' =>
                optional(
                    $rkh->tanggal_rencana_pelaksanaan
                )->format('d M Y'),

            'jam' =>
                optional(
                    $rkh->tanggal_rencana_pelaksanaan
                )->format('H:i'),

            'tujuan_visit' =>
                $rkh->tujuanVisit?->nama_tujuan,

            'note' =>
                $rkh->last_revision_note,

            'level_follow_up' =>
                $rkh->level_follow_up,

            'created_at' =>
                optional(
                    $rkh->created_at
                )->format('d M Y H:i'),

            'approval_histories' =>

                $rkh->approvalHistories
                    ->map(function ($history) {

                        return [

                            'status' =>
                                $history->approval_action,

                            'note' =>
                                $history->approval_note,

                            'acted_at' =>
                                optional(
                                    $history->acted_at
                                )->format('d M Y H:i'),
                        ];
                    })
                    ->values(),
        ];
    }

    /*
|--------------------------------------------------------------------------
| REALTIME KPI
|--------------------------------------------------------------------------
*/

    public function realtimeKpi(): JsonResponse
    {
        return $this->hashedResponse([

            'kpi' =>

                $this->kpiDashboardService
                    ->getSupervisorKpi(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REALTIME APPROVALS
    |--------------------------------------------------------------------------
    */

    public function realtimeApprovals(): JsonResponse
    {
        return $this->hashedResponse([

            'pending_approvals' =>

                $this->supervisorDashboardService
                    ->pendingApprovals(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REALTIME ACTIVITIES
    |--------------------------------------------------------------------------
    */

    public function realtimeActivities(): JsonResponse
    {
        return $this->hashedResponse([

            'activities' =>

                $this->supervisorDashboardService
                    ->latestActivities(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REALTIME MONITORING
    |--------------------------------------------------------------------------
    */

    public function realtimeMonitoring(): JsonResponse
    {
        return $this->hashedResponse([

            'sales_monitoring' =>

                $this->monitoringDashboardService
                    ->activeSalesMonitoring(),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | HELPER APPROVAL COUNT
    |--------------------------------------------------------------------------
    */
    protected function approvalCount(
        string $status
    ): int {

        return $this->approvalQuery()

            ->whereHas(

                'approvalStatus',

                fn($query) =>

                $query->where(
                    'kode_status',
                    $status
                )
            )

            ->count();
    }

    /*
    |--------------------------------------------------------------------------
    | HASHED RESPONSE
    |--------------------------------------------------------------------------
    */

    protected function hashedResponse(
        array $payload
    ): JsonResponse {

        $payload['hash'] =

            md5(
                json_encode(
                    $payload
                )
            );

        return response()->json(
            $payload
        );
    }
}
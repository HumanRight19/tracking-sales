<?php

namespace App\Http\Controllers\Supervisor;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Models\Rkh;
use App\Services\Rkh\ApprovalRkhService;
use App\Support\ApprovalStatus;
use Illuminate\Http\Request;

class ApprovalRkhController extends Controller
{
    /*
|--------------------------------------------------------------------------
| POLLING
|--------------------------------------------------------------------------
*/

    public function polling(): JsonResponse
    {
        $approvals = $this->approvalQuery()

            ->with([

                'user',

                'daprok',

                'approvalStatus',
            ])

            ->latest()

            ->take(20)

            ->get()

            ->map(function ($approval) {

                return [

                    'id' => $approval->id,

                    'uuid' => $approval->uuid,

                    'sales' =>
                        $approval->user?->name,

                    'company' =>
                        $approval->daprok?->nama_instansi,

                    'date' =>
                        optional(
                            $approval->tanggal_rencana_pelaksanaan
                        )?->format('d M Y'),

                    'follow_up' =>
                        $approval->level_follow_up,

                    'note' =>
                        $approval->last_revision_note,

                    'approval_status' =>
                        $approval->approvalStatus?->kode_status,

                    'approval_badge' => match (
                    $approval->approvalStatus?->kode_status
                ) {

                        ApprovalStatus::APPROVED
                        => 'approved',

                        ApprovalStatus::REJECTED
                        => 'rejected',

                        ApprovalStatus::REVISION
                        => 'revision',

                        default
                        => 'pending_approval',
                    },

                    'approve_url' => route(
                        'supervisor.approval.approve',
                        $approval
                    ),

                    'reject_url' => route(
                        'supervisor.approval.reject',
                        $approval
                    ),

                    'revision_url' => route(
                        'supervisor.approval.revision',
                        $approval
                    ),
                ];
            });

        return response()->json([

            'stats' => [

                'pending'
                => $this->approvalCount(
                        ApprovalStatus::PENDING
                    ),

                'approved'
                => $this->approvalCount(
                        ApprovalStatus::APPROVED
                    ),

                'rejected'
                => $this->approvalCount(
                        ApprovalStatus::REJECTED
                    ),

                'revision'
                => $this->approvalCount(
                        ApprovalStatus::REVISION
                    ),
            ],

            'approvals' => $approvals,
        ]);
    }

    public function approve(
        Request $request,
        Rkh $rkh,
        ApprovalRkhService $service,
    ) {
        $this->authorize(
            'approve',
            $rkh
        );

        $service->handle(

            rkh: $rkh,

            approver: $request->user(),

            approvalStatus:
            ApprovalStatus::APPROVED,

            note:
            $request->note,
        );

        return back()->with(
            'success',
            'RKH berhasil di-approve.'
        );
    }

    public function revision(
        Request $request,
        Rkh $rkh,
        ApprovalRkhService $service,
    ) {
        $this->authorize(
            'requestRevision',
            $rkh
        );

        $service->handle(

            rkh: $rkh,

            approver: $request->user(),

            approvalStatus:
            ApprovalStatus::REVISION,

            note:
            $request->note,
        );

        return back()->with(
            'success',
            'RKH dikembalikan untuk revisi.'
        );
    }

    public function reject(
        Request $request,
        Rkh $rkh,
        ApprovalRkhService $service,
    ) {
        $this->authorize(
            'reject',
            $rkh
        );

        $service->handle(

            rkh: $rkh,

            approver: $request->user(),

            approvalStatus:
            ApprovalStatus::REJECTED,

            note:
            $request->note,
        );

        return back()->with(
            'success',
            'RKH berhasil ditolak.'
        );
    }

    private function approvalCount(string $status): int
    {
        return $this->approvalQuery()

            ->whereHas(
                'approvalStatus',
                fn($query) => $query->where(
                    'kode_status',
                    $status
                )
            )

            ->count();
    }

    private function approvalQuery()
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
}
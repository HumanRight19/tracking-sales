<?php

namespace App\Services\Rkh;

use App\Models\ApprovalHistory;
use App\Models\Rkh;
use App\Models\User;
use App\Models\RefApprovalStatus;
use App\Services\Activity\LogActivityService;
use App\Services\Notification\CreateNotificationService;
use App\Services\Notification\DispatchNotificationService;
use App\Support\ApprovalStatus;
use App\Support\NotificationType;
use App\Support\SeverityLevel;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ApprovalRkhService
{
    public function __construct(

        protected LogActivityService $logActivityService,

        protected CreateNotificationService $notificationService,
    ) {
    }

    public function handle(
        Rkh $rkh,
        User $approver,
        string $approvalStatus,
        ?string $note = null,
    ): Rkh {

        return DB::transaction(function () use ($rkh, $approver, $approvalStatus, $note) {

            /*
            |--------------------------------------------------------------------------
            | LOCK RKH
            |--------------------------------------------------------------------------
            */

            $lockedRkh = Rkh::query()

                ->where('id', $rkh->id)

                ->lockForUpdate()

                ->firstOrFail();

            /*
            |--------------------------------------------------------------------------
            | VALIDATE ACTIVE
            |--------------------------------------------------------------------------
            */

            $this->validateActiveRkh(
                $lockedRkh
            );

            /*
            |--------------------------------------------------------------------------
            | VALIDATE APPROVAL STATE
            |--------------------------------------------------------------------------
            */

            $lockedRkh->load(
                'approvalStatus'
            );

            $this->validateTransition(
                $lockedRkh
            );

            /*
            |--------------------------------------------------------------------------
            | VALIDATE STATUS
            |--------------------------------------------------------------------------
            */

            $this->validateApprovalStatus(
                $approvalStatus
            );

            /*
            |--------------------------------------------------------------------------
            | ONLY FINAL STATES
            |--------------------------------------------------------------------------
            */

            if (

                in_array(

                    $approvalStatus,

                    [
                        ApprovalStatus::PENDING,
                    ]
                )
            ) {

                throw new RuntimeException(
                    'Status approval tidak diizinkan.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | RESOLVE APPROVAL STATUS UUID
            |--------------------------------------------------------------------------
            */

            $statusReference =
                $this->resolveApprovalStatus(
                    $approvalStatus
                );

            /*
            |--------------------------------------------------------------------------
            | PREVENT SELF APPROVAL
            |--------------------------------------------------------------------------
            */

            $this->validateApprover(
                $lockedRkh,
                $approver
            );

            /*
            |--------------------------------------------------------------------------
            | VALIDASI NOTE UNTK REVISI
            |--------------------------------------------------------------------------
            */

            $this->validateNote(
                $approvalStatus,
                $note
            );

            /*
            |--------------------------------------------------------------------------
            | UPDATE RKH
            |--------------------------------------------------------------------------
            */

            $this->updateApproval(

                rkh:
                $lockedRkh,

                approver:
                $approver,

                statusReference:
                $statusReference,

                approvalStatus:
                $approvalStatus,

                note:
                $note,
            );


            /*
            |--------------------------------------------------------------------------
            | REFRESH UPDATED DATA
            |--------------------------------------------------------------------------
            */

            $updatedRkh = $lockedRkh
                ->fresh()
                ->load([
                    'approvalStatus',
                ]);

            /*
            |--------------------------------------------------------------------------
            | APPROVAL HISTORY
            |--------------------------------------------------------------------------
            */

            $this->createApprovalHistory(

                rkh:
                $updatedRkh,

                approver:
                $approver,

                statusReference:
                $statusReference,

                approvalStatus:
                $approvalStatus,

                note:
                $note,
            );

            /*
            |--------------------------------------------------------------------------
            | ACTIVITY LOG
            |--------------------------------------------------------------------------
            */

            $activity =
                $this->logActivityService
                    ->log(

                        eventCode:
                        'RKH_APPROVAL_UPDATED',

                        user:
                        $approver,

                        subject:
                        $lockedRkh,

                        payload: [

                            'approval_status'
                            => $approvalStatus,

                            'note'
                            => $note,
                        ]
                    );

            /*
            |--------------------------------------------------------------------------
            | NOTIFICATION TYPE
            |--------------------------------------------------------------------------
            */

            $notificationType =
                match ($approvalStatus) {

                    ApprovalStatus::APPROVED
                    => NotificationType::RKH_APPROVAL,

                    ApprovalStatus::REVISION
                    => NotificationType::RKH_REVISION,

                    ApprovalStatus::REJECTED
                    => NotificationType::RKH_REJECTED,

                    default
                    => NotificationType::SYSTEM,
                };

            /*
            |--------------------------------------------------------------------------
            | CREATE NOTIFICATION
            |--------------------------------------------------------------------------
            */

            $notification =
                $this->notificationService
                    ->handle(

                        title:
                        'Status approval RKH diperbarui',

                        message:
                        $this->notificationMessage(
                            $approvalStatus
                        ),

                        type:
                        $notificationType,

                        severityLevel:
                        SeverityLevel::INFO,

                        activityLog:
                        $activity,

                        idRkh:
                        $lockedRkh->id,

                        idDaprok:
                        $lockedRkh->id_daprok,
                    );

            /*
            |--------------------------------------------------------------------------
            | DISPATCH RECIPIENT
            |--------------------------------------------------------------------------
            */

            DispatchNotificationService::handle(

                notification:
                $notification,

                userIds: [

                    $lockedRkh->id_user,
                ]
            );

            return $lockedRkh

                ->fresh()

                ->load([

                    'approvalStatus',

                    'user',

                    'daprok',
                ]);
        });
    }

    /*
|--------------------------------------------------------------------------
| VALIDATION
|--------------------------------------------------------------------------
*/

    private function validateActiveRkh(
        Rkh $rkh
    ): void {
        if (!$rkh->is_active) {

            throw new RuntimeException(
                'RKH sudah tidak aktif.'
            );
        }
    }

    private function validateTransition(
        Rkh $rkh
    ): void {
        if (

            $rkh->approvalStatus?->kode_status
            !== ApprovalStatus::PENDING

        ) {

            throw new RuntimeException(
                'RKH sudah diproses sebelumnya.'
            );
        }
    }

    private function validateApprovalStatus(
        string $approvalStatus
    ): void {
        if (

            !in_array(

                $approvalStatus,

                ApprovalStatus::values()

            )

        ) {

            throw new RuntimeException(
                'Status approval tidak valid.'
            );
        }

        if (

            $approvalStatus
            === ApprovalStatus::PENDING

        ) {

            throw new RuntimeException(
                'Status approval tidak diizinkan.'
            );
        }
    }

    private function validateApprover(
        Rkh $rkh,
        User $approver
    ): void {
        if (

            $rkh->id_user
            === $approver->id

        ) {

            throw new RuntimeException(
                'Tidak dapat approve RKH sendiri.'
            );
        }
    }

    private function validateNote(
        string $approvalStatus,
        ?string $note
    ): void {
        if (

            in_array(

                $approvalStatus,

                [

                    ApprovalStatus::REVISION,

                    ApprovalStatus::REJECTED,
                ]

            )

            && blank($note)

        ) {

            throw new RuntimeException(
                'Catatan wajib diisi.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | RESOLVER
    |--------------------------------------------------------------------------
    */

    private function resolveApprovalStatus(
        string $approvalStatus
    ): RefApprovalStatus {
        return RefApprovalStatus::query()

            ->where(
                'kode_status',
                $approvalStatus
            )

            ->where(
                'is_active',
                true
            )

            ->firstOrFail();
    }

    /*
    |--------------------------------------------------------------------------
    | ACTION
    |--------------------------------------------------------------------------
    */

    private function updateApproval(
        Rkh $rkh,
        User $approver,
        RefApprovalStatus $statusReference,
        string $approvalStatus,
        ?string $note,
    ): void {

        $rkh->update([

            'id_ref_approval_status'
            => $statusReference->id,

            'approved_at'
            => now(),

            'approved_by'
            => $approver->id,

            'last_revision_note'
            => $approvalStatus === ApprovalStatus::REVISION
                ? $note
                : null,

            'revision_count'
            => $approvalStatus === ApprovalStatus::REVISION
                ? $rkh->revision_count + 1
                : $rkh->revision_count,
        ]);
    }

    private function createApprovalHistory(
        Rkh $rkh,
        User $approver,
        RefApprovalStatus $statusReference,
        string $approvalStatus,
        ?string $note,
    ): void {

        ApprovalHistory::create([

            'id_rkh'
            => $rkh->id,

            'id_user'
            => $approver->id,

            'approval_action'
            => $approvalStatus,

            'approval_note'
            => $note,

            'snapshot_payload' => [

                'rkh'
                => $rkh->fresh()->toArray(),

                'approval_status'
                => $approvalStatus,

                'approval_status_id'
                => $statusReference->id,
            ],

            'acted_at'
            => now(),
        ]);
    }

    private function notificationMessage(
        string $approvalStatus
    ): string {

        return match ($approvalStatus) {

            ApprovalStatus::APPROVED
            => 'RKH Anda telah disetujui supervisor.',

            ApprovalStatus::REVISION
            => 'RKH Anda dikembalikan untuk revisi.',

            ApprovalStatus::REJECTED
            => 'RKH Anda ditolak supervisor.',

            default
            => 'Status approval diperbarui.',
        };
    }
}
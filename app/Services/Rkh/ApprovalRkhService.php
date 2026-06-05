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

                ->where(
                    'id',
                    $rkh->id
                )

                ->lockForUpdate()

                ->first();

            if (!$lockedRkh) {

                throw new RuntimeException(
                    'RKH tidak ditemukan.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDATE ACTIVE
            |--------------------------------------------------------------------------
            */

            if (!$lockedRkh->is_active) {

                throw new RuntimeException(
                    'RKH sudah tidak aktif.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDATE APPROVAL STATE
            |--------------------------------------------------------------------------
            */

            $lockedRkh->load('approvalStatus');

            if (
                $lockedRkh->approvalStatus?->kode_status
                !== ApprovalStatus::PENDING
            ) {
                throw new RuntimeException(
                    'RKH sudah diproses sebelumnya.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDATE STATUS
            |--------------------------------------------------------------------------
            */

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

            $statusReference = RefApprovalStatus::query()

                ->where(
                    'kode_status',
                    $approvalStatus
                )

                ->where(
                    'is_active',
                    true
                )

                ->first();

            if (!$statusReference) {

                throw new RuntimeException(
                    'Referensi approval status tidak ditemukan.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | PREVENT SELF APPROVAL
            |--------------------------------------------------------------------------
            */

            if (

                $lockedRkh->id_user
                === $approver->id
            ) {

                throw new RuntimeException(
                    'Tidak dapat approve RKH sendiri.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDASI NOTE UNTK REVISI
            |--------------------------------------------------------------------------
            */

            if (

                $approvalStatus === ApprovalStatus::REVISION

                && blank($note)

            ) {

                throw new RuntimeException(
                    'Catatan revisi wajib diisi.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | UPDATE RKH
            |--------------------------------------------------------------------------
            */

            $lockedRkh->update([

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
                    ? $lockedRkh->revision_count + 1
                    : $lockedRkh->revision_count,
            ]);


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

            ApprovalHistory::create([

                'id_rkh'
                => $lockedRkh->id,

                'id_user'
                => $approver->id,

                'approval_action'
                => $approvalStatus,

                'approval_note'
                => $note,

                'snapshot_payload' => [

                    'rkh'
                    => $updatedRkh->toArray(),

                    'approval_status'
                    => $approvalStatus,

                    'approval_status_id'
                    => $statusReference->id,
                ],

                'acted_at'
                => now(),
            ]);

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
                        'RKH Anda telah diproses supervisor.',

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
}
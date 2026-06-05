<?php

namespace App\Services\Notification;

use App\Models\NotificationRecipient;
use App\Models\User;
use App\Services\Activity\LogActivityService;
use App\Support\SeverityLevel;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MarkNotificationReadService
{
    public function __construct(

        protected LogActivityService $logActivityService,
    ) {
    }

    /**
     * Mark notification as read safely.
     */
    public function handle(
        NotificationRecipient $recipient,
        User $user,
    ): NotificationRecipient {

        return DB::transaction(function () use ($recipient, $user) {

            /*
            |--------------------------------------------------------------------------
            | LOCK RECIPIENT
            |--------------------------------------------------------------------------
            */

            $lockedRecipient =
                NotificationRecipient::query()

                    ->where(
                        'id',
                        $recipient->id
                    )

                    ->lockForUpdate()

                    ->first();

            if (!$lockedRecipient) {

                throw new RuntimeException(
                    'Notification recipient tidak ditemukan.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDATE OWNERSHIP
            |--------------------------------------------------------------------------
            */

            if (

                $lockedRecipient->id_user
                !==
                $user->id
            ) {

                throw new RuntimeException(
                    'Tidak memiliki akses notification ini.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | PREVENT DUPLICATE READ
            |--------------------------------------------------------------------------
            */

            if ($lockedRecipient->is_read) {

                return $lockedRecipient;
            }

            /*
            |--------------------------------------------------------------------------
            | UPDATE READ STATUS
            |--------------------------------------------------------------------------
            */

            $lockedRecipient->update([

                'is_read'
                => true,

                'read_at'
                => now(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | ACTIVITY LOG
            |--------------------------------------------------------------------------
            */

            $this->logActivityService
                ->log(

                    eventCode:
                    'NOTIFICATION_READ',

                    user:
                    $user,

                    subject:
                    $lockedRecipient->notification,

                    payload: [

                        'notification_id'
                        => $lockedRecipient->id_notification,
                    ],

                    severityLevel:
                    SeverityLevel::INFO,
                );

            return $lockedRecipient->fresh();
        });
    }
}
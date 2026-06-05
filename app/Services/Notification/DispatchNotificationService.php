<?php

namespace App\Services\Notification;

use App\Models\Notification;
use App\Models\NotificationRecipient;
use Illuminate\Support\Facades\DB;

class DispatchNotificationService
{
    public static function handle(
        Notification $notification,
        array $userIds = []
    ): void {

        DB::transaction(function () use ($notification, $userIds) {

            foreach ($userIds as $userId) {

                NotificationRecipient::firstOrCreate(

                    [

                        'id_notification'
                        => $notification->id,

                        'id_user'
                        => $userId,
                    ],

                    [

                        'is_read'
                        => false,

                        'is_delivered'
                        => true,

                        'delivered_at'
                        => now(),
                    ]
                );
            }
        });
    }
}
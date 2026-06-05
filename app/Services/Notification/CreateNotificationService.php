<?php

namespace App\Services\Notification;

use App\Models\ActivityLog;
use App\Models\Notification;

class CreateNotificationService
{
    public function handle(

        string $title,

        string $message,

        string $type,

        string $severityLevel = 'INFO',

        ?ActivityLog $activityLog = null,

        ?string $actionUrl = null,

        ?string $idRkh = null,

        ?string $idLkh = null,

        ?string $idDaprok = null,

        bool $isBroadcast = false,
    ): Notification {

        return Notification::create([

            'id_activity_log'
            => $activityLog?->id,

            'title'
            => $title,

            'message'
            => $message,

            'notification_type'
            => $type,

            'severity_level'
            => $severityLevel,

            'action_url'
            => $actionUrl,

            'id_rkh'
            => $idRkh,

            'id_lkh'
            => $idLkh,

            'id_daprok'
            => $idDaprok,

            'is_broadcast'
            => $isBroadcast,

            'published_at'
            => now(),
        ]);
    }
}
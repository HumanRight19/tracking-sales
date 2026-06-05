<?php

namespace App\Services\Activity;

use App\Models\ActivityLog;
use App\Models\User;
use App\Support\SeverityLevel;
use Illuminate\Database\Eloquent\Model;

class LogActivityService
{
    public function __construct(

        protected ActivityContextResolverService $contextResolver,
    ) {
    }

    public function log(

        string $eventCode,

        ?User $user = null,

        ?Model $subject = null,

        array $payload = [],

        array $metadata = [],

        string $severityLevel = SeverityLevel::INFO,
    ): ActivityLog {

        /*
        |--------------------------------------------------------------------------
        | BUSINESS CONTEXT
        |--------------------------------------------------------------------------
        */

        $context =
            $this->contextResolver
                ->resolve($subject);

        /*
        |--------------------------------------------------------------------------
        | SYSTEM METADATA
        |--------------------------------------------------------------------------
        */

        $defaultMetadata = [

            'ip_address'
            => request()?->ip(),

            'user_agent'
            => request()?->userAgent(),

            'url'
            => request()?->fullUrl(),

            'method'
            => request()?->method(),
        ];

        /*
        |--------------------------------------------------------------------------
        | MERGE METADATA
        |--------------------------------------------------------------------------
        */

        $metadata = array_merge(

            $defaultMetadata,

            $metadata
        );

        /*
        |--------------------------------------------------------------------------
        | CREATE IMMUTABLE LOG
        |--------------------------------------------------------------------------
        */

        return ActivityLog::create([

            'id_user'
            => $user?->id,

            'event_code'
            => $eventCode,

            'subject_type'
            => $subject
                ? get_class($subject)
                : null,

            'subject_id'
            => $subject?->id,

            'id_rkh'
            => $context['id_rkh'],

            'id_lkh'
            => $context['id_lkh'],

            'id_daprok'
            => $context['id_daprok'],

            'payload'
            => $payload,

            'metadata'
            => $metadata,

            'severity_level'
            => $severityLevel,

            'occurred_at'
            => now(),
        ]);
    }
}
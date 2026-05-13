<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Str;

class AuditService
{
    public function log(string $action, array $payload = null, ?string $userId = null): void
    {
        ActivityLog::create([
            'id' => (string) Str::uuid(),
            'user_id' => $userId ?? auth()->id(),
            'action' => $action,
            'payload' => $payload ? json_encode($payload) : null,
        ]);
    }
}
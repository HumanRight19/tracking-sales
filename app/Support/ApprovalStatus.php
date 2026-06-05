<?php

namespace App\Support;

final class ApprovalStatus
{
    public const PENDING =
        'PENDING';

    public const APPROVED =
        'APPROVED';

    public const REJECTED =
        'REJECTED';

    public const REVISION =
        'REVISION';

    public static function values(): array
    {
        return [

            self::PENDING,

            self::APPROVED,

            self::REJECTED,

            self::REVISION,
        ];
    }
}
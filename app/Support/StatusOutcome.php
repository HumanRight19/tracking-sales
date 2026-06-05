<?php

namespace App\Support;

class StatusOutcome
{
    /*
    |--------------------------------------------------------------------------
    | STATUS OUTCOME
    |--------------------------------------------------------------------------
    */

    public const NORMAL = 'NORMAL';

    public const CLOSING = 'CLOSING';

    public const LIST_MERAH = 'LIST_MERAH';

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public static function all(): array
    {
        return [

            self::NORMAL,

            self::CLOSING,

            self::LIST_MERAH,
        ];
    }
}
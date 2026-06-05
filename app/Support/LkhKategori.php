<?php

namespace App\Support;

class LkhKategori
{
    public const HOT =
        'HOT';

    public const WARM =
        'WARM';

    public const COLD =
        'COLD';

    public static function all(): array
    {
        return [

            self::HOT,
            self::WARM,
            self::COLD,
        ];
    }

    public static function colors(): array
    {
        return [

            self::HOT
            => 'danger',

            self::WARM
            => 'warning',

            self::COLD
            => 'primary',
        ];
    }
}
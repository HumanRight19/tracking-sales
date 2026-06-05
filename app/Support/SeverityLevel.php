<?php

namespace App\Support;

class SeverityLevel
{
    public const DEBUG = 'DEBUG';

    public const INFO = 'INFO';

    public const WARNING = 'WARNING';

    public const ERROR = 'ERROR';

    public const CRITICAL = 'CRITICAL';

    public static function all(): array
    {
        return [

            self::DEBUG,

            self::INFO,

            self::WARNING,

            self::ERROR,

            self::CRITICAL,
        ];
    }
}
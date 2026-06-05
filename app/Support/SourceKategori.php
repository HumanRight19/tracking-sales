<?php

namespace App\Support;

class SourceKategori
{
    public const INITIAL = 'INITIAL';

    public const PIPELINE = 'PIPELINE';

    public const COLD = 'COLD';

    public static function all(): array
    {
        return [

            self::INITIAL,
            self::PIPELINE,
            self::COLD,
        ];
    }
}
<?php

namespace App\Support;

class Role
{
    /*
    |--------------------------------------------------------------------------
    | ROLES
    |--------------------------------------------------------------------------
    */

    public const SUPERVISOR = 'supervisor';

    public const ANALISIS_KONSUMTIF =
        'analisis_konsumtif';

    public const STAF_PEMASAR =
        'staf_pemasar';

    public const SRO_PRODUKTIF =
        'sro_produktif';

    public const TMS =
        'tms';

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public static function salesRoles(): array
    {
        return [

            self::ANALISIS_KONSUMTIF,

            self::STAF_PEMASAR,

            self::SRO_PRODUKTIF,

            self::TMS,
        ];
    }

    public static function all(): array
    {
        return [

            self::SUPERVISOR,

            ...self::salesRoles(),
        ];
    }
}
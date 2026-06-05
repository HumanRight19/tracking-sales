<?php

namespace App\Support;

class FraudFlag
{
    /*
    |--------------------------------------------------------------------------
    | GEO FRAUD
    |--------------------------------------------------------------------------
    */

    public const INVALID_GPS =
        'INVALID_GPS';

    public const GPS_TOO_FAR =
        'GPS_TOO_FAR';

    public const GPS_SPOOFING =
        'GPS_SPOOFING';

    public const MOCK_LOCATION =
        'MOCK_LOCATION';

    /*
    |--------------------------------------------------------------------------
    | IMAGE FRAUD
    |--------------------------------------------------------------------------
    */

    public const DUPLICATE_IMAGE =
        'DUPLICATE_IMAGE';

    public const INVALID_EXIF =
        'INVALID_EXIF';

    public const MODIFIED_IMAGE =
        'MODIFIED_IMAGE';

    public const EXIF_TAMPERING =
        'EXIF_TAMPERING';

    /*
    |--------------------------------------------------------------------------
    | MOVEMENT FRAUD
    |--------------------------------------------------------------------------
    */

    public const IMPOSSIBLE_MOVEMENT =
        'IMPOSSIBLE_MOVEMENT';

    /*
    |--------------------------------------------------------------------------
    | DEVICE FRAUD
    |--------------------------------------------------------------------------
    */

    public const ROOTED_DEVICE =
        'ROOTED_DEVICE';

    public const EMULATOR_DEVICE =
        'EMULATOR_DEVICE';

    /*
    |--------------------------------------------------------------------------
    | TIME FRAUD
    |--------------------------------------------------------------------------
    */

    public const INVALID_CAPTURE_TIME =
        'INVALID_CAPTURE_TIME';

    /*
    |--------------------------------------------------------------------------
    | NETWORK FRAUD
    |--------------------------------------------------------------------------
    */

    public const VPN_DETECTED =
        'VPN_DETECTED';

    public static function all(): array
    {
        return [

            self::INVALID_GPS,
            self::GPS_TOO_FAR,
            self::GPS_SPOOFING,
            self::MOCK_LOCATION,

            self::DUPLICATE_IMAGE,
            self::INVALID_EXIF,
            self::MODIFIED_IMAGE,
            self::EXIF_TAMPERING,

            self::IMPOSSIBLE_MOVEMENT,

            self::ROOTED_DEVICE,
            self::EMULATOR_DEVICE,

            self::INVALID_CAPTURE_TIME,

            self::VPN_DETECTED,
        ];
    }
}
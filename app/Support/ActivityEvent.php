<?php

namespace App\Support;

class ActivityEvent
{
    /*
    |--------------------------------------------------------------------------
    | RKH
    |--------------------------------------------------------------------------
    */

    public const RKH_CREATED =
        'RKH_CREATED';

    public const RKH_APPROVED =
        'RKH_APPROVED';

    public const RKH_REJECTED =
        'RKH_REJECTED';

    public const RKH_REVISION =
        'RKH_REVISION';

    /*
    |--------------------------------------------------------------------------
    | LKH
    |--------------------------------------------------------------------------
    */

    public const LKH_SUBMITTED =
        'LKH_SUBMITTED';

    public const LKH_VALIDATED =
        'LKH_VALIDATED';

    /*
    |--------------------------------------------------------------------------
    | FOLLOW UP
    |--------------------------------------------------------------------------
    */

    public const FOLLOW_UP_CREATED =
        'FOLLOW_UP_CREATED';

    public const FOLLOW_UP_LIMIT_REACHED =
        'FOLLOW_UP_LIMIT_REACHED';

    /*
    |--------------------------------------------------------------------------
    | FRAUD
    |--------------------------------------------------------------------------
    */

    public const GPS_FRAUD_DETECTED =
        'GPS_FRAUD_DETECTED';

    public const DUPLICATE_IMAGE_DETECTED =
        'DUPLICATE_IMAGE_DETECTED';

    /*
    |--------------------------------------------------------------------------
    | APPROVAL
    |--------------------------------------------------------------------------
    */

    public const APPROVAL_CREATED =
        'APPROVAL_CREATED';

    /*
    |--------------------------------------------------------------------------
    | NOTIFICATION
    |--------------------------------------------------------------------------
    */

    public const NOTIFICATION_CREATED =
        'NOTIFICATION_CREATED';
}
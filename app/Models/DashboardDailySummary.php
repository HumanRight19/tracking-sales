<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class DashboardDailySummary extends Model
{
    use HasUuid;

    protected $table = 'dashboard_daily_summaries';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [

        'summary_date',

        'id_user',

        'total_rkh',

        'total_lkh',

        'total_visit',

        'total_follow_up',

        'total_closing',

        'total_reject',

        'total_pending_approval',

        'total_approved',

        'total_revised',

        'total_estimasi_prospek',

        'total_booking',

        'aggregated_at',
    ];

    protected $casts = [

        'summary_date' => 'date',

        'aggregated_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'id_user'
        );
    }
}
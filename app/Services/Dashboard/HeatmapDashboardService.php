<?php

namespace App\Services\Dashboard;

use App\Models\BuktiKunjunganLkh;

class HeatmapDashboardService
{
    public static function points()
    {
        return BuktiKunjunganLkh::query()

            ->select([
                'latitude',
                'longitude',
                'timestamp',
            ])

            ->whereNotNull('latitude')

            ->whereNotNull('longitude')

            ->latest('timestamp')

            ->limit(500)

            ->get();
    }
}
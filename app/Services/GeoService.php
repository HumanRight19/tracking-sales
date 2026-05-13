<?php

namespace App\Services;

class GeoService
{
    // =========================================
    // HITUNG JARAK (HAVERSINE)
    // =========================================
    public function distance($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371000;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) ** 2 +
            cos(deg2rad($lat1)) *
            cos(deg2rad($lat2)) *
            sin($dLon / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    public function validateCoordinate($lat, $lon)
    {
        if ($lat < -90 || $lat > 90 || $lon < -180 || $lon > 180) {
            throw new \Exception('Koordinat tidak valid');
        }
    }

    // =========================================
    // VALIDASI GEOFENCE
    // =========================================
    public function validateGeofence($userLat, $userLon, $targetLat, $targetLon)
    {
        $radius = config('geofence.radius_meter');

        $distance = $this->distance($userLat, $userLon, $targetLat, $targetLon);

        if ($distance > $radius) {
            throw new \Exception("Diluar area kunjungan ({$distance} m)");
        }
    }

    // =========================================
    // VALIDASI SPEED (ANTI TELEPORT)
    // =========================================

    public function validateSpeed($lastLat, $lastLon, $lastTime, $currentLat, $currentLon)
    {
        if (!$lastLat || !$lastLon || !$lastTime)
            return;

        $distance = $this->distance($lastLat, $lastLon, $currentLat, $currentLon);
        $timeDiff = now()->diffInSeconds($lastTime);

        if ($timeDiff == 0)
            return;

        $speed = $distance / $timeDiff;

        if ($speed > config('geofence.max_speed_mps')) {
            throw new \Exception("Pergerakan tidak wajar");
        }
    }
}
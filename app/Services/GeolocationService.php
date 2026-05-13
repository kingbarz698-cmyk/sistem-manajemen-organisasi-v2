<?php

namespace App\Services;

class GeolocationService
{
    private const EARTH_RADIUS_METER = 6371000;

    /**
     * Hitung jarak antara dua koordinat GPS menggunakan formula Haversine.
     * Mengembalikan jarak dalam satuan meter.
     *
     * @param float $lat1 Latitude titik pertama (user)
     * @param float $lng1 Longitude titik pertama (user)
     * @param float $lat2 Latitude titik kedua (kegiatan)
     * @param float $lng2 Longitude titik kedua (kegiatan)
     * @return float Jarak dalam meter
     */
    public function hitungJarak(
        float $lat1,
        float $lng1,
        float $lat2,
        float $lng2
    ): float {
        $phi1    = deg2rad($lat1);
        $phi2    = deg2rad($lat2);
        $dPhi    = deg2rad($lat2 - $lat1);
        $dLambda = deg2rad($lng2 - $lng1);

        $a = sin($dPhi / 2) ** 2
            + cos($phi1) * cos($phi2) * sin($dLambda / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return self::EARTH_RADIUS_METER * $c;
    }

    /**
     * Periksa apakah user berada dalam radius yang ditentukan.
     */
    public function dalamRadius(
        float $userLat,
        float $userLng,
        float $targetLat,
        float $targetLng,
        int   $radiusMeter
    ): bool {
        $jarak = $this->hitungJarak($userLat, $userLng, $targetLat, $targetLng);
        return $jarak <= $radiusMeter;
    }

    /**
     * Format jarak ke string yang mudah dibaca.
     */
    public function formatJarak(float $meter): string
    {
        if ($meter < 1000) {
            return round($meter) . ' meter';
        }

        return number_format($meter / 1000, 2) . ' km';
    }
}

<?php

namespace App\Services\Decision;

use InvalidArgumentException;

class Haversine
{
    public const EARTH_RADIUS_KM = 6371.0;

    public function distanceKm(float $latitudeOne, float $longitudeOne, float $latitudeTwo, float $longitudeTwo): float
    {
        $this->validateCoordinate($latitudeOne, $longitudeOne);
        $this->validateCoordinate($latitudeTwo, $longitudeTwo);

        $latitudeDelta = deg2rad($latitudeTwo - $latitudeOne);
        $longitudeDelta = deg2rad($longitudeTwo - $longitudeOne);
        $latitudeOne = deg2rad($latitudeOne);
        $latitudeTwo = deg2rad($latitudeTwo);
        $a = sin($latitudeDelta / 2) ** 2 + cos($latitudeOne) * cos($latitudeTwo) * sin($longitudeDelta / 2) ** 2;

        return 2 * self::EARTH_RADIUS_KM * asin(sqrt(min(1, max(0, $a))));
    }

    private function validateCoordinate(float $latitude, float $longitude): void
    {
        if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
            throw new InvalidArgumentException('Koordinat berada di luar rentang yang valid.');
        }
    }
}

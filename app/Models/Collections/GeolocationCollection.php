<?php

namespace App\Models\Collections;

use App\Models\AppGeolocations;

abstract class GeolocationCollection
{
    /**
     * Default geolocation structure
     *
     * @var array
     */
    public static $geoLocation = [
        '_type'         => 'Collection $geolocation',
        'id'            => 0,
        'place_id'      => '',
        'lat'           => 0,
        'lng'           => 0,
        'address'       => '',
        'area'          => '',
        'area_short'    => '',
        'country'       => '',
        'country_short' => '',
        'zip_code'      => '',
    ];

    /**
     * Transform a geolocation model into a structured array.
     * If $showAddress is false, sensitive fields are hidden.
     *
     * @param AppGeolocations|null $geolocation
     * @param bool $showAddress
     * @return array
     */
    public static function render_geoLocation(?AppGeolocations $geolocation, bool $showAddress): array
    {
        if (!$geolocation) {
            return self::$geoLocation;
        }

        return [
            '_type'         => 'Collection $geolocation',
            'id'            => $geolocation->id,
            'place_id'      => $showAddress ? $geolocation->place_id : self::$geoLocation['place_id'],
            'lat'           => $showAddress ? $geolocation->lat : self::$geoLocation['lat'],
            'lng'           => $showAddress ? $geolocation->lng : self::$geoLocation['lng'],
            'address'       => $showAddress ? $geolocation->address : self::$geoLocation['address'],
            'area'          => $geolocation->area,
            'area_short'    => $geolocation->area_short,
            'country'       => $geolocation->country,
            'country_short' => $geolocation->country_short,
            'zip_code'      => $geolocation->zip_code,
        ];
    }

    /**
     * Calculate distance between two coordinates using the Haversine formula.
     *
     * @param float $locationLat
     * @param float $locationLng
     * @param float $centerLat
     * @param float $centerLng
     * @return float Distance in kilometers
     */
    public static function calculate_location_distance(
        float $locationLat,
        float $locationLng,
        float $centerLat,
        float $centerLng
    ): float {
        $earthRadius = 6371; // km

        $latFrom = deg2rad($locationLat);
        $lngFrom = deg2rad($locationLng);
        $latTo   = deg2rad($centerLat);
        $lngTo   = deg2rad($centerLng);

        $latDelta = $latTo - $latFrom;
        $lngDelta = $lngTo - $lngFrom;

        $a = sin($latDelta / 2) ** 2 +
            cos($latFrom) * cos($latTo) *
            sin($lngDelta / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c, 2);
    }
}

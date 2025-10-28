<?php

function haversineDistance($lat1, $lon1, $lat2, $lon2, $unit = 'km')
{
    // Radius of the Earth in different units
    $earthRadius = [
        'km' => 6371,
        'mi' => 3959,
        'nmi' => 3440,
    ];

    // Convert degrees to radians
    $lat1 = deg2rad($lat1);
    $lon1 = deg2rad($lon1);
    $lat2 = deg2rad($lat2);
    $lon2 = deg2rad($lon2);

    // Calculate the differences
    $latDiff = $lat2 - $lat1;
    $lonDiff = $lon2 - $lon1;

    // Haversine formula
    $a = sin($latDiff / 2) * sin($latDiff / 2) + cos($lat1) * cos($lat2) * sin($lonDiff / 2) * sin($lonDiff / 2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    $distance = $earthRadius[$unit] * $c;

    return $distance;
}

// Example coordinates for Chennai and Mahabalipuram
$fromLat = 13.0827;
$fromLon = 80.2707;
$toLat = 12.9883;
$toLon = 77.6024;

$distance = haversineDistance($fromLat, $fromLon, $toLat, $toLon);
echo "Distance: " . $distance . " km\n";

// Assuming average speed of 60 km/h, calculate estimated traveling time
$averageSpeed = 60; // in km/h
$estimatedTime = $distance / $averageSpeed;

// Format the estimated time
$hours = floor($estimatedTime);
$minutes = ($estimatedTime - $hours) * 60;

echo "Estimated Time: " . sprintf("%02d Hour %02d Mins", $hours, $minutes) . "\n";

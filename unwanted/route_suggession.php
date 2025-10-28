<?php
/*
 * JACKUS - An In-house Framework for TDS Apps
 *
 * Author: Touchmark Descience Private Limited.
 * https://touchmarkdes.com
 * Version 5.0.1
 * Copyright (c) 2010-2022 Touchmark De`Science
 *
 */
include_once '../jackus.php';

ini_set('display_errors', 1);
ini_set('log_errors', 1);

function fetchLocations($pdo)
{
    $stmt = $pdo->query("SELECT `location_ID`, `source_location`, `source_location_lattitude`, `source_location_longitude`, `source_location_city`, `source_location_state`, `destination_location`, `destination_location_lattitude`, `destination_location_longitude`, `destination_location_city`, `destination_location_state`, `distance`, `duration` FROM `dvi_stored_locations`");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function haversine($lat1, $lon1, $lat2, $lon2)
{
    $R = 6371; // Earth radius in kilometers
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    $distance = $R * c;
    return $distance;
}

function suggestRoutes($source, $destination, $days, $locations)
{
    $maxDailyDistance = 350; // Max travel distance per day in km
    $totalAllowedDistance = $maxDailyDistance * $days;

    $routes = [];
    foreach ($locations as $location) {
        $routeDistance = haversine($source['latitude'], $source['longitude'], $location['latitude'], $location['longitude']) +
            haversine($location['latitude'], $location['longitude'], $destination['latitude'], $destination['longitude']);

        if ($routeDistance <= $totalAllowedDistance) {
            $routes[] = [
                'via' => [$source['location_name'], $location['location_name'], $destination['location_name']],
                'distance_km' => $routeDistance,
                'duration' => ($routeDistance / $maxDailyDistance) . " days"
            ];
        }
    }
    return $routes;
}

// Example usage
$dsn = 'mysql:host=your_host;dbname=your_db';
$username = 'your_username';
$password = 'your_password';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

$pdo = new PDO($dsn, $username, $password, $options);

$source = [
    'location_name' => 'Suchindram',
    'latitude' => 8.1512,
    'longitude' => 77.4524,
    'city_name' => 'Suchindram',
    'state_name' => 'Tamil Nadu'
];

$destination = [
    'location_name' => 'Alappuzha',
    'latitude' => 9.4981,
    'longitude' => 76.3388,
    'city_name' => 'Alappuzha',
    'state_name' => 'Kerala'
];

$days = 10;
$locations = fetchLocations($pdo);
$routes = suggestRoutes($source, $destination, $days, $locations);

header('Content-Type: application/json');
echo json_encode(['routes' => $routes], JSON_PRETTY_PRINT);

<?php
/*
* JACKUS - An In-house Framework for TDS Apps
*
* Author: Touchmark Descience Private Limited. 
* https://touchmarkdes.com
* Version 4.0.1
* Copyright (c) 2018-2022 Touchmark De`Science
*
*/

set_time_limit(0);
ini_set('memory_limit', '128G');
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

include_once('../../jackus.php');

// Get POST data
$source_location = isset($_POST['source_location']) ? $_POST['source_location'] : [];
$next_visiting_location = isset($_POST['next_visiting_location']) ? $_POST['next_visiting_location'] : [];
$fixedEndLocation = isset($_POST['fixedEndLocation']) ? $_POST['fixedEndLocation'] : '';

// Validate input
if (empty($source_location) || empty($next_visiting_location) || empty($fixedEndLocation)) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Invalid input data']);
    exit;
}

// Fetch location details from the database
$source_location_str = implode("','", array_map('addslashes', $source_location));
$next_visiting_location_str = implode("','", array_map('addslashes', $next_visiting_location));

$collect_location_details = sqlQUERY_LABEL("SELECT `source_location`, `destination_location`, `distance` FROM `dvi_stored_locations` WHERE `source_location` IN ('$source_location_str') AND `destination_location` IN ('$next_visiting_location_str') AND `deleted` = '0'") or die("#1-UNABLE_TO_COLLECT_ITINEARY_TRAVELLER_DETAILS_LIST:" . sqlERROR_LABEL());

$distances = [];
while ($row = sqlFETCHARRAY_LABEL($collect_location_details)) {
    $source = $row['source_location'];
    $destination = $row['destination_location'];
    $distance = $row['distance'];
    if (!isset($distances[$source])) {
        $distances[$source] = [];
    }
    $distances[$source][$destination] = $distance;
}

// Helper function to calculate total distance of a route
function calculateTotalDistance($route, $distances)
{
    $totalDistance = 0;
    for ($i = 0; $i < count($route) - 1; $i++) {
        $from = $route[$i];
        $to = $route[$i + 1];
        if (isset($distances[$from][$to])) {
            $totalDistance += $distances[$from][$to];
        } else {
            return false; // Missing distance data
        }
    }
    return $totalDistance;
}

// Generate all valid routes
function generateValidRoutes($source_location, $next_visiting_location, $distances, $fixedEndLocation)
{
    $allRoutes = [];
    $routes = getPermutations($next_visiting_location);

    foreach ($routes as $route) {
        array_unshift($route, $source_location);
        $route[] = $fixedEndLocation;

        $totalDistance = calculateTotalDistance($route, $distances);

        if ($totalDistance !== false) {
            $allRoutes[] = [
                'route' => $route,
                'distance' => $totalDistance
            ];
        }
    }

    return $allRoutes;
}

function getPermutations($array)
{
    if (count($array) === 0) return [[]];
    $result = [];
    foreach ($array as $key => $value) {
        $remaining = $array;
        unset($remaining[$key]);
        foreach (getPermutations($remaining) as $permutation) {
            $result[] = array_merge([$value], $permutation);
        }
    }
    return $result;
}

// Generate valid routes
$validRoutes = generateValidRoutes($source_location, $next_visiting_location, $distances, $fixedEndLocation);

// Return routes as JSON
header('Content-Type: application/json');
echo json_encode($validRoutes);
exit;

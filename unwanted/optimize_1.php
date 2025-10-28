<?php

// Function to calculate the distance between two points (latitude and longitude)
function calculateDistance($lat1, $lon1, $lat2, $lon2)
{
    $earthRadius = 6371; // Earth radius in kilometers

    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);

    $a = sin($dLat / 2) * sin($dLat / 2) +
        cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
        sin($dLon / 2) * sin($dLon / 2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    $distance = $earthRadius * $c;

    return $distance;
}

// Fetch source and destination locations from POST request
$source_locations = $_POST['source_location'];
$destination_locations = $_POST['next_visiting_location'];

// Create an array to hold all unique locations
$locations = array_unique(array_merge($source_locations, $destination_locations));

// Create an associative array with latitude and longitude for each location
$location_coords = [];
foreach ($locations as $location) {
    $latitude = getSTOREDLOCATIONDETAILS($location, 'location_latitude_from_location_name');
    $longitude = getSTOREDLOCATIONDETAILS($location, 'location_longtitude_from_location_name');
    $location_coords[$location] = [$latitude, $longitude];
}

// Create a distance matrix
$distanceMatrix = [];
foreach ($location_coords as $source => $sourceCoords) {
    foreach ($location_coords as $destination => $destinationCoords) {
        $distanceMatrix[$source][$destination] = calculateDistance(
            $sourceCoords[0],
            $sourceCoords[1],
            $destinationCoords[0],
            $destinationCoords[1]
        );
    }
}

// Function to find the shortest route using brute-force (not efficient for large number of locations)
function tsp($distanceMatrix, $start)
{
    $locations = array_keys($distanceMatrix);
    $shortestRoute = null;
    $shortestDistance = PHP_INT_MAX;

    $permutations = permutations(array_diff($locations, [$start]));

    foreach ($permutations as $permutation) {
        array_unshift($permutation, $start);
        array_push($permutation, $start);

        $distance = 0;
        for ($i = 0; $i < count($permutation) - 1; $i++) {
            $distance += $distanceMatrix[$permutation[$i]][$permutation[$i + 1]];
        }
        if ($distance < $shortestDistance) {
            $shortestDistance = $distance;
            $shortestRoute = $permutation;
        }
    }
    return [$shortestRoute, $shortestDistance];
}
// Function to generate all permutations of an array 
function permutations($array)
{
    if (count($array) === 1) {
        return [$array];
    }
    $perms = [];
    foreach ($array as $key => $item) {
        $rest = array_diff_key($array, [$key => $item]);
        foreach (permutations($rest) as $perm) {
            array_unshift($perm, $item);
            $perms[] = $perm;
        }
    }

    return $perms;
}

// Calculate the optimal route
$start = $source_locations[0]; // Set the starting point to the first source location
list($optimalRoute, $optimalDistance) = tsp($distanceMatrix, $start);

echo "Optimal Route: " . implode(" -> ", $optimalRoute) . "\n";
echo "Total Distance: " . $optimalDistance . " km\n";

<?php

$source_location = $_POST['source_location'];
$next_visiting_location = $_POST['next_visiting_location'];

// Function to fetch location details from the database
function fetchLocationDetails($source_location, $next_visiting_location)
{
    $source_location_str = implode("','", $source_location);
    $next_visiting_location_str = implode("','", $next_visiting_location);

    $collect_location_details = sqlQUERY_LABEL(
        "SELECT `source_location`, `destination_location`, `distance`
FROM `dvi_stored_locations`
WHERE `source_location` IN ('$source_location_str')
AND `destination_location` IN ('$next_visiting_location_str')
AND `deleted` = '0'"
    ) or die("#1-UNABLE_TO_COLLECT_ITINEARY_TRAVELLER_DETAILS_LIST:" . sqlERROR_LABEL());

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

    return $distances;
}

// Function to validate if a route meets the daily limit condition
function validateRoute($route, $distances, $daily_limit)
{
    $totalDistance = 0;
    for ($i = 0; $i < count($route) - 1; $i++) {
        $currentLocation = $route[$i];
        $nextLocation = $route[$i + 1];
        if (!isset($distances[$currentLocation][$nextLocation])) {
            return false;
        }
        $totalDistance += $distances[$currentLocation][$nextLocation];
        if ($totalDistance > $daily_limit) {
            return false;
        }
    }
    return true;
}

// Branch and Bound function
function branchAndBoundTSP($start, $locations, $distances, $daily_limit)
{
    $n = count($locations);
    $bestRoute = [];
    $minCost = PHP_INT_MAX;
    $memo = []; // Memoization array

    function branchAndBound($currentRoute, $remainingLocations, $currentCost, $distances, &$bestRoute, &$minCost, $daily_limit, &$memo)
    {
        $routeKey = implode('-', $currentRoute);

        // Check if we already computed this route
        if (isset($memo[$routeKey]) && $memo[$routeKey] <= $currentCost) {
            return;
        }

        $memo[$routeKey] = $currentCost;

        if (empty($remainingLocations)) {
            $lastLocation = end($currentRoute);
            if (isset($distances[$lastLocation][$currentRoute[0]])) {
                $currentCost += $distances[$lastLocation][$currentRoute[0]];
                $currentRoute[] = $currentRoute[0];
            }

            if (validateRoute($currentRoute, $distances, $daily_limit)) {
                if ($currentCost < $minCost) {
                    $minCost = $currentCost;
                    $bestRoute = $currentRoute;
                }
            }
            return;
        }

        foreach ($remainingLocations as $key => $location) {
            $lastLocation = end($currentRoute);
            $newCost = $currentCost + ($distances[$lastLocation][$location] ?? PHP_INT_MAX);

            if ($newCost < $minCost) {
                $newRoute = $currentRoute;
                $newRoute[] = $location;

                $newRemainingLocations = $remainingLocations;
                unset($newRemainingLocations[$key]);

                branchAndBound($newRoute, $newRemainingLocations, $newCost, $distances, $bestRoute, $minCost, $daily_limit, $memo);
            }
        }
    }

    $initialRoute = [$start];
    $remainingLocations = $locations;
    $remainingLocations = array_diff($remainingLocations, [$start]);
    $minCost = PHP_INT_MAX;

    branchAndBound($initialRoute, $remainingLocations, 0, $distances, $bestRoute, $minCost, $daily_limit, $memo);

    return [$bestRoute, $minCost];
}

// Main code
$source_location = $_POST['source_location'];
$next_visiting_location = $_POST['next_visiting_location'];

// Fetch distances from database
$distances = fetchLocationDetails($source_location, $next_visiting_location);

// Get the distance limit from the global setting
$daily_limit = getGLOBALSETTING('itinerary_distance_limit');

// Example usage
$start_location = $source_location[0];
$remaining_locations = $next_visiting_location;
list($bestRoute, $minCost) = branchAndBoundTSP($start_location, $remaining_locations, $distances, $daily_limit);

// Output the best route and minimum cost
echo "<pre>";
echo "Best Route: " . implode(' -> ', $bestRoute) . "\n";
echo "Minimum Total Distance: " . $minCost . " KM\n";
echo "</pre>";
die;

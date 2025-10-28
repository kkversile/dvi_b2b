<?php

$source_location = $_POST['source_location'];
$next_visiting_location = $_POST['next_visiting_location'];

// Convert arrays to comma-separated strings
$source_location_str = implode("','", $source_location);
$next_visiting_location_str = implode("','", $next_visiting_location);

// Fetch location details
$collect_location_details = sqlQUERY_LABEL("SELECT `source_location`, `destination_location`, `distance` FROM `dvi_stored_locations` WHERE `source_location` IN ('$source_location_str') AND `destination_location` IN ('$next_visiting_location_str') AND `deleted` = '0'") or die("#1-UNABLE_TO_COLLECT_ITINEARY_TRAVELLER_DETAILS_LIST:" . sqlERROR_LABEL());
$total_no_of_location = sqlNUMOFROW_LABEL($collect_location_details);

$distances = [];

// Process results
while ($row = sqlFETCHARRAY_LABEL($collect_location_details)) {
    $source = $row['source_location'];
    $destination = $row['destination_location'];
    $distance = $row['distance'];

    // Populate distances array
    if (!isset($distances[$source])) {
        $distances[$source] = [];
    }
    $distances[$source][$destination] = $distance;
}

// Generate all possible routes that include all locations except the last one
function generateRoutes($currentRoute, $remainingLocations, $distances, $fixedEndLocation, &$allRoutes, $currentDistance = 0)
{
    if (empty($remainingLocations)) {
        // Complete the route by adding the fixed end location
        $lastLocation = end($currentRoute);

        if (isset($distances[$lastLocation][$fixedEndLocation])) {
            $currentDistance += $distances[$lastLocation][$fixedEndLocation];
            $currentRoute[] = $fixedEndLocation;
        }

        // Store the route and its total distance
        $allRoutes[] = [
            'route' => $currentRoute,
            'distance' => $currentDistance
        ];

        return;
    }

    foreach ($remainingLocations as $key => $location) {
        $lastLocation = end($currentRoute);
        $newCurrentDistance = $currentDistance + ($distances[$lastLocation][$location] ?? PHP_INT_MAX);

        // Recursively generate routes by removing the current location from the remaining set
        $newRoute = $currentRoute;
        $newRoute[] = $location;

        $newRemainingLocations = $remainingLocations;
        unset($newRemainingLocations[$key]);

        generateRoutes($newRoute, $newRemainingLocations, $distances, $fixedEndLocation, $allRoutes, $newCurrentDistance);
    }
}

// Initialize variables to store all routes
$allRoutes = [];

// Example usage
$start_location = $source_location[0];
$end_location = array_pop($next_visiting_location); // Remove and store the last destination
$initialRoute = [$start_location];

generateRoutes($initialRoute, $next_visiting_location, $distances, $end_location, $allRoutes);

// Output all generated routes and their distances
echo "
<pre>";
echo "All Generated Routes:\n";
foreach ($allRoutes as $routeInfo) {
    /* echo "Route: " . implode(' -> ', $routeInfo['route']) . "\n";
            echo "Total Distance: " . $routeInfo['distance'] . " KM\n";
            echo "-------------------------\n"; */
}
echo "</pre>";

// Find the best route (shortest distance)
$minDistance = PHP_INT_MAX;
$bestRoute = [];

foreach ($allRoutes as $routeInfo) {
    if ($routeInfo['distance'] < $minDistance) {
        $minDistance = $routeInfo['distance'];
        $bestRoute = $routeInfo['route'];
    }
}

// Output the best route and the minimum distance
echo "<pre>";
echo "Best Route: " . implode(' -> ', $bestRoute) . "\n";
echo "Minimum Total Distance: " . $minDistance . " KM\n";
echo "</pre>";
die;

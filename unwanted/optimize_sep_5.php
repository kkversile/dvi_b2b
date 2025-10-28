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

// Debugging output
echo "
<pre>";
echo "Source Locations: " . implode(', ', $source_location) . "\n";
echo "Next Visiting Locations: " . implode(', ', $next_visiting_location) . "\n";
echo "Distances Array:\n";
print_r($distances);
echo "</pre>";

function nearestNeighborRouteWithConstraints($distances, $start, $end)
{
    /* // Check if the distances array is properly defined
if (!is_array($distances) || empty($distances)) {
die("Error: The distances array is not defined or is empty.");
}

// Ensure the start and end locations are valid
if (!isset($distances[$start]) || !isset($distances[$end])) {
die("Error: Start or end location is not valid. Start: $start, End: $end");
} */

    $route = [$start];
    $totalDistance = 0;
    $currentLocation = $start;
    $unvisited = array_keys($distances);
    $unvisited = array_diff($unvisited, [$start, $end]); // Remove the start and end locations from unvisited list

    while (!empty($unvisited)) {
        $nearest = null;
        $shortestDistance = PHP_INT_MAX;

        foreach ($unvisited as $location) {
            $distance = $distances[$currentLocation][$location] ?? PHP_INT_MAX;
            if ($distance < $shortestDistance) {
                $shortestDistance = $distance;
                $nearest = $location;
            }
        }

        if ($nearest !== null) {
            $route[] = $nearest;
            $totalDistance += $shortestDistance;
            $currentLocation = $nearest;
            $unvisited = array_diff($unvisited, [$nearest]);
        } else {
            break;
        }
    }

    // Add the end location
    if (isset($distances[$currentLocation][$end])) {
        $totalDistance += $distances[$currentLocation][$end];
        $route[] = $end;
    } else {
        die("Error: Cannot reach the end location from the current location.");
    }

    return ['route' => $route, 'distance' => $totalDistance];
}

// Example usage
$start = $source_location[0];
$end = end($next_visiting_location);
$result = nearestNeighborRouteWithConstraints($distances, $start, $end);

// Output the route and distance
echo "
    <pre>";
echo "Optimized Route: " . implode(' -> ', $result['route']) . "\n";
echo "Total Distance: " . $result['distance'] . " KM\n";
echo "</pre>";

// Output detailed route information
echo "
    <pre>";
echo "Route Details:\n";
for ($i = 0; $i < count($result['route']) - 1; $i++) {
    $from = $result['route'][$i];
    $to = $result['route'][$i + 1];
    $distance = $distances[$from][$to];
    echo "$from - $to: $distance KM\n";
}
echo "</pre>";
die;

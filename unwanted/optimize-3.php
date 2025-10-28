<?php

$source_location = $_POST['source_location'];
$next_visiting_location = $_POST['next_visiting_location'];

$start_location = $source_location[0];
$end_location = end($next_visiting_location);

// Collect intermediate locations
$intermediate_locations = array_slice($next_visiting_location, 0, -1);
$all_locations = array_merge([$start_location], $intermediate_locations, [$end_location]);
$unique_locations = array_unique($all_locations);
$num_locations = count($unique_locations);

// Create a lookup for location indices
$location_indices = array_flip($unique_locations);

// Construct the SQL query to retrieve all distances
$location_placeholders = "'" . implode("','", $unique_locations) . "'";
$query = "SELECT `source_location`, `destination_location`, `distance` FROM `dvi_stored_locations` WHERE `source_location` IN ($location_placeholders) AND `destination_location` IN ($location_placeholders) AND `deleted` = '0'";

$result = sqlQUERY_LABEL($query) or die("#1_UNABLE_TO_FETCH_DATA: " . sqlERROR_LABEL());
$distances = [];
while ($row = sqlFETCHARRAY_LABEL($result)) {
    $distances[] = $row;
}

// Create the distance matrix from the retrieved data
$distance_matrix = array_fill(0, $num_locations, array_fill(0, $num_locations, PHP_INT_MAX));
foreach ($distances as $row) {
    $from = $location_indices[$row['source_location']];
    $to = $location_indices[$row['destination_location']];
    $distance_matrix[$from][$to] = $row['distance'];
}

// Get the distance limit from the global setting
$daily_limit = getGLOBALSETTING('itinerary_distance_limit');

// Optimize only the intermediate locations
$intermediate_indices = array_map(function ($loc) use ($location_indices) {
    return $location_indices[$loc];
}, $intermediate_locations);

$start_index = $location_indices[$start_location];
$end_index = $location_indices[$end_location];

// Function to reorder intermediate locations to minimize distance
function reorder_intermediate_locations($start_index, $intermediate_indices, $end_index, $distance_matrix)
{
    $ordered_indices = [$start_index];
    while (!empty($intermediate_indices)) {
        $last_index = end($ordered_indices);
        $nearest_index = null;
        $min_distance = PHP_INT_MAX;
        foreach ($intermediate_indices as $key => $index) {
            if ($distance_matrix[$last_index][$index] < $min_distance) {
                $min_distance = $distance_matrix[$last_index][$index];
                $nearest_index = $key;
            }
        }
        $ordered_indices[] = $intermediate_indices[$nearest_index];
        unset($intermediate_indices[$nearest_index]);
    }
    $ordered_indices[] = $end_index;
    return $ordered_indices;
}

$optimized_route_indices = reorder_intermediate_locations($start_index, $intermediate_indices, $end_index, $distance_matrix);

// Convert the route indices back to names
$route_with_names = array_map(function ($index) use ($unique_locations) {
    return $unique_locations[$index];
}, $optimized_route_indices);

// Enforce daily distance limit
$segmented_route = enforce_distance_limit($route_with_names, $distance_matrix, $daily_limit, $unique_locations);

// Output the segmented route with source and next visiting place for each day
$new_source_location = [];
$new_next_visiting_location = [];
$day = 1;

foreach ($segmented_route as $segment) {
    for ($i = 0; $i < count($segment) - 1; $i++) {
        $source = $segment[$i];
        $destination = $segment[$i + 1];
        $distance = $distance_matrix[array_search($source, $unique_locations)][array_search($destination, $unique_locations)];
        /* echo "Day $day: $source -> $destination, Distance: " . number_format($distance, 2) . " km<br>"; */
        $new_source_location[] = $source;
        $new_next_visiting_location[] = $destination;
        $day++;
    }
    // If the last segment has only one location, ensure it's treated as a separate day
    if (count($segment) == 1) {
        /* echo "Day $day: " . $segment[0] . " -> " . $segment[0] . ", Distance: 1.00 km<br>"; */
        $new_source_location[] = $segment[0];
        $new_next_visiting_location[] = $segment[0];
        $day++;
    }
}

// Ensure the last location is added to both lists
if (end($new_next_visiting_location) !== $end_location) {
    $new_source_location[] = end($new_next_visiting_location);
    $new_next_visiting_location[] = $end_location;
}

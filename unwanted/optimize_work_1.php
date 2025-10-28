<?php

// Main logic
$source_location = $_POST['source_location'];
$next_visiting_location = $_POST['next_visiting_location'];

$start_location = $source_location[0];
$end_location = end($next_visiting_location);
$all_locations = array_merge([$start_location], $next_visiting_location);
$unique_locations = array_unique($all_locations);
$num_locations = count($unique_locations);

// Debug: Check the unique locations
echo "Unique Locations: ";
print_r($unique_locations);
echo "<br>";

// Create a lookup for location indices
$location_indices = array_flip($unique_locations);

// Construct the SQL query to retrieve all distances
$location_placeholders = "'" . implode("','", $unique_locations) . "'";
$query = "SELECT `source_location`, `destination_location`, `distance` 
          FROM `dvi_stored_locations` 
          WHERE `source_location` IN ($location_placeholders) 
          AND `destination_location` IN ($location_placeholders)
          AND `deleted` = '0'";

$result = sqlQUERY_LABEL($query) or die("#1_UNABLE_TO_FETCH_DATA: " . sqlERROR_LABEL());
$distances = [];
while ($row = sqlFETCHARRAY_LABEL($result)) {
    $distances[] = $row;
}

// Debug: Check the distances retrieved
echo "Distances Retrieved: ";
print_r($distances);
echo "<br>";

// Create the distance matrix from the retrieved data
$distance_matrix = array_fill(0, $num_locations, array_fill(0, $num_locations, PHP_INT_MAX));
foreach ($distances as $row) {
    $from = $location_indices[$row['source_location']];
    $to = $location_indices[$row['destination_location']];
    $distance_matrix[$from][$to] = $row['distance'];
}

// Debug: Check the distance matrix
echo "Distance Matrix: <br>";
for ($i = 0; $i < $num_locations; $i++) {
    for (
        $j = 0;
        $j < $num_locations;
        $j++
    ) {
        echo $distance_matrix[$i][$j] . " ";
    }
    echo "<br>";
}

// Helper functions
function greedy_tsp($num_locations, $distance_matrix, $start_location_index)
{
    $visited = array_fill(0, $num_locations, false);
    $current_location = $start_location_index;
    $visited[$current_location] = true;
    $route = [$current_location];

    while (count($route) < $num_locations) {
        $nearest_distance = PHP_INT_MAX;
        $nearest_location = null;

        for ($i = 0; $i < $num_locations; $i++) {
            if (!$visited[$i] && $distance_matrix[$current_location][$i] < $nearest_distance) {
                $nearest_distance = $distance_matrix[$current_location][$i];
                $nearest_location = $i;
            }
        }

        if ($nearest_location === null) break;

        $visited[$nearest_location] = true;
        $route[] = $nearest_location;
        $current_location = $nearest_location;
    }

    return $route;
}

function convert_indices_to_names($route, $all_locations)
{
    return array_map(function ($index) use ($all_locations) {
        return $all_locations[$index];
    }, $route);
}

// Use the greedy TSP algorithm to get an initial route
$start_location_index = array_search($start_location, $unique_locations);

$route = greedy_tsp($num_locations, $distance_matrix, $start_location_index);

// Debug: Initial route indices
echo "Initial Route Indices: ";
print_r($route);
echo "<br>";

// Convert the route indices back to names
$route_with_names = convert_indices_to_names($route, $unique_locations);

// Output the segmented route with source and next visiting place for each day
$source_locations = [];
$next_visiting_locations = [];
$day = 1;
for ($i = 0; $i < count($route_with_names) - 1; $i++) {
    $source = $route_with_names[$i];
    $destination = $route_with_names[$i + 1];
    $distance = $distance_matrix[array_search($source, $unique_locations)][array_search($destination, $unique_locations)];
    echo "Day $day: $source -> $destination, Distance: " . number_format($distance, 2) . " km<br>";
    $source_locations[] = $source;
    $next_visiting_locations[] = $destination;
    $day++;
}

echo "<br>Source Locations: <br>";
print_r($source_locations);
echo "<br>Next Visiting Locations: <br>";
print_r($next_visiting_locations);
exit;

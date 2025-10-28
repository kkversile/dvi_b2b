<?php

/*
//OLD CODE FOR ROUTE OPTIMIZATION

$source_location = $_POST['source_location'];
$next_visiting_location = $_POST['next_visiting_location'];

//$total_source_location_count = count($source_location);

// Initialize the arrays to store the optimized routes
$new_source_location = array();
$new_next_visiting_location = array();


$source_location = $_POST['source_location'];
$next_visiting_location = $_POST['next_visiting_location'];

// Total count of source and next visiting locations
$total_sourcelocation_count = count($source_location);
$total_nextvisitinglocation_count = count($next_visiting_location);

// Separate the last location as a fixed endpoint
$fixed_last_location = array_pop($next_visiting_location);

// Updated total count after removing the fixed last location
$total_nextvisitinglocation_count = count($next_visiting_location);

// Array to keep track of visited locations
$visited_locations = array_fill(0, $total_nextvisitinglocation_count, false);

// Start from the first source location
$current_location = $source_location[0];

// Add the initial source location to the new arrays
$array_location[] = $current_location;

for ($i = 0; $i < $total_nextvisitinglocation_count; $i++) { $nearest_distance=PHP_INT_MAX; $nearest_place_index=-1; for ($j=0; $j < $total_nextvisitinglocation_count; $j++) { if ($visited_locations[$j]) continue; $route_NEXT_VISITING_PLACE=$next_visiting_location[$j]; // Query to calculate the distance $calculate_distance=sqlQUERY_LABEL("SELECT `location_ID`, `distance` FROM `dvi_stored_locations` WHERE `destination_location`='$route_NEXT_VISITING_PLACE' AND `source_location`='$current_location' AND `deleted`='0'") or die(" #1_UNABLE_TO_FETCH_DATA: " . sqlERROR_LABEL());

                        if (sqlNUMOFROW_LABEL($calculate_distance) > 0) {
                            while ($row_distance = sqlFETCHARRAY_LABEL($calculate_distance)) {
                                $distanceKM = $row_distance['distance'];

                                // Check if this distance is the shortest
                                if ($distanceKM < $nearest_distance) {
                                    $nearest_distance = $distanceKM;
                                    $nearest_place_index = $j;
                                }
                            }
                        }
                    }

                    // If a nearest place is found, update the current location and mark it as visited
                    if ($nearest_place_index != -1) {
                        $current_location = $next_visiting_location[$nearest_place_index];
                        $visited_locations[$nearest_place_index] = true;

                        // Add to the new route arrays
                        $array_location[] = $current_location;
                    }
                }

                // Append the fixed last location to the optimized route
                $array_location[] = $fixed_last_location;

                // Output the optimized route
                for ($k = 0; $k < count($array_location) - 1; $k++) {
                    $new_next_visiting_location[] = $array_location[$k + 1];
                    $new_source_location[] = $array_location[$k];
                }

                $total_source_location_count = count($new_source_location);
                $total_next_visiting_location_count = count($new_next_visiting_location);
                */

//WORKING CODE FOR ROUTE OPTIMIZATION USING Nearest Neighbor algorithm AND SEGMENTATION METHOD

/* $source_location = $_POST['source_location'];
                $next_visiting_location = $_POST['next_visiting_location'];

                // Fixed start and end locations
                $start_location = $source_location[0];
                $end_location = $next_visiting_location[count($next_visiting_location) - 1];

                // If the start and end locations are the same, remove the end location from the next visiting locations
                if ($start_location == $end_location) {

                    //$next_visiting_location = array_diff($next_visiting_location, [$end_location]);

                    // Remove the last element from the array
                    array_pop($next_visiting_location);

                    // Include the start location in the list of all locations
                    $all_locations = array_merge([$start_location], $next_visiting_location, [$end_location]);

                    // Remove the last element from the array
                    array_pop($all_locations);

                    // Create the distance matrix from the database
                    $num_locations = count($all_locations);
                    $distance_matrix = array_fill(0, $num_locations, array_fill(0, $num_locations, PHP_INT_MAX));

                    for ($i = 0; $i < $num_locations; $i++) {
                        for ($j = 0; $j < $num_locations; $j++) {
                            if ($i == $j) {
                                $distance_matrix[$i][$j] = 0;
                            } else {
                                $from = $all_locations[$i];
                                $to = $all_locations[$j];
                                $result = sqlQUERY_LABEL(" SELECT `distance` FROM `dvi_stored_locations` WHERE `source_location`='$from' AND `destination_location`='$to' AND `deleted`='0'") or die(" #1_UNABLE_TO_FETCH_DATA: " . sqlERROR_LABEL());
                                if (sqlNUMOFROW_LABEL($result) > 0) {
                                    $row = sqlFETCHARRAY_LABEL($result);
                                    $distance_matrix[$i][$j] = $row['distance'];
                                }
                            }
                        }
                    }

                    // Nearest Neighbor algorithm for route optimization
                    $visited = array_fill(0, $num_locations, false);
                    $current_location = 0; // Start from the first location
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

                        $visited[$nearest_location] = true;
                        $route[] = $nearest_location;
                        $current_location = $nearest_location;
                    }

                    // Ensure the end location is part of the route
                    if (!in_array(array_search($end_location, $all_locations), $route)) {
                        $route[] = array_search($end_location, $all_locations);
                    }

                    // Handle the last day's distance
                    $final_leg_distance = $distance_matrix[end($route)][array_search($end_location, $all_locations)];
                    if ($final_leg_distance > $daily_limit) {
                        // Add an intermediate stop
                        foreach ($route as $location) {
                            if ($distance_matrix[$location][array_search($end_location, $all_locations)] < $daily_limit) {
                                $route[] = $location;
                                break;
                            }
                        }
                        $route[] = array_search($end_location, $all_locations);
                    }

                    // // Identify the farthest location from the start to visit in the middle
                    // $max_distance = 0;
                    // $farthest_location = null;
                    // for ($i = 1; $i < count($route) - 1; $i++) {
                    //     if ($distance_matrix[0][$route[$i]] > $max_distance) {
                    //         $max_distance = $distance_matrix[0][$route[$i]];
                    //         $farthest_location = $i;
                    //     }
                    // }

                    // if ($farthest_location !== null) {
                    //     $middle_index = intdiv(count($route), 2);
                    //     $temp = $route[$middle_index];
                    //     $route[$middle_index] = $route[$farthest_location];
                    //     $route[$farthest_location] = $temp;
                    // }
                    // Segment the route into daily trips with a limit of 350 km per day and two locations per day
                    $daily_limit = getGLOBALSETTING('itinerary_distance_limit ');  // kilometers
                    $segments = [];
                    $current_segment = [$route[0]];
                    $current_distance = 0;

                    for ($i = 1; $i < count($route); $i++) {
                        $leg_distance = $distance_matrix[$route[$i - 1]][$route[$i]];
                        if (count($current_segment) == 2 || $current_distance + $leg_distance > $daily_limit) {
                            $segments[] = $current_segment;
                            $current_segment = [$route[$i - 1]];
                            $current_distance = 0;
                        }
                        $current_segment[] = $route[$i];
                        $current_distance += $leg_distance;
                    }

                    if (!empty($current_segment)) {
                        $segments[] = $current_segment;
                    }

                    // Convert the route indices back to location names
                    $optimized_route_names = array_map(function ($index) use ($all_locations) {
                        return $all_locations[$index];
                    }, $route);

                    // Ensure the final destination is correct
                    if (end($optimized_route_names) !== $end_location) {
                        $optimized_route_names[] = $end_location;
                    }

                    // Output the segmented route and total distance per segment
                    foreach ($segments as $day => $segment) {
                        $segment_names = array_map(function ($index) use ($all_locations) {
                            return $all_locations[$index];
                        }, $segment);
                        $segment_distance = 0;
                        for ($i = 0; $i < count($segment) - 1; $i++) {
                            $segment_distance += $distance_matrix[$segment[$i]][$segment[$i + 1]];
                        }
                        // echo " Day " . ($day + 1) . " : " . implode(" -> ", $segment_names) . ", Distance: " . number_format($segment_distance, 2) . " km<br>";
    }
    } else {
    //DIFFERENT SOURCE AND DESTINATION

    // Include the start location in the list of all locations, excluding the end location for nearest neighbor calculation
    $all_locations = array_merge([$start_location], array_slice($next_visiting_location, 0, -1));

    // Create the distance matrix from the database
    $num_locations = count($all_locations);
    $distance_matrix = array_fill(0, $num_locations, array_fill(0, $num_locations, PHP_INT_MAX));

    for ($i = 0; $i < $num_locations; $i++) { for ($j=0; $j < $num_locations; $j++) { if ($i==$j) { $distance_matrix[$i][$j]=0; } else { $from=$all_locations[$i]; $to=$all_locations[$j]; $result=sqlQUERY_LABEL("SELECT `distance` FROM `dvi_stored_locations` WHERE `source_location`='$from' AND `destination_location`='$to' AND `deleted`='0'") or die(" #1_UNABLE_TO_FETCH_DATA: " . sqlERROR_LABEL());
                                if (sqlNUMOFROW_LABEL($result) > 0) {
                                    $row = sqlFETCHARRAY_LABEL($result);
                                    $distance_matrix[$i][$j] = $row['distance'];
                                }
                            }
                        }
                    }

                    // Nearest Neighbor algorithm for route optimization
                    $visited = array_fill(0, $num_locations, false);
                    $current_location = 0; // Start from the first location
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

                        $visited[$nearest_location] = true;
                        $route[] = $nearest_location;
                        $current_location = $nearest_location;
                    }

                    // Add the fixed end location to the route
                    $route[] = count($all_locations); // Index of the end location

                    // Add the end location to the list of all locations
                    $all_locations[] = $end_location;

                    // Extend the distance matrix for the end location
                    $distance_matrix[] = array_fill(0, count($all_locations), PHP_INT_MAX);
                    foreach ($all_locations as $i => $location) {
                        if ($i == count($all_locations) - 1) {
                            $distance_matrix[$i][$i] = 0;
                        } else {
                            $result = sqlQUERY_LABEL(" SELECT `distance` FROM `dvi_stored_locations` WHERE `source_location`='$location' AND `destination_location`='$end_location' AND `deleted`='0'") or die(" #1_UNABLE_TO_FETCH_DATA: " . sqlERROR_LABEL());
                            if (sqlNUMOFROW_LABEL($result) > 0) {
                                $row = sqlFETCHARRAY_LABEL($result);
                                $distance_matrix[$i][count($all_locations) - 1] = $row['distance'];
                                $distance_matrix[count($all_locations) - 1][$i] = $row['distance'];
                            }
                        }
                    }

                    // Segment the route into daily trips with a limit of 350 km per day and two locations per day
                    $daily_limit = getGLOBALSETTING('itinerary_distance_limit'); // kilometers
                    $segments = [];
                    $current_segment = [$route[0]];
                    $current_distance = 0;

                    for ($i = 1; $i < count($route); $i++) {
                        $leg_distance = $distance_matrix[$route[$i - 1]][$route[$i]];
                        if (count($current_segment) == 2 || $current_distance + $leg_distance > $daily_limit) {
                            $segments[] = $current_segment;
                            $current_segment = [$route[$i - 1]];
                            $current_distance = 0;
                        }
                        $current_segment[] = $route[$i];
                        $current_distance += $leg_distance;
                    }

                    if (!empty($current_segment)) {
                        $segments[] = $current_segment;
                    }

                    // Convert the route indices back to location names
                    $optimized_route_names = array_map(function ($index) use ($all_locations) {
                        return $all_locations[$index];
                    }, $route);

                    // Output the segmented route and total distance per segment
                    foreach ($segments as $day => $segment) {
                        $segment_names = array_map(function ($index) use ($all_locations) {
                            return $all_locations[$index];
                        }, $segment);
                        $segment_distance = 0;
                        for ($i = 0; $i < count($segment) - 1; $i++) {
                            $segment_distance += $distance_matrix[$segment[$i]][$segment[$i + 1]];
                        }
                        // echo " Day " . ($day + 1) . " : " . implode(" -> ", $segment_names) . ", Distance: " . number_format($segment_distance, 2) . " km<br>";
        }
        }

        // Output the optimized route for further use
        $new_source_location = [];
        $new_next_visiting_location = [];

        for ($k = 0; $k < count($optimized_route_names) - 1; $k++) { $new_next_visiting_location[]=$optimized_route_names[$k + 1]; $new_source_location[]=$optimized_route_names[$k]; } */

$source_location = $_POST['source_location'];
$next_visiting_location = $_POST['next_visiting_location'];

// Fixed start and end locations
$start_location = $source_location[0];
$end_location = $next_visiting_location[count($next_visiting_location) - 1];

// Include the start location in the list of all locations
$all_locations = array_merge([$start_location], $next_visiting_location);
$num_locations = count($all_locations);

// Create the distance matrix from the database
$distance_matrix = array_fill(0, $num_locations, array_fill(0, $num_locations, PHP_INT_MAX));

for ($i = 0; $i < $num_locations; $i++) {
    for (
        $j = 0;
        $j < $num_locations;
        $j++
    ) {
        if (
            $i == $j
        ) {
            $distance_matrix[$i][$j] = 0;
        } else {
            $from = $all_locations[$i];
            $to = $all_locations[$j];
            $result = sqlQUERY_LABEL("SELECT `distance` FROM `dvi_stored_locations` WHERE `source_location` = '$from' AND `destination_location` = '$to' AND `deleted` = '0'") or die("#1_UNABLE_TO_FETCH_DATA: " . sqlERROR_LABEL());
            if (sqlNUMOFROW_LABEL($result) > 0) {
                $row = sqlFETCHARRAY_LABEL($result);
                $distance_matrix[$i][$j] = $row['distance'];
            }
        }
    }
}

// Nearest Neighbor algorithm for route optimization
function nearest_neighbor_route($num_locations, $distance_matrix)
{
    $visited = array_fill(0, $num_locations, false);
    $current_location = 0; // Start from the first location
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

        $visited[$nearest_location] = true;
        $route[] = $nearest_location;
        $current_location = $nearest_location;
    }

    return $route;
}

// Ensure the end location is part of the route
function ensure_end_location($route, $end_location_index, $all_locations)
{
    if (!in_array($end_location_index, $route)) {
        $route[] = $end_location_index;
    }
    return $route;
}

// Segment the route into daily trips without exceeding the daily distance limit
function segment_route($route, $distance_matrix, $daily_limit, $all_locations)
{
    $segments = [];
    $current_segment = [$route[0]];
    $current_distance = 0;

    for (
        $i = 1;
        $i < count($route);
        $i++
    ) {
        $leg_distance = $distance_matrix[$route[$i - 1]][$route[$i]];
        if ($current_distance + $leg_distance > $daily_limit) {
            // If adding this leg exceeds the limit, start a new segment
            $segments[] = $current_segment;
            $current_segment = [$route[$i - 1]];
            $current_distance = 0;
        }
        $current_segment[] = $route[$i];
        $current_distance += $leg_distance;
    }

    // Add the last segment if not empty
    if (!empty($current_segment)) {
        $segments[] = $current_segment;
    }

    return $segments;
}

// Convert the route indices back to location names
function convert_indices_to_names($route, $all_locations)
{
    return array_map(function ($index) use ($all_locations) {
        return $all_locations[$index];
    }, $route);
}

// Main process
$daily_limit = getGLOBALSETTING('itinerary_distance_limit');  // kilometers
$end_location_index = array_search($end_location, $all_locations);

while (true) {
    $route = nearest_neighbor_route($num_locations, $distance_matrix);
    $route = ensure_end_location($route, $end_location_index, $all_locations);
    $segments = segment_route($route, $distance_matrix, $daily_limit, $all_locations);

    // Check if any segment exceeds the daily limit
    $exceeds_limit = false;
    foreach ($segments as $segment) {
        $segment_distance = 0;
        for ($i = 0; $i < count($segment) - 1; $i++) {
            $segment_distance += $distance_matrix[$segment[$i]][$segment[$i + 1]];
        }
        if ($segment_distance > $daily_limit) {
            $exceeds_limit = true;
            break;
        }
    }

    if (!$exceeds_limit) {
        // Segments are within the daily limit
        break;
    }

    // If any segment exceeds the limit, shuffle the route and re-calculate
    shuffle($route);
}

// Convert the route indices back to location names
$optimized_route_names = convert_indices_to_names($route, $all_locations);

// Output the segmented route with source and next visiting place for each day
$day = 1;
foreach ($segments as $segment) {
    for (
        $i = 0;
        $i < count($segment) - 1;
        $i++
    ) {
        $source = $all_locations[$segment[$i]];
        $destination = $all_locations[$segment[$i + 1]];
        echo "Day $day: $source -> $destination<br>";
        $day++;
    }
}

// Output the optimized route for further use
$new_source_location = [];
$new_next_visiting_location = [];

for ($k = 0; $k < count($optimized_route_names) - 1; $k++) {
    $new_next_visiting_location[] = $optimized_route_names[$k + 1];
    $new_source_location[] = $optimized_route_names[$k];
}

// Debug output for testing
echo "<br>Optimized Route: ";
echo "<br><br>";
print_r($new_source_location);
echo "<br><br>";
print_r($new_next_visiting_location);
die;

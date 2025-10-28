<?php

$source_location = $_POST['source_location'];
$next_visiting_location = $_POST['next_visiting_location'];

$total_no_of_routes = count($source_location);

// Get the distance limit from the global setting
$daily_limit = getGLOBALSETTING('itinerary_distance_limit'); // 200 KM

$start_location = $source_location[0]; // Kochi
$end_location = end($next_visiting_location); // Trivandrum

if ($total_no_of_routes <= 10):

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
    /* echo "<pre>";
            echo "All Generated Routes:\n";
            foreach ($allRoutes as $routeInfo) {
                echo "Route: " . implode(' -> ', $routeInfo['route']) . "\n";
                echo "Total Distance: " . $routeInfo['distance'] . " KM\n";
                echo "-------------------------\n";
            }
            echo "</pre>"; */

    // Find the best route (shortest distance)
    $minDistance = PHP_INT_MAX;
    $bestRoute = [];

    foreach ($allRoutes as $routeInfo) {
        if ($routeInfo['distance'] < $minDistance) {
            $minDistance = $routeInfo['distance'];
            $bestRoute = $routeInfo['route'];
        }
    }

    /* // Output the best route and the minimum distance
            echo "<pre>";
            echo "Best Route: " . implode(' -> ', $bestRoute) . "\n";
            echo "Minimum Total Distance: " . $minDistance . " KM\n";
            echo "</pre>"; */

    if (!empty($bestRoute)) :
        /* echo "<br>Optimized Route: " . implode(' -> ', $bestRoute) . "\n";
                echo "Total Distance: " . $minDistance . " KM\n"; */
        for ($r = 0; $r < count($bestRoute); $r++):
            if ($r != (count($bestRoute) - 1)):
                $new_source_location[] = $bestRoute[$r];
            endif;
            if ($r != 0):
                $new_next_visiting_location[] = $bestRoute[$r];
            endif;
        endfor;
    else :
    /* echo "No optimized route found.\n"; */
    endif;
else:
    # MORE THEN 10 DAYS PALN

    // Convert arrays to comma-separated strings
    $source_location_str = implode("','", $source_location);
    $next_visiting_location_str = implode("','", $next_visiting_location);

    // Function to fetch location details from the database
    function fetchLocationDetails($source_location, $next_visiting_location)
    {
        $source_location_str = implode("','", $source_location);
        $next_visiting_location_str = implode("','", $next_visiting_location);

        // Fetch location details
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

        // Debug output: Log fetched distances
        echo "<pre>Fetched Distances:\n";
        print_r($distances);
        echo "</pre>";

        return $distances;
    }

    // Nearest neighbor algorithm to find the shortest path for each chunk
    function nearestNeighborRoute($start_location, $locations, $distances)
    {
        $route = [$start_location];
        $current_location = $start_location;
        $total_distance = 0;

        while (!empty($locations)) {
            $nearest_location = null;
            $shortest_distance = PHP_INT_MAX;

            // Find the nearest unvisited location
            foreach ($locations as $key => $location) {
                $distance = $distances[$current_location][$location] ?? PHP_INT_MAX;
                if ($distance < $shortest_distance) {
                    $shortest_distance = $distance;
                    $nearest_location = $location;
                }
            }

            if ($nearest_location !== null) {
                // Add the nearest location to the route
                $route[] = $nearest_location;
                $total_distance += $shortest_distance;
                $current_location = $nearest_location;
                unset($locations[array_search($nearest_location, $locations)]);
            } else {
                // Debug output: Log if no nearest location is found
                echo "<pre>No nearest location found for $current_location</pre>";
                break;
            }
        }

        // Debug output: Log the generated route
        echo "<pre>Generated Route: " . implode(' -> ', $route) . "</pre>";
        echo "<pre>Total Distance: " . $total_distance . " KM</pre>";

        return [$route, $total_distance];
    }

    // Split the locations into manageable chunks
    function splitLocationsIntoChunks($locations, $chunkSize)
    {
        return array_chunk($locations, $chunkSize);
    }

    // Generate the final optimized route by combining routes for each chunk
    function generateOptimizedRoute($start_location, $locations, $distances, $chunkSize)
    {
        $chunks = splitLocationsIntoChunks($locations, $chunkSize);
        $final_route = [$start_location];
        $total_distance = 0;

        $last_end_location = $start_location; // Initialize with start location

        foreach ($chunks as $index => $chunk) {
            // Debug output: Log chunk details
            echo "<pre>Processing Chunk " . ($index + 1) . ": " . implode(', ', $chunk) . "</pre>";

            list($chunk_route, $chunk_distance) = nearestNeighborRoute($last_end_location, $chunk, $distances);

            // Debug output: Log chunk route and distance
            echo "<pre>Chunk " . ($index + 1) . " Route: " . implode(' -> ', $chunk_route) . "\n";
            echo "Chunk " . ($index + 1) . " Distance: " . $chunk_distance . " KM\n</pre>";

            $final_route = array_merge($final_route, array_slice($chunk_route, 1)); // Merge the chunk route, skipping the first (last_end_location)
            $total_distance += $chunk_distance;
            $last_end_location = end($chunk_route); // Update last_end_location to the last in the chunk
        }

        return [$final_route, $total_distance];
    }

    // Example usage
    $daily_limit = 400; // Set your daily distance limit here
    $start_location = $source_location[0];
    $next_visiting_location = array_slice($source_location, 1); // All locations except the first one

    // Fetch distances from the database
    $distances = fetchLocationDetails($source_location, $next_visiting_location);

    echo "next_visiting_location => $next_visiting_location <br>";

    // Define chunk size (you can adjust based on performance requirements)
    $chunk_size = 5;

    // Get the optimized route and total distance
    list($optimized_route, $total_distance) = generateOptimizedRoute($start_location, $next_visiting_location, $distances, $chunk_size);

    // Add the last location (destination) to the route
    $final_destination = end($next_visiting_location); // Assuming last destination is always the last in the locations list

    if (!in_array($final_destination, $optimized_route)) {
        $optimized_route[] = $final_destination; // Append the final destination to the route
    }

    // Output the optimized route and distance
    echo "<pre>";
    echo "Optimized Route: " . implode(' -> ', $optimized_route) . "\n";
    echo "Total Distance: " . $total_distance . " KM\n";
    echo "</pre>";

    // Prepare the new source and next visiting locations arrays
    if (!empty($optimized_route)) {
        $new_source_location = [];
        $new_next_visiting_location = [];

        for ($r = 0; $r < count($optimized_route); $r++) {
            if ($r != (count($optimized_route) - 1)) {
                $new_source_location[] = $optimized_route[$r];
            }
            if ($r != 0) {
                $new_next_visiting_location[] = $optimized_route[$r];
            }
        }
    } else {
        echo "No optimized route found.\n";
    }
endif;

$total_source_location_count = count($new_source_location);
$total_next_visiting_location_count = count($new_next_visiting_location);

print_r($new_source_location);
print_r($new_next_visiting_location);
exit;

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

function generateBestRouteAsync($source_location, $next_visiting_location, $distances, $fixedEndLocation, $dailyLimit = 400, $numChunks = 4)
{
    $allRoutes = [];
    $totalLocations = count($next_visiting_location);

    // Split the work among chunks
    $chunkSize = ceil($totalLocations / $numChunks);
    $chunks = array_chunk($next_visiting_location, $chunkSize);

    // Initialize cURL multi handle
    $multiHandle = curl_multi_init();
    $curlHandles = [];

    foreach ($chunks as $chunkIndex => $chunk) {
        // Create a new cURL resource
        $ch = curl_init();

        // Prepare POST data
        $postData = [
            'source_location' => $source_location,
            'next_visiting_location' => $chunk,
            'fixedEndLocation' => $fixedEndLocation,
            'dailyLimit' => $dailyLimit
        ];

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, "http://localhost/dvi_travels/head/engine/ajax/send_data.php");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_VERBOSE, true); // Enable verbose output for debugging

        // Add the handle to the multi handle
        curl_multi_add_handle($multiHandle, $ch);
        $curlHandles[] = $ch;
    }

    // Execute the handles
    $running = null;
    do {
        curl_multi_exec($multiHandle, $running);
    } while ($running > 0);

    // Collect responses
    foreach ($curlHandles as $ch) {
        $response = curl_multi_getcontent($ch);
        $httpStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        // Log the response
        file_put_contents('debug_log.txt', "HTTP Status: $httpStatus\nResponse: $response\n", FILE_APPEND);

        if ($httpStatus != 200) {
            continue;
        }

        $childRoutes = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            file_put_contents('debug_log.txt', "JSON decoding error: " . json_last_error_msg() . "\nResponse: $response\n", FILE_APPEND);
            continue;
        }

        // Log the decoded JSON
        file_put_contents('debug_log.txt', "Decoded JSON: " . print_r($childRoutes, true) . "\n", FILE_APPEND);

        $allRoutes = array_merge($allRoutes, $childRoutes);

        curl_multi_remove_handle($multiHandle, $ch);
        curl_close($ch);
    }

    curl_multi_close($multiHandle);

    // Filter routes within the daily limit
    $validRoutes = array_filter($allRoutes, function ($routeInfo) use ($dailyLimit) {
        return $routeInfo['distance'] <= $dailyLimit;
    });

    // Sort all valid routes by their total distance in ascending order
    usort($validRoutes, function ($a, $b) {
        return $a['distance'] - $b['distance'];
    });

    return $validRoutes;
}

// Example usage:
$start_location = $source_location[0];
$end_location = array_pop($next_visiting_location); // Remove and store the last destination

$bestRoutes = generateBestRouteAsync($source_location, $next_visiting_location, $distances, $end_location);

// Output all generated routes and their distances
echo "<pre>";
if (!empty($bestRoutes)) {
    echo "Best Routes (Within {$dailyLimit} KM):\n";
    foreach ($bestRoutes as $routeInfo) {
        echo "Route: " . implode(' -> ', $routeInfo['route']) . "\n";
        echo "Total Distance: " . $routeInfo['distance'] . " KM\n";
        echo "-------------------------\n";
    }

    $minDistance = PHP_INT_MAX;
    $bestRoute = [];

    foreach ($bestRoutes as $routeInfo) {
        if ($routeInfo['distance'] < $minDistance) {
            $minDistance = $routeInfo['distance'];
            $bestRoute = $routeInfo['route'];
        }
    }

    echo "Best Route: " . implode(' -> ', $bestRoute) . "\n";
    echo "Minimum Total Distance: " . $minDistance . " KM\n";
} else {
    echo "No route found within the specified criteria.\n";
}
echo "</pre>";

die;

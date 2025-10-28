// Global distance cache to avoid repeated calculations
$distanceCache = [];

// Function to get distance between two locations
function getDistanceBetweenLocations($source, $destination) {
global $distanceCache;
$cacheKey = $source . '-' . $destination;

if (isset($distanceCache[$cacheKey])) {
return $distanceCache[$cacheKey];
}

$query = "SELECT `distance` FROM `dvi_stored_locations`
WHERE (`source_location` = '$source' AND `destination_location` = '$destination')
OR (`source_location` = '$destination' AND `destination_location` = '$source')
AND `deleted` = '0'";
$result = sqlQUERY_LABEL($query) or die("#1_UNABLE_TO_FETCH_DATA: " . sqlERROR_LABEL());

if ($row = sqlFETCHARRAY_LABEL($result)) {
$distanceCache[$cacheKey] = $row['distance'];
return $row['distance'];
}

return false; // No distance found
}

// Function to calculate distance between two locations based on latitude and longitude
function calculateLatLonDistance($lat1, $lon1, $lat2, $lon2) {
$earthRadius = 6371; // Radius of the Earth in kilometers

$latDelta = deg2rad($lat2 - $lat1);
$lonDelta = deg2rad($lon2 - $lon1);

$a = sin($latDelta / 2) * sin($latDelta / 2) +
cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
sin($lonDelta / 2) * sin($lonDelta / 2);

$c = 2 * atan2(sqrt($a), sqrt(1 - $a));

$distance = $earthRadius * $c;
return $distance; // Distance in kilometers
}

// Nearest Neighbor Heuristic function
function nearestNeighbor($source, $destination, $daily_limit, $sourceLatLon) {
$route = [$source];
$currentLocation = $source;
$currentLatLon = $sourceLatLon[$source];
$remainingLocations = $destination;
$totalDistance = 0;

while (!empty($remainingLocations)) {
$nearestLocation = null;
$nearestDistance = PHP_INT_MAX;

foreach ($remainingLocations as $key => $location) {
if ($location === $currentLocation) {
continue; // Skip the location if it's the same as the current location to avoid repetition
}

$distance = getDistanceBetweenLocations($currentLocation, $location);
if ($distance === false) {
$latLonDistance = calculateLatLonDistance(
$currentLatLon['lat'], $currentLatLon['lon'],
$sourceLatLon[$location]['lat'], $sourceLatLon[$location]['lon']
);
$distance = $latLonDistance;
}

if ($distance < $nearestDistance && ($totalDistance + $distance) <=$daily_limit) {
    $nearestDistance=$distance;
    $nearestLocation=$location;
    }
    }

    // If no valid location is found within the daily limit
    if ($nearestLocation===null) {
    break; // Exit the loop as no further valid route can be added for the day
    }

    // Add nearest location to the route
    $route[]=$nearestLocation;
    $totalDistance +=$nearestDistance;
    $currentLocation=$nearestLocation;
    $currentLatLon=$sourceLatLon[$currentLocation];
    unset($remainingLocations[array_search($nearestLocation, $remainingLocations)]);
    }

    // Check if there are any skipped locations that should be added immediately next to the same location
    foreach ($remainingLocations as $key=> $location) {
    if (in_array($location, $route)) {
    $route[] = $location;
    $totalDistance += getDistanceBetweenLocations($currentLocation, $location);
    $currentLocation = $location;
    $currentLatLon = $sourceLatLon[$currentLocation];
    unset($remainingLocations[$key]);
    }
    }

    // If there are still locations left that couldn't be added
    if (!empty($remainingLocations)) {
    // Add these remaining locations at the end of the route, even if it exceeds the daily limit
    foreach ($remainingLocations as $remainingLocation) {
    $route[] = $remainingLocation;
    $totalDistance += getDistanceBetweenLocations($currentLocation, $remainingLocation);
    $currentLocation = $remainingLocation;
    $currentLatLon = $sourceLatLon[$currentLocation];
    }
    }

    return [
    'route' => $route,
    'distance' => $totalDistance
    ];
    }

    // Example usage
    $source_location = $_POST['source_location'];
    $next_visiting_location = $_POST['next_visiting_location'];
    $daily_limit = getGLOBALSETTING('itinerary_distance_limit'); // Example: 200 KM

    // Fetch latitude and longitude for each location
    $sourceLatLon = [];
    $query = "SELECT source_location, source_location_lattitude, source_location_longitude
    FROM dvi_stored_locations
    WHERE source_location IN ('" . implode("','", $source_location) . "', '" . implode("','", $next_visiting_location) . "')";
    $result = sqlQUERY_LABEL($query) or die("#2_UNABLE_TO_FETCH_DATA: " . sqlERROR_LABEL());

    while ($row = sqlFETCHARRAY_LABEL($result)) {
    $sourceLatLon[$row['source_location']] = [
    'lat' => $row['source_location_lattitude'],
    'lon' => $row['source_location_longitude']
    ];
    }

    $start_location = $source_location[0];
    $end_location = end($next_visiting_location);

    $optimizedRouteData = nearestNeighbor($start_location, $next_visiting_location, $daily_limit, $sourceLatLon);

    if (!empty($optimizedRouteData)) {
    $optimizedRoute = $optimizedRouteData['route'];
    $minDistance = $optimizedRouteData['distance'];

    // Process the optimized route as needed
    $new_source_location = [];
    $new_next_visiting_location = [];

    for ($r = 0; $r < count($optimizedRoute); $r++) {
        if ($r !=(count($optimizedRoute) - 1)) {
        $new_source_location[]=$optimizedRoute[$r];
        }
        if ($r !=0) {
        $new_next_visiting_location[]=$optimizedRoute[$r];
        }
        }
        } else {
        // Handle the case where no optimized route is found
        echo "No optimized route found." ;
        }

        // Display results
        print_r($new_source_location);
        print_r($new_next_visiting_location);
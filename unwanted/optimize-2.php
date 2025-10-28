// Fetch source and destination locations from POST request
$source_locations = $_POST['source_location'];
$destination_locations = $_POST['next_visiting_location'];

// Debug: Print input arrays
echo "Source Locations: ";
print_r($source_locations);
echo "Destination Locations: ";
print_r($destination_locations);

// The first location should be static (starting point) and the last location should be static (ending point)
$start_location = $source_locations[0];
$end_location = $destination_locations[count($destination_locations) - 1];

// Debug: Print start and end locations
echo "Start Location: $start_location\n";
echo "End Location: $end_location\n";

// Create an array to hold all unique locations except the fixed end location
$locations = array_unique(array_merge(array_slice($source_locations, 1), array_slice($destination_locations, 0, -1)));

// Debug: Print unique locations
echo "Unique Locations: ";
print_r($locations);

// Create an associative array with latitude and longitude for each location
$places = [];
$places[] = ["name" => $start_location, "latitude" => getSTOREDLOCATIONDETAILS($start_location, 'location_latitude_from_location_name'), "longitude" => getSTOREDLOCATIONDETAILS($start_location, 'location_longtitude_from_location_name')];
foreach ($locations as $location) {
$latitude = getSTOREDLOCATIONDETAILS($location, 'location_latitude_from_location_name');
$longitude = getSTOREDLOCATIONDETAILS($location, 'location_longtitude_from_location_name');
$places[] = ["name" => $location, "latitude" => $latitude, "longitude" => $longitude];
}
$places[] = ["name" => $end_location, "latitude" => getSTOREDLOCATIONDETAILS($end_location, 'location_latitude_from_location_name'), "longitude" => getSTOREDLOCATIONDETAILS($end_location, 'location_longtitude_from_location_name')];

// Debug: Print places array
echo "Places Array: ";
print_r($places);

// Step 2: Calculate Distance Matrix
function haversine($lat1, $lon1, $lat2, $lon2)
{
$R = 6371.0; // Radius of the Earth in kilometers
$dlat = deg2rad($lat2 - $lat1);
$dlon = deg2rad($lon2 - $lon1);
$a = sin($dlat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dlon / 2) ** 2;
$c = 2 * atan2(sqrt($a), sqrt(1 - $a));
return $R * $c;
}

$num_places = count($places);
$distance_matrix = array_fill(0, $num_places, array_fill(0, $num_places, 0));
for ($i = 0; $i < $num_places; $i++) { for ($j=$i + 1; $j < $num_places; $j++) { $dist=haversine($places[$i]["latitude"], $places[$i]["longitude"], $places[$j]["latitude"], $places[$j]["longitude"]); $distance_matrix[$i][$j]=$dist; $distance_matrix[$j][$i]=$dist; } } // Debug: Print distance matrix echo "Distance Matrix: " ; print_r($distance_matrix); // Solve TSP using brute force for simplicity (for small number of places) function solve_tsp($distance_matrix) { $n=count($distance_matrix); $permutations=permute(range(1, $n - 2)); // Exclude the first and last locations from permutations $min_distance=PHP_INT_MAX; $best_route=null; foreach ($permutations as $perm) { array_unshift($perm, 0); // Add the start location at the beginning array_push($perm, $n - 1); // Add the end location at the end $current_distance=0; for ($i=0; $i < $n - 1; $i++) { $current_distance +=$distance_matrix[$perm[$i]][$perm[$i + 1]]; } if ($current_distance < $min_distance) { $min_distance=$current_distance; $best_route=$perm; } } return [$best_route, $min_distance]; } // Helper function to generate permutations function permute($items, $perms=[]) { if (empty($items)) { return [$perms]; } $result=[]; for ( $i=0; $i < count($items); $i++ ) { $newitems=$items; $newperms=$perms; list($item)=array_splice($newitems, $i, 1); array_push($newperms, $item); $result=array_merge($result, permute($newitems, $newperms)); } return $result; } // Get the optimal route and its distance list($optimal_route, $total_distance)=solve_tsp($distance_matrix); // Debug: Print optimal route and total distance echo "Optimal Route: " ; print_r($optimal_route); echo "Total Distance: $total_distance km\n" ; // Segment the route into daily trips function segment_route_by_days($optimal_route, $num_days) { $n=count($optimal_route); $segments=[]; $segment_length=ceil(($n - 1) / $num_days); // Ensure last segment has the end location for ( $i=0; $i < $n - 1; $i +=$segment_length ) { $segment=array_slice($optimal_route, $i, $segment_length); if ( $i + $segment_length>= $n - 1
    ) {
    // Make sure the last segment includes the end location
    $segment[] = $optimal_route[$n - 1];
    }
    $segments[] = $segment;
    }
    return $segments;
    }

    $num_days = count($source_locations);
    $segmented_route = segment_route_by_days($optimal_route, $num_days);

    // Debug: Print segmented route
    echo "Segmented Route: ";
    print_r($segmented_route);

    // Output the segmented route and total distance per segment
    echo "Optimal Route Segmented by Days:\n";
    foreach ($segmented_route as $day => $segment) {
    $segment_names = array_map(function ($i) use ($places) {
    return $places[$i]["name"];
    }, $segment);
    $segment_distance = 0;
    for (
    $i = 0;
    $i < count($segment) - 1; $i++ ) { $segment_distance +=$distance_matrix[$segment[$i]][$segment[$i + 1]]; } echo "Day " . ($day + 1) . ": " . implode(" -> ", $segment_names) . ", Distance: " . number_format($segment_distance, 2) . " km\n";
        }
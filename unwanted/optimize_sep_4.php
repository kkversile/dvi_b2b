  <?php

    $locations = [
        'Kochi' => ['Alleppey' => 60, 'Trivandrum' => 200],
        'Alleppey' => ['Kochi' => 60, 'Trivandrum' => 120],
        'Trivandrum' => ['Kochi' => 200, 'Alleppey' => 120]
    ];

    function nearestNeighborRoute($locations, $start)
    {
        $route = [$start];
        $totalDistance = 0;
        $currentLocation = $start;
        $unvisited = array_keys($locations);
        array_shift($unvisited); // Remove the start location from unvisited list

        while (!empty($unvisited)) {
            $nearest = null;
            $shortestDistance = PHP_INT_MAX;

            foreach ($unvisited as $location) {
                $distance = $locations[$currentLocation][$location] ?? PHP_INT_MAX;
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

        // Return to start
        $totalDistance += $locations[$currentLocation][$start];
        $route[] = $start;

        return ['route' => $route, 'distance' => $totalDistance];
    }

    $start = 'Kochi';
    $result = nearestNeighborRoute($locations, $start);
    echo "Optimized Route: " . implode(' -> ', $result['route']) . "\n";
    echo "Total Distance: " . $result['distance'] . " KM\n";
    die;

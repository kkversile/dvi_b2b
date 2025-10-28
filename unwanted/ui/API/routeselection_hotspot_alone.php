<?php

// Replace with your own API key
$apiKey = 'AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4';

// Replace with your source and destination coordinates or addresses
$source = 'New York, NY';
$destination = 'Los Angeles, CA';

// Make a request to the Google Directions API
$directionsEndpoint = "https://maps.googleapis.com/maps/api/directions/json?origin=$source&destination=$destination&key=$apiKey";
$directionsResponse = file_get_contents($directionsEndpoint);
$directionsData = json_decode($directionsResponse, true);

// Check if the directions request was successful
if ($directionsData['status'] === 'OK') {
    // Extract the route information
    $route = $directionsData['routes'][0]['legs'][0];

    // Loop through steps and extract coordinates
    $coordinates = [];
    foreach ($route['steps'] as $step) {
        $coordinates[] = $step['end_location'];
    }

    // Make a request to the Google Places API for each coordinate
    foreach ($coordinates as $coordinate) {
        $placesEndpoint = "https://maps.googleapis.com/maps/api/place/nearbysearch/json?location={$coordinate['lat']},{$coordinate['lng']}&radius=5000&type=point_of_interest&key=$apiKey";
        $placesResponse = file_get_contents($placesEndpoint);
        $placesData = json_decode($placesResponse, true);

        // Check if the places request was successful
        if ($placesData['status'] === 'OK') {
            // Loop through places and display information
            foreach ($placesData['results'] as $place) {
                echo "Place Name: {$place['name']}, Address: {$place['vicinity']}\n";
            }
        } else {
            echo "Error fetching places: {$placesData['status']}\n";
        }
    }
} else {
    echo "Error fetching directions: {$directionsData['status']}\n";
}

?>

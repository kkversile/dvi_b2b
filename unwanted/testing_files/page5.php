<?php

// Replace 'YOUR_API_KEY' with your actual Google Maps API key
$apiKey = 'AIzaSyDcZAJhH0vswFoSbxa6h2kP6Kf5UcwiFA0';

// Set origin and destination
$origin = urlencode("Chennai, India");
$destination = urlencode("Coimbatore, India");

// Travel mode (driving, bicycling, transit, etc.)
$travelMode = "driving";

// Make API request to Google Maps Directions API
$url = "https://maps.googleapis.com/maps/api/directions/json?origin=$origin&destination=$destination&mode=$travelMode&key=$apiKey";
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check for errors
if ($data['status'] !== "OK") {
    echo "Error: " . $data['error_message'];
    exit;
}

// Extract route legs and their duration
$legs = $data['routes'][0]['legs'];
$itinerary = [];
$day = 1;

foreach ($legs as $leg) {
    $itinerary[] = [
        'day' => $day,
        'place' => $leg['start_address'],
        'destination' => $leg['end_address'],
        'duration' => $leg['duration']['value'],
    ];
    $day++;
}

// Show itinerary
echo "<h2>Itinerary from Chennai to Coimbatore:</h2>";

foreach ($itinerary as $item) {
    $durationInMinutes = $item['duration'] / 60;
    echo "Day {$item['day']}: {$item['place']} - {$item['destination']} ({$durationInMinutes} minutes)<br>";
}

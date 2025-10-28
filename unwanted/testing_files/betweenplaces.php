<?php

include_once('../jackus.php');

// Replace with your own Google Maps API key
$api_key = 'AIzaSyDcZAJhH0vswFoSbxa6h2kP6Kf5UcwiFA0';

// Example usage
$source_location = 'Chennai, Tamilnadu, India';
$destination_location = 'Kumbakonam, Tamilnadu, India';

// Create a URL for the Google Maps Directions API request
$url = "https://maps.googleapis.com/maps/api/directions/json?origin=" . urlencode($source_location) . "&destination=" . urlencode($destination_location) . "&mode=driving&key=" . $api_key;

// Initialize cURL session
$ch = curl_init($url);

// Set cURL options
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute cURL session and get the JSON response
$response = curl_exec($ch);

// Check for cURL errors
if (curl_errno($ch)) {
    echo 'Curl error: ' . curl_error($ch);
    exit;
}

// Close cURL session
curl_close($ch);

// Decode the JSON response
$data = json_decode($response, true);

// Extract city names from steps
$city_names = [];
foreach ($data['routes'][0]['legs'][0]['steps'] as $step) {
    // Extract city from the start location of each step
    $city = $step['start_location'];
    // You may also use 'end_location' if needed
    // $city_names[] = $city['lat'] . ',' . $city['lng'];
    $city_names[] = getCityFromLatLng($city['lat'], $city['lng'], $api_key);
}

// Output the city names
print_r($city_names);

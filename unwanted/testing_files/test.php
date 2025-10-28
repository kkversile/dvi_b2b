<?php
/*
* JACKUS - An In-house Framework for TDS Apps
*
* Author: Touchmark Descience Private Limited. 
* https://touchmarkdes.com
* Version 5.0.1
* Copyright (c) 2010-2022 Touchmark De`Science
*
*/
include_once('jackus.php');
admin_reguser_protect();

// Your Google Maps API key
$apiKey = 'AIzaSyDxMH3ezjF3vLHBtiyvLV4AHSYd0jCyPag';

// Your database query
$select_distance_list_query = sqlQUERY_LABEL("SELECT location_name, location_latitude, location_longtitude FROM dvi_itinerary_route_details") or die("UNABLE_TO_CHECKING_STAFF_DETAILS:" . sqlERROR_LABEL());
$locations = [];

while ($fetch_list_data = sqlFETCHARRAY_LABEL($select_distance_list_query)) {
    $locations[] = [
        'location_name' => $fetch_list_data['location_name'],
        'location_latitude' => $fetch_list_data['location_latitude'],
        'location_longtitude' => $fetch_list_data['location_longtitude']
    ];
}

// Initialize the Google Maps Distance Matrix API URL
$apiUrl = "https://maps.googleapis.com/maps/api/distancematrix/json?units=metric&key={$apiKey}";

// Initialize the first point
$prevLat = $locations[0]['location_latitude'];
$prevLon = $locations[0]['location_longtitude'];
$prevName = $locations[0]['location_name'];

// Loop through the locations starting from the second one
for ($i = 1; $i < count($locations); $i++) {
    $currentLat = $locations[$i]['location_latitude'];
    $currentLon = $locations[$i]['location_longtitude'];
    $currentName = $locations[$i]['location_name'];

    // Build the request URL for the Distance Matrix API
    $url = "{$apiUrl}&origins={$prevLat},{$prevLon}&destinations={$currentLat},{$currentLon}";

    // Make the API request
    $response = file_get_contents($url);
    $data = json_decode($response, true);

    // Check if the API request was successful
    if ($data['status'] == 'OK') {
        // Extract the distance from the API response
        $distance = $data['rows'][0]['elements'][0]['distance']['text'];

        // Output the result on a new line
        echo "Distance between $prevName and $currentName: $distance\n";
        echo "<br>";
    } else {
        // Handle API request error
        echo "Error fetching distance: {$data['status']}\n";
    }

    // Update previous point
    $prevLat = $currentLat;
    $prevLon = $currentLon;
    $prevName = $currentName;
}

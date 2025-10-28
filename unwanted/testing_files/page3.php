<?php

function getIntermediatePlaces($origin, $destination)
{
    // Replace with your Google Maps API key
    $apiKey = "AIzaSyDcZAJhH0vswFoSbxa6h2kP6Kf5UcwiFA0";

    $url = "https://maps.googleapis.com/maps/api/directions/json?origin=$origin&destination=$destination&mode=driving&key=$apiKey";

    $response = file_get_contents($url);
    $data = json_decode($response, true);

    if (!$data || !$data["routes"] || !$data["routes"][0]) {
        return [];
    }

    $route = $data["routes"][0]["legs"][0];
    $places = [];

    foreach ($route["steps"] as $step) {
        $instructions = $step["html_instructions"];
        preg_match("/via (?P<place>.+?)$/", $instructions, $matches);

        if (isset($matches["place"]) && !in_array($matches["place"], $places)) {
            $places[] = $matches["place"];
        }
    }

    return $places;
}

function generateItinerary($places)
{
    $days = ceil(count($places) / 2);
    $itinerary = [];

    for ($i = 0; $i < $days; $i++) {
        for ($j = 0; $j < 2; $j++) {
            if (isset($places[$i * 2 + $j])) {
                $itinerary[] = $places[$i * 2 + $j];
            }
        }
    }

    return $itinerary;
}

$places = getIntermediatePlaces("Chennai", "Coimbatore");
$itinerary = generateItinerary($places);

// Display the itinerary
echo "**Day-by-Day Itinerary:**\n";
foreach ($itinerary as $place) {
    echo " - " . $place . "\n";
}


**Day-by-Day Itinerary:**
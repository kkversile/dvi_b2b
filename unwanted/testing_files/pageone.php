<?php

function getIntermediatePlaces($origin, $destination)
{
    // Replace with your Google Maps API key
    $apiKey = "AIzaSyDcZAJhH0vswFoSbxa6h2kP6Kf5UcwiFA0";

    $url = "https://maps.googleapis.com/maps/api/directions/json?origin=$origin&destination=$destination&mode=driving&key=$apiKey";

    $response = file_get_contents($url);
    $data = json_decode($response, true);

    if (!$data["routes"]) {
        return [];
    }

    $places = [];
    foreach ($data["routes"][0]["legs"][0]["steps"] as $step) {
        if (isset($step["html_instructions"]) && $step["html_instructions"] !== "Continue") {
            $place = strip_tags($step["html_instructions"]);
            if (!in_array($place, $places)) {
                $places[] = $place;
            }
        }
    }

    return $places;
}

function generateItinerary($places)
{
    $itinerary = [];
    $dayCount = ceil(count($places) / 3);

    for ($i = 0; $i < $dayCount; $i++) {
        $start = $i * 3;
        $end = min($start + 2, count($places) - 1);

        for ($j = $start; $j <= $end; $j++) {
            $itinerary[$i][] = $places[$j];
        }
    }

    return $itinerary;
}

$origin = "Chennai, India";
$destination = "Coimbatore, India";

$intermediatePlaces = getIntermediatePlaces($origin, $destination);
$itinerary = generateItinerary($intermediatePlaces);

echo "Day-by-Day Itinerary from Chennai to Coimbatore:\n";
foreach ($itinerary as $day => $places) {
    if ($day > 0) {
        echo "\nDay " . ($day + 1) . ":\n";
    }
    foreach ($places as $place) {
        echo "  - " . $place . "\n";
    }
}


---------------------------

Warning: file_get_contents(https://maps.googleapis.com/maps/api/directions/json?origin=Chennai, India&destination=Coimbatore, India&mode=driving&key=AIzaSyDcZAJhH0vswFoSbxa6h2kP6Kf5UcwiFA0): Failed to open stream: HTTP request failed! HTTP/1.0 400 Bad Request in C:\xampp\htdocs\dvi_travels\head\testing_files\pageone.php on line 10

Warning: Trying to access array offset on value of type null in C:\xampp\htdocs\dvi_travels\head\testing_files\pageone.php on line 13
Day-by-Day Itinerary from Chennai to Coimbatore: 
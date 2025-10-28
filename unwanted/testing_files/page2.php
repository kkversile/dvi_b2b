<?php

function getIntermediatePlaces($origin, $destination)
{
    $apiKey = 'AIzaSyDcZAJhH0vswFoSbxa6h2kP6Kf5UcwiFA0'; // Replace with your Google Maps API key
    $url = "https://maps.googleapis.com/maps/api/directions/json?origin=$origin&destination=$destination&key=$apiKey";
    $data = json_decode(file_get_contents($url));
    $legs = $data->routes[0]->legs;
    $places = [];
    foreach ($legs as $leg) {
        $steps = $leg->steps;
        foreach ($steps as $step) {
            $place = $step->html_instructions;
            // Extract place names from instructions
            preg_match('/via (.*?)(,)/', $place, $matches);
            if (isset($matches[1])) {
                $places[] = trim($matches[1]);
            }
        }
    }
    // Remove duplicates and return unique places
    return array_unique($places);
}

function generateItinerary($places)
{
    $itinerary = [];
    $day = 1;
    $itinerary[$day++] = ['place' => 'Chennai']; // Starting point
    foreach ($places as $place) {
        $itinerary[$day++] = ['place' => $place, 'destination' => $place]; // Intermediate stops
    }
    $itinerary[$day] = ['place' => 'Coimbatore']; // End point
    return $itinerary;
}

$origin = 'Chennai, India';
$destination = 'Coimbatore, India';

$places = getIntermediatePlaces($origin, $destination);
$itinerary = generateItinerary($places);

// Display itinerary
echo "Suggested Itinerary:\n";
foreach ($itinerary as $day => $item) {
    if ($day > 1) { // Skip Chennai on day 1
        echo "Day $day: " . $item['place'] . "\n";
    }
}

Warning: file_get_contents(https://maps.googleapis.com/maps/api/directions/json?origin=Chennai, India&destination=Coimbatore, India&key=AIzaSyDcZAJhH0vswFoSbxa6h2kP6Kf5UcwiFA0): Failed to open stream: HTTP request failed! HTTP/1.0 400 Bad Request in C:\xampp\htdocs\dvi_travels\head\testing_files\page2.php on line 7

Warning: Attempt to read property "routes" on null in C:\xampp\htdocs\dvi_travels\head\testing_files\page2.php on line 8

Warning: Trying to access array offset on value of type null in C:\xampp\htdocs\dvi_travels\head\testing_files\page2.php on line 8

Warning: Attempt to read property "legs" on null in C:\xampp\htdocs\dvi_travels\head\testing_files\page2.php on line 8

Warning: foreach() argument must be of type array|object, null given in C:\xampp\htdocs\dvi_travels\head\testing_files\page2.php on line 10
Suggested Itinerary: Day 2: Coimbatore 
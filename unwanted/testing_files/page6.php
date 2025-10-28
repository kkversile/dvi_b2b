<?php
// Replace 'YOUR_API_KEY' with your actual Google Maps API key
$apiKey = 'AIzaSyDcZAJhH0vswFoSbxa6h2kP6Kf5UcwiFA0';

// Function to get intermediate places for driving mode
function getIntermediatePlaces($apiKey, $origin, $destination)
{
    $url = "https://maps.googleapis.com/maps/api/directions/json?origin=$origin&destination=$destination&mode=driving&key=$apiKey";

    $data = json_decode(file_get_contents($url), true);

    $places = [];
    foreach ($data['routes'][0]['legs'][0]['steps'] as $step) {
        // Skip unnecessary instructions
        if (preg_match('/^Continue/', $step['html_instructions']) || $step['html_instructions'] == $origin) {
            continue;
        }

        // Extract only the landmark name
        $place = strip_tags(preg_replace('/^(Turn (left|right) after|Pass by)/i', '', $step['html_instructions']));

        // Combine consecutive mentions of same landmark
        if (!empty($places) && $places[count($places) - 1] === $place) {
            continue;
        }

        $places[] = $place;
    }

    return array_unique($places);
}

// Example usage
$apiKey = 'YOUR_API_KEY';
$source = 'Chennai';
$destination = 'Coimbatore';

$places = getIntermediatePlaces($apiKey, $source, $destination);

// Display via points
echo "Via Points between $source and $destination:";
foreach ($places as $place) {
    echo "\n- $place";
}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Google Maps Route Information</title>
</head>
<body>
    <h1>Route Information</h1>

    <?php
    // Set your Google Maps API Key
    $api_key = 'YOUR_GOOGLE_MAPS_API_KEY';

    try {
        if (isset($_GET['start_location']) && isset($_GET['end_location'])) {
            // Get user inputs (start and end locations)
            $start_location = urlencode($_GET['start_location']);
            $end_location = urlencode($_GET['end_location']);

            // Google Maps Directions API URL
            $api_url = "https://maps.googleapis.com/maps/api/directions/json?origin={$start_location}&destination={$end_location}&key={$api_key}";

            // Fetch JSON response from the API
            $response = file_get_contents($api_url);

            // Decode JSON response
            $data = json_decode($response);

            if (isset($data->routes[0])) {
                // Extract route details
                $route = $data->routes[0];

                // Display route details
                echo "<strong>Route 1: Via NH44</strong><br>";
                echo $route->legs[0]->start_address . " - ";

                // Extract and display key towns enroute for Route 1
                $key_towns_route1 = isset($route->legs[0]->via_waypoints) ? $route->legs[0]->via_waypoints : [];
                echo implode(' - ', $key_towns_route1) . " - " . $route->legs[0]->end_address . "<br>";
                echo "This route involves taking NH44 for a major part of the journey.<br>";
                echo "You would pass through " . implode(', ', $key_towns_route1) . ", and finally reach " . $route->legs[0]->end_address . ".<br>";

                // Extract and display key towns enroute for Route 2
                echo "<br><strong>Route 2: Via Chennai - Villupuram - Trichy - Kanyakumari Rd and NH38</strong><br>";
                echo $route->legs[0]->start_address . " - ";
                $key_towns_route2 = isset($route->legs[0]->via_waypoints) ? $route->legs[0]->via_waypoints : [];
                echo implode(' - ', $key_towns_route2) . " - " . $route->legs[0]->end_address . "<br>";
                echo "This route takes you through " . implode(', ', $key_towns_route2) . " and then onto Kanyakumari Road (NH38) before connecting to " . $route->legs[0]->end_address . ".<br>";
            } else {
                echo "No valid route found.";
            }
        }
    } catch (Exception $e) {
        echo 'Caught exception: ',  $e->getMessage(), "\n";
    }
    ?>

    <form action="" method="get">
        <label for="start_location">Start Location:</label>
        <input type="text" name="start_location" required>
        <br>
        <label for="end_location">End Location:</label>
        <input type="text" name="end_location" required>
        <br>
        <button type="submit">Get Route Information</button>
    </form>
</body>
</html>

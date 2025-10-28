<!DOCTYPE html>
<html>
<head>
    <title>Route Suggestions</title>
</head>
<body>
    <h1>Route Suggestions</h1>
    <form method="post" action="">
        <label for="source">Source:</label>
        <input type="text" name="source" id="source" required><br>
        
        <label for="destination">Destination:</label>
        <input type="text" name="destination" id="destination" required><br>

        <input type="submit" value="Get Routes">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Replace 'AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4' with your actual Google Maps API key
        $api_key = 'AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4';
        $source = $_POST['source'];
        $destination = $_POST['destination'];

        $base_url = "https://maps.googleapis.com/maps/api/directions/json";
        $request_url = $base_url . "?origin=" . urlencode($source) . "&destination=" . urlencode($destination) . "&key=" . $api_key . "&alternatives=true&units=metric";

        $response = file_get_contents($request_url);
        $data = json_decode($response, true);

        if ($data['status'] === 'OK') {
            $routes = $data['routes'];

            for ($i = 0; $i < count($routes); $i++) {
                $route = $routes[$i];
                $distance = $route['legs'][0]['distance']['text'];
                $summary = strip_tags($route['summary']); // Remove special characters

                $cityNames = [];
                foreach ($route['legs'][0]['steps'] as $step) {
                    $cityNames[] = $step['html_instructions'];
                }

                echo "<h2>Route " . ($i + 1) . " - " . $summary . "</h2>";
                echo "Route Details: " . implode(" -> ", $cityNames) . "<br>";
                echo "Distance: " . $distance . "<br>";
            }
        } else {
            echo "Error: Unable to fetch directions. Status: " . $data['status'];
        }
    }
    ?>
</body>
</html>

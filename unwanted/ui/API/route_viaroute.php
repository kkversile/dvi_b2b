<!-- <!DOCTYPE html>
<html>
<head>
    <title>Get Route Suggestions</title>
</head>
<body>
    <h1>Get Route Suggestions</h1>
    
    <form method="post">
        <label for="source">Source (Chennai):</label>
        <input type="text" name="source" id="source" value="Chennai" required><br>

        <label for="destination">Destination (Madurai):</label>
        <input type="text" name="destination" id="destination" value="Madurai" required><br>

        <input type="submit" value="Get Route Suggestions">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Replace 'AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4' with your actual Google Maps API key
        $api_key = 'AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4';

        // Get the source and destination from the form
        $source = $_POST["source"];
        $destination = $_POST["destination"];

        // Predefined list of hotspot cities
        $hotspot_cities = ["Chengalpattu", "Tindivanam", "Villupuram", "Tiruchirappalli", "Melur", "Kallakkurichi", "Salem", "Dindigul"];

        // Generate route suggestions for each hotspot city
        foreach ($hotspot_cities as $waypoint) {
            // Make a request to the Google Directions API with driving mode and the current hotspot city
            $url = "https://maps.googleapis.com/maps/api/directions/json?origin=$source&destination=$destination&mode=driving&waypoints=$waypoint&key=$api_key";
            $response = file_get_contents($url);

            if ($response === false) {
                echo "Failed to make the API request for $waypoint.";
            } else {
                // Decode the JSON response
                $data = json_decode($response);

                if ($data->status === "OK") {
                    // Parse the driving route information
                    $route = $data->routes[0];
                    $legs = $route->legs[0];
                    $distance = $legs->distance->text;
                    $duration = $legs->duration->text;

                    echo "<h2>Route Suggestion via $waypoint:</h2>";
                    echo "Source: $source<br>";
                    echo "Destination: $destination<br>";
                    echo "Distance: $distance<br>";
                    echo "Duration: $duration<br>";
                } else {
                    echo "Error for $waypoint route: " . $data->status;
                }
            }
        }
    }
    ?>
</body>
</html> -->
 <!DOCTYPE html>
<html>
<head>
    <title>Get Route Suggestions</title>
</head>
<body>
    <h1>Get Route Suggestions</h1>

    <form method="post">
        <label for="source">Source (Chennai):</label>
        <input type="text" name="source" id="source" value="Chennai" required><br>

        <label for="destination">Destination (Madurai):</label>
        <input type="text" name="destination" id="destination" value="Madurai" required><br>

        <input type="submit" value="Get Route Suggestions">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $api_key = 'AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4'; // Replace with your actual API key
        $source = $_POST["source"];
        $destination = $_POST["destination"];
        $hotspot_cities = ["Chengalpattu", "Tindivanam", "Villupuram", "Tiruchirappalli", "Melur", "Kallakkurichi", "Salem", "Dindigul"];

        foreach ($hotspot_cities as $waypoint) {
            $url = "https://maps.googleapis.com/maps/api/directions/json?origin=$source&destination=$destination&mode=driving&waypoints=$waypoint&key=$api_key";
            $response = file_get_contents($url);

            if ($response === false) {
                echo "Failed to make the API request for $waypoint.";
            } else {
                $data = json_decode($response);

                if ($data->status === "OK") {
                    $route = $data->routes[0];
                    $legs = $route->legs[0];
                    $distance = $legs->distance->text;
                    $duration = $legs->duration->text;

                    echo "<h2>Route Suggestion via $waypoint:</h2>";
                    echo "Source: $source<br>";
                    echo "Destination: $destination via $waypoint<br>";
                    echo "Distance: $distance<br>";
                    echo "Duration: $duration<br><br>";
                } else {
                    echo "Error for $waypoint route: " . $data->status;
                }
            }
        }
    }
    ?>
</body>
</html> 
<!-- <!DOCTYPE html>
<html>

<head>
    <title>Get Route Suggestions - THREE GOT IT</title>
</head>

<body>
    <h1>Get Route Suggestions</h1>

    <form method="post">
        <label for="source">Source : </label>
        <input type="text" name="source" id="source" required><br>

        <label for="destination">Destination :</label>
        <input type="text" name="destination" id="destination" required><br>

        <input type="submit" value="Get Route Suggestions">
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $api_key = 'AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4'; // Replace with your actual API key
        $source = $_POST["source"];
        $destination = $_POST["destination"];

        // Get the driving route with all intermediate cities using the Google Maps Directions API.
        $url = "https://maps.googleapis.com/maps/api/directions/json?origin=$source&destination=$destination&mode=driving&key=$api_key";
        $response = file_get_contents($url);

        if ($response === false) {
            echo "Failed to make the API request for route suggestions.";
        } else {
            $data = json_decode($response);

            if ($data->status === "OK" && count($data->routes) > 0) {
                $route = $data->routes[0];
                $waypoints = [];

                foreach ($route->legs[0]->steps as $step) {
                    $location = $step->end_location;
                    $waypoints[] = $location->lat . ',' . $location->lng;
                }
                $waypoints = array_unique($waypoints);

                echo "<h1>Driving Route Suggestions with Intermediate Cities</h1>";
                echo "Source: $source<br>";
                echo "Destination: $destination<br>";
                echo "Distance: " . $route->legs[0]->distance->text . "<br>";
                echo "Duration: " . $route->legs[0]->duration->text . "<br>";

                if (!empty($waypoints)) {
                    echo "Intermediate Cities: ";
                    foreach ($waypoints as $waypoint) {
                        $url = "https://maps.googleapis.com/maps/api/geocode/json?latlng=$waypoint&key=$api_key";
                        $locationResponse = file_get_contents($url);

                        if ($locationResponse !== false) {
                            $locationData = json_decode($locationResponse);
                            if ($locationData->status === "OK" && count($locationData->results) > 0) {
                                $address = $locationData->results[0]->formatted_address;
                                echo "$address — ";
                            }
                        }
                    }
                }
            }
        }
    }
    ?>
</body>

</html> -->

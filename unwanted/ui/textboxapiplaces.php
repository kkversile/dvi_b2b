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
include_once '../jackus.php';

class Polyline
{
    public static function decode($encoded)
    {
        $length = strlen($encoded);
        $index = 0;
        $points = [];
        $lat = 0;
        $lng = 0;

        while ($index < $length) {
            $b = 0;
            $shift = 0;
            $result = 0;

            do {
                $b = ord($encoded[$index++]) - 63;
                $result |= ($b & 0x1F) << $shift;
                $shift += 5;
            } while ($b >= 0x20);

            $dlat = (($result & 1) ? ~($result >> 1) : ($result >> 1));
            $lat += $dlat;

            $shift = 0;
            $result = 0;

            do {
                $b = ord($encoded[$index++]) - 63;
                $result |= ($b & 0x1F) << $shift;
                $shift += 5;
            } while ($b >= 0x20);

            $dlng = (($result & 1) ? ~($result >> 1) : ($result >> 1));
            $lng += $dlng;

            $points[] = ['lat' => $lat / 1e5, 'lng' => $lng / 1e5];
        }

        return $points;
    }
}

if (isset($_POST['submit'])) {
    $source = urlencode($_POST['source']);
    $destination = urlencode($_POST['destination']);
    $googleMapsApiKey = 'AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4';

    // Get directions data from the Google Maps Directions API
    $url = "https://maps.googleapis.com/maps/api/directions/json?origin=$source&destination=$destination&key=$googleMapsApiKey";
    $response = file_get_contents($url);
    $directionsData = json_decode($response, true);

    if ($directionsData['status'] == 'OK') {
        $routes = $directionsData['routes'];

        foreach ($routes as $route) {
            $overviewPolyline = $route['overview_polyline']['points'];
            $polyline = Polyline::decode($overviewPolyline);

            echo '<div id="map" style="height: 400px; width: 100%;"></div>';
            echo '<script>
                    var map = new google.maps.Map(document.getElementById("map"), {
                        zoom: 7,
                        center: { lat: ' . $polyline[0]['lat'] . ', lng: ' . $polyline[0]['lng'] . ' }
                    });

                    var decodedPath = [' . implode(', ', array_map(function ($point) {
                return "{ lat: " . $point['lat'] . ", lng: " . $point['lng'] . " }";
            }, $polyline)) . '];

                    var routePath = new google.maps.Polyline({
                        path: decodedPath,
                        geodesic: true,
                        strokeColor: "#FF0000",
                        strokeOpacity: 1.0,
                        strokeWeight: 2
                    });

                    routePath.setMap(map);
                </script>';
        }
    } else {
        echo 'Directions not found. Please check your source and destination.';
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Google Maps Routes</title>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4"></script>
</head>

<body>
    <form method="POST">
        <label for="source">Source City:</label>
        <input type="text" name="source" id="source" required><br>
        <label for="destination">Destination City:</label>
        <input type="text" name="destination" id="destination" required><br>
        <button type="submit" name="submit">Find Routes</button>
    </form>

    <script>
        var sourceInput = document.getElementById("source");
        var destinationInput = document.getElementById("destination");

        var sourceAutocomplete = new google.maps.places.Autocomplete(sourceInput, {
            types: ['geocode']
        });

        var destinationAutocomplete = new google.maps.places.Autocomplete(destinationInput, {
            types: ['geocode']
        });

        sourceAutocomplete.addListener('place_changed', function() {
            var sourcePlace = sourceAutocomplete.getPlace();
        });

        destinationAutocomplete.addListener('place_changed', function() {
            var destinationPlace = destinationAutocomplete.getPlace();
        });
    </script>
</body>

</html>
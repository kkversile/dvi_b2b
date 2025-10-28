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

?>
<!-- 
<!DOCTYPE html>
<html>
<head> 
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Google Maps JavaScript API with Places Library Autocomplete Address Field</title> 
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />  

 
<style>
#search_input {font-size:18px;}
.form-group{
 margin-bottom: 10px;margin-top:50px;
}
.form-group label{
 font-size:18px;
 font-weight: 600;
}
.form-group input{
    width: 100%;
    padding: .375rem .75rem;
    font-size: 1rem;
    line-height: 1.5;
    color: #495057;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    border-radius: .25rem;
    transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
}
.form-group input:focus {
    color: #495057;
    background-color: #fff;
    border-color: #80bdff;
    outline: 0;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
}
</style>
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <p><h1>Google Maps JavaScript API with Places Library Autocomplete Address Field</h1></p>
 Autocomplete location search input -->
<!-- <div class="form-group">
    <label>Location:</label>
    <input type="text" class="form-control" id="search_input" placeholder="Type address..." />
</div>
</div>
</div>
</div>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>  -->
<!-- Google Maps JavaScript library -->
<!-- <script src="https://maps.googleapis.com/maps/api/js?v=3.exp&libraries=places&key=GOOGLEMAP_API_KEY"></script>
<script>
var searchInput = 'search_input';
 
$(document).ready(function () {
 var autocomplete;
 autocomplete = new google.maps.places.Autocomplete((document.getElementById(searchInput)), {
  types: ['geocode'], -->
<!-- /*componentRestrictions: {
   country: "USA"
  }*/ -->
<!-- });
  
 google.maps.event.addListener(autocomplete, 'place_changed', function () {
  var near_place = autocomplete.getPlace();
 });
});
</script>
</body>
</html> -->
<?php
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
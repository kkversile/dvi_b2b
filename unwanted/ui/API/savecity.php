<!DOCTYPE html>
<html>
<head>
  <title>Chennai to Goa Journey</title>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDxMH3ezjF3vLHBtiyvLV4AHSYd0jCyPag&libraries=places"></script>
  <style>
    #map {
      height: 400px;
      width: 100%;
    }
  </style>
</head>
<body>

<h2>Chennai to Goa Journey</h2>
<ol id="location-list"></ol>
<div id="map"></div>

<script>
  function initMap() {
    var directionsService = new google.maps.DirectionsService();
    var directionsRenderer = new google.maps.DirectionsRenderer();
    var map = new google.maps.Map(document.getElementById('map'), {
      zoom: 6,
      center: { lat: 15.2993, lng: 74.1240 } // Adjust the center as needed
    });
    directionsRenderer.setMap(map);

    var request = {
      origin: 'Chennai, Tamil Nadu, India',
      destination: 'Goa, India',
      travelMode: 'DRIVING'
    };

    directionsService.route(request, function (result, status) {
      if (status == 'OK') {
        directionsRenderer.setDirections(result);

        var locationList = document.getElementById('location-list');
        var legs = result.routes[0].legs;

        // Dynamically populate the location list based on route legs
        legs.forEach(function (leg) {
          var location = leg.end_address;
          var listItem = document.createElement('li');
          listItem.textContent = location;
          locationList.appendChild(listItem);
        });
      }
    });
  }
</script>

<script async defer
  src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDxMH3ezjF3vLHBtiyvLV4AHSYd0jCyPag&callback=initMap">
</script>

</body>
</html>

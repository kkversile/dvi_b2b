<?php

include_once('../jackus.php');
?>
<!DOCTYPE html>
<html>
<head>
  <title>Google Maps API Example</title>
  <script src="https://maps.googleapis.com/maps/api/js?key=<?= $GOOGLEMAP_API_KEY; ?>&libraries=places"></script>
  <style>
    #map {
      height: 400px;
      width: 100%;
    }
  </style>
</head>
<body>
  <div id="map"></div>

  <script>
    // Replace YOUR_API_KEY with your actual API key 
    const apiKey = '<?=$GOOGLEMAP_API_KEY;?>';

    // Sample locations
    const locations = [
      { name: 'Location 1', lat: 37.7749, lng: -122.4194 },
      { name: 'Location 2', lat: 34.0522, lng: -118.2437 },
      // Add more locations as needed
    ];

    function initMap() {
      const map = new google.maps.Map(document.getElementById('map'), {
        center: { lat: locations[0].lat, lng: locations[0].lng },
        zoom: 8,
      });

      // Display pins for each location
      locations.forEach(location => {
        const marker = new google.maps.Marker({
          position: { lat: location.lat, lng: location.lng },
          map: map,
          title: location.name,
        });

        // Display info window on marker click
        const infowindow = new google.maps.InfoWindow({
          content: location.name,
        });

        marker.addListener('click', () => {
          infowindow.open(map, marker);
        });
      });
    }
  </script>

  <script async defer
    src="https://maps.googleapis.com/maps/api/js?key=<?=$GOOGLEMAP_API_KEY;?>&callback=initMap">
  </script>
</body>
</html>

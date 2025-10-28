<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4&libraries=places&callback=initMap"></script>
  <title>Distance Matrix Example</title>
</head>
<body>

  <div id="citiesContainer"></div>

  <script src="../../../assets/vendor/libs/jquery/jquery.js"></script>
  <script>
    // Replace AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4 with your actual Google Maps API key
    const apiKey = 'AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4';

    // Function to calculate distances using Google Maps Distance Matrix API
    function calculateDistances(origin, destinations) {
      const service = new google.maps.DistanceMatrixService();

      return new Promise((resolve, reject) => {
        service.getDistanceMatrix({
          origins: [origin],
          destinations: destinations,
          travelMode: 'DRIVING',
          unitSystem: google.maps.UnitSystem.METRIC,
          avoidHighways: false,
          avoidTolls: false,
          drivingOptions: {
            departureTime: new Date(Date.now()),  // You can set a specific departure time if needed
          },
        }, (response, status) => {
          if (status === 'OK') {
            resolve(response.rows[0].elements);
          } else {
            reject(new Error(`Distance Matrix request failed: ${status}`));
          }
        });
      });
    }

    // Function to filter cities within a given radius (500 km in this case)
    function filterCitiesWithinRadius(destinations, distances) {
      const result = [];

      distances.forEach((distance, index) => {
        const destination = destinations[index];

        if(distance.status != "ZERO_RESULTS"){
          const distanceValue = distance.distance.value; // in meters

          // Check if the distance is within the specified radius (500 km = 500,000 meters)
          if (distanceValue <= 500000) {
            result.push({ destination, distance: distance.distance.text });
          }
        }
      });

      return result;
    }

    // Example: User input for the central city
    const centralCity = 'Chennai, Tamil Nadu, India';

    // Callback function to be called when the Google Maps API is loaded
    async function initMap() {
      // Call the asynchronous function to get the list of cities
      //const citiesToCheck = await listArrayDistrict();
	  
	  // Call the asynchronous function to get the list of cities
	  const citiesToCheckBatches = await listArrayDistrict();

	  // Iterate over each batch and concatenate them into the main array
	  for (const citiesToCheck of citiesToCheckBatches) {
		  // Calculate distances and filter cities within the specified radius
		  calculateDistances(centralCity, citiesToCheck)
			.then((distances) => {
			  const result = filterCitiesWithinRadius(citiesToCheck, distances);

			  const citiesContainer = document.getElementById('citiesContainer');
			  // Display the result
			  result.forEach((item) => {
				console.log(`${item.destination}: ${item.distance}`);
				const cityElement = document.createElement('p');
				cityElement.textContent = `${item.destination}: ${item.distance}`;
				citiesContainer.appendChild(cityElement);
			  });
			})
			.catch((error) => {
			  console.error(error.message);
			});
		}
    }

    async function listArrayDistrict() {
      // Fetch data from the server and return the result
      const response = await fetch('JSON_get_radius_for_city.php');
      const data = await response.json();
      console.log(data.data);
      return data.data;
    }

  </script>

</body>
</html>

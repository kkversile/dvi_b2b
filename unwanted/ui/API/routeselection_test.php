
<!-- <!DOCTYPE html>
<html>
<head>
    <title>Interactive Route Planner</title>
    <style>
        #map {
            height: 400px;
            width: 100%;
        }
    </style>
</head>
<body>
    <form method="post">
        Source: <input type="text" name="source" id="source" required><br>
        Destination: <input type="text" name="destination" id="destination" required><br>
        <input type="submit" value="Get Route Suggestions">
    </form>

    <div id="map"></div>
    <div id="route-info"></div>

    <script>
        var map;
        var directionsService;
        var directionsDisplay;
        var routeOptions = [];

        function initMap() {
            directionsService = new google.maps.DirectionsService();
            directionsDisplay = new google.maps.DirectionsRenderer();
            map = new google.maps.Map(document.getElementById('map'), {
                zoom: 8,
                center: {lat: 0, lng: 0} // Center the map at an initial point
            });
            directionsDisplay.setMap(map);

            var sourceInput = document.getElementById('source');
            var destinationInput = document.getElementById('destination');
            var sourceAutocomplete = new google.maps.places.Autocomplete(sourceInput);
            var destinationAutocomplete = new google.maps.places.Autocomplete(destinationInput);

            sourceAutocomplete.bindTo('bounds', map);
            destinationAutocomplete.bindTo('bounds', map);
        }

        function calculateAndDisplayRoute(source, destination) {
            var travelMode = 'DRIVING';

            var request = {
                origin: source,
                destination: destination,
                travelMode: google.maps.TravelMode[travelMode]
            };

            directionsService.route(request, function(result, status) {
                if (status == 'OK') {
                    routeOptions.push(result);
                    directionsDisplay.setDirections(result);
                    
                    // Display route information
                    displayRouteInfo(result);
                }
            });
        }

        function displayRouteInfo(result) {
            var route = result.routes[0];
            var leg = route.legs[0];
            var distance = leg.distance.text;
            var duration = leg.duration.text;
            var info = '<b>Distance:</b> ' + distance + '<br><b>Duration:</b> ' + duration + '<br><br>';
            document.getElementById('route-info').innerHTML += info;
        }

        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            routeOptions = []; // Reset the route options
            var source = document.getElementById('source').value;
            var destination = document.getElementById('destination').value;
            document.getElementById('route-info').innerHTML = ''; // Clear previous route info
            calculateAndDisplayRoute(source, destination);
        });
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4&libraries=places&callback=initMap" async defer></script>
</body>
</html> -->
<!-- <!DOCTYPE html>
<html>
<head>
    <title>Interactive Route Planner</title>
    <style>
        #map {
            height: 400px;
            width: 100%;
        }
    </style>
</head>
<body>
    <form method="post">
        Source: <input type="text" name="source" id="source" required><br>
        Destination: <input type="text" name="destination" id="destination" required><br>
        <input type="submit" value="Get Route Suggestions">
    </form>

    <div id="map"></div>
    <div id="route-info"></div>

    <script>
        var map;
        var directionsService;
        var directionsDisplay;
        var routeOptions = [];

        function initMap() {
            directionsService = new google.maps.DirectionsService();
            directionsDisplay = new google.maps.DirectionsRenderer();
            map = new google.maps.Map(document.getElementById('map'), {
                zoom: 8,
                center: {lat: 0, lng: 0}
            });
            directionsDisplay.setMap(map);

            var sourceInput = document.getElementById('source');
            var destinationInput = document.getElementById('destination');
            var sourceAutocomplete = new google.maps.places.Autocomplete(sourceInput);
            var destinationAutocomplete = new google.maps.places.Autocomplete(destinationInput);

            sourceAutocomplete.bindTo('bounds', map);
            destinationAutocomplete.bindTo('bounds', map);
        }

        function calculateAndDisplayRoute(source, destination, travelMode) {
            var request = {
                origin: source,
                destination: destination,
                travelMode: google.maps.TravelMode[travelMode]
            };

            directionsService.route(request, function(result, status) {
                if (status == 'OK') {
                    routeOptions.push(result);

                    // Check if we have three route options
                    if (routeOptions.length === 3) {
                        // All routes have been calculated; you can display them now
                        displayAllRoutes();
                    }
                }
            });
        }

        function displayAllRoutes() {
            // Loop through the three route options and display them on the map
            for (var i = 0; i < 3; i++) {
                directionsDisplay.setDirections(routeOptions[i]);
                displayRouteInfo(routeOptions[i], i + 1);
            }
        }

        function displayRouteInfo(result, index) {
            var route = result.routes[0];
            var leg = route.legs[0];
            var distance = leg.distance.text;
            var duration = leg.duration.text;
            var info = `<b>Route Option ${index}</b><br><b>Distance:</b> ${distance}<br><b>Duration:</b> ${duration}<br><br>`;
            document.getElementById('route-info').innerHTML += info;
        }

        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            routeOptions = []; // Reset the route options
            var source = document.getElementById('source').value;
            var destination = document.getElementById('destination').value;
            document.getElementById('route-info').innerHTML = ''; // Clear previous route info

            // Calculate and display routes with different travel modes
            calculateAndDisplayRoute(source, destination, 'DRIVING');
            calculateAndDisplayRoute(source, destination, 'WALKING');
            calculateAndDisplayRoute(source, destination, 'TRANSIT');
        });
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4&libraries=places&callback=initMap" async defer></script>
</body>
</html> -->
<!-- <!DOCTYPE html>
<html>
<head>
    <title>Dynamic Intermediate Cities Route Generator</title>
    <style>
        #map {
            height: 400px;
            width: 100%;
        }
    </style>
</head>
<body>
    <h1>Dynamic Intermediate Cities Route Generator</h1>
    <form>
        <label for="source">Source:</label>
        <input type="text" id="source" placeholder="Enter source city">
        <label for="destination">Destination:</label>
        <input type="text" id="destination" placeholder="Enter destination city">
        <button id="generateRoute">Generate Route with Dynamic Intermediate Cities</button>
    </form>
    <div id="map"></div>
    <div id="route-info"></div>

    <script>
        var map;
        var directionsService;
        var directionsDisplay;

        function initMap() {
            directionsService = new google.maps.DirectionsService();
            directionsDisplay = new google.maps.DirectionsRenderer();
            map = new google.maps.Map(document.getElementById('map'), {
                zoom: 8,
                center: { lat: 0, lng: 0 }
            });
            directionsDisplay.setMap(map);
        }

        function calculateAndDisplayRoute(source, destination) {
            var request = {
                origin: source,
                destination: destination,
                travelMode: google.maps.TravelMode.DRIVING
            };

            directionsService.route(request, function (result, status) {
                if (status === 'OK') {
                    directionsDisplay.setDirections(result);
                    displayRouteInfo(result);
                }
            });
        }

        function displayRouteInfo(result) {
            var route = result.routes[0];
            var leg = route.legs[0];
            var distance = leg.distance.text;
            var duration = leg.duration.text;
            var info = `<b>Distance:</b> ${distance}<br><b>Duration:</b> ${duration}<br><br>`;
            document.getElementById('route-info').innerHTML = info;
        }

        document.querySelector('form').addEventListener('submit', function (e) {
            e.preventDefault();
            var source = document.getElementById('source').value;
            var destination = document.getElementById('destination').value;
            document.getElementById('route-info').innerHTML = '';
            calculateAndDisplayRoute(source, destination);
        });
    </script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4&libraries=places&callback=initMap" async defer></script>

</body>
</html> -->

<!-- <!DOCTYPE html>
<html>
<head>
    <title>Route Finder</title>
</head>
<body>
    <h1>Route Finder</h1>

    <form id="location-form">
        <label for="source">Source:</label>
        <input type="text" id="source" name="source" required>
        <label for="destination">Destination:</label>
        <input type="text" id="destination" name="destination" required>
        <button type="submit">Get Routes</button>
    </form>

    <div id="results"></div>

    <script>
        document.getElementById("location-form").addEventListener("submit", function (e) {
            e.preventDefault();
            const source = document.getElementById("source").value;
            const destination = document.getElementById("destination").value;

            // Replace 'AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4' with your actual API key.
            const apiKey = 'AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4';

            const directionsUrl = `https://maps.googleapis.com/maps/api/directions/json?origin=${source}&destination=${destination}&key=${apiKey}&mode=driving`;

            fetch(directionsUrl)
                .then(response => response.json())
                .then(data => {
                    if (data.status === "OK") {
                        const routes = data.routes.slice(0, 3); // Get the top 3 routes

                        const routesInfo = routes.map((route, index) => {
                            const distance = route.legs[0].distance.text;
                            const duration = route.legs[0].duration.text;
                            const steps = route.legs[0].steps.map(step => step.html_instructions).join('<br>');

                            return `
                                <h3>Route ${index + 1}:</h3>
                                <p>Distance: ${distance}, Duration: ${duration}</p>
                                <div>${steps}</div>
                            `;
                        });

                        displayRouteInfo(routesInfo);
                    } else {
                        throw new Error('Directions not found');
                    }
                })
                .catch(error => {
                    console.error("Error:", error,message);
                });
        });

        function displayRouteInfo(routesInfo) {
            const resultsDiv = document.getElementById("results");
            resultsDiv.innerHTML = `
                <h2>Route Information</h2>
                ${routesInfo.join('')}
            `;
        }
    </script>
</body>
</html> -->
<!-- <!DOCTYPE html>
<html>
<head>
    <title>Route Summary</title>
</head>
<body>
    <h1>Route Summary</h1>

    <form id="location-form">
        <label for="source">Source:</label>
        <input type="text" id="source" name="source" required>
        <label for="destination">Destination:</label>
        <input type="text" id="destination" name="destination" required>
        <button type="submit">Get Route Summary</button>
    </form>

    <ul class="list-group list-group-flush timeline ps-3 mt-1 mb-0" id="summary_1"></ul>

    <script>
        document.getElementById("location-form").addEventListener("submit", function (e) {
            e.preventDefault();
            const source = document.getElementById("source").value;
            const destination = document.getElementById("destination").value;

            // Replace 'AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4' with your actual API key.
            const apiKey = 'AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4';

            const directionsUrl = `https://maps.googleapis.com/maps/api/directions/json?origin=${source}&destination=${destination}&key=${apiKey}&mode=driving`;

            fetch(directionsUrl)
                .then(response => response.json())
                .then(data => {
                    if (data.status === "OK") {
                        displayRouteSummary(data.routes[0].summary);
                    } else {
                        throw new Error('Directions not found');
                    }
                })
                .catch(error => {
                    console.error("Error:", error.message);
                });
        });

        function displayRouteSummary(summary) {
            const summaryList = document.getElementById("summary_1");
            summaryList.innerHTML = ''; // Clear existing content

            const li = document.createElement("li");
            li.className = "list-group-item";
            li.innerHTML = summary;

            summaryList.appendChild(li);
        }
    </script>
</body>
</html> -->
<!-- <!DOCTYPE html>
<html>
<head>
    <title>Cities Between</title>
    Include the Google Places API script -->
    <!-- <script
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4&libraries=places"
        async
        defer
    ></script>
</head>
<body>
    <h1>Cities Between</h1>

    <form id="location-form">
        <label for="source">Source (City or Address):</label>
        <input type="text" id="source" name="source" required>
        <label for="destination">Destination (City or Address):</label>
        <input type="text" id="destination" name="destination" required>
        <button type="submit">Get Cities Between</button>
    </form>

    <ul class="list-group list-group-flush timeline ps-3 mt-1 mb-0" id="cities_1"></ul>

    <script>
        document.getElementById("location-form").addEventListener("submit", function (e) {
            e.preventDefault();
            const source = document.getElementById("source").value;
            const destination = document.getElementById("destination").value;

            // Replace 'AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4' with your actual API key.
            const apiKey = 'AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4';

            const directionsUrl = `https://maps.googleapis.com/maps/api/directions/json?origin=${source}&destination=${destination}&key=${apiKey}&mode=driving`;

            fetch(directionsUrl)
                .then(response => response.json())
                .then(data => {
                    if (data.status === "OK") {
                        displayCitiesBetween(data.routes[0].legs[0].steps);
                    } else {
                        throw new Error('Directions not found');
                    }
                })
                .catch(error => {
                    console.error("Error:", error.message);
                });
        });

        function displayCitiesBetween(steps) {
            const citiesList = document.getElementById("cities_1");
            citiesList.innerHTML = ''; // Clear existing content

            const cities = [];

            steps.forEach(step => {
                // Parse the step instructions to extract cities
                const regex = /to ([A-Za-z\s]+)(?=(?:,|\s+\d{5}))/g;
                const matches = step.html_instructions.match(regex);
                if (matches) {
                    matches.forEach(match => {
                        const city = match.replace('to ', '');
                        cities.push(city);
                    });
                }
            });

            cities.forEach(city => {
                const li = document.createElement("li");
                li.className = "list-group-item";
                li.innerHTML = city;

                citiesList.appendChild(li);
            });
        }
    </script>

    <script>
        // Initialize Google Places Autocomplete for source and destination inputs
        const sourceInput = document.getElementById('source');
        const destinationInput = document.getElementById('destination');
        const options = {
            types: ['(cities)'],
        };

        new google.maps.places.Autocomplete(sourceInput, options);
        new google.maps.places.Autocomplete(destinationInput, options);
    </script>
</body>
</html> -->
<!-- <!DOCTYPE html>
<html>
<head>
    <title>Intermediate Locations</title>
    <script
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4&libraries=places"
        async
        defer
    ></script>
</head>
<body>
    <h1>Intermediate Locations</h1>

    <form id="location-form">
        <label for="source">Source (City or Address):</label>
        <input type="text" id="source" name="source" required>
        <label for="destination">Destination (City or Address):</label>
        <input type="text" id="destination" name="destination" required>
        <button type="submit">Get Intermediate Locations</button>
    </form>

    <ul class="list-group list-group-flush timeline ps-3 mt-1 mb-0" id="locations_1"></ul>

    <script>
        document.getElementById("location-form").addEventListener("submit", function (e) {
            e.preventDefault();
            const source = document.getElementById("source").value;
            const destination = document.getElementById("destination").value;

            const apiKey = '';

            const directionsUrl = `https://maps.googleapis.com/maps/api/directions/json?origin=${source}&destination=${destination}&key=${apiKey}&mode=driving`;

            fetch(directionsUrl)
                .then(response => response.json())
                .then(data => {
                    if (data.status === "OK") {
                        extractAndDisplayLocations(data.routes[0].legs[0].steps);
                    } else {
                        throw new Error('Directions not found');
                    }
                })
                .catch(error => {
                    console.error("Error:", error.message);
                });
        });

        function extractAndDisplayLocations(steps) {
            const locationsList = document.getElementById("locations_1");
            locationsList.innerHTML = ''; // Clear existing content

            steps.forEach(async step => {
                const coordinates = step.end_location;
                const locationName = await reverseGeocode(coordinates);

                if (locationName) {
                    const li = document.createElement("li");
                    li.className = "list-group-item";
                    li.innerHTML = locationName;

                    locationsList.appendChild(li);
                }
            });
        }

        async function reverseGeocode(coordinates) {
            const lat = coordinates.lat;
            const lng = coordinates.lng;

            const geocoder = new google.maps.Geocoder();
            const latLng = new google.maps.LatLng(lat, lng);

            return new Promise((resolve, reject) => {
                geocoder.geocode({ 'location': latLng }, (results, status) => {
                    if (status === 'OK' && results[0]) {
                        resolve(results[0].formatted_address);
                    } else {
                        resolve('Location not found'); // Handle geocoding errors
                    }
                });
            });
        }
    </script>

    <script>
        // Initialize Google Places Autocomplete for source and destination inputs
        const sourceInput = document.getElementById('source');
        const destinationInput = document.getElementById('destination');
        const options = {
            types: ['(cities)'],
        };

        new google.maps.places.Autocomplete(sourceInput, options);
        new google.maps.places.Autocomplete(destinationInput, options);
    </script>
</body>
</html> -->
<!-- <!DOCTYPE html>
<html>
<head>
    <title>Intermediate Locations</title>
    <script
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4&libraries=places"
        async
        defer
        onload="initializeMap()"
    ></script>
</head>
<body>
    <h1>Intermediate Locations</h1>

    <form id="location-form">
        <label for="source">Source (City or Address):</label>
        <input type="text" id="source" name="source" required>
        <label for="destination">Destination (City or Address):</label>
        <input type="text" id="destination" name="destination" required>
        <button type="submit">Get Intermediate Locations</button>
    </form>

    <ul class="list-group list-group-flush timeline ps-3 mt-1 mb-0" id="locations_1"></ul>

    <script>
        function initializeMap() {
            const sourceInput = new google.maps.places.Autocomplete(document.getElementById('source'));
            const destinationInput = new google.maps.places.Autocomplete(document.getElementById('destination'));

            document.getElementById("location-form").addEventListener("submit", function (e) {
                e.preventDefault();
                const source = sourceInput.getPlace().formatted_address;
                const destination = destinationInput.getPlace().formatted_address;

                const apiKey = 'AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4';

                const directionsUrl = `https://maps.googleapis.com/maps/api/directions/json?origin=${source}&destination=${destination}&key=${apiKey}&mode=driving`;

                fetch(directionsUrl)
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === "OK") {
                            extractAndDisplayCityNames(data.routes[0].legs[0].steps, destination);
                        } else {
                            throw new Error('Directions not found');
                        }
                    })
                    .catch(error => {
                        console.error("Error:", error.message);
                    });
            });

            function extractAndDisplayCityNames(steps, destination) {
                const locationsList = document.getElementById("locations_1");
                locationsList.innerHTML = ''; // Clear existing content

                const uniqueCities = new Set();
                let reachedDestination = false;

                steps.forEach(async step => {
                    if (!reachedDestination) {
                        const coordinates = step.end_location;
                        const city = await reverseGeocode(coordinates);

                        if (city) {
                            uniqueCities.add(city);
                        }

                        if (city === destination) {
                            reachedDestination = true;
                        }
                    }
                });

                uniqueCities.forEach(city => {
                    const li = document.createElement("li");
                    li.className = "list-group-item";
                    li.innerHTML = city;
                    locationsList.appendChild(li);
                });
            }

            async function reverseGeocode(coordinates) {
                const lat = coordinates.lat;
                const lng = coordinates.lng;

                const geocoder = new google.maps.Geocoder();
                const latLng = new google.maps.LatLng(lat, lng);

                return new Promise((resolve, reject) => {
                    geocoder.geocode({ 'location': latLng }, (results, status) => {
                        if (status === 'OK' && results[0]) {
                            const cityComponent = results[0].address_components.find(component => component.types.includes('locality'));
                            if (cityComponent) {
                                resolve(cityComponent.short_name);
                            } else {
                                resolve('City not found');
                            }
                        } else {
                            resolve('Location not found');
                        }
                    });
                });
            }
        }
    </script>
</body>
</html> -->
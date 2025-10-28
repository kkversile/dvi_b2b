<!DOCTYPE html>
<html>
<head>
    <title>Google Maps Directions API with Waypoints</title>
    <style>
        /* Set the size of the map */
        #map {
            height: 400px;
            width: 100%;
        }

        /* Style for the route list */
        #routeList {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div id="map"></div>
    <div id="routeList"></div>

    <script>
        function initMap() {
            // Create a map centered at a specific location
            const map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: 37.7749, lng: -122.4194 }, // San Francisco, CA
                zoom: 12,
            });

            // Define the directions service
            const directionsService = new google.maps.DirectionsService();
            
            // Define the directions renderer
            const directionsRenderer = new google.maps.DirectionsRenderer({
                map: map,
            });

            // Define the route list element
            const routeListElement = document.getElementById("routeList");

            // Specify the waypoints (break points)
            const waypoints = [
                {
                    location: "Los Angeles, CA",
                    stopover: true,
                },
                {
                    location: "Las Vegas, NV",
                    stopover: true,
                },
            ];

            // Define the request
            const request = {
                origin: "San Francisco, CA",
                destination: "New York, NY",
                waypoints: waypoints,
                travelMode: google.maps.TravelMode.DRIVING,
            };

            // Make the directions request
            directionsService.route(request, function(response, status) {
                if (status === "OK") {
                    // Display the route on the map
                    directionsRenderer.setDirections(response);

                    // Extract waypoints from the route steps
                    const extractedWaypoints = extractWaypoints(response.routes[0].legs);

                    // Update the route list
                    updateRouteList(response.routes[0].legs, routeListElement);

                    // Log the explicitly defined waypoints
                    console.log("Explicitly defined waypoints:", waypoints);

                    // Log the extracted waypoints from route steps
                    console.log("Extracted waypoints from route steps:", extractedWaypoints);
                } else {
                    window.alert("Directions request failed due to " + status);
                }
            });
        }

        function extractWaypoints(legs) {
            const waypoints = [];
            legs.forEach(leg => {
                leg.steps.forEach(step => {
                    if (step.start_location && !waypoints.includes(step.start_location)) {
                        waypoints.push({
                            location: step.start_location,
                            stopover: true,
                        });
                    }
                });
            });
            return waypoints;
        }

        function updateRouteList(legs, routeListElement) {
            // Create an HTML list
            const list = document.createElement("ul");

            // Iterate through the legs and add details to the list
            legs.forEach((leg, index) => {
                const listItem = document.createElement("li");
                listItem.textContent = `Step ${index + 1}: ${leg.start_address} to ${leg.end_address} (${leg.distance.text})`;
                list.appendChild(listItem);
            });

            // Update the route list element
            routeListElement.innerHTML = "";
            routeListElement.appendChild(list);
        }
    </script>

    <!-- Load the Google Maps JavaScript API with your API key -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4&callback=initMap" 
    async defer></script>
</body>
</html>

<?php
$API_KEY = 'AIzaSyAX7TJ90X0S2WhHQ-67Pq_vUXftBBGeEU4'; // Add your Google Places API key here
$start_destination = $_POST['start_destination'];
$end_destination = $_POST['end_destination'];
$departure_datetime = $_POST['departure_datetime'];
$return_datetime = $_POST['return_datetime'];

// Convert date and time to a format suitable for the API request
$departure_date = date('Y-m-d', strtotime($departure_datetime));
$return_date = date('Y-m-d', strtotime($return_datetime));

// Convert time to a format suitable for the API request
$departure_time = date('H:i', strtotime($departure_datetime));
$return_time = date('H:i', strtotime($return_datetime));

$keyword = "hotel";
$radius = 50000;

$url = "https://maps.googleapis.com/maps/api/place/textsearch/json?query=" . urlencode($keyword . " between " . $start_destination . " and " . $end_destination) . "&radius=" . $radius . "&key=" . $API_KEY;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

if ($data['status'] == 'OK') {
    echo '<table border="1">';
    echo '<tr><th>Hotel Name</th><th>Address</th><th>Rating</th></tr>';
    foreach ($data['results'] as $place) {
        echo '<tr>';
        echo '<td>' . $place['name'] . '</td>';
        echo '<td>' . $place['formatted_address'] . '</td>';
        echo '<td>' . (isset($place['rating']) ? $place['rating'] : 'Not available') . '</td>';
        echo '</tr>';
    }
    echo '</table>';
} else {
    echo "Error: " . $data['status'];
}
?>

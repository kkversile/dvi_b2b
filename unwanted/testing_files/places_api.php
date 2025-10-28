<?php

$apiKey = 'lqm_PSQm1GVALeRG_D6QRSTMrmwHuLnW4BPUlN37Jtk'; // Replace with your actual API key
$query = 'Kapaleeshwarar Temple'; // Replace with the location you want to autocomplete

$apiUrl = 'https://autocomplete.search.hereapi.com/v1/autocomplete';
$url = $apiUrl . '?apiKey=' . $apiKey . '&q=' . urlencode($query);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo 'Curl error: ' . curl_error($ch);
} else {
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($httpCode !== 200) {
        echo 'HTTP error: ' . $httpCode;
    } else {
        $data = json_decode($response, true);

        echo "<pre>";
        print_r($data);
        echo "</pre>";
    }
}

curl_close($ch);

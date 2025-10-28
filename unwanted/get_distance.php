<?php
/*
* JACKUS - An In-house Framework for TDS Apps
*
* Author: Touchmark Descience Private Limited. 
* https://touchmarkdes.com
* Version 4.0.1
* Copyright (c) 2018-2022 Touchmark De`Science
*
*/

set_time_limit(0);
ini_set('memory_limit', '128G');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once('../../jackus.php');

header('Content-Type: application/json');

$source = $_GET['source'];
$destination = $_GET['destination'];

// Query to get distance from the database
$query = "SELECT `distance` FROM `dvi_stored_locations` 
WHERE (`source_location` = '$source' AND `destination_location` = '$destination')
OR (`source_location` = '$destination' AND `destination_location` = '$source')
AND `deleted` = '0'";
$result = sqlQUERY_LABEL($query);

if ($row = sqlFETCHARRAY_LABEL($result)) {
    echo json_encode(['distance' => $row['distance']]);
} else {
    echo json_encode(['distance' => false]);
}

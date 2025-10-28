<?php
/*
* JACKUS - An In-house Framework for TDS Apps
*
* Author: Touchmark Descience Private Limited. 
* https://touchmarkdes.com
* Version 4.0.1
* Copyright (c) 2010-2023 Touchmark Descience Pvt Ltd
*
*/
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include_once('../../jackus.php');


ini_set('display_errors', 1);
ini_set('log_errors', 1); 

if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) : //CHECK AJAX REQUEST

    $hotel_state = isset($_GET['hotel_state']) ? (int)$_GET['hotel_state'] : 0;
    $hotel_city = isset($_GET['hotel_city']) ? (int)$_GET['hotel_city'] : 0;
    $hotel_status = isset($_GET['hotel_status']) ? $_GET['hotel_status'] : '';
    $hotel_category = isset($_GET['hotel_category']) ? $_GET['hotel_category'] : '';
    $hotel_country = isset($_GET['hotel_country']) ? (int)$_GET['hotel_country'] : 0;

    $call = "CALL get_hotels_fullinfo($hotel_state, $hotel_city, '$hotel_status', '$hotel_category', $hotel_country)";

    // Run stored procedure (same as you run any query!)
    $res = sqlQUERY_LABEL($call);

    $data = [];
    $counter = 1; // Start from 1, or 0 if you prefer
    while ($row = sqlFETCHARRAY_LABEL($res)) {
        $row['count'] = $counter++;
        $badgeArr = [];
        $codeArr = [];

        if (!empty($row['hotel_code'])) {
            $badgeArr[] = '<span class="badge bg-primary">DVI</span>';
            $codeArr[] = $row['hotel_code'];
        }
        if (!empty($row['tbo_hotel_code'])) {
            $badgeArr[] = '<span class="badge bg-success">TBO</span>';
            $codeArr[] = $row['tbo_hotel_code'];
        }
        if (!empty($row['hobse_hotel_code'])) {
            $badgeArr[] = '<span class="badge bg-info">HOBSE</span>';
            $codeArr[] = $row['hobse_hotel_code'];
        }

        $row['hotel_source'] = implode(' ', $badgeArr);
        $row['hotel_code_display'] = implode(' / ', $codeArr);

        $row['hotel_status'] = $row['status'];
        $row['hotel_mobile'] = str_replace(',', "<br>", $row['hotel_mobile']);
        $row['hotel_mobile_formatted'] = str_replace(',', "/", $row['hotel_mobile']);
        $data[] = $row;
    }

    // Output as valid JSON for DataTables or frontend
    echo json_encode(['data' => $data], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
else :
    echo "Request Ignored !!!";
endif;

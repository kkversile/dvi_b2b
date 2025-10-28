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

include_once('../../jackus.php');

if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) :

    if ($_GET['type'] == 'itinerary_basic_info') :

        $errors = [];
        $response = [];

        $_arrival_location = trim($_POST['arrival_location']);
        $_departure_location = trim($_POST['departure_location']);
        $_trip_start_date_and_time = trim($_POST['trip_start_date_and_time']);
        $_trip_end_date_and_time = $_POST['trip_end_date_and_time'];
        $_no_of_days = $_POST['no_of_days'];
        $_no_of_nights = trim($_POST['no_of_nights']);
        $_number_of_routes = trim($_POST['number_of_routes']);
        $_total_adult = trim($_POST['total_adult']);
        $_total_children = trim($_POST['total_children']);
        $_total_infants = trim($_POST['total_infants']);
        $_expecting_budget = $_POST['expecting_budget'];
        $_itinerary_prefrence = $_POST['itinerary_prefrence'];
        $_number_of_rooms = $_POST['number_of_rooms'];
        $_number_of_child_no_bed = $_POST['number_of_child_no_bed'];
        $_number_of_extra_beds = $_POST['number_of_extra_beds'];
        $_vehicle_type = $_POST['vehicle_type'];
        $_vehicle_count = $_POST['vehicle_count'];
        $hidden_itinerary_plan_ID = $_POST['hidden_itinerary_plan_ID'];

        if (empty($_arrival_location)) :
            $errors['arrival_location_required'] = true;
        endif;
        if (empty($_departure_location)) :
            $errors['departure_location_required'] = true;
        endif;
        if (empty($_trip_start_date_and_time)) :
            $errors['trip_start_date_and_time_required'] = true;
        endif;
        if (empty($_trip_end_date_and_time)) :
            $errors['trip_end_date_and_time_required'] = true;
        endif;
        if (empty($_number_of_routes)) :
            $errors['number_of_routes_required'] = true;
        endif;
        if (empty($_no_of_days)) :
            $errors['no_of_days_required'] = true;
        endif;
        if ($_no_of_nights == '') :
            if (empty($_no_of_nights)) :
                $errors['no_of_nights_required'] = true;
            endif;
        endif;
        if ($_total_children == '') :
            if (empty($_total_children)) :
                $errors['total_children_required'] = true;
            endif;
        endif;
        if (empty($_expecting_budget)) :
            $errors['expecting_budget_required'] = true;
        endif;
        if (empty($_itinerary_prefrence)) :
            $errors['itinerary_prefrence_required'] = true;
        endif;
        if (empty($_number_of_rooms)) :
            $errors['number_of_rooms_required'] = true;
        endif;
        if ($_number_of_child_no_bed == '') :
            if (empty($_number_of_child_no_bed)) :
                $errors['number_of_child_no_bed_required'] = true;
            endif;
        endif;
        if ($_number_of_extra_beds == '') :
            if (empty($_number_of_extra_beds)) :
                $errors['number_of_extra_beds_required'] = true;
            endif;
        endif;
        if (empty($_vehicle_type)) :
            $errors['vehicle_type_required'] = true;
        endif;
        if (empty($_vehicle_count)) :
            $errors['vehicle_count_required'] = true;
        endif;

        if (!empty($errors)) :
            //error call
            $response['success'] = false;
            $response['errors'] = $errors;
        else :
            //success call		
            $response['success'] = true;
            $_trip_start_date_and_time = date('Y-m-d H:i:s', strtotime($_trip_start_date_and_time));
            $_trip_end_date_and_time = date('Y-m-d H:i:s', strtotime($_trip_end_date_and_time));

            $_vehicle_type = implode(',', $_vehicle_type);
            $_vehicle_count = implode(',', $_vehicle_count);

            $arrFields = array('`arrival_location`', '`departure_location`', '`trip_start_date_and_time`', '`trip_end_date_and_time`', '`expecting_budget`', '`no_of_routes`', '`no_of_days`', '`no_of_nights`', '`total_adult`', '`total_children`', '`total_infants`', '`itinerary_preference`', '`preferred_room_count`', '`total_extra_bed`', '`total_child_no_bed`', '`preferred_vehicle_type_id`', '`preferred_vehicle_count`', '`createdby`', '`status`');

            $arrValues = array("$_arrival_location", "$_departure_location", "$_trip_start_date_and_time", "$_trip_end_date_and_time", "$_expecting_budget", "$_number_of_routes", "$_no_of_days", "$_no_of_nights", "$_total_adult", "$_total_children", "$_total_infants", "$_itinerary_prefrence", "$_number_of_rooms", "$_number_of_extra_beds", "$_number_of_child_no_bed", "$_vehicle_type", "$_vehicle_count", "$logged_user_id", "1");

            if ($hidden_itinerary_plan_ID != '' && $hidden_itinerary_plan_ID != 0) :
                $sqlWhere = " `itinerary_plan_ID` = '$hidden_itinerary_plan_ID' ";
                //UPDATE HOTEL DETAILS
                if (sqlACTIONS("UPDATE", "dvi_itinerary_plan_details", $arrFields, $arrValues, $sqlWhere)) :
                    $response['u_result'] = true;
                    $response['redirect_URL'] = 'itinerary.php?route=add&formtype=itinerary_list&id=' . $hidden_itinerary_plan_ID;
                    $response['result_success'] = true;
                else :
                    $response['u_result'] = false;
                    $response['result_success'] = false;
                endif;
            else :
                //INSERT HOTEL DETAILS
                if (sqlACTIONS("INSERT", "dvi_itinerary_plan_details", $arrFields, $arrValues, '')) :
                    $itinerary_id = sqlINSERTID_LABEL();
                    $response['i_result'] = true;
                    $response['redirect_URL'] = 'itinerary.php?route=add&formtype=itinerary_list&id=' . $itinerary_id;
                    $response['result_success'] = true;
                else :
                    $response['i_result'] = false;
                    $response['result_success'] = false;
                endif;
            endif;

        endif;

        echo json_encode($response);

    elseif ($_GET['type'] == 'itinerary_route_final') :
        $errors = [];
        $response = [];

        $_itinerary_plan_ID = $_POST['itinerary_plan_ID'];
        $_itinerary_route_ID = $_POST['itinerary_route_ID'];
        $_routeDay = $_POST['routeDay'];
        $_routeNight = $_POST['routeNight'];

        if (empty($_itinerary_route_ID)) :
            $errors['itinerary_route_ID_required'] = true;
        endif;
        if (empty($_routeDay)) :
            $errors['routeDay_required'] = true;
        endif;
        if (empty($_routeNight)) :
            $errors['routeNight_required'] = true;
        endif;

        if (!empty($errors)) :
            //error call
            $response['success'] = false;
            $response['errors'] = $errors;
        else :
            //success call		
            $response['success'] = true;

            foreach ($_itinerary_route_ID as $key_pricebook => $val_pricebook) :
                $itinerary_route_ID = trim($_POST['itinerary_route_ID'][$key_pricebook]);
                $routeDay = trim($_POST['routeDay'][$key_pricebook]);
                $routeNight = trim($_POST['routeNight'][$key_pricebook]);

                $arrFields = array('`itinerary_route_days`', '`itinerary_route_nights`', '`createdby`', '`status`');
                $arrValues = array("$routeDay", "$routeNight", "$logged_user_id", "1");

                if ($itinerary_route_ID != '' && $itinerary_route_ID != 0) :
                    $sqlWhere = " `itinerary_route_ID` = '$itinerary_route_ID' AND `itinerary_plan_ID` = '$_itinerary_plan_ID' ";
                    //UPDATE HOTEL DETAILS
                    if (sqlACTIONS("UPDATE", "dvi_itinerary_route_details", $arrFields, $arrValues, $sqlWhere)) :
                        $response['u_result'] = true;
                        $response['redirect_URL'] = 'itinerary.php?route=add&formtype=itinerary_daywise&id=' . $_itinerary_plan_ID;
                        $response['result_success'] = true;
                    else :
                        $response['u_result'] = false;
                        $response['result_success'] = false;
                    endif;
                endif;
            endforeach;
        endif;

        echo json_encode($response);

    elseif ($_GET['type'] == 'itinerary_route_hotspot_details') :
        $errors = [];
        $response = [];

        $_hotspot_id = $_POST['hotspot_id'];
        $_itinerary_route_ID = $_POST['itinerary_route_ID'];
        $_itinerary_plan_ID = $_POST['itinerary_plan_ID'];
        $_dayOfWeekNumeric = $_POST['dayOfWeekNumeric'];

        if (empty($_hotspot_id)) :
            $errors['hotspot_id_required'] = true;
        endif;
        if (empty($_itinerary_route_ID)) :
            $errors['itinerary_route_ID_required'] = true;
        endif;
        if (empty($_itinerary_plan_ID)) :
            $errors['itinerary_plan_ID_required'] = true;
        endif;
        if (empty($_dayOfWeekNumeric)) :
            $errors['dayOfWeekNumeric_required'] = true;
        endif;

        if (!empty($errors)) :
            //error call
            $response['success'] = false;
            $response['errors'] = $errors;
        else :
            //success call		
            $response['success'] = true;

            $arrFields = array('`itinerary_plan_ID`', '`itinerary_route_ID`', '`hotspot_ID`', '`hotspot_entry_time_label`', '`hotspot_amout`', '`createdby`', '`status`');
            $arrValues = array("$_itinerary_plan_ID", "$_itinerary_route_ID", "$_hotspot_id", "$_dayOfWeekNumeric", "", "$logged_user_id", "1");

            //INSERT
            if (sqlACTIONS("INSERT", "dvi_itinerary_route_hotspot_details", $arrFields, $arrValues, '')) :
                $response['i_result'] = true;
                $response['result_success'] = true;
            else :
                $response['i_result'] = false;
                $response['result_success'] = false;
            endif;
        endif;

        echo json_encode($response);

    elseif ($_GET['type'] == 'remove_itinerary_route_hotspot_details') :
        $errors = [];
        $response = [];

        $_hotspot_id = $_POST['hotspot_id'];
        $_itinerary_route_ID = $_POST['itinerary_route_ID'];
        $_itinerary_plan_ID = $_POST['itinerary_plan_ID'];
        $_dayOfWeekNumeric = $_POST['dayOfWeekNumeric'];

        if (empty($_hotspot_id)) :
            $errors['hotspot_id_required'] = true;
        endif;
        if (empty($_itinerary_route_ID)) :
            $errors['itinerary_route_ID_required'] = true;
        endif;
        if (empty($_itinerary_plan_ID)) :
            $errors['itinerary_plan_ID_required'] = true;
        endif;
        if (empty($_dayOfWeekNumeric)) :
            $errors['dayOfWeekNumeric_required'] = true;
        endif;

        if (!empty($errors)) :
            //error call
            $response['success'] = false;
            $response['errors'] = $errors;
        else :
            //success call		
            $response['success'] = true;

            $sqlWhere = " `itinerary_plan_ID`='$_itinerary_plan_ID' AND `itinerary_route_ID`='$_itinerary_route_ID' AND `hotspot_ID`='$_hotspot_id' AND `hotspot_entry_time_label`='$_dayOfWeekNumeric' ";

            //INSERT
            if (sqlACTIONS("DELETE", "dvi_itinerary_route_hotspot_details", '', '', $sqlWhere)) :
                $response['i_result'] = true;
                $response['result_success'] = true;
            else :
                $response['i_result'] = false;
                $response['result_success'] = false;
            endif;
        endif;

        echo json_encode($response);

    endif;
else :
    echo "Request Ignored";
endif;
function determineMealPlan($breakfast, $lunch, $dinner)
{
    if ($breakfast && $lunch && $dinner) {
        return 'American Plan';
    } elseif ($breakfast && $dinner) {
        return 'Modified American Plan';
    } elseif ($breakfast) {
        return 'Continental Plan';
    } else {
        return 'European Plan';
    }
}

function get_HOTEL_ROOM_FOR_ITINERARY($itinerary_plan_ID)
{
    // Enable error reporting
    // error_reporting(E_ALL);
    // ini_set('display_errors', 1);

    // Fetch itinerary plan details
    $itinerary_plan_query = sqlQUERY_LABEL("
        SELECT
            `expecting_budget`,
            `no_of_nights`,
            `preferred_room_count`,
            `total_extra_bed`,
            `total_child_with_bed`,
            `total_child_without_bed`,
            `total_adult`,
            `total_children`,
            `total_infants`,
            `meal_plan_breakfast`,
            `meal_plan_lunch`,
            `meal_plan_dinner`,
            `trip_start_date_and_time`
        FROM `dvi_itinerary_plan_details`
        WHERE `deleted` = '0'
        AND `itinerary_plan_ID` = '$itinerary_plan_ID'
    ") or die("#1-UNABLE_TO_COLLECT_ITINERARY_PLAN_DETAILS:" . sqlERROR_LABEL());

    $itinerary_plan = sqlFETCHARRAY_LABEL($itinerary_plan_query);

    // Debug: Check if itinerary plan details are fetched correctly
    // echo "Itinerary Plan Details: ";
    // print_r($itinerary_plan);

    $expecting_budget = $itinerary_plan['expecting_budget'];
    $no_of_nights = $itinerary_plan['no_of_nights'];
    $preferred_room_count = $itinerary_plan['preferred_room_count'];
    $total_extra_bed = $itinerary_plan['total_extra_bed'];
    $total_child_with_bed = $itinerary_plan['total_child_with_bed'];
    $total_child_without_bed = $itinerary_plan['total_child_without_bed'];
    $total_adult = $itinerary_plan['total_adult'];
    $total_children = $itinerary_plan['total_children'];
    $total_infant = $itinerary_plan['total_infants'];
    $meal_plan_breakfast = $itinerary_plan['meal_plan_breakfast'];
    $meal_plan_lunch = $itinerary_plan['meal_plan_lunch'];
    $meal_plan_dinner = $itinerary_plan['meal_plan_dinner'];
    $food_required_count = ($total_adult + $total_children);
    $start_date = date('Y-m-d', strtotime($itinerary_plan['trip_start_date_and_time']));

    if ($preferred_room_count > 1) {
        $food_required_count = ($food_required_count / $preferred_room_count);
    }

    $hotel_budget = ($expecting_budget * ITINERARY_BUDGET_HOTEL_PERCENTAGE / 100);

    // Determine the requested meal plan
    $requested_meal_plan = determineMealPlan($meal_plan_breakfast, $meal_plan_lunch, $meal_plan_dinner);
    // echo "Requested Meal Plan: $requested_meal_plan\n";

    // Define the meal plan hierarchy for fallbacks
    $meal_plan_hierarchy = [
        'American Plan' => ['American Plan', 'Modified American Plan', 'Continental Plan', 'European Plan'],
        'Modified American Plan' => ['Modified American Plan', 'Continental Plan', 'European Plan'],
        'Continental Plan' => ['Continental Plan', 'European Plan'],
        'European Plan' => ['European Plan']
    ];

    // Generate all dates for the itinerary
    $all_dates = [];
    for ($i = 0; $i < $no_of_nights; $i++) {
        $all_dates[] = date('Y-m-d', strtotime("$start_date +$i day"));
    }

    // Debug: Check generated dates
    // echo "Generated Dates: ";
    // print_r($all_dates);

    // Construct the SQL query
    $query = "
   SELECT
            d.`itinerary_route_ID`,
            d.`location_id`,
            d.`next_visiting_location`,
            d.`itinerary_route_date`,
            s.`destination_location_lattitude`,
            s.`destination_location_longitude`,
            h.`hotel_id`,
            h.`hotel_name`,
            h.`hotel_category` AS hotel_category_id,
            hc.`hotel_category_title` AS hotel_category,
            h.`hotel_latitude`,
            h.`hotel_longitude`,
            r.`room_id`,
            r.`room_type_id`,
            r.`gst_type`,
            r.`gst_percentage`,
            MONTHNAME(d.itinerary_route_date) AS month,
            YEAR(d.itinerary_route_date) AS year,
            CASE
                WHEN DAY(d.itinerary_route_date) < 10
                THEN CONCAT('day_', CAST(DAY(d.itinerary_route_date) AS CHAR))
                ELSE CONCAT('day_', CAST(DAY(d.itinerary_route_date) AS CHAR))
            END AS formatted_day,
            (6371 * acos(
                cos(radians(s.`destination_location_lattitude`)) *
                cos(radians(h.`hotel_latitude`)) *
                cos(radians(h.`hotel_longitude`) - radians(s.`destination_location_longitude`)) +
                sin(radians(s.`destination_location_lattitude`)) *
                sin(radians(h.`hotel_latitude`))
            )) AS distance_in_km
        FROM `dvi_itinerary_route_details` d
        LEFT JOIN `dvi_stored_locations` s
            ON s.`location_ID` = d.`location_id`
        LEFT JOIN `dvi_hotel` h
            ON h.`locality_name` = s.`destination_location`
        LEFT JOIN `dvi_hotel_rooms` r
            ON r.`hotel_id` = h.`hotel_id`
        LEFT JOIN `dvi_hotel_category` hc
            ON hc.`hotel_category_id` = h.`hotel_category`
        WHERE
            d.`deleted` = '0'
            AND d.`status` = '1'
            AND d.`itinerary_plan_ID` = '$itinerary_plan_ID'
            AND h.`hotel_latitude` IS NOT NULL
            AND h.`hotel_longitude` IS NOT NULL
            AND r.`room_id` IS NOT NULL
            AND r.`room_type_id` IS NOT NULL
            AND h.`status` = '1'
            AND h.`deleted` = '0'
            AND r.`status` = '1'
            AND r.`deleted` = '0'
            AND (6371 * acos(
                cos(radians(s.`destination_location_lattitude`)) *
                cos(radians(h.`hotel_latitude`)) *
                cos(radians(h.`hotel_longitude`) - radians(s.`destination_location_longitude`)) +
                sin(radians(s.`destination_location_lattitude`)) *
                sin(radians(h.`hotel_latitude`))
            )) <= 20
        ORDER BY d.`itinerary_route_date` ASC, distance_in_km ASC
";

    // Echo the SQL query for debugging
    // echo "SQL Query: " . $query . "\n";

    // Fetch hotels and rooms based on criteria
    $select_hotel_room_query = sqlQUERY_LABEL("
        SELECT
            d.`itinerary_route_ID`,
            d.`location_id`,
            d.`next_visiting_location`,
            d.`itinerary_route_date`,
            s.`destination_location_lattitude`,
            s.`destination_location_longitude`,
            h.`hotel_id`,
            h.`hotel_name`,
            h.`hotel_category` AS hotel_category_id,
            hc.`hotel_category_title` AS hotel_category,
            h.`hotel_latitude`,
            h.`hotel_longitude`,
            r.`room_id`,
            r.`room_type_id`,
            r.`gst_type`,
            r.`gst_percentage`,
            MONTHNAME(d.itinerary_route_date) AS month,
            YEAR(d.itinerary_route_date) AS year,
            CASE
                WHEN DAY(d.itinerary_route_date) < 10
                THEN CONCAT('day_', CAST(DAY(d.itinerary_route_date) AS CHAR))
                ELSE CONCAT('day_', CAST(DAY(d.itinerary_route_date) AS CHAR))
            END AS formatted_day,
            (6371 * acos(
                cos(radians(s.`destination_location_lattitude`)) *
                cos(radians(h.`hotel_latitude`)) *
                cos(radians(h.`hotel_longitude`) - radians(s.`destination_location_longitude`)) +
                sin(radians(s.`destination_location_lattitude`)) *
                sin(radians(h.`hotel_latitude`))
            )) AS distance_in_km
        FROM `dvi_itinerary_route_details` d
        LEFT JOIN `dvi_stored_locations` s
            ON s.`location_ID` = d.`location_id`
        LEFT JOIN `dvi_hotel` h
            ON h.`locality_name` = s.`destination_location`
        LEFT JOIN `dvi_hotel_rooms` r
            ON r.`hotel_id` = h.`hotel_id`
        LEFT JOIN `dvi_hotel_category` hc
            ON hc.`hotel_category_id` = h.`hotel_category`
        WHERE
            d.`deleted` = '0'
            AND d.`status` = '1'
            AND d.`itinerary_plan_ID` = '$itinerary_plan_ID'
            AND h.`hotel_latitude` IS NOT NULL
            AND h.`hotel_longitude` IS NOT NULL
            AND r.`room_id` IS NOT NULL
            AND r.`room_type_id` IS NOT NULL
            AND h.`status` = '1'
            AND h.`deleted` = '0'
            AND r.`status` = '1'
            AND r.`deleted` = '0'
            AND (6371 * acos(
                cos(radians(s.`destination_location_lattitude`)) *
                cos(radians(h.`hotel_latitude`)) *
                cos(radians(h.`hotel_longitude`) - radians(s.`destination_location_longitude`)) +
                sin(radians(s.`destination_location_lattitude`)) *
                sin(radians(h.`hotel_latitude`))
            )) <= 20
        ORDER BY d.`itinerary_route_date` ASC, distance_in_km ASC
    ") or die("#2-UNABLE_TO_COLLECT_HOTEL_ROOM_DETAILS:" . sqlERROR_LABEL());

    // Debug: Get the number of rows returned by the query
    $num_rows = sqlNUMOFROW_LABEL($select_hotel_room_query);
    // echo "Number of rows fetched from the database: " . $num_rows . "\n";

    // Initialize the array to hold hotel room dates
    $hotel_room_dates = [];

    // Fetch and populate the hotel room dates
    while ($row = sqlFETCHARRAY_LABEL($select_hotel_room_query)) {
        $date = $row['itinerary_route_date'];
        $hotelId = $row['hotel_id'];
        $hotel_room_dates[$date][$hotelId][] = $row;
    }

    // Debug: Check hotel room dates
    echo "Hotel Room Dates: ";
    print_r($hotel_room_dates);

    echo "<pre>";
    foreach ($hotel_room_dates as $dateKey => $hotelSet) {
        echo "DEBUG: Date {$dateKey} → " . count($hotelSet) . " hotels\n";
        foreach ($hotelSet as $hotelId => $rooms) {
            $dist = $rooms[0]['distance_in_km'] ?? 'N/A';
            echo "  → Hotel {$hotelId}: " . count($rooms) . " rooms, distance={$dist} km\n";
        }
    }
    echo "</pre>";

    // Bootstrap API mappings & base URLs
    $apiHotelMap = [];
    $qr = sqlQUERY_LABEL("
        SELECT dvi_hotel_id, api_id, api_hotel_id, api_hotel_master_city_id
        FROM dvi_api_hotel_mapping
        WHERE status=1 AND deleted=0
    ");
    while ($m = sqlFETCHARRAY_LABEL($qr)) {
        $apiHotelMap[(int)$m['dvi_hotel_id']] = [
            'api_id' => (int)$m['api_id'],
            'api_hotel_id' => $m['api_hotel_id'],
            'api_hotel_master_city_id' => (int)$m['api_hotel_master_city_id'],
        ];
    }

    $apiRoomMap = [];
    $qr = sqlQUERY_LABEL("
        SELECT ard.dvi_room_id, ard.room_code,ard.occupancy_type_name, ard.api_id
        FROM dvi_api_room_details ard
        WHERE ard.status=1 AND ard.deleted=0 AND ard.max_adult_count >= $total_adult
        AND ard.max_child_count >= $total_children
        AND ard.max_infant_count >= $total_infant
    ");
    while ($r = sqlFETCHARRAY_LABEL($qr)) {
        $apiRoomMap[(int)$r['dvi_room_id']] = $r;
    }

    $apiBaseUrl = [];
    $qr = sqlQUERY_LABEL("
        SELECT api_ID, base_url
        FROM dvi_api_master
        WHERE status=1 AND deleted=0
    ");
    while ($a = sqlFETCHARRAY_LABEL($qr)) {
        $apiBaseUrl[(int)$a['api_ID']] = rtrim($a['base_url'], '/');
    }

    // Debug: Check API mappings and base URLs
    // echo "API Hotel Map: ";
    // print_r($apiHotelMap);
    // echo "API Room Map: ";
    // print_r($apiRoomMap);
    // echo "API Base URL: ";
    // print_r($apiBaseUrl);

    // Initialize structured results
    $structured_hotel_room_details = [
        'group1' => [],
        'group2' => [],
        'group3' => [],
        'group4' => []
    ];

    $budget_multipliers = [
        'group1' => $hotel_budget,
        'group2' => $hotel_budget * 1.2,
        'group3' => $hotel_budget * 1.4,
        'group4' => $hotel_budget * 1.6,
    ];

    $hotel_category_map = [
        'group1' => 'STD',
        'group2' => '3*',
        'group3' => '4*',
        'group4' => '5*',
    ];

    $hotel_category_fallback_map = [
        'group1' => ['3*', '4*', '5*'],
        'group2' => ['4*', '5*'],
        'group3' => ['5*', '3*'],
        'group4' => ['4*', '3*'],
    ];

    // Process each date separately for each budget group
    foreach ($all_dates as $date) {
        $hotels = $hotel_room_dates[$date] ?? [];
        foreach ($structured_hotel_room_details as $group => &$group_dates) {
            assignRoomsToGroup(
                $group_dates,
                $date,
                $hotels,
                $budget_multipliers[$group],
                $preferred_room_count,
                $meal_plan_breakfast,
                $meal_plan_lunch,
                $meal_plan_dinner,
                $food_required_count,
                $total_extra_bed,
                $total_child_with_bed,
                $total_child_without_bed,
                $hotel_category_map,
                $hotel_category_fallback_map,
                $group,
                $itinerary_plan_ID,
                $apiHotelMap,
                $apiRoomMap,
                $apiBaseUrl,
                $total_adult,
                $total_children,
                $requested_meal_plan,
                $meal_plan_hierarchy
            );
        }
    }

    // Ensure all groups have records for every date
    foreach ($structured_hotel_room_details as $group => &$group_dates) {
        foreach ($all_dates as $date) {
            if (!isset($group_dates[$date])) {
                $group_dates[$date] = [[
                    'itinerary_plan_id' => $itinerary_plan_ID,
                    'itinerary_route_id' => getITINEARYROUTE_DETAILS($itinerary_plan_ID, $date, 'itinerary_route_ID', ''),
                    'itinerary_plan_hotel_room_details_ID' => null,
                    'hotel_id' => null,
                    'room_type_id' => null,
                    'room_id' => null,
                    'price_per_night' => null,
                    'gst_type' => null,
                    'gst_percentage' => null,
                    'total_extra_bed' => null,
                    'total_child_with_bed' => null,
                    'total_child_without_bed' => null,
                    'extra_bed_charge' => null,
                    'child_with_bed_charge' => null,
                    'child_without_bed_charge' => null,
                    'total_hotel_breakfast_cost' => null,
                    'hotel_breafast_cost' => null,
                    'hotel_lunch_cost' => null,
                    'hotel_dinner_cost' => null,
                    'total_hotel_lunch_cost' => null,
                    'total_hotel_dinner_cost' => null,
                    'itinerary_route_date' => $date,
                    'hotel_category' => $hotel_category_map[$group],
                    'meal_plan_breakfast' => $meal_plan_breakfast,
                    'meal_plan_lunch' => $meal_plan_lunch,
                    'meal_plan_dinner' => $meal_plan_dinner,
                    'room_quantity' => $preferred_room_count,
                    'api_room_code' => null,
                    'api_meal_plan_code' => null,
                    'api_meal_plan_name' => null,
                    'api_hotel_room_name' => null,
                    'adultCount' => null,
                    'childCount' => null,
                    'infantCount' => null
                ]];
            }
        }
        ksort($group_dates);
    }

    // Debug: Print structured hotel room details before exiting
    echo "Structured Hotel Room Details: ";
    print_r($structured_hotel_room_details);
    exit;

    return $structured_hotel_room_details;
}

function assignRoomsToGroup(
    &$group_dates,
    $date,
    $hotels,
    $group_budget,
    $preferred_room_count,
    $meal_plan_breakfast,
    $meal_plan_lunch,
    $meal_plan_dinner,
    $food_required_count,
    $total_extra_bed,
    $total_child_with_bed,
    $total_child_without_bed,
    $hotel_category_map,
    $hotel_category_fallback_map,
    $group,
    $itinerary_plan_id,
    $apiHotelMap,
    $apiRoomMap,
    $apiBaseUrl,
    $total_adult,
    $total_children,
    $requested_meal_plan,
    $meal_plan_hierarchy
) {

    echo "<pre>DEBUG assignRoomsToGroup() group={$group}, date={$date}, hotels=" . count($hotels) . "\n";

    echo "Starting room assignment for group: $group, date: $date\n";
    $rooms_assigned = 0;
    $hotel_categories = array_merge([$hotel_category_map[$group]], $hotel_category_fallback_map[$group]);
    echo "Hotel categories to consider: " . implode(', ', $hotel_categories) . "\n";

    foreach ($hotel_categories as $hotel_category) {
        echo "Filtering hotels for category: $hotel_category\n";
        $filtered = [];

        foreach ($hotels as $hotel_id => $hotel_rooms) {
            foreach ($hotel_rooms as $room) {

                // echo "Debug - Room's hotel category: " . $room['hotel_category'] . ", Target hotel category: " . $hotel_category . "\n";

                if ($room['hotel_category'] == $hotel_category) {
                    $filtered[] = $room;
                }
            }
        }

        // Debug: Print the contents of $filtered after filtering
        echo "Filtered hotels for category $hotel_category: ";
        print_r($filtered);

        // Check if $filtered is empty
        if (empty($filtered)) {
            echo "Warning: The filtered array is empty. No rooms match the specified hotel category.\n";
        } else {
            echo "Number of filtered rooms: " . count($filtered) . "\n";
        }

        // usort($filtered, function ($a, $b) {
        //     $pa = getROOM_PRICEBOOK_DETAILS($a['hotel_id'], $a['room_id'], $a['year'], $a['month'], $a['formatted_day'], 'room_rate_for_the_day');
        //     $pb = getROOM_PRICEBOOK_DETAILS($b['hotel_id'], $b['room_id'], $b['year'], $b['month'], $b['formatted_day'], 'room_rate_for_the_day');
        //     if ($pa == $pb) {
        //         return $a['distance_in_km'] - $b['distance_in_km'];
        //     }
        //     return $pa - $pb;
        // });

        // usort($filtered, function ($a, $b) {
        //     $priceA = getRoomPrice($a);
        //     $priceB = getRoomPrice($b);

        //     if ($priceA == $priceB) {
        //         return $a['distance_in_km'] <=> $b['distance_in_km']; // Sort by distance if prices are equal
        //     }
        //     return $priceA <=> $priceB; // Sort by price
        // });

        usort($filtered, function ($a, $b) {
            $priceA = getRoomPrice($a);
            $priceB = getRoomPrice($b);

            echo "Comparing Room A: Price = $priceA, Distance = {$a['distance_in_km']} km\n";
            echo "Comparing Room B: Price = $priceB, Distance = {$b['distance_in_km']} km\n";

            if ($priceA == $priceB) {
                $comparisonResult = $a['distance_in_km'] <=> $b['distance_in_km'];
                echo "Prices are equal. Sorting by distance. Comparison result: $comparisonResult\n";
                return $comparisonResult; // Sort by distance if prices are equal
            }

            $comparisonResult = $priceA <=> $priceB;
            echo "Sorting by price. Comparison result: $comparisonResult\n";
            return $comparisonResult; // Sort by price
        });



        foreach ($filtered as $row) {
            $hotel_id = (int)$row['hotel_id'];
            $room_id = (int)$row['room_id'];

            echo "Debug - apiHotelMap for hotel_id $hotel_id: ";
            print_r($apiHotelMap[$hotel_id]);

            echo '<br>';

            echo "Debug - apiRoomMap for room_id $room_id: ";
            print_r($apiRoomMap[$room_id]);



            if (isset($apiHotelMap[$hotel_id], $apiRoomMap[$room_id])) {
                echo "API mappings found for hotel_id: $hotel_id and room_id: $room_id\n";

                $map = $apiRoomMap[$room_id];
                $api_id = $map['api_id'];
                $roomCode = $map['room_code'];
                $occupancyType = $map['occupancy_type_name'];
                $baseUrl = $apiBaseUrl[$api_id];

                echo "Processing hotel_id: $hotel_id, room_id: $room_id\n";
                echo "Room Code: $roomCode, Occupancy Type: $occupancyType, API ID: $api_id, Base URL: $baseUrl\n";

                $adult_base = intdiv($total_adult, $preferred_room_count);
                $adult_rem = $total_adult % $preferred_room_count;
                $child_base = intdiv($total_children, $preferred_room_count);
                $child_rem = $total_children % $preferred_room_count;

                echo "Adult distribution - Base: $adult_base, Remainder: $adult_rem\n";
                echo "Child distribution - Base: $child_base, Remainder: $child_rem\n";

                $roomData = [];
                for ($i = 0; $i < $preferred_room_count; $i++) {
                    $a = $adult_base + ($i < $adult_rem ? 1 : 0);
                    $c = $child_base + ($i < $child_rem ? 1 : 0);
                    $roomData[] = [
                        'adultCount' => (string)$a,
                        'childCount' => (string)$c,
                        'infantCount' => '0',
                    ];
                    echo "Room $i: Adults: $a, Children: $c\n";
                }

                $payload = [
                    'hobse' => [
                        'version' => '1.0',
                        'datetime' => date('c'),
                        'clientToken' => HOBSE_API_CLIENTTOKEN,
                        'accessToken' => HOBSE_API_ACCESSTOKEN,
                        'productToken' => HOBSE_API_PRODUCTTOKEN,
                        'request' => [
                            'method' => 'htl/GetAvailableRoomTariff',
                            'datetime' => date('c'),
                            'data' => [
                                'sessionId' => HOBSE_API_SESSION,
                                'fromDate' => $date,
                                'toDate' => $date,
                                'cityId' => $apiHotelMap[$hotel_id]['api_hotel_master_city_id'],
                                'priceOwnerType' => '2',
                                'partnerId' => HOBSE_API_PATNER_ID,
                                'partnerTypeId' => '4',
                                'tariffMode' => 'B2B',
                                'roomData' => $roomData,
                                'resultType' => 'json',
                            ]
                        ]
                    ]
                ];

                // echo "API Payload: " . json_encode($payload) . "\n";

                $resp = callApi("$baseUrl/GetAvailableRoomTariff", $payload);
                $api_status = $resp['hobse']['response']['status']['success'] ?? 'false';
                // echo "API Response Status: $api_status\n";

                $option = null;
                foreach ($meal_plan_hierarchy[$requested_meal_plan] as $preferredMealPlan) {
                    // echo "Checking meal plan: $preferredMealPlan\n";
                    foreach ($resp['hobse']['response']['data'][0]['roomOptions'] ?? [] as $opt) {
                        //  echo "Comparing: roomCode = {$opt['roomCode']} with $roomCode, ";
                        //  echo "occupancyTypeName = {$opt['occupancyTypeName']} with $occupancyType, ";
                        //  echo "mealPlan = {$opt['ratePlanName']} with $preferredMealPlan\n";

                        if (
                            $opt['roomCode'] === $roomCode &&
                            $opt['occupancyTypeName'] === $occupancyType &&
                            $opt['ratePlanName'] === $preferredMealPlan
                        ) {

                            $get_hotel_room_code = $opt['roomCode'];
                            $get_meal_plan_code = $opt['ratePlanCode'];
                            $get_meal_plan_name = $opt['ratePlanName'];
                            $get_hotel_room_name = $opt['roomName'];
                            //  echo "Final Room Name = {$opt['roomName']} with $roomCode\n";
                            //  echo "Final mealPlan Name = {$opt['ratePlanName']} with $preferredMealPlan\n";
                            //  echo "Taken Room Code = {$opt['roomCode']} with $roomCode\n";
                            //  echo "Taken mealPlan Code = {$opt['ratePlanCode']} with $preferredMealPlan\n";
                            //  echo "Match found: All conditions match.\n";
                            $option = $opt;
                            break 2;
                        }
                    }
                    if ($option) break;
                }

                if (!$option) {
                    // echo "No matching room option found for roomCode $roomCode, occupancyTypeName $occupancyType, and meal plan.\n";
                    continue;
                }

                if ($get_hotel_room_code != ''):

                    // echo "checking get_hotel_room_code: $get_hotel_room_code\n";
                    $get_hotel_room_code_id = getRoomDetail($get_hotel_room_code, 'api_room_id');
                //   echo "obtained hotel room code id get_hotel_room_code_id: $get_hotel_room_code_id\n";
                endif;
                if ($get_meal_plan_code != ''):

                    //  echo "checking get_meal_plan_code: $get_meal_plan_code\n";
                    $get_meal_plan_code_id = getHotelMealPlanDetail($get_meal_plan_code, 'hotel_meal_plan_id');
                // echo "obtained hotel meal plan code id get_meal_plan_code_id: $get_meal_plan_code_id\n";
                endif;

                $api_available = intval($option['availableRooms']);
                $api_price = floatval($option['ratesData'][0]['totalCostWithTax'] ?? 0);
                $taxes = floatval($option['ratesData'][0]['taxes'] ?? 0);

                // echo "API Room Details - Available: $api_available, Price: $api_price, Taxes: $taxes\n";

                $db_available = getHOTELANDROOMTYPEWISE_AVAILABLE_COUNT($hotel_id, $room_id);
                $db_price = floatval(getROOM_PRICEBOOK_DETAILS($hotel_id, $room_id, $row['year'], $row['month'], $row['formatted_day'], 'room_rate_for_the_day'));

                echo "API Room Details - Available: $api_available, Price: $api_price\n";
                echo "DB Room Details - Available: $db_available, Price: $db_price\n";

                if ($db_price > 0 && $db_price < $api_price) {
                    $total_available_room = $db_available;
                    $total_price = $db_price;
                    echo "Using DB price as it is cheaper.\n";
                } else {
                    $total_available_room = $api_available;
                    $total_price = $api_price;
                    echo "Using API price.\n";
                }
            } else {
                $total_available_room = getHOTELANDROOMTYPEWISE_AVAILABLE_COUNT($hotel_id, $room_id);
                $total_price = getROOM_PRICEBOOK_DETAILS($hotel_id, $room_id, $row['year'], $row['month'], $row['formatted_day'], 'room_rate_for_the_day');
                echo "Using default room availability and pricing.\n";
            }

            if ($total_available_room <= 0) {
                echo "No available rooms for hotel_id: $hotel_id, room_id: $room_id\n";
                continue;
            }

            $toAssign = min($total_available_room, $preferred_room_count - $rooms_assigned);
            echo "Rooms to assign: $toAssign\n";

            $rooms_assigned += $toAssign;
            if ($toAssign <= 0) {
                // echo "No more rooms to assign.\n";
                break 2;
            }

            $extra_bed_charge = getROOMBED_PRICEBOOK_DETAILS($hotel_id, $room_id, $row['year'], $row['month'], $row['formatted_day'], 'room_bed_rate_for_the_day', '1');
            $child_with_bed_charge = getROOMBED_PRICEBOOK_DETAILS($hotel_id, $room_id, $row['year'], $row['month'], $row['formatted_day'], 'room_bed_rate_for_the_day', '2');
            $child_without_bed_charge = getROOMBED_PRICEBOOK_DETAILS($hotel_id, $room_id, $row['year'], $row['month'], $row['formatted_day'], 'room_bed_rate_for_the_day', '3');
            $hotel_breakfast_cost = getHOTELMEAL_PRICEBOOK_DETAILS($hotel_id, $row['year'], $row['month'], $row['formatted_day'], 'meal_rate_for_the_day', '1');
            $hotel_lunch_cost = getHOTELMEAL_PRICEBOOK_DETAILS($hotel_id, $row['year'], $row['month'], $row['formatted_day'], 'meal_rate_for_the_day', '2');
            $hotel_dinner_cost = getHOTELMEAL_PRICEBOOK_DETAILS($hotel_id, $row['year'], $row['month'], $row['formatted_day'], 'meal_rate_for_the_day', '3');
            $total_hotel_breakfast_cost = $meal_plan_breakfast ? ($food_required_count * $hotel_breakfast_cost * $toAssign) : 0;
            $total_hotel_lunch_cost = $meal_plan_lunch ? ($food_required_count * $hotel_lunch_cost * $toAssign) : 0;
            $total_hotel_dinner_cost = $meal_plan_dinner ? ($food_required_count * $hotel_dinner_cost * $toAssign) : 0;

            $extraBedCost = $option['ratesData'][0]['extraBedCost'] ?? 0;
            if (!empty($extraBedCost)) {
                $total_extra_bed = 1;
                $extra_bed_charge = $extraBedCost;
            }

            $group_dates[$date][] = [
                'itinerary_plan_id' => $itinerary_plan_id,
                'itinerary_route_id' => $row['itinerary_route_ID'],
                'itinerary_plan_hotel_room_details_ID' => get_ASSIGNED_HOTEL_FOR_ITINEARY_PLAN_DETAILS(
                    $group,
                    $itinerary_plan_id,
                    $row['itinerary_route_ID'],
                    $hotel_id,
                    $row['room_type_id'],
                    $room_id,
                    'get_assigned_hotel_itineary_room_id'
                ),
                'hotel_id' => $hotel_id,
                'room_type_id' => $row['room_type_id'],
                'room_id' => $room_id,
                'price_per_night' => $total_price,
                'gst_type' => $row['gst_type'],
                'gst_percentage' => $row['gst_percentage'],
                'total_extra_bed' => $total_extra_bed,
                'total_child_with_bed' => $total_child_with_bed,
                'total_child_without_bed' => $total_child_without_bed,
                'extra_bed_charge' => $extra_bed_charge,
                'child_with_bed_charge' => $child_with_bed_charge,
                'child_without_bed_charge' => $child_without_bed_charge,
                'hotel_breakfast_cost' => $hotel_breakfast_cost,
                'hotel_lunch_cost' => $hotel_lunch_cost,
                'hotel_dinner_cost' => $hotel_dinner_cost,
                'total_hotel_breakfast_cost' => $total_hotel_breakfast_cost,
                'total_hotel_lunch_cost' => $total_hotel_lunch_cost,
                'total_hotel_dinner_cost' => $total_hotel_dinner_cost,
                'itinerary_route_date' => $row['itinerary_route_date'],
                'hotel_category' => $hotel_category,
                'meal_plan_breakfast' => $meal_plan_breakfast,
                'meal_plan_lunch' => $meal_plan_lunch,
                'meal_plan_dinner' => $meal_plan_dinner,
                'room_quantity' => $toAssign,
                'api_status' => $api_status,
                'totalCostWithTax' => $api_price,
                'taxes' => $taxes,
                'api_room_code' => $get_hotel_room_code_id,
                'api_meal_plan_code' => $get_meal_plan_code_id,
                'api_meal_plan_name' => $get_meal_plan_name,
                'api_hotel_room_name' => $get_hotel_room_name,
                'adultCount' => $roomData[$i]['adultCount'],
                'childCount' => $roomData[$i]['childCount'],
                'infantCount' => $roomData[$i]['infantCount']
            ];
        }
    }
}

function getRoomPrice($room)
{
    if (isset($room['api_response']) && isset($room['api_response']['roomOptions'])) {
        $price = $room['api_response']['roomOptions'][0]['ratesData'][0]['totalCostWithTax'] ?? 0;
        echo "Retrieved API price: $price\n";
        return floatval($price);
    }
    $price = getROOM_PRICEBOOK_DETAILS($room['hotel_id'], $room['room_id'], $room['year'], $room['month'], $room['formatted_day'], 'room_rate_for_the_day');
    echo "Retrieved DB price: $price\n";
    return floatval($price);
}
function getHotelMealPlanDetail($selected_value, $requestType)
{
    if ($requestType == 'hotel_meal_plan_id') {
        $selected_query = sqlQUERY_LABEL("
            SELECT `hotel_meal_plan_id`
            FROM `dvi_api_hotel_meal_plans`
            WHERE `meal_plan_code` = '$selected_value'
        ") or die("#4-GET-MEAL-PLAN-ID: Getting Hotel Meal Plan ID: " . sqlERROR_LABEL());

        $fetch_data = sqlFETCHARRAY_LABEL($selected_query);

        if ($fetch_data) {
            $hotel_meal_plan_id = $fetch_data['hotel_meal_plan_id'];
            return $hotel_meal_plan_id;
        } else {
            return null; // Return null if no matching record is found
        }
    }
}

function getRoomDetail($selected_value, $requestType)
{
    if ($requestType == 'api_room_id') {
        $selected_query = sqlQUERY_LABEL("SELECT `dvi_api_room_id` FROM `dvi_api_room_details` WHERE `room_code` = '$selected_value'") or die("#4-GET-ROOM-NAME: Getting Room Name: " . sqlERROR_LABEL());
        while ($fetch_data = sqlFETCHARRAY_LABEL($selected_query)) {
            $dvi_api_room_id = $fetch_data['dvi_api_room_id'];
        }
        return $dvi_api_room_id;
    }
}

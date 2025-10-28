<?php


$hotspot_order = 0;

$select_last_itineary_hotspot_details = sqlQUERY_LABEL("SELECT `hotspot_order`, `hotspot_end_time`, `hotspot_ID` FROM `dvi_itinerary_route_hotspot_details` WHERE `deleted` = '0' and `status` = '1' AND `itinerary_plan_ID` = '$itinerary_plan_ID' and `itinerary_route_ID` = '$itinerary_route_id' AND `item_type` = '4' ORDER BY `route_hotspot_ID` DESC LIMIT 1") or die("#1-UNABLE_TO_COLLECT_ITINEARY_HOTSPOT_LIST:" . sqlERROR_LABEL());
$select_last_itineary_hotspot_num_rows_count = sqlNUMOFROW_LABEL($select_last_itineary_hotspot_details);
while ($fetch_last_hotspot_data = sqlFETCHARRAY_LABEL($select_last_itineary_hotspot_details)) :
    $hotspot_order = $fetch_last_hotspot_data['hotspot_order'];
    $get_hotspot_end_time = $fetch_last_hotspot_data['hotspot_end_time'];
    $get_last_hotspot_ID = $fetch_last_hotspot_data['hotspot_ID'];
endwhile;

if ($select_last_itineary_hotspot_num_rows_count > 0) :
    $select_last_hotspot_details = sqlQUERY_LABEL("SELECT `hotspot_latitude`, `hotspot_longitude` FROM `dvi_hotspot_place` WHERE `deleted` = '0' AND `status` = '1' AND `hotspot_ID` = '$get_last_hotspot_ID'") or die("#1-UNABLE_TO_COLLECT_PR_HOTSPOT_HOTSPOT_PLACE_LIST:" . sqlERROR_LABEL());
    while ($fetch_last_hotspot_data = sqlFETCHARRAY_LABEL($select_last_hotspot_details)) :
        $get_start_latitude = $fetch_last_hotspot_data['hotspot_latitude'];
        $get_start_longitude = $fetch_last_hotspot_data['hotspot_longitude'];
    endwhile;

    $ending_hotel_latitude = getHOTELDETAILS($hotel_id, 'hotel_latitude');
    $ending_hotel_longitude = getHOTELDETAILS($hotel_id, 'hotel_longitude');

else :
    $get_start_location_id = getITINEARYROUTE_DETAILS($itinerary_plan_ID, $itinerary_route_id, 'get_starting_location_id');
    $get_start_latitude = getITINEARYROUTE_DETAILS('', '', 'location_latitude', $get_start_location_id);
    $get_start_longitude = getITINEARYROUTE_DETAILS('', '', 'location_longtitude', $get_start_location_id);
endif;

$route_end_time = getITINEARYROUTE_DETAILS($itinerary_plan_ID, $itinerary_route_id, 'route_end_time');
$trip_end_date_and_time = get_ITINEARY_PLAN_DETAILS($itinerary_plan_ID, 'trip_end_date_and_time');

// CALULATE THE DISTANCE AND DURATION TO THE END LOCATION
$result = calculateDistanceAndDuration($get_start_latitude, $get_start_longitude, $ending_hotel_latitude, $ending_hotel_longitude);

$destination_travelling_distance = number_format($result['distance'], 2, '.', '');
$destination_traveling_time = $result['duration'];

// EXTRACT THE HOURS AND MINUTES FROM THE DURATION STRING
preg_match('/(\d+) hour/', $destination_traveling_time, $hoursMatch);
preg_match('/(\d+) mins/', $destination_traveling_time, $minutesMatch);

// INITIALIZE HOURS AND MINUTES TO ZERO
$hours = 0;
$minutes = 0;

$hours = isset($hoursMatch[1]) ? intval($hoursMatch[1]) : 0;
$minutes = isset($minutesMatch[1]) ? intval($minutesMatch[1]) : 0;

// CALCULATE EXTRA HOURS IF MINUTES EXCEED 59
$extraHours = floor($minutes / 60);
$hours += $extraHours;
$minutes %= 60; // REMAINING MINUTES AFTER ADDING TO HOURS

// FORMAT HOURS AND MINUTES WITH LEADING ZEROS
$formattedHours = str_pad($hours, 2, '0', STR_PAD_LEFT);
$formattedMinutes = str_pad($minutes, 2, '0', STR_PAD_LEFT);

// FORMAT THE TIME AS H:i:s
$duration_formatted = sprintf('%02d:%02d:00', $formattedHours, $formattedMinutes);

// Convert hotspot_siteseeing_travel_start_time to seconds
$startTimeInSeconds = strtotime($get_hotspot_end_time);

// Convert destination_total_duration to seconds
list($hours, $minutes, $seconds) = sscanf($duration_formatted, "%d:%d:%d");
$durationInSeconds = $hours * 3600 + $minutes * 60 + $seconds;

// Add the duration and buffer time to the start time
$totalTimeInSeconds = $startTimeInSeconds + $durationInSeconds;

// Convert the total time back to H:i:s format
$destination_travel_end_time = date('H:i:s', $totalTimeInSeconds);

if ($destination_travel_end_time <= $route_end_time) : $select_itineary_hotspot_return_hotel_location_data = sqlQUERY_LABEL("SELECT `route_hotspot_ID` FROM `dvi_itinerary_route_hotspot_details` WHERE `deleted`='0' and `itinerary_plan_ID`='$itinerary_plan_ID' AND `itinerary_route_ID`='$itinerary_route_id' AND `item_type`='5'") or die(" #3-UNABLE_TO_COLLECT_DETAILS:" . sqlERROR_LABEL());
    $select_itineary_hotspot_return_hotel_location_count = sqlNUMOFROW_LABEL($select_itineary_hotspot_return_hotel_location_data);
    $hotspot_order++;
    $route_hotspot_return_to_hotel_location_arrFields = array('`itinerary_plan_ID`', '`itinerary_route_ID`', '`item_type`', '`hotspot_order`', '`hotspot_traveling_time`', '`hotspot_travelling_distance`', '`hotspot_start_time`', '`hotspot_end_time`', '`createdby`', '`status`');
    $route_hotspot_return_to_hotel_location_arrValues = array("$itinerary_plan_ID", "$itinerary_route_id", "5", "$hotspot_order", "$duration_formatted", "$destination_travelling_distance", "$get_hotspot_end_time", "$destination_travel_end_time", "$logged_user_id", "1");
    if ($select_itineary_hotspot_return_hotel_location_count > 0) :
        $fetch_itineary_hotspot_direct_destination_data = sqlFETCHARRAY_LABEL($select_itineary_hotspot_return_hotel_location_data);
        $route_hotspot_ID = $fetch_itineary_hotspot_direct_destination_data['route_hotspot_ID'];

        $route_hotspot_return_to_hotel_location_sqlwhere = " `itinerary_plan_ID` = '$itinerary_plan_ID' AND `itinerary_route_ID` = '$itinerary_route_id' AND `route_hotspot_ID` = '$route_hotspot_ID' AND `item_type` = '5' ";
        if (sqlACTIONS("UPDATE", "dvi_itinerary_route_hotspot_details", $route_hotspot_return_to_hotel_location_arrFields, $route_hotspot_return_to_hotel_location_arrValues, $route_hotspot_return_to_hotel_location_sqlwhere)) :
        endif;
    else :
        if (sqlACTIONS("INSERT", "dvi_itinerary_route_hotspot_details", $route_hotspot_return_to_hotel_location_arrFields, $route_hotspot_return_to_hotel_location_arrValues, '')) :
        endif;
    endif;
else :
    $itinerary_route_details_arrFields = array('`route_end_time`');
    $itinerary_route_details_arrValues = array("$destination_travel_end_time");
    $itinerary_route_details_sqlwhere = " `itinerary_plan_ID` = '$itinerary_plan_ID' AND `itinerary_route_ID` = '$itinerary_route_id' ";

    //UPDATE ITINEARY ROUTE AND PLAN DETAILS
    if (sqlACTIONS("UPDATE", "dvi_itinerary_route_details", $itinerary_route_details_arrFields, $itinerary_route_details_arrValues, $itinerary_route_details_sqlwhere)) :

        $trip_end_date = date('Y-m-d', strtotime($trip_end_date_and_time));
        $new_trip_end_date_n_time = $trip_end_date . ' ' . $destination_travel_end_time;

        $update_itineary_plan_details = sqlQUERY_LABEL("UPDATE `dvi_itinerary_plan_details` SET `trip_end_date_and_time` = '$new_trip_end_date_n_time' WHERE `deleted` = '0' and `itinerary_plan_ID` = '$itinerary_plan_ID'") or die("#3-UNABLE_TO_UPDATE_ITINEARY_PLAN_DETAILS_DETAILS:" . sqlERROR_LABEL());

    endif;

    $select_itineary_hotspot_return_hotel_location_data = sqlQUERY_LABEL("SELECT `route_hotspot_ID` FROM `dvi_itinerary_route_hotspot_details` WHERE `deleted` = '0' and `itinerary_plan_ID` = '$itinerary_plan_ID' AND `itinerary_route_ID` = '$itinerary_route_id' AND `item_type` = '5'") or die("#3-UNABLE_TO_COLLECT_DETAILS:" . sqlERROR_LABEL());
    $select_itineary_hotspot_return_hotel_location_count = sqlNUMOFROW_LABEL($select_itineary_hotspot_return_hotel_location_data);

    $hotspot_order++;
    $route_hotspot_return_to_hotel_location_arrFields = array('`itinerary_plan_ID`', '`itinerary_route_ID`', '`item_type`', '`hotspot_order`', '`hotspot_traveling_time`', '`hotspot_travelling_distance`', '`hotspot_start_time`', '`hotspot_end_time`', '`createdby`', '`status`');

    $route_hotspot_return_to_hotel_location_arrValues = array("$itinerary_plan_ID", "$itinerary_route_id", "5", "$hotspot_order", "$duration_formatted", "$destination_travelling_distance", "$get_hotspot_end_time", "$destination_travel_end_time", "$logged_user_id", "1");

    if ($select_itineary_hotspot_return_hotel_location_count > 0) :
        $fetch_itineary_hotspot_direct_destination_data = sqlFETCHARRAY_LABEL($select_itineary_hotspot_return_hotel_location_data);
        $route_hotspot_ID = $fetch_itineary_hotspot_direct_destination_data['route_hotspot_ID'];

        $route_hotspot_return_to_hotel_location_sqlwhere = " `itinerary_plan_ID` = '$itinerary_plan_ID' AND `itinerary_route_ID` = '$itinerary_route_id' AND `route_hotspot_ID` = '$route_hotspot_ID' AND `item_type` = '5' ";
        if (sqlACTIONS("UPDATE", "dvi_itinerary_route_hotspot_details", $route_hotspot_return_to_hotel_location_arrFields, $route_hotspot_return_to_hotel_location_arrValues, $route_hotspot_return_to_hotel_location_sqlwhere)) :
        endif;
    else :
        if (sqlACTIONS("INSERT", "dvi_itinerary_route_hotspot_details", $route_hotspot_return_to_hotel_location_arrFields, $route_hotspot_return_to_hotel_location_arrValues, '')) :
        endif;
    endif;
endif;

$select_itineary_hotspot_return_hotel_location_data = sqlQUERY_LABEL("SELECT `route_hotspot_ID` FROM `dvi_itinerary_route_hotspot_details` WHERE `deleted` = '0' and `itinerary_plan_ID` = '$itinerary_plan_ID' AND `itinerary_route_ID` = '$itinerary_route_id' AND `item_type` = '6'") or die("#3-UNABLE_TO_COLLECT_DETAILS:" . sqlERROR_LABEL());
$select_itineary_hotspot_return_hotel_location_count = sqlNUMOFROW_LABEL($select_itineary_hotspot_return_hotel_location_data);

$route_hotspot_return_to_hotel_location_arrFields = array('`itinerary_plan_ID`', '`itinerary_route_ID`', '`item_type`', '`hotspot_order`', '`hotspot_start_time`', '`hotspot_end_time`', '`createdby`', '`status`');

$route_hotspot_return_to_hotel_location_arrValues = array("$itinerary_plan_ID", "$itinerary_route_id", "6", "$hotspot_order", "$destination_travel_end_time", "$destination_travel_end_time", "$logged_user_id", "1");

if ($select_itineary_hotspot_return_hotel_location_count > 0) :
    $fetch_itineary_hotspot_return_hotel_data = sqlFETCHARRAY_LABEL($select_itineary_hotspot_return_hotel_location_data);
    $route_hotspot_ID = $fetch_itineary_hotspot_return_hotel_data['route_hotspot_ID'];

    $route_hotspot_return_to_hotel_location_sqlwhere = " `itinerary_plan_ID` = '$itinerary_plan_ID' AND `itinerary_route_ID` = '$itinerary_route_id' AND `route_hotspot_ID` = '$route_hotspot_ID' AND `item_type` = '6' ";
    if (sqlACTIONS("UPDATE", "dvi_itinerary_route_hotspot_details", $route_hotspot_return_to_hotel_location_arrFields, $route_hotspot_return_to_hotel_location_arrValues, $route_hotspot_return_to_hotel_location_sqlwhere)) :
    endif;
else :
    if (sqlACTIONS("INSERT", "dvi_itinerary_route_hotspot_details", $route_hotspot_return_to_hotel_location_arrFields, $route_hotspot_return_to_hotel_location_arrValues, '')) :
    endif;
endif;

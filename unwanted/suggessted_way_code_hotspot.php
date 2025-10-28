foreach ($suitable_hotspots as $hotspot) :
$hotspot_ID = $hotspot['hotspot_ID'];
$hotspot_travel_time = $hotspot['hotspot_travel_time'];
$hotspot_distance = $hotspot['hotspot_distance'];
$hotspot_latitude = $hotspot['hotspot_latitude'];
$hotspot_longitude = $hotspot['hotspot_longitude'];
$hotspot_duration = $hotspot['hotspot_duration'];
$hotspot_name = $hotspot['hotspot_name'];
$hotspot_location = $hotspot['hotspot_location'];

// Split the time string into its components
list($hours, $minutes, $seconds) = explode(":", $hotspot_duration);

// Convert minutes to a fraction of an hour
$decimalMinutes = $minutes / 60;

// Calculate the total hours
$totalHours = $hours + $decimalMinutes;

$total_spend_duration = $totalHours . " Hrs";

// Determine the travel location type
$travel_location_type = getTravelLocationType($previous_hotspot_location, $hotspot_location);

$result = calculateDistanceAndDuration($staring_location_latitude, $staring_location_longtitude, $hotspot_latitude, $hotspot_longitude, $travel_location_type);
$hotspot_travelling_distance = number_format($result['distance'], 2, '.', '');
$hotspot_traveling_time = $result['duration'];

// EXTRACT THE HOURS AND MINUTES FROM THE DURATION STRING
preg_match('/(\d+) hour/', $hotspot_traveling_time, $hoursMatch);
preg_match('/(\d+) mins/', $hotspot_traveling_time, $minutesMatch);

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

//CALCAULATE THE DURATIONS IN SECONDS
$totalSeconds = ($hours * 3600) + ($minutes * 60);

//CONVERT {hotspot_siteseeing_travel_start_time} TO SECONDS
$startTimeInSeconds = strtotime($hotspot_siteseeing_travel_start_time);

//ADD THE DURATION TO THE START TIME
$newTimeInSeconds = $startTimeInSeconds + $totalSeconds;

//CONVERT THE NEW TIME TO {hotspot_siteseeing_travel_end_time} H:i:s FORMAT
$hotspot_siteseeing_travel_end_time = date('H:i:s', $newTimeInSeconds);

$get_hotspot_duration_seconds = strtotime("1970-01-01 $hotspot_duration UTC");
$get_hotspot_ending_time_seconds = strtotime($hotspot_siteseeing_travel_end_time) + $get_hotspot_duration_seconds;

//CONVERT THE NEW TIME TO {hotspot_siteseeing_end_time} H:i:s FORMAT
$get_hotspot_ending_time = date('H:i:s', $get_hotspot_ending_time_seconds);

$exceeds_route_end_time = checkRouteEndTime($get_hotspot_ending_time, $route_end_time);

$operating_hours_available = checkHOTSPOTOPERATINGHOURS($hotspot_ID, $dayOfWeekNumeric, $hotspot_siteseeing_travel_end_time, $get_hotspot_ending_time, $itinerary_plan_ID, $itinerary_route_ID, $hotspot_order, $logged_user_id);

$get_hotspot_operating_hours = getHOTSPOT_OPERATING_HOURS($hotspot_ID, $dayOfWeekNumeric, 'get_hotspot_operating_hours');

if (!$operating_hours_available) : #$exceeds_route_end_time &&
//LOG THE REASON WHY THE HOTSPOT WAS NOT ADDED
$dateTIME = date('d/m/Y H:i:s');
$reason = $insident_on . ' ' . $exceeds_route_start_time ? "Exceeds route start time" : "Exceeds route end time";
error_log("itinerary_plan_ID => $itinerary_plan_ID | itinerary_route_ID => $itinerary_route_ID Hotspot $hotspot_name (ID: $hotspot_ID) was not added to the itinerary. Reason: $reason - $dateTIME\n\n", 3, $error_log_file);
#$errors['exceeds_route_end_time'] = "Sorry, your route end time almost reached.";
$errors['hotspot_operating_hours_not_available'] = "Sorry, $hotspot_name operates during the following hours: <br>$get_hotspot_operating_hours<br><br>Total Spending Duration: $total_spend_duration";
endif;

if (!empty($errors)) :
//error call
$response['success'] = false;
$response['errors'] = $errors;
else :
//success call
$response['success'] = true;

$hotspot_amout = 0;
$hotspot_adult_entry_cost = 0;
$hotspot_child_entry_cost = 0;
$hotspot_infant_entry_cost = 0;
$hotspot_foreign_adult_entry_cost = 0;
$hotspot_foreign_child_entry_cost = 0;
$hotspot_foreign_infant_entry_cost = 0;
//CHECK IF ENTRY TICKET IS REQUIRED FOR THE ITINEARY
if ($entry_ticket_required == 1) :
$total_adult = $total_adult;
$total_children = $total_children;
$total_infants = $total_infants;

$hotspot_adult_entry_cost = getHOTSPOT_CHARGES_DETAILS($hotspot_ID, 'hotspot_adult_entry_cost');
$hotspot_child_entry_cost = getHOTSPOT_CHARGES_DETAILS($hotspot_ID, 'hotspot_child_entry_cost');
$hotspot_infant_entry_cost = getHOTSPOT_CHARGES_DETAILS($hotspot_ID, 'hotspot_infant_entry_cost');
$hotspot_foreign_adult_entry_cost = getHOTSPOT_CHARGES_DETAILS($hotspot_ID, 'hotspot_foreign_adult_entry_cost');
$hotspot_foreign_child_entry_cost = getHOTSPOT_CHARGES_DETAILS($hotspot_ID, 'hotspot_foreign_child_entry_cost');
$hotspot_foreign_infant_entry_cost = getHOTSPOT_CHARGES_DETAILS($hotspot_ID, 'hotspot_foreign_infant_entry_cost');

if ($nationality != 101) :
$total_adult_cost = $total_adult * $hotspot_foreign_adult_entry_cost;
$total_child_cost = $total_children * $hotspot_foreign_child_entry_cost;
$total_infant_cost = $total_infants * $hotspot_foreign_infant_entry_cost;

$hotspot_amout = $total_adult_cost + $total_child_cost + $total_infant_cost;
else :
$total_adult_cost = $total_adult * $hotspot_adult_entry_cost;
$total_child_cost = $total_children * $hotspot_child_entry_cost;
$total_infant_cost = $total_infants * $hotspot_infant_entry_cost;

$hotspot_amout = $total_adult_cost + $total_child_cost + $total_infant_cost;
endif;
endif;

$check_hotspot_travel_already_added_the_itineary_plan = sqlQUERY_LABEL("SELECT `route_hotspot_ID` FROM `dvi_itinerary_route_hotspot_details` WHERE `deleted` = '0' and `status` = '1' and `itinerary_plan_ID` = '$itinerary_plan_ID' AND `itinerary_route_ID` = '$itinerary_route_ID' and `hotspot_ID` = '$hotspot_ID' and `item_type`='3'") or die("#1-UNABLE_TO_COLLECT_ITINEARY_HOTSPOT_LIST:" . sqlERROR_LABEL());
$check_hotspot_travel_already_added_num_rows_count = sqlNUMOFROW_LABEL($check_hotspot_travel_already_added_the_itineary_plan);

$check_hotspot_siteseeing_already_added_the_itineary_plan = sqlQUERY_LABEL("SELECT `route_hotspot_ID` FROM `dvi_itinerary_route_hotspot_details` WHERE `deleted` = '0' and `status` = '1' and `itinerary_plan_ID` = '$itinerary_plan_ID' AND `itinerary_route_ID` = '$itinerary_route_ID' and `hotspot_ID` = '$hotspot_ID' and `item_type`='4'") or die("#1-UNABLE_TO_COLLECT_ITINEARY_HOTSPOT_LIST:" . sqlERROR_LABEL());
$check_hotspot_siteseeing_already_added_num_rows_count = sqlNUMOFROW_LABEL($check_hotspot_siteseeing_already_added_the_itineary_plan);

if ($check_hotspot_travel_already_added_num_rows_count == 0 && $check_hotspot_siteseeing_already_added_num_rows_count == 0) :
//ASSIGN THE HOTSPOT ORDERS
$hotspot_order++;
$route_hotspot_traveling_arrFields = array('`itinerary_plan_ID`', '`itinerary_route_ID`', '`item_type`', '`hotspot_order`', '`hotspot_ID`', '`hotspot_traveling_time`', '`hotspot_travelling_distance`', '`hotspot_start_time`', '`hotspot_end_time`', '`createdby`', '`status`');
$route_hotspot_traveling_arrValues = array("$itinerary_plan_ID", "$itinerary_route_ID", "3", "$hotspot_order", "$hotspot_ID", "$duration_formatted", "$hotspot_travelling_distance", "$hotspot_siteseeing_travel_start_time", "$hotspot_siteseeing_travel_end_time", "$logged_user_id", "1");

//INSERT THE ITINEARY HOTSPOT SITE SEEING TRAVELING DATA
if (sqlACTIONS("INSERT", "dvi_itinerary_route_hotspot_details", $route_hotspot_traveling_arrFields, $route_hotspot_traveling_arrValues, '')) :

//UPDATE THE START TIME FOR THE NEXT HOTSPOT
$hotspot_siteseeing_start_time = $hotspot_siteseeing_travel_end_time;

//CONVERT THE DURATION TO SECONDS AND ADD IT TO THE START TIME
$hotspot_duration_seconds = strtotime("1970-01-01 $hotspot_duration UTC");
$hotspot_siteseeing_new_end_time = strtotime($hotspot_siteseeing_start_time) + $hotspot_duration_seconds;

//CONVERT THE NEW TIME TO {hotspot_siteseeing_end_time} H:i:s FORMAT
$hotspot_siteseeing_end_time = date('H:i:s', $hotspot_siteseeing_new_end_time);

$route_hotspot_arrFields = array('`itinerary_plan_ID`', '`itinerary_route_ID`', '`item_type`', '`hotspot_order`', '`hotspot_ID`', '`hotspot_adult_entry_cost`', '`hotspot_child_entry_cost`', '`hotspot_infant_entry_cost`', '`hotspot_foreign_adult_entry_cost`', '`hotspot_foreign_child_entry_cost`', '`hotspot_foreign_infant_entry_cost`', '`hotspot_amout`', '`hotspot_traveling_time`', '`hotspot_start_time`', '`hotspot_end_time`', '`createdby`', '`status`');
$route_hotspot_arrValues = array("$itinerary_plan_ID", "$itinerary_route_ID", "4", "$hotspot_order", "$hotspot_ID", "$hotspot_adult_entry_cost", "$hotspot_child_entry_cost", "$hotspot_infant_entry_cost", "$hotspot_foreign_adult_entry_cost", "$hotspot_foreign_child_entry_cost", "$hotspot_foreign_infant_entry_cost", "$hotspot_amout", "$hotspot_duration", "$hotspot_siteseeing_start_time", "$hotspot_siteseeing_end_time", "$logged_user_id", "1");

//INSERT THE ITINEARY HOTSPOT SITE SEEING PLACE DATA
if (sqlACTIONS("INSERT", "dvi_itinerary_route_hotspot_details", $route_hotspot_arrFields, $route_hotspot_arrValues, '')) :

$hotspot_siteseeing_travel_start_time = $hotspot_siteseeing_end_time;
$staring_location_latitude = $hotspot_latitude;
$staring_location_longtitude = $hotspot_longitude;

endif;

endif;
else :

while ($fetch_itineary_hotspot_travel_data = sqlFETCHARRAY_LABEL($check_hotspot_travel_already_added_the_itineary_plan)) :
$route_hotspot_ID = $fetch_itineary_hotspot_travel_data['route_hotspot_ID'];
endwhile;

//ASSIGN THE HOTSPOT ORDERS
$hotspot_order++;
$route_hotspot_traveling_arrFields = array('`itinerary_plan_ID`', '`itinerary_route_ID`', '`item_type`', '`hotspot_order`', '`hotspot_ID`', '`hotspot_traveling_time`', '`hotspot_travelling_distance`', '`hotspot_start_time`', '`hotspot_end_time`', '`createdby`', '`status`');
$route_hotspot_traveling_arrValues = array("$itinerary_plan_ID", "$itinerary_route_ID", "3", "$hotspot_order", "$hotspot_ID", "$duration_formatted", "$hotspot_travelling_distance", "$hotspot_siteseeing_travel_start_time", "$hotspot_siteseeing_travel_end_time", "$logged_user_id", "1");
$travel_sqlwhere = " `itinerary_plan_ID` = '$itinerary_plan_ID' AND `itinerary_route_ID` = '$itinerary_route_ID' AND `hotspot_ID` = '$hotspot_ID' AND `route_hotspot_ID` = '$route_hotspot_ID' and `item_type` = '3' ";

//UPDATE THE ITINEARY HOTSPOT SITE SEEING TRAVELING DATA
if (sqlACTIONS("UPDATE", "dvi_itinerary_route_hotspot_details", $route_hotspot_traveling_arrFields, $route_hotspot_traveling_arrValues, $travel_sqlwhere)) :

//UPDATE THE START TIME FOR THE NEXT HOTSPOT
$hotspot_siteseeing_start_time = $hotspot_siteseeing_travel_end_time;

//CONVERT THE DURATION TO SECONDS AND ADD IT TO THE START TIME
$hotspot_duration_seconds = strtotime("1970-01-01 $hotspot_duration UTC");
$hotspot_siteseeing_new_end_time = strtotime($hotspot_siteseeing_start_time) + $hotspot_duration_seconds;

//CONVERT THE NEW TIME TO {hotspot_siteseeing_end_time} H:i:s FORMAT
$hotspot_siteseeing_end_time = date('H:i:s', $hotspot_siteseeing_new_end_time);

while ($fetch_itineary_hotspot_siteseeing_data = sqlFETCHARRAY_LABEL($check_hotspot_siteseeing_already_added_the_itineary_plan)) :
$route_hotspot_ID = $fetch_itineary_hotspot_siteseeing_data['route_hotspot_ID'];
endwhile;

$route_hotspot_arrFields = array('`itinerary_plan_ID`', '`itinerary_route_ID`', '`item_type`', '`hotspot_order`', '`hotspot_ID`', '`hotspot_adult_entry_cost`', '`hotspot_child_entry_cost`', '`hotspot_infant_entry_cost`', '`hotspot_foreign_adult_entry_cost`', '`hotspot_foreign_child_entry_cost`', '`hotspot_foreign_infant_entry_cost`', '`hotspot_amout`', '`hotspot_traveling_time`', '`hotspot_start_time`', '`hotspot_end_time`', '`createdby`', '`status`');
$route_hotspot_arrValues = array("$itinerary_plan_ID", "$itinerary_route_ID", "4", "$hotspot_order", "$hotspot_ID", "$hotspot_adult_entry_cost", "$hotspot_child_entry_cost", "$hotspot_infant_entry_cost", "$hotspot_foreign_adult_entry_cost", "$hotspot_foreign_child_entry_cost", "$hotspot_foreign_infant_entry_cost", "$hotspot_amout", "$hotspot_duration", "$hotspot_siteseeing_start_time", "$hotspot_siteseeing_end_time", "$logged_user_id", "1");
$siteseeing_sqlwhere = " `itinerary_plan_ID` = '$itinerary_plan_ID' AND `itinerary_route_ID` = '$itinerary_route_ID' AND `hotspot_ID` = '$hotspot_ID' AND `route_hotspot_ID` = '$route_hotspot_ID' and `item_type` = '4' ";

//INSERT THE ITINEARY HOTSPOT SITE SEEING PLACE DATA
if (sqlACTIONS("UPDATE", "dvi_itinerary_route_hotspot_details", $route_hotspot_arrFields, $route_hotspot_arrValues, $siteseeing_sqlwhere)) :

$hotspot_siteseeing_travel_start_time = $hotspot_siteseeing_end_time;
$staring_location_latitude = $hotspot_latitude;
$staring_location_longtitude = $hotspot_longitude;
// Update the previous hotspot location for the next iteration
$previous_hotspot_location = $hotspot_location;
endif;

endif;
endif;
endif;
endforeach;
#RETRIVE HOTSPOT DATA BASED ON THE LOCATION LOCATION NAME AND VIA ROUTE
echo "SELECT HOTSPOT_PLACE.`hotspot_ID`, HOTSPOT_PLACE.`hotspot_name`, HOTSPOT_PLACE.`hotspot_description`,
HOTSPOT_PLACE.`hotspot_address`, HOTSPOT_PLACE.`hotspot_location`, HOTSPOT_PLACE.`hotspot_latitude`, HOTSPOT_PLACE.`hotspot_longitude`, HOTSPOT_PLACE.`hotspot_duration`, HOTSPOT_PLACE.`hotspot_priority` FROM `dvi_hotspot_place` HOTSPOT_PLACE WHERE HOTSPOT_PLACE.`deleted` = '0' AND HOTSPOT_PLACE.`status` = '1' AND ({$filter_location_name} HOTSPOT_PLACE.`hotspot_location` LIKE '%$next_visiting_name%' {$add_filter_via_route_location}) AND HOTSPOT_PLACE.`hotspot_priority` != '0' GROUP BY HOTSPOT_PLACE.`hotspot_ID`";
echo "<br>";

$select_hotspot_details_data = sqlQUERY_LABEL("SELECT HOTSPOT_PLACE.`hotspot_ID`, HOTSPOT_PLACE.`hotspot_name`, HOTSPOT_PLACE.`hotspot_description`,
HOTSPOT_PLACE.`hotspot_address`, HOTSPOT_PLACE.`hotspot_location`, HOTSPOT_PLACE.`hotspot_latitude`, HOTSPOT_PLACE.`hotspot_longitude`, HOTSPOT_PLACE.`hotspot_duration`, HOTSPOT_PLACE.`hotspot_priority` FROM `dvi_hotspot_place` HOTSPOT_PLACE WHERE HOTSPOT_PLACE.`deleted` = '0' AND HOTSPOT_PLACE.`status` = '1' AND ({$filter_location_name} HOTSPOT_PLACE.`hotspot_location` LIKE '%$next_visiting_name%' {$add_filter_via_route_location}) AND HOTSPOT_PLACE.`hotspot_priority` != '0' GROUP BY HOTSPOT_PLACE.`hotspot_ID`") or die("#1-UNABLE_TO_COLLECT_HOTSPOT_PLACE_LIST:" . sqlERROR_LABEL());

$select_hotspot_details_num_rows_count = sqlNUMOFROW_LABEL($select_hotspot_details_data);

// Initialize variables for categorization
$all_hotspots = [];

if ($select_hotspot_details_num_rows_count > 0) :
while ($fetch_hotspot_data = sqlFETCHARRAY_LABEL($select_hotspot_details_data)) :
// Collect hotspot details
$hotspot_ID = $fetch_hotspot_data['hotspot_ID'];
$hotspot_name = $fetch_hotspot_data['hotspot_name'];
$hotspot_description = $fetch_hotspot_data['hotspot_description'];
$hotspot_location = $fetch_hotspot_data['hotspot_location'];
$hotspot_latitude = $fetch_hotspot_data['hotspot_latitude'];
$hotspot_longitude = $fetch_hotspot_data['hotspot_longitude'];
$hotspot_duration = $fetch_hotspot_data['hotspot_duration'];
$hotspot_priority = $fetch_hotspot_data['hotspot_priority'];

// Now fetch the operating hours for the current day
$select_hotspot_timing_data = sqlQUERY_LABEL("SELECT `hotspot_start_time`, `hotspot_end_time`, `hotspot_closed`, `hotspot_open_all_time` FROM `dvi_hotspot_timing` WHERE `hotspot_ID` = '$hotspot_ID' AND `hotspot_timing_day` = '$dayOfWeekNumeric' AND `deleted` = '0' AND `status` = '1'") or die("#2-UNABLE_TO_COLLECT_HOTSPOT_TIMING_LIST:" . sqlERROR_LABEL());

// If there are no timings for this hotspot on this day, continue to next hotspot
if (sqlNUMOFROW_LABEL($select_hotspot_timing_data) == 0) :
continue;
endif;

$hotspot_timings = [];

// Loop through all available timing rows for the hotspot
while ($hotspot_timing_data = sqlFETCHARRAY_LABEL($select_hotspot_timing_data)) :
$hotspot_start_time = $hotspot_timing_data['hotspot_start_time'];
$hotspot_end_time = $hotspot_timing_data['hotspot_end_time'];
$hotspot_closed = $hotspot_timing_data['hotspot_closed'];
$hotspot_open_all_time = $hotspot_timing_data['hotspot_open_all_time'];

// If the hotspot is closed on this entry, skip it
if ($hotspot_closed == 1) :
continue;
endif;

// If the hotspot is open all the time, set it to 24 hours
if ($hotspot_open_all_time == 1) :
$hotspot_start_time = '00:00:00';
$hotspot_end_time = '23:59:59';
else :
// Convert start and end times to timestamps
$hotspot_start_time = strtotime($hotspot_start_time);
$hotspot_end_time = strtotime($hotspot_end_time);
endif;

// Store the timings in an array
$hotspot_timings[] = [
'hotspot_start_time' => $hotspot_start_time,
'hotspot_end_time' => $hotspot_end_time
];
endwhile;

// Store hotspot details along with the timing information
$hotspot_details = [
'hotspot_ID' => $hotspot_ID,
'hotspot_name' => $hotspot_name,
'hotspot_description' => $hotspot_description,
'hotspot_location' => $hotspot_location,
'hotspot_latitude' => $hotspot_latitude,
'hotspot_longitude' => $hotspot_longitude,
'hotspot_duration' => $hotspot_duration,
'hotspot_priority' => $hotspot_priority,
'hotspot_timings' => $hotspot_timings // multiple timing slots
];

$all_hotspots[] = $hotspot_details;
endwhile;

print_r($all_hotspots);
echo "<br>";

// Sort all hotspots by priority and distance (if needed)
usort($all_hotspots, function($a, $b) {
if ($a['hotspot_priority'] == 0 && $b['hotspot_priority'] != 0) :
return 1;
elseif ($a['hotspot_priority'] != 0 && $b['hotspot_priority'] == 0) :
return -1;
elseif ($a['hotspot_priority'] == $b['hotspot_priority']) :
return $a['hotspot_distance'] - $b['hotspot_distance'];
endif;
return $a['hotspot_priority'] - $b['hotspot_priority'];
});

// DELETE THE PREVIOUSLY ADDED HOTSPOTS
$delete_hotspots_sqlwhere = " `itinerary_plan_ID` = '$itinerary_plan_ID' AND `itinerary_route_ID` = '$itinerary_route_ID' AND `item_type` IN ('3','4') ";
sqlACTIONS("DELETE", "dvi_itinerary_route_hotspot_details", '', '', $delete_hotspots_sqlwhere);

$delete_hotspots_parking_charge_sqlwhere = " `itinerary_plan_ID` = '$itinerary_plan_ID' AND `itinerary_route_ID` = '$itinerary_route_ID' ";
sqlACTIONS("DELETE", "dvi_itinerary_route_hotspot_parking_charge", '', '', $delete_hotspots_parking_charge_sqlwhere);

// Iterate through the hotspots and try to maximize visits
$current_time = strtotime($hotspot_siteseeing_travel_start_time); // Start from the itinerary start time
$cutoff_time = strtotime('20:00:00'); // Set cutoff time for the day

foreach ($all_hotspots as $hotspot) :
// Skip closed hotspots (already handled above)
$can_visit = false;

// Check each timing entry for the hotspot
foreach ($hotspot['hotspot_timings'] as $timing) :
$hotspot_opening_time = $timing['hotspot_start_time'];
$hotspot_closing_time = $timing['hotspot_end_time'];

// Check if the current time fits within the timing slot
if ($current_time >= $hotspot_opening_time &&
$current_time + $hotspot['hotspot_duration'] <= $hotspot_closing_time &&
    $current_time < $cutoff_time) :
    $can_visit=true;
    break; // Exit the loop once a valid time slot is found
    endif;
    endforeach;

    if ($can_visit) :
    // Include the hotspot in the itinerary
    includeHotspotInItinerary(
    $hotspot,
    $itinerary_plan_ID,
    $itinerary_route_ID,
    $hotspot_order,
    $logged_user_id,
    $entry_ticket_required,
    $total_adult,
    $total_children,
    $total_infants,
    $nationality,
    $hotspot_siteseeing_travel_start_time,
    $staring_location_latitude,
    $staring_location_longtitude,
    $route_end_time,
    $dayOfWeekNumeric
    );

    // Update the current time after visiting the hotspot
    $current_time +=$hotspot['hotspot_duration'];

    // Stop if the cutoff time is reached
    if ($current_time>= $cutoff_time) :
    break;
    endif;
    endif;
    endforeach;
    endif;
<?php

$select_hotspot_details_data = sqlQUERY_LABEL("SELECT HOTSPOT_PLACE.`hotspot_ID`, HOTSPOT_PLACE.`hotspot_name`, HOTSPOT_PLACE.`hotspot_description`, HOTSPOT_PLACE.`hotspot_address`, HOTSPOT_PLACE.`hotspot_location`, HOTSPOT_PLACE.`hotspot_latitude`, HOTSPOT_PLACE.`hotspot_longitude`, HOTSPOT_PLACE.`hotspot_duration`,HOTSPOT_PLACE.`hotspot_priority` FROM `dvi_hotspot_place` HOTSPOT_PLACE LEFT JOIN `dvi_hotspot_timing` HOTSPOT_TIMING ON HOTSPOT_TIMING.`hotspot_ID` = HOTSPOT_PLACE.`hotspot_ID` WHERE HOTSPOT_PLACE.`deleted` = '0' AND HOTSPOT_PLACE.`status` = '1' AND HOTSPOT_TIMING.`hotspot_timing_day` = '$dayOfWeekNumeric' AND ({$filter_location_name} HOTSPOT_PLACE.`hotspot_location` LIKE '%$next_visiting_name%' {$add_filter_via_route_location}) AND HOTSPOT_PLACE.`hotspot_priority` != '0' GROUP BY HOTSPOT_PLACE.`hotspot_ID`") or die("#1-UNABLE_TO_COLLECT_HOTSPOT_PLACE_LIST:" . sqlERROR_LABEL());
$select_hotspot_details_num_rows_count = sqlNUMOFROW_LABEL($select_hotspot_details_data);

// Initialize variables for categorization
$source_location_hotspots = [];
$via_route_hotspots = [];
$destination_hotspots = [];

if ($select_hotspot_details_num_rows_count > 0):
    while ($fetch_hotspot_data = sqlFETCHARRAY_LABEL($select_hotspot_details_data)):
        // Proceed with adding the hotspot to the itinerary for the current day
        $hotspot_ID = $fetch_hotspot_data['hotspot_ID'];
        $hotspot_name = $fetch_hotspot_data['hotspot_name'];
        $hotspot_description = $fetch_hotspot_data['hotspot_description'];
        $hotspot_address = $fetch_hotspot_data['hotspot_address'];
        $hotspot_location = $fetch_hotspot_data['hotspot_location'];
        $hotspot_latitude = $fetch_hotspot_data['hotspot_latitude'];
        $hotspot_longitude = $fetch_hotspot_data['hotspot_longitude'];
        $hotspot_duration = $fetch_hotspot_data['hotspot_duration'];
        $hotspot_priority = $fetch_hotspot_data['hotspot_priority'];

        // Determine the travel location type
        $travel_location_type = getTravelLocationType($previous_hotspot_location, $hotspot_location);

        // Calculate the distance and duration from the starting location
        $result = calculateDistanceAndDuration($staring_location_latitude, $staring_location_longtitude, $hotspot_latitude, $hotspot_longitude, $travel_location_type);
        $get_hotspot_travelling_distance = number_format($result['distance'], 2, '.', '');

        // Categorize hotspots based on location type
        $hotspot_details = [
            'hotspot_ID' => $hotspot_ID,
            'hotspot_siteseeing_travel_start_time' => $hotspot_siteseeing_travel_start_time,
            'hotspot_name' => $hotspot_name,
            'hotspot_duration' => $hotspot_duration,
            'hotspot_latitude' => $hotspot_latitude,
            'hotspot_longitude' => $hotspot_longitude,
            'hotspot_distance' => $get_hotspot_travelling_distance,
            'hotspot_location' => $hotspot_location,
            'hotspot_priority' => $hotspot_priority
        ];

        $source_match = containsLocation($hotspot_location, $location_name);
        $destination_match = containsLocation($hotspot_location, $next_visiting_name);

        if ($source_match) :
            $source_location_hotspots[] = $hotspot_details;
        endif;

        if ($destination_match) :
            $destination_hotspots[] = $hotspot_details;
        endif;

        if (!$source_match && !$destination_match) :
            $via_route_hotspots[] = $hotspot_details;
        endif;
    endwhile;

    if ($selected_DIRECT_DESTINATION_VISIT_CHECK == 1) :
        usort($destination_hotspots, function ($a, $b) {
            // Adjust priority order to prioritize 1, 2, 3, 4 and put 0 at the end
            if ($a['hotspot_priority'] == 0 && $b['hotspot_priority'] != 0) {
                return 1;
            } elseif ($a['hotspot_priority'] != 0 && $b['hotspot_priority'] == 0) {
                return -1;
            } elseif ($a['hotspot_priority'] == $b['hotspot_priority']) {
                return $a['hotspot_distance'] - $b['hotspot_distance'];
            }
            return $a['hotspot_priority'] - $b['hotspot_priority'];
        });
    else:
        // Sort hotspots by distance and priority
        usort($source_location_hotspots, function ($a, $b) {
            // Adjust priority order to prioritize 1, 2, 3, 4 and put 0 at the end
            if ($a['hotspot_priority'] == 0 && $b['hotspot_priority'] != 0) {
                return 1;
            } elseif ($a['hotspot_priority'] != 0 && $b['hotspot_priority'] == 0) {
                return -1;
            } elseif ($a['hotspot_priority'] == $b['hotspot_priority']) {
                return $a['hotspot_distance'] - $b['hotspot_distance'];
            }
            return $a['hotspot_priority'] - $b['hotspot_priority'];
        });

        usort($via_route_hotspots, function ($a, $b) {
            // Adjust priority order to prioritize 1, 2, 3, 4 and put 0 at the end
            if ($a['hotspot_priority'] == 0 && $b['hotspot_priority'] != 0) {
                return 1;
            } elseif ($a['hotspot_priority'] != 0 && $b['hotspot_priority'] == 0) {
                return -1;
            } elseif ($a['hotspot_priority'] == $b['hotspot_priority']) {
                return $a['hotspot_distance'] - $b['hotspot_distance'];
            }
            return $a['hotspot_priority'] - $b['hotspot_priority'];
        });

        usort($destination_hotspots, function ($a, $b) {
            // Adjust priority order to prioritize 1, 2, 3, 4 and put 0 at the end
            if ($a['hotspot_priority'] == 0 && $b['hotspot_priority'] != 0) {
                return 1;
            } elseif ($a['hotspot_priority'] != 0 && $b['hotspot_priority'] == 0) {
                return -1;
            } elseif ($a['hotspot_priority'] == $b['hotspot_priority']) {
                return $a['hotspot_distance'] - $b['hotspot_distance'];
            }
            return $a['hotspot_priority'] - $b['hotspot_priority'];
        });
    endif;

    // DELETE THE PREVIOUSLY ADDED ALL THE HOTSPOTS
    $delete_hotspots_sqlwhere = " `itinerary_plan_ID` = '$itinerary_plan_ID' AND `itinerary_route_ID` = '$itinerary_route_ID' AND `item_type` IN ('3','4') ";
    if (sqlACTIONS("DELETE", "dvi_itinerary_route_hotspot_details", '', '', $delete_hotspots_sqlwhere)):
    endif;

    // DELETE THE PREVIOUSLY ADDED ALL THE HOTSPOTS PARKING CHARGES
    $delete_hotspots_parking_charge_sqlwhere = " `itinerary_plan_ID` = '$itinerary_plan_ID' AND `itinerary_route_ID` = '$itinerary_route_ID' ";
    if (sqlACTIONS("DELETE", "dvi_itinerary_route_hotspot_parking_charge", '', '', $delete_hotspots_parking_charge_sqlwhere)):
    endif;

    if ($selected_DIRECT_DESTINATION_VISIT_CHECK == 1) :
        // **PROCESS DESTINATION HOTSPOTS UP TO 08:00 PM**
        $cutoff_time = '20:00:00';
        foreach ($destination_hotspots as $hotspot):
            if (strtotime($hotspot_siteseeing_travel_start_time) >= strtotime($cutoff_time)) :
                break; // Stop processing if past 08:00 PM
            endif;
            // Call the includeHotspotInItinerary function for processing
            includeHotspotInItinerary($hotspot, $itinerary_plan_ID, $itinerary_route_ID, $hotspot_order, $logged_user_id, $entry_ticket_required, $total_adult, $total_children, $total_infants, $nationality, $hotspot_siteseeing_travel_start_time, $staring_location_latitude, $staring_location_longtitude, $route_end_time, $dayOfWeekNumeric);
        endforeach;
    else:
        // **PROCESS SOURCE AND VIA ROUTE HOTSPOTS UP TO 12:00 PM**
        foreach ($source_location_hotspots as $hotspot):
            // Call the includeHotspotInItinerary function for processing
            includeHotspotInItinerary($hotspot, $itinerary_plan_ID, $itinerary_route_ID, $hotspot_order, $logged_user_id, $entry_ticket_required, $total_adult, $total_children, $total_infants, $nationality, $hotspot_siteseeing_travel_start_time, $staring_location_latitude, $staring_location_longtitude, $route_end_time, $dayOfWeekNumeric);

            // Check if the cutoff time has been reached
            if (strtotime($hotspot_siteseeing_travel_start_time) >= strtotime($cutoff_time)):
                break;
            endif;
        endforeach;

        // **PROCESS VIA ROUTE HOTSPOTS UP TO 12:00 PM**
        if (!empty($via_route_hotspots)) :
            foreach ($via_route_hotspots as $hotspot):
                // Call the includeHotspotInItinerary function for processing
                includeHotspotInItinerary($hotspot, $itinerary_plan_ID, $itinerary_route_ID, $hotspot_order, $logged_user_id, $entry_ticket_required, $total_adult, $total_children, $total_infants, $nationality, $hotspot_siteseeing_travel_start_time, $staring_location_latitude, $staring_location_longtitude, $route_end_time, $dayOfWeekNumeric);

                // Check if the cutoff time has been reached
                if (strtotime($hotspot_siteseeing_travel_start_time) >= strtotime($cutoff_time)):
                    break;
                endif;
            endforeach;
        endif;

        // **PROCESS DESTINATION HOTSPOTS AFTER 12:00 PM**
        if (strtotime($hotspot_siteseeing_travel_start_time) >= strtotime($cutoff_time)):
            foreach ($destination_hotspots as $hotspot):
                // Call the includeHotspotInItinerary function for processing
                includeHotspotInItinerary($hotspot, $itinerary_plan_ID, $itinerary_route_ID, $hotspot_order, $logged_user_id, $entry_ticket_required, $total_adult, $total_children, $total_infants, $nationality, $hotspot_siteseeing_travel_start_time, $staring_location_latitude, $staring_location_longtitude, $route_end_time, $dayOfWeekNumeric);
            endforeach;
        endif;
    endif;
endif;

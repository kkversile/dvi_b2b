<?php
/*
* JACKUS - An In-house Framework for TDS Apps
*
* Author: Touchmark Descience Private Limited. 
* https://touchmarkdes.com
* Version 4.0.1
* Copyright (c) 2010-2023 Touchmark Descience Pvt Ltd
*/

include_once('../jackus.php');

if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) : //CHECK AJAX REQUEST

    if ($_GET['type'] == 'show_form') :

        $itinerary_plan_id = $_POST['_itinerary_plan_ID'];

        $route_perday_km = getROUTECONFIGURATION('route_perday_km');

        $select_itineary_vehicle_details = sqlQUERY_LABEL("SELECT  `vehicle_count`, `vehicle_type_id` FROM `dvi_itinerary_plan_vehicle_details`  WHERE `itinerary_plan_id` = '$itinerary_plan_id' AND  `status` = '1' and `deleted` = '0' ") or die("#1-UNABLE_TO_COLLECT_DETAILS:" . sqlERROR_LABEL());

        $total_no_of_vehicle_selected = sqlNUMOFROW_LABEL($select_itineary_vehicle_details);

        if ($total_no_of_vehicle_selected > 0) :
            while ($fetch_vehicle_data = sqlFETCHARRAY_LABEL($select_itineary_vehicle_details)) :

                $vehicletypeid = $fetch_vehicle_data['vehicle_type_id'];
                $vehicletypetitle = getVEHICLETYPE($vehicletypeid, 'get_vehicle_type_title');
                $vehicle_count = $fetch_vehicle_data['vehicle_count'];

                $select_itineary_route_plan_locations_wise_vehicle_details = sqlQUERY_LABEL("SELECT VEHICLE.`vehicle_location_id`, VEHICLE.`registration_number`, VEHICLE.`vendor_id`, VEHICLE.`vehicle_id`, VEHICLE.`vehicle_type_id`, VEHICLE.`vendor_branch_id`, ROUTE_DETAILS.`location_id`, STORED_LOCATION.`source_location_lattitude`, STORED_LOCATION.`source_location_longitude`, STORED_LOCATION.`destination_location_lattitude`, STORED_LOCATION.`destination_location_longitude`, STORED_VIA_ROUTE.`via_route_location_lattitude`, STORED_VIA_ROUTE.`via_route_location_longitude`, (6371 * acos(cos(radians(STORED_LOCATION.`source_location_lattitude`)) * cos(radians(VEHICLE_LOCATION.`source_location_lattitude`)) * cos(radians(VEHICLE_LOCATION.`source_location_longitude`) - radians(STORED_LOCATION.`source_location_longitude`)) + sin(radians(STORED_LOCATION.`source_location_lattitude`)) * sin(radians(VEHICLE_LOCATION.`source_location_lattitude`)))) AS distance_from_source, (6371 * acos(cos(radians(STORED_LOCATION.`destination_location_lattitude`)) * cos(radians(VEHICLE_LOCATION.`source_location_lattitude`)) * cos(radians(VEHICLE_LOCATION.`source_location_longitude`) - radians(STORED_LOCATION.`destination_location_longitude`)) + sin(radians(STORED_LOCATION.`destination_location_lattitude`)) * sin(radians(VEHICLE_LOCATION.source_location_lattitude)))) AS distance_from_destination, (6371 * acos(cos(radians(STORED_VIA_ROUTE.`via_route_location_lattitude`)) * cos(radians(VEHICLE_LOCATION.`source_location_lattitude`)) * cos(radians(VEHICLE_LOCATION.`source_location_longitude`) - radians(STORED_VIA_ROUTE.`via_route_location_longitude`)) + sin(radians(STORED_VIA_ROUTE.`via_route_location_lattitude`)) * sin(radians(VEHICLE_LOCATION.`source_location_lattitude`)))) AS `distance_from_via_route` FROM `dvi_itinerary_route_details` AS ROUTE_DETAILS LEFT JOIN `dvi_stored_locations` AS STORED_LOCATION ON STORED_LOCATION.`location_ID` = ROUTE_DETAILS.`location_id` LEFT JOIN `dvi_stored_location_via_routes` AS STORED_VIA_ROUTE ON STORED_VIA_ROUTE.`location_id` = ROUTE_DETAILS.`location_id` LEFT JOIN dvi_vehicle AS VEHICLE ON VEHICLE.`vehicle_location_id` = ROUTE_DETAILS.`location_id` LEFT JOIN `dvi_stored_locations` AS VEHICLE_LOCATION ON VEHICLE_LOCATION.`location_ID` = VEHICLE.`vehicle_location_id` WHERE ROUTE_DETAILS.`itinerary_plan_ID` = '$itinerary_plan_ID' GROUP BY VEHICLE.`vendor_id`,VEHICLE.`vendor_branch_id` HAVING (distance_from_source <= 20 OR distance_from_destination <= 20 OR (STORED_VIA_ROUTE.`via_route_location_lattitude` IS NOT NULL AND distance_from_via_route <= 20))") or die("#1-UNABLE_TO_COLLECT_ITINEARY_ROUTE_LOCATION_LIST:" . sqlERROR_LABEL());
                $location_ids_string = "";
                if (sqlNUMOFROW_LABEL($select_itineary_route_plan_locations_wise_vehicle_details) > 0) :
                    while ($fetch_itineary_route_locations = sqlFETCHARRAY_LABEL($select_itineary_route_plan_locations_wise_vehicle_details)) :
                        $location_ids = $fetch_itineary_route_locations['location_id'];
                        if (!empty($location_ids_string)) {
                            $location_ids_string .= ",";
                        }
                        $location_ids_string .= $location_ids;
                    endwhile;
                endif;

                //SELECT VENDOR AND VEHICLE WITH LOWEST PRICE
                $select_itineary_vehicle_cost_calculation = sqlQUERY_LABEL(
                    "SELECT VEHICLE_TYPES.`vehicle_type_id`, VEHICLE_TYPES.`driver_batta`, VEHICLE_TYPES.`food_cost`, VEHICLE_TYPES.`accomodation_cost`, VEHICLE_TYPES.`extra_cost`, VEHICLE_TYPES.`driver_early_morning_charges`, VEHICLE_TYPES.`driver_evening_charges`,VEHICLE.`vehicle_type_id`,VEHICLE.`vehicle_id`, VEHICLE.`vendor_id`,VEHICLE.`vehicle_location_id`, VEHICLE.`vendor_branch_id`, VEHICLE.`registration_number`, VEHICLE.`vehicle_fc_expiry_date`, VEHICLE.`insurance_end_date`, VEHICLE.`owner_city`,VEHICLE.`extra_km_charge` FROM `dvi_vehicle` VEHICLE LEFT JOIN `dvi_vendor_vehicle_types` VEHICLE_TYPES ON (VEHICLE.`vehicle_type_id` = VEHICLE_TYPES.`vendor_vehicle_type_ID` AND VEHICLE.`vendor_id`=VEHICLE_TYPES.`vendor_id`) WHERE VEHICLE.`vehicle_fc_expiry_date` >= CURRENT_DATE() AND VEHICLE.`insurance_end_date` >= CURRENT_DATE() AND VEHICLE.`status` = '1' and VEHICLE.`deleted` = '0' AND VEHICLE_TYPES.`vehicle_type_id`='$vehicletypeid' AND VEHICLE.`vehicle_location_id` IN ($location_ids_string) GROUP BY  VEHICLE.`vehicle_type_id`, VEHICLE.`vendor_branch_id`"
                ) or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());

                $total_no_of_select_vehicle_details = sqlNUMOFROW_LABEL($select_itineary_vehicle_cost_calculation);

                if ($total_no_of_select_vehicle_details > 0) :
                    $vendor_vehicle_count = 0;
                    while ($fetch_list_data = sqlFETCHARRAY_LABEL($select_itineary_vehicle_cost_calculation)) :
                        $vendor_vehicle_count++;

                        $vehicle_id = $fetch_list_data['vehicle_id'];
                        $vendor_id = $fetch_list_data['vendor_id'];
                        $vendor_branch_id = $fetch_list_data['vendor_branch_id'];
                        $vendor_branch_gst_type =  getBranchLIST($vendor_branch_id, 'branch_gst_type');
                        $branch_gst_percentage =  getBranchLIST($vendor_branch_id, 'branch_gst_percentage');
                        $registration_number = $fetch_list_data['registration_number'];
                        $state_code = substr($registration_number, 0, 2);
                        $owner_city = $fetch_list_data['owner_city'];
                        $vehicle_city_name = getCITYLIST('', $owner_city, 'city_label');
                        $vehicle_fc_expiry_date = $fetch_list_data['vehicle_fc_expiry_date'];
                        $insurance_end_date = $fetch_list_data['insurance_end_date'];

                        $vehicle_type_id = getVENDOR_VEHICLE_TYPES($vendor_id, $vehicletypeid, 'get_vendor_vehicle_type_ID');
                        $vehicle_state = substr($registration_number, 0, 2);
                        $vehicle_location_id = $fetch_list_data['vehicle_location_id'];
                        $extra_km_charge = $fetch_list_data['extra_km_charge'];

                        //DRIVER COST
                        $driver_batta = $fetch_list_data['driver_batta'];
                        $driver_accomodation_cost = $fetch_list_data['accomodation_cost'];
                        $driver_extra_cost = $fetch_list_data['extra_cost'];
                        $driver_food_cost = $fetch_list_data['food_cost'];
                        $driver_early_morning_charges = $fetch_list_data['driver_early_morning_charges'];
                        $driver_evening_charges = $fetch_list_data['driver_evening_charges'];

                        $driver_charges = $driver_batta +  $driver_accomodation_cost + $driver_extra_cost + $driver_food_cost;

                        $vehicle_orign = getSTOREDLOCATIONDETAILS($vehicle_location_id, 'SOURCE_LOCATION');
                        $vehicle_orign_location_latitude = getSTOREDLOCATIONDETAILS($vehicle_location_id, 'location_latitude');
                        $vehicle_orign_location_longtitude = getSTOREDLOCATIONDETAILS($vehicle_location_id, 'location_longtitude');

                        $select_vehicle_permit_state = sqlQUERY_LABEL("SELECT `permit_state_id`, `state_name`  FROM `dvi_permit_state` WHERE `state_code`='$state_code' AND `deleted`='0' AND `status`='1'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                        while ($fetch_vehicle_state = sqlFETCHARRAY_LABEL($select_vehicle_permit_state)) :
                            $vehicle_state_id = $fetch_vehicle_state['permit_state_id'];
                        endwhile;

                        $select_itineary_route_plan_info = sqlQUERY_LABEL("SELECT `itinerary_route_ID`, `location_id`, `location_name`, `itinerary_route_date`, `no_of_km`, `next_visiting_location` FROM `dvi_itinerary_route_details` WHERE `itinerary_plan_ID` = '$itinerary_plan_id' and `status` = '1' and `deleted` = '0' ORDER BY `itinerary_route_ID`") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());

                        $total_no_of_itineary_plan_details = sqlNUMOFROW_LABEL($select_itineary_route_plan_info);
                        if ($total_no_of_itineary_plan_details > 0) :

                            $overall_total_trip_cost = 0;
                            $overall_total_vehicle_gst_tax_amt = 0;
                            $overall_total_driver_charge = 0;
                            $overall_total_driver_gst_tax_amt = 0;
                            $overall_total_permit_cost = 0;
                            $overall_total_vehicle_parking_charge = 0;
                            $overall_total_vehicle_toll_charge = 0;
                            $route_count = 0;
                            $overall_total_extra_km_charge = 0;
                            $TOTAL_ALLOWED_KM = $route_perday_km * $total_no_of_itineary_plan_details;
                            $TOTAL_DISTANCE = 0;
                            $TOTAL_TIME_TAKEN = "00:00:00";

                            while ($fetch_itineary_route_data = sqlFETCHARRAY_LABEL($select_itineary_route_plan_info)) :
                                $route_count++;
                                $itinerary_route_ID = $fetch_itineary_route_data['itinerary_route_ID'];
                                $location_id = $fetch_itineary_route_data['location_id'];
                                $location_name = $fetch_itineary_route_data['location_name'];
                                $itinerary_route_date = dateformat_datepicker($fetch_itineary_route_data['itinerary_route_date']);
                                $no_of_km = $fetch_itineary_route_data['no_of_km'];
                                $next_visiting_location = $fetch_itineary_route_data['next_visiting_location'];
                                $day = date('j', strtotime($fetch_itineary_route_data['itinerary_route_date']));

                                $year = date('Y', strtotime($fetch_itineary_route_data['itinerary_route_date']));
                                $month = date('F', strtotime($fetch_itineary_route_data['itinerary_route_date']));

                                $location_latitude = getITINEARYROUTE_DETAILS($itinerary_plan_id, $itinerary_route_ID, 'location_latitude', $location_id);
                                $location_longtitude = getITINEARYROUTE_DETAILS($itinerary_plan_id, $itinerary_route_ID, 'location_longtitude', $location_id);

                                $next_visiting_location_latitude = getITINEARYROUTE_DETAILS($itinerary_plan_id, $itinerary_route_ID, 'next_visiting_location_latitude', $location_id);
                                $next_visiting_location_longitude = getITINEARYROUTE_DETAILS($itinerary_plan_id, $itinerary_route_ID, 'next_visiting_location_longitude', $location_id);

                                $source_location_city = getSTOREDLOCATIONDETAILS($location_id, 'SOURCE_CITY');



                                //VEHICLE CHARGE CALCULATION
                                $RUNNINGTIME = getSTOREDLOCATIONDETAILS($location_id, 'TOTAL_TRAVEL_TIME');
                                $RUNNING_TIME = sprintf('%02d:%02d:00', ...explode(':', $RUNNINGTIME));

                                $RUNNING_DISTANCE = getSTOREDLOCATIONDETAILS($location_id, 'TOTAL_DISTANCE');

                                $SIGHT_SEEING_TIME = getITINEARY_ROUTE_HOTSPOT_DETAILS('', $itinerary_plan_id, $itinerary_route_ID, 'SIGHT_SEEING_TIME');

                                $SIGHT_SEEING_DISTANCE =
                                    getITINEARY_ROUTE_HOTSPOT_DETAILS('', $itinerary_plan_id, $itinerary_route_ID, 'SIGHT_SEEING_DISTANCE');

                                //IF DAY 1 ADD PICKUP DIS AND TIME
                                if ($route_count == 1) :
                                    if ($vehicle_orign != $location_name) :

                                        $distance_from_vehicle_orign_to_pickup_point =  calculateDistanceAndDuration($vehicle_orign_location_latitude, $vehicle_orign_location_longtitude, $location_latitude, $location_longtitude);

                                        $pickup_distance = $distance_from_vehicle_orign_to_pickup_point['distance'];
                                        $pickup_duration = $distance_from_vehicle_orign_to_pickup_point['duration'];

                                        //FORMAT DURATION
                                        $parts = explode(' ', $pickup_duration);
                                        $hours = 0;
                                        $minutes = 0;

                                        if (count($parts) >= 2) {
                                            if (
                                                $parts[1] == 'hour' || $parts[1] == 'hours'
                                            ) {
                                                $hours = (int)$parts[0];
                                            }
                                            if (count($parts) >= 4 && ($parts[3] == 'min' || $parts[3] == 'mins')) {
                                                $minutes = (int)$parts[2];
                                            }
                                        }

                                        // Format the time as HH:MM:SS
                                        $formated_pickup_duration =  sprintf('%02d:%02d:00', $hours, $minutes);
                                    else :
                                        $pickup_distance = 0;
                                        $formated_pickup_duration = "00:00:00";
                                    endif;

                                    $TOTAL_RUNNING_KM
                                        = $RUNNING_DISTANCE + $pickup_distance;

                                    //TOTAL RUNNING TIME
                                    // Convert time strings to seconds
                                    $RUNNING_TIME_IN_SECONDS = strtotime($RUNNING_TIME);
                                    $PICKUP_TIME_INSECONDS = strtotime($formated_pickup_duration);

                                    // Add the seconds
                                    $totalSeconds = $RUNNING_TIME_IN_SECONDS + $PICKUP_TIME_INSECONDS;

                                    // Convert total seconds back to time format
                                    $TOTAL_RUNNING_TIME = gmdate('H:i:s', $totalSeconds);

                                else :
                                    $TOTAL_RUNNING_TIME = $RUNNING_TIME;

                                    $TOTAL_RUNNING_KM
                                        = $RUNNING_DISTANCE;
                                endif;

                                //if LAST DAY ADD DROP DIS AND TIME
                                if ($total_no_of_itineary_plan_details == $route_count) :

                                    if ($vehicle_orign != $next_visiting_location) :

                                        $distance_from_drop_point_to_vehicle_orign =  calculateDistanceAndDuration($vehicle_orign_location_latitude, $vehicle_orign_location_longtitude, $next_visiting_location_latitude, $next_visiting_location_longitude);

                                        $drop_distance = $distance_from_drop_point_to_vehicle_orign['distance'];
                                        $drop_duration = $distance_from_drop_point_to_vehicle_orign['duration'];

                                        //FORMAT DURATION
                                        $parts = explode(' ', $drop_duration);
                                        $hours = 0;
                                        $minutes = 0;

                                        if (count($parts) >= 2) {
                                            if (
                                                $parts[1] == 'hour' || $parts[1] == 'hours'
                                            ) {
                                                $hours = (int)$parts[0];
                                            }
                                            if (count($parts) >= 4 && ($parts[3] == 'min' || $parts[3] == 'mins')) {
                                                $minutes = (int)$parts[2];
                                            }
                                        }

                                        // Format the time as HH:MM:SS
                                        $formated_drop_duration =  sprintf('%02d:%02d:00', $hours, $minutes);
                                    else :
                                        $drop_distance = 0;
                                        $formated_drop_duration = "00:00:00";
                                    endif;

                                    $TOTAL_RUNNING_KM
                                        = $RUNNING_DISTANCE + $drop_distance;

                                    //TOTAL SIGHT SEEING TIME
                                    // Convert time strings to seconds
                                    $RUNNING_TIME_IN_SECONDS = strtotime($RUNNING_TIME) - strtotime('00:00:00');
                                    $PICKUP_TIME_IN_SECONDS = strtotime($formated_drop_duration) - strtotime('00:00:00');

                                    // Add the seconds
                                    $totalSeconds = $RUNNING_TIME_IN_SECONDS + $PICKUP_TIME_IN_SECONDS;

                                    // Convert total seconds back to time format
                                    $TOTAL_RUNNING_TIME = gmdate('H:i:s', $totalSeconds);

                                else :
                                    $TOTAL_RUNNING_TIME = $RUNNING_TIME;

                                    $TOTAL_RUNNING_KM
                                        = $RUNNING_DISTANCE;
                                endif;

                                $TOTAL_KM = $TOTAL_RUNNING_KM + $SIGHT_SEEING_DISTANCE;
                                $TOTAL_KM = ceil($TOTAL_KM);

                                //TOTAL TIME
                                // Convert time durations to seconds
                                $TOTAL_RUNNING_TIME_IN_SECONDS = strtotime($TOTAL_RUNNING_TIME) - strtotime('00:00:00');
                                $SIGHT_SEEING_TIME_IN_SECONDS = strtotime($SIGHT_SEEING_TIME) - strtotime('00:00:00');

                                $totalSeconds1 = $TOTAL_RUNNING_TIME_IN_SECONDS + $SIGHT_SEEING_TIME_IN_SECONDS;

                                $TOTAL_TIME = gmdate('H:i:s', $totalSeconds1);
                                // echo $TOTAL_TIME . "---" . $TOTAL_KM . "<br>";
                                // echo $vehicle_city_name . "---" . $source_location_city . "<br>";
                                //COST CALCULATION

                                if ($vehicle_city_name == $source_location_city) :
                                    $trip_cost_type = 'Local Cost';
                                    //LOCAL TRIP
                                    //echo  $TOTAL_TIME . "<br>";
                                    $time_parts = explode(':', $TOTAL_TIME);
                                    $TOTAL_TIME_hours = intval($time_parts[0]);
                                    $TOTAL_TIME_minutes = intval($time_parts[1]);

                                    // Round the total time based on minutes
                                    if ($TOTAL_TIME_minutes < 30) :
                                        $TOTAL_HOURS =  $TOTAL_TIME_hours;
                                    else :
                                        $TOTAL_HOURS = $TOTAL_TIME_hours + 1;
                                    endif;

                                    $hours_time_limit_id = getTIMELIMIT($vehicle_type_id, 'get_time_limit_id_from_hour_limit', $vendor_id, $TOTAL_HOURS);

                                    $km_time_limit_id = getTIMELIMIT($vehicle_type_id, 'get_time_limit_id_from_km_limit', $vendor_id, $TOTAL_HOURS, $TOTAL_KM);
                                    $kms_limit = getTIMELIMIT($km_time_limit_id, 'km_limit', $vendor_id);
                                    if ($TOTAL_KM > $kms_limit) :
                                        $extra_km = $TOTAL_KM - $kms_limit;
                                    else :
                                        $extra_km = 0;
                                    endif;

                                    if ($km_time_limit_id == $hours_time_limit_id) :
                                        $time_limit_id = $km_time_limit_id;

                                        $trip_cost = getVEHICLE_LOCAL_PRICEBOOK_COST($day, $year, $month, $vendor_id, $vehicle_type_id, $userID, $time_limit_id);
                                        $total_trip_cost = $trip_cost;
                                    elseif ($km_time_limit_id > $hours_time_limit_id) :
                                        //IF KM IS GREATER
                                        $time_limit_id = $km_time_limit_id;

                                        $trip_cost = getVEHICLE_LOCAL_PRICEBOOK_COST($day, $year, $month, $vendor_id, $vehicle_type_id, $userID, $time_limit_id);

                                        $total_trip_cost = $trip_cost;

                                    elseif ($km_time_limit_id < $hours_time_limit_id) :
                                        //IF TIME IS GREATER
                                        $time_limit_id = $hours_time_limit_id;

                                        $trip_cost = getVEHICLE_LOCAL_PRICEBOOK_COST($day, $year, $month, $vendor_id, $vehicle_type_id, $userID, $time_limit_id);
                                        $total_trip_cost = $trip_cost;
                                    endif;

                                //echo $total_trip_cost . "<br>";

                                else :
                                    $trip_cost_type = 'Outstation Cost'; //OUTSTATION TRIP
                                    $kms_limit_id = getKMLIMIT($vehicle_type_id, 'get_kms_limit_id', $vendor_id);
                                    $kms_limit = getKMLIMIT($vehicle_type_id, 'get_kms_limit', $vendor_id);

                                    $trip_cost = getVEHICLE_OUTSTATION_PRICEBOOK_COST($day, $year, $month, $vendor_id, $vehicle_type_id, $kms_limit_id, $userID);

                                    $total_trip_cost = $trip_cost;
                                endif;
                                //CALCULATE GST FOR VEHICLE CHARGES
                                if ($vendor_branch_gst_type == 1) :
                                    // For Inclusive GST
                                    $new_total_trip_cost = $total_trip_cost / (1 + ($branch_gst_percentage / 100));

                                    $vehicle_gst_tax_amt = ($total_trip_cost - $new_total_trip_cost);

                                elseif ($vendor_branch_gst_type == 2) :
                                    // For Exclusive GST
                                    $new_total_trip_cost = $total_trip_cost;
                                    $vehicle_gst_tax_amt = ($total_trip_cost * $branch_gst_percentage / 100);
                                endif;

                                $overall_total_trip_cost += $total_trip_cost;
                                $overall_total_vehicle_gst_tax_amt += $vehicle_gst_tax_amt;

                                //DRIVER COST CALCULATION
                                //CALCULATE GST FOR DRIVER CHARGES
                                if ($vendor_branch_gst_type == 1) :
                                    // For Inclusive GST
                                    $new_driver_charges = $driver_charges / (1 + ($branch_gst_percentage / 100));

                                    $driver_gst_tax_amt = ($driver_charges - $new_driver_charges);

                                elseif ($vendor_branch_gst_type == 2) :
                                    // For Exclusive GST
                                    $new_driver_charges = $driver_charges;
                                    $driver_gst_tax_amt = ($driver_charges * $branch_gst_percentage / 100);
                                endif;

                                $overall_total_driver_charge += $driver_charges;
                                $overall_total_driver_gst_tax_amt += $driver_gst_tax_amt;

                                // PERMIT COST CALCULATION
                                //GET STATE DETAILS OF SOURCE AND DESTINATION
                                if ($location_name == $next_visiting_location) :
                                    $filter_by = "  `source_location`='$location_name' ";
                                else :
                                    $filter_by = "  `destination_location` ='$next_visiting_location' AND `source_location`='$location_name' ";
                                endif;

                                $get_location_details = sqlQUERY_LABEL("SELECT `source_location_state`,`destination_location_state` FROM `dvi_stored_locations` WHERE  {$filter_by} ") or die("#1-UNABLE_TO_COLLECT_DATA:" . sqlERROR_LABEL());
                                if (sqlNUMOFROW_LABEL($get_location_details) > 0) :
                                    while ($fetch_location_data = sqlFETCHARRAY_LABEL($get_location_details)) :

                                        if ($location_name == $next_visiting_location) :
                                            $destination_location_state = $source_location_state = $fetch_location_data['source_location_state'];
                                        else :
                                            $destination_location_state = $fetch_location_data['destination_location_state'];
                                            $source_location_state = $fetch_location_data['source_location_state'];
                                        endif;
                                    endwhile;
                                endif;

                                $source_state_id = getVEHICLE_PERMIT_DETAILS($source_location_state, 'GET_PERMIT_STATE_ID');

                                $destination_state_id = getVEHICLE_PERMIT_DETAILS($destination_location_state, 'GET_PERMIT_STATE_ID');

                                $permit_cost = 0;

                                $permit_cost_collected_variable = "permit_cost_collected_" . $destination_state_id . "_" . $vehicle_id;
                                $permit_cost_day_count_variable = $permit_cost_collected_variable . "_day_count";

                                if (${$permit_cost_collected_variable} == 1) :
                                    ${$permit_cost_day_count_variable}++;
                                endif;

                                if ($vehicle_state_id == $destination_state_id && $source_state_id == $destination_state_id) :
                                    //SAME STATE 
                                    $permit_cost = 0;
                                else :
                                    //DIFFERENT STATE
                                    if ((${$permit_cost_collected_variable} != 1) || ((${$permit_cost_collected_variable} == 1) && ${$permit_cost_day_count_variable} == 8)
                                    ) :
                                        $select_vehicle_permit_cost = sqlQUERY_LABEL("SELECT `permit_cost_id`, `vendor_id`, `vehicle_type_id`, `source_state_id`, `destination_state_id`, `permit_cost` FROM `dvi_permit_cost` WHERE `deleted`='0' AND `status`='1' AND `vendor_id`='$vendor_id' AND `vehicle_type_id`='$vehicle_type_id' AND `source_state_id`='$vehicle_state_id' AND `destination_state_id`='$destination_state_id' ") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                                        while ($fetch_vehicle_permit_cost = sqlFETCHARRAY_LABEL($select_vehicle_permit_cost)) :
                                            $permit_cost = $fetch_vehicle_permit_cost['permit_cost'];
                                            ${$permit_cost_collected_variable} = 1;
                                            ${$permit_cost_day_count_variable} = 1;
                                        endwhile;
                                    endif;
                                endif;
                                $overall_total_permit_cost += $permit_cost;

                                //TOLL CHARGE CALCULATION
                                $VEHICLE_TOLL_CHARGE = getVEHICLE_TOLL_CHARGES($vehicletypeid, $location_id);
                                $overall_total_vehicle_toll_charge += $VEHICLE_TOLL_CHARGE;

                                //PARKING CHARGE CALCULATION
                                $VEHICLE_PARKING_CHARGE = getITINEARY_ROUTE_HOTSPOT_DETAILS('', $itinerary_plan_id, $itinerary_route_ID, 'TOTAL_VEHICLE_PARKING_CHARGE');
                                $overall_total_vehicle_parking_charge += $VEHICLE_PARKING_CHARGE;

                                $total_vendor_cost_per_day = $total_trip_cost  + $driver_charges +  $permit_cost + $VEHICLE_PARKING_CHARGE + $VEHICLE_TOLL_CHARGE;
                                $total_tax_per_day = $vehicle_gst_tax_amt + $driver_gst_tax_amt;

                                $total_vendor_cost_per_day_with_tax = $total_vendor_cost_per_day + $total_tax_per_day;

                                $TOTAL_DISTANCE = $TOTAL_DISTANCE + $TOTAL_KM;

                                //TOTAL TIME TAKEN
                                // Convert time durations to seconds
                                $TOTAL_TIME_TAKEN_IN_SECONDS = strtotime($TOTAL_TIME_TAKEN) - strtotime('00:00:00');
                                // echo $TOTAL_TIME_TAKEN . "----";

                                $totalSeconds3 = $TOTAL_TIME_TAKEN_IN_SECONDS + ($TOTAL_RUNNING_TIME_IN_SECONDS + $SIGHT_SEEING_TIME_IN_SECONDS);

                                $TOTAL_TIME_TAKEN = gmdate('H:i:s', $totalSeconds3);
                            // echo $TOTAL_TIME_TAKEN;

                            endwhile;
                            //EXTRA KM CHARGE
                            if ($TOTAL_ALLOWED_KM < $TOTAL_DISTANCE) :
                                $extra_km = $TOTAL_ALLOWED_KM - $TOTAL_DISTANCE;
                                $overall_total_extra_km_charge =  $extra_km * $extra_km_charge;
                            else :
                                $overall_total_extra_km_charge = 0;
                            endif;

                            //TOTAL VENDOR SUMMARY WITH TAX
                            $grand_total_vehicle_summary = ($overall_total_trip_cost + $overall_total_vehicle_gst_tax_amt + $overall_total_driver_charge + $overall_total_driver_gst_tax_amt + $overall_total_permit_cost + $overall_total_vehicle_parking_charge + $overall_total_vehicle_toll_charge + $overall_total_extra_km_charge) * $vehicle_count;
                            //VENDOR MARGIN
                            $margin_percentage = getVENDORNAMEDETAIL($vendor_id, 'get_vendor_margin_percentage');
                            $VENDOR_MARGIN = $grand_total_vehicle_summary * ($margin_percentage / 100);
                            $grand_total_vehicle_summary = $grand_total_vehicle_summary + $VENDOR_MARGIN;

                            $VENDER_DETAILS['vendor_id'][] = $vendor_id;
                            $VENDER_DETAILS['vehicle_available'][] = true;
                            $VENDER_DETAILS['vendor_name'][] = getVENDOR_DETAILS($vendor_id, 'label');

                            $VENDER_DETAILS['vendor_branch_id'][] = $vendor_branch_id;
                            $VENDER_DETAILS['vendor_branch_name'][] = getVENDORANDVEHICLEDETAILS($vendor_branch_id, 'get_vendorbranchname_from_vendorbranchid');

                            $VENDER_DETAILS['vehicle_type_id'][] = $vehicle_type_id;
                            $VENDER_DETAILS['vehicle_type_name'][] = getVENDOR_VEHICLE_TYPES($vendor_id, $vehicle_type_id, 'label');
                            $VENDER_DETAILS['vehicle_count'][] = $vehicle_count;

                            $VENDER_DETAILS['vehicle_id'][] = $vehicle_id;

                            $VENDER_DETAILS['total_vendor_cost'][] = $grand_total_vehicle_summary;

                        endif; //END OF ROUTE 
                    endwhile;

                else :

                    $VENDER_DETAILS['vehicle_available'][] = false;
                    $VENDER_DETAILS['vehicle_type_id'][] = $vehicletypeid;
                    $VENDER_DETAILS['vehicle_type_not_available'][] = $vehicletypetitle;
                //return $VENDER_DETAILS;
                endif;
            endwhile;
        endif;

    endif;
else :
    echo "Request Ignored";
endif;

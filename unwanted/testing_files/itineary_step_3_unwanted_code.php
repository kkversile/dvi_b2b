<?php

/*if ($itinerary_preference == '2' || $itinerary_preference == '3') :

                                                            $select_vehicle_list_query = sqlQUERY_LABEL("SELECT `vehicle_details_ID`, `itinerary_plan_id`, `vehicle_type_id`, `vehicle_count` FROM `dvi_itinerary_plan_vehicle_details` WHERE `itinerary_plan_id`='$itinerary_plan_ID' AND `deleted`='0' ") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                                                            $total_vehicle_type_count = sqlNUMOFROW_LABEL($select_vehicle_list_query);
                                                        ?>
                                                            <div class="card border border-primary mt-4">
                                                                <div class="d-flex align-items-center justify-content-between  px-3 py-2 pt-3">
                                                                    <h5 class="card-header p-0">Vehicle List</h5>
                                                                </div>
                                                                <div class="d-flex justify-content-between">
                                                                    <div class="d-flex p-3">
                                                                        <span class="mb-0 me-4">
                                                                            <strong>Total Passengers</strong>
                                                                            <span class="badge badge-center bg-primary bg-glow mx-2">
                                                                                <?= $total_adult + $total_children + $total_infants; ?>
                                                                            </span>
                                                                        </span>
                                                                        <span class="mb-0 me-4">
                                                                            <strong>Total vehicle</strong>
                                                                            <span class="badge badge-center bg-primary bg-glow mx-2">
                                                                                <?= $total_vehicle_type_count; ?>
                                                                            </span>
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                <div id="vehicle_preview_table_div">
                                                                    <?php
                                                                    $select_store_data = sqlQUERY_LABEL("SELECT STORED_LOCATION.source_location_city FROM `dvi_itinerary_plan_details` AS ITINERARY_PLAN LEFT JOIN `dvi_stored_locations` AS STORED_LOCATION ON ITINERARY_PLAN.arrival_location=STORED_LOCATION.source_location WHERE ITINERARY_PLAN.`status`='1' AND ITINERARY_PLAN.`deleted`='0' AND STORED_LOCATION.`status`='1' AND STORED_LOCATION.`deleted`='0' AND ITINERARY_PLAN.`itinerary_plan_ID`='$itinerary_plan_ID' GROUP BY STORED_LOCATION.source_location_city") or die("#1-UNABLE_TO_COLLECT_PRICE_LIST:" . sqlERROR_LABEL());
                                                                    while ($row_store = sqlFETCHARRAY_LABEL($select_store_data)) :
                                                                        $source_location_city = $row_store['source_location_city'];
                                                                    endwhile;

									$select_price_list_data = sqlQUERY_LABEL("SELECT ROUTE.`itinerary_route_ID`, ROUTE.`itinerary_plan_ID`, ROUTE.`location_id`, ROUTE.`location_name`, STORED_LOCATION.`source_location`, STORED_LOCATION.`destination_location`, ROUTE.`next_visiting_location`,ROUTE.itinerary_route_date, CONCAT(LPAD(SUBSTRING_INDEX(STORED_LOCATION.duration, ' hour ', 1), 2, '0'), ':', LPAD(SUBSTRING_INDEX(SUBSTRING_INDEX(STORED_LOCATION.duration, ' hour ', -1), ' mins', 1), 2, '0'), ':00') AS TRAVEL_TIME, STORED_LOCATION.distance AS TRAVEL_DISTANCE, SEC_TO_TIME(SUM(TIME_TO_SEC(HOTSPOT.`hotspot_traveling_time`))) AS SIGHT_SEEING_TIME, SUM(HOTSPOT.`hotspot_travelling_distance`) AS SIGHT_SEEING_DISTANCE, STORED_LOCATION.`source_location_state`, STORED_LOCATION.`destination_location_state` FROM `dvi_itinerary_route_details` AS ROUTE LEFT JOIN `dvi_itinerary_route_hotspot_details` AS HOTSPOT ON ROUTE.`itinerary_plan_ID`=HOTSPOT.`itinerary_plan_ID` AND ROUTE.`itinerary_route_ID`=HOTSPOT.`itinerary_route_ID` LEFT JOIN `dvi_stored_locations` AS STORED_LOCATION ON ROUTE.location_id =STORED_LOCATION.location_ID WHERE ROUTE.`status`='1' AND ROUTE.`deleted`='0' AND ROUTE.itinerary_plan_ID='$itinerary_plan_ID' GROUP BY itinerary_route_ID") or die("#1-UNABLE_TO_COLLECT_PRICE_LIST:" . sqlERROR_LABEL());


                                                                    ?>

                                                                    <table class="table">
                                                                        <thead>
                                                                            <tr>
                                                                                <th width="35%">Date & Locations (Time)</th>
                                                                                <th width="30%">Vehicle & Distance Details (Kms)</th>
                                                                                <th width="25%">Charge Splits (<?= $global_currency_format; ?>)</th>
                                                                                <th width="20%">Total Rate (<?= $global_currency_format; ?>)</th>
																				<th width="0%"></th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php
                                                                            while ($row = sqlFETCHARRAY_LABEL($select_price_list_data)) :
                                                                                $itinerary_route_ID = $row['itinerary_route_ID'];
                                                                                $itinerary_plan_ID = $row['itinerary_plan_ID'];
                                                                                $location_id = $row['location_id'];
                                                                                $location_name = $row['location_name'];
										$source_location = $row['source_location'];
										$destination_location = $row['destination_location'];
                                                                                $next_visiting_location = $row['next_visiting_location'];
                                                                                $itinerary_route_date = date('F d, Y', strtotime($row['itinerary_route_date']));
                                                                                $month = date('F', strtotime($row['itinerary_route_date']));
                                                                                $TRAVEL_TIME = $row['TRAVEL_TIME'];
                                                                                $year = date('Y', strtotime($row['itinerary_route_date']));
                                                                                $TRAVEL_TIME = $row['TRAVEL_TIME'];
                                                                                $day_per = 'day_' . date('j', strtotime($row['itinerary_route_date']));
                                                                                $TRAVEL_TIME = $row['TRAVEL_TIME'];
                                                                                $TRAVEL_DISTANCE = $row['TRAVEL_DISTANCE'];
                                                                                $SIGHT_SEEING_TIME = $row['SIGHT_SEEING_TIME'];
                                                                                $SIGHT_SEEING_DISTANCE = $row['SIGHT_SEEING_DISTANCE'];

                                                                                $total_distance_per = $TRAVEL_DISTANCE + $SIGHT_SEEING_DISTANCE;
                                                                                $total_distance += $total_distance_per;

                                                                                // Convert empty time strings to '00:00:00'
                                                                                $time1 = ($TRAVEL_TIME != '') ? $TRAVEL_TIME : '00:00:00';
                                                                                $time2 = ($SIGHT_SEEING_TIME != '') ? $SIGHT_SEEING_TIME : '00:00:00';

                                                                                // Explode the time strings to get hours, minutes, and seconds separately
                                                                                list($h1, $m1, $s1) = explode(':', $time1);
                                                                                list($h2, $m2, $s2) = explode(':', $time2);

                                                                                // Calculate the total seconds for each time
                                                                                $total_seconds1 = $h1 * 3600 + $m1 * 60 + $s1;
                                                                                $total_seconds2 = $h2 * 3600 + $m2 * 60 + $s2;

                                                                                // Add the total seconds
                                                                                $total_seconds = $total_seconds1 + $total_seconds2;

                                                                                // Accumulate total time in seconds
                                                                                $total_time_seconds += $total_seconds;

                                                                                // Convert total seconds back to hh:mm:ss format
                                                                                $total_time_per_day = sprintf('%02d:%02d:%02d', ($total_seconds / 3600) % 24, ($total_seconds / 60) % 60, $total_seconds % 60);

                                                                                // Split the time string into hours, minutes, and seconds
                                                                                $timeParts = explode(':', $total_time_per_day);

                                                                                // Extract hours and minutes
                                                                                $hours = (int)$timeParts[0];
                                                                                $minutes = (int)$timeParts[1];

                                                                                // Define strings for hours and minutes
                                                                                $hoursString = $hours > 0 ? $hours . ' Hours ' : '';
                                                                                $minutesString = $minutes > 0 ? $minutes . ' Minutes' : '';

                                                                                // Combine hours and minutes strings
                                                                                $timeString = trim($hoursString . $minutesString);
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
                                                                                            $destination_location_state =
                                                                                                $source_location_state = $fetch_location_data['source_location_state'];
                                                                                        else :
                                                                                            $destination_location_state = $fetch_location_data['destination_location_state'];
                                                                                            $source_location_state = $fetch_location_data['source_location_state'];
                                                                                        endif;
                                                                                    endwhile;
                                                                                endif;
                                                                                //FETCH PERMIT STATE IDS
                                                                                $select_source_location_state = sqlQUERY_LABEL("SELECT `permit_state_id`, `state_name`  FROM `dvi_permit_state` WHERE `state_name`='$source_location_state' AND `deleted`='0' AND `status`='1'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                                                                                while ($fetch_source_state = sqlFETCHARRAY_LABEL($select_source_location_state)) :
                                                                                    $source_state_id = $fetch_source_state['permit_state_id'];
                                                                                endwhile;
                                                                                $select_destination_location_state = sqlQUERY_LABEL("SELECT `permit_state_id`, `state_name`  FROM `dvi_permit_state` WHERE `state_name`='$destination_location_state' AND `deleted`='0' AND `status`='1'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                                                                                while ($fetch_destination_state = sqlFETCHARRAY_LABEL($select_destination_location_state)) :
                                                                                    $destination_state_id = $fetch_destination_state['permit_state_id'];
                                                                                endwhile;
                                                                            ?>
                                                                                <tr>
                                                                                    <td rowspan="2" class="align-middle">
                                                                                        <?= $itinerary_route_date ?>
                                                                                        <br>
											<?php if($source_location == $destination_location): ?>
												<b><?= $destination_location; ?></b>
											<?php else: ?>
												<b><?= $source_location;
												?></b><span class=""> To </span><b><?= $destination_location; ?></b>
											<?php endif; ?>
											<br/>(<span class="mb-0">Time: <?= $timeString; ?></span>)
                                                                                    </td>
                                                                                    <td rowspan="2" class="align-middle">
                                                                                        <table class="table table-bordered text-center">
                                                                                            <tbody>
                                                                                                <tr>
                                                                                                    <td>Travel Distance</td>
                                                                                                    <td><?= number_format($TRAVEL_DISTANCE, 1) . ' KM'; ?></td>
                                                                                                </tr>
                                                                                                <tr>
                                                                                                    <td>Sight-seeing Distance</td>
                                                                                                    <td><?php if ($SIGHT_SEEING_DISTANCE != '') : echo number_format($SIGHT_SEEING_DISTANCE, 1) . ' KM';
                                                                                                        else : echo '0';
                                                                                                        endif; ?></td>
                                                                                                </tr>
                                                                                                <tr>
                                                                                                    <td><b>Total Distance</b></td>
                                                                                                    <td><b><?= number_format($total_distance_per, 1) . ' KM'; ?></b></td>
                                                                                                </tr>
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </td>
                                                                                    <!--<td rowspan="2" class="align-middle">
                                                                                        <p class="mb-0">None</p>
                                                                                    </td>-->
                                                                                    <td rowspan="2" class="align-middle">
                                                                                        <?php
                                                                                        $select_price_list_data_query = '';
                                                                                        $counter_vehicle = 0;
                                                                                        $select_price_list_data_query .= "SELECT 
														VEHICLE.`vendor_id`, 
														VEHICLE.`vehicle_type_id`, 
																					VEHICLE.`registration_number`,
														VEHICLE.`vendor_branch_id`, 
														VENDOR_BRANCHES.`vendor_branch_name`, 
														VEHICLE.`vehicle_code`, 
														CITIES.name, 
														'$source_location_city' AS `LOCATION`, 
														VENDOR_BRANCHES.`vendor_branch_gst`, 
														CASE
															WHEN CITIES.name = '$source_location_city' THEN 
																(CASE 
																	WHEN VEHICLE.`vehicle_type_id` = LOCAL_PRICEBOOK.`vehicle_type_id` AND VEHICLE.`vendor_id` = LOCAL_PRICEBOOK.`vendor_id` THEN 'local'
																	ELSE ''
																END)
															ELSE 
																(CASE 
																	WHEN VEHICLE.`vehicle_type_id` = OUTSTATION_PRICEBOOK.`vehicle_type_id` AND VEHICLE.`vendor_id` = OUTSTATION_PRICEBOOK.`vendor_id` THEN 'outstation'
																	ELSE ''
																END)
														END AS pricebook_type, 
														CASE
															WHEN CITIES.name = '$source_location_city' THEN 
																(CASE 
																								WHEN VEHICLE.`vehicle_type_id` = LOCAL_PRICEBOOK.`vehicle_type_id` AND VEHICLE.`vendor_id` = LOCAL_PRICEBOOK.`vendor_id` AND LOCAL_PRICEBOOK.month='$month' AND LOCAL_PRICEBOOK.year='$year' THEN LOCAL_PRICEBOOK.`$day_per`
																	ELSE 0
																END)
															ELSE 
																(CASE 
																								WHEN VEHICLE.`vehicle_type_id` = OUTSTATION_PRICEBOOK.`vehicle_type_id` AND VEHICLE.`vendor_id` = OUTSTATION_PRICEBOOK.`vendor_id` AND OUTSTATION_PRICEBOOK.month='$month' AND OUTSTATION_PRICEBOOK.year='$year' THEN OUTSTATION_PRICEBOOK.`$day_per`
																	ELSE 0
																END)
														END AS pricebook_price,
														CASE
															WHEN CITIES.name = '$source_location_city' THEN 
																(CASE 
																								WHEN VEHICLE.`vehicle_type_id` = LOCAL_PRICEBOOK.`vehicle_type_id` AND VEHICLE.`vendor_id` = LOCAL_PRICEBOOK.`vendor_id` AND LOCAL_PRICEBOOK.month='$month' AND LOCAL_PRICEBOOK.year='$year' THEN LOCAL_PRICEBOOK.`time_limit_id`
																	ELSE 0
																END)
															ELSE 
																(CASE 
																								WHEN VEHICLE.`vehicle_type_id` = OUTSTATION_PRICEBOOK.`vehicle_type_id` AND VEHICLE.`vendor_id` = OUTSTATION_PRICEBOOK.`vendor_id` AND OUTSTATION_PRICEBOOK.month='$month' AND OUTSTATION_PRICEBOOK.year='$year' THEN OUTSTATION_PRICEBOOK.`km_limit_id`
																	ELSE 0
																END)
														END AS pricebook_time,
														CASE
															WHEN CITIES.name = '$source_location_city' THEN 
																0
															ELSE 
																(CASE 
																								WHEN VEHICLE.`vehicle_type_id` = OUTSTATION_PRICEBOOK.`vehicle_type_id` AND VEHICLE.`vendor_id` = OUTSTATION_PRICEBOOK.`vendor_id` AND OUTSTATION_PRICEBOOK.month='$month' AND OUTSTATION_PRICEBOOK.year='$year' THEN OUTSTATION_PRICEBOOK.`kms_limit_id`
																	ELSE 0
																END)
														END AS pricebook_km
													FROM 
														`dvi_vehicle` AS VEHICLE 
													JOIN 
														`dvi_vendor_branches` AS VENDOR_BRANCHES ON VENDOR_BRANCHES.`vendor_branch_id` = VEHICLE.`vendor_branch_id` 
													JOIN 
														`dvi_cities` AS CITIES ON CITIES.id = VENDOR_BRANCHES.`vendor_branch_city`
																				LEFT JOIN  ";

                                                                                        $select_vehicle_data = sqlQUERY_LABEL("SELECT `vehicle_type_id`, `vehicle_count` FROM `dvi_itinerary_plan_vehicle_details` WHERE `status`='1' AND `deleted`='0' AND `itinerary_plan_id`='$itinerary_plan_ID'") or die("#1-UNABLE_TO_COLLECT_PRICE_LIST:" . sqlERROR_LABEL());

                                                                                        while ($row_vehicle = sqlFETCHARRAY_LABEL($select_vehicle_data)) {
                                                                                            $vehicle_type_id = $row_vehicle['vehicle_type_id'];
                                                                                            $vehicle_count = $row_vehicle['vehicle_count'];

                                                                                            $vehicle_type_array[] = $vehicle_type_id;

                                                                                            $select_price_list_data_query .= "(SELECT 
         MIN(" . $day_per . ") AS min_price_" . $vehicle_type_id . " 
														 FROM 
															 `dvi_vehicle_local_pricebook` 
														 WHERE 
         vehicle_type_id = " . $vehicle_type_id . ") AS min_price_local_" . $vehicle_type_id . " ON 1=1 LEFT JOIN ";
                                                                                        }

                                                                                        $vehicle_type_array_string = implode(',', $vehicle_type_array);

                                                                                        $select_price_list_data_query .= "
														`dvi_vehicle_local_pricebook` AS LOCAL_PRICEBOOK ON VEHICLE.`vehicle_type_id` = LOCAL_PRICEBOOK.`vehicle_type_id` AND VEHICLE.`vendor_id` = LOCAL_PRICEBOOK.`vendor_id`
													LEFT JOIN 
														`dvi_vehicle_outstation_price_book` AS OUTSTATION_PRICEBOOK ON VEHICLE.`vehicle_type_id` = OUTSTATION_PRICEBOOK.`vehicle_type_id` AND VEHICLE.`vendor_id` = OUTSTATION_PRICEBOOK.`vendor_id` 
													WHERE 
														VEHICLE.`status` = '1' 
														AND VEHICLE.`deleted` = '0' 
														AND VENDOR_BRANCHES.`status` = '1' 
														AND VENDOR_BRANCHES.`deleted` = '0' 
																					AND VEHICLE.`vehicle_type_id` IN (" . $vehicle_type_array_string . ")
	AND (";

                                                                                        $select_vehicle_data = sqlQUERY_LABEL("SELECT `vehicle_type_id`, `vehicle_count` FROM `dvi_itinerary_plan_vehicle_details` WHERE `status`='1' AND `deleted`='0' AND `itinerary_plan_id`='$itinerary_plan_ID'") or die("#1-UNABLE_TO_COLLECT_PRICE_LIST:" . sqlERROR_LABEL());

                                                                                        $total_vehicle_type_count = sqlNUMOFROW_LABEL($select_vehicle_data);
                                                                                        while ($row_vehicle = sqlFETCHARRAY_LABEL($select_vehicle_data)) {
                                                                                            $counter_vehicle++;
                                                                                            $vehicle_type_id = $row_vehicle['vehicle_type_id'];
                                                                                            $vehicle_count = $row_vehicle['vehicle_count'];
                                                                                            $select_price_list_data_query .= "(VEHICLE.vehicle_type_id = " . $vehicle_type_id . " AND LOCAL_PRICEBOOK." . $day_per . " = min_price_local_" . $vehicle_type_id . ".min_price_" . $vehicle_type_id . ")";
                                                                                            if ($total_vehicle_type_count > $counter_vehicle) :
                                                                                                $select_price_list_data_query .= " OR ";
                                                                                            endif;
                                                                                        }
                                                                                        $select_price_list_data_query .= ")																				
													GROUP BY 
														VEHICLE.vendor_id, 
														VEHICLE.vehicle_type_id 
													ORDER BY 
																					VEHICLE.vehicle_type_id";
                                                                                        $select_pricebook_data = sqlQUERY_LABEL("$select_price_list_data_query") or die("#1-UNABLE_TO_COLLECT_PRICE_LIST:" . sqlERROR_LABEL());
                                                                                        $total_pricebook_count = sqlNUMOFROW_LABEL($select_pricebook_data);

                                                                                        $pricebook_counter = 0;
                                                                                        $overall_price_for_per_day = 0;

                                                                                        while ($row_pricebook = sqlFETCHARRAY_LABEL($select_pricebook_data)) :
                                                                                            $pricebook_counter++;
                                                                                            $vendor_id = $row_pricebook['vendor_id'];
                                                                                            $vehicle_type_id = $row_pricebook['vehicle_type_id'];
                                                                                            $vehicle_name = getVEHICLETYPE($vehicle_type_id, 'get_vehicle_type_title');
                                                                                            $vendor_branch_id = $row_pricebook['vendor_branch_id'];
                                                                                            $vendor_branch_name = $row_pricebook['vendor_branch_name'];
                                                                                            $vehicle_code = $row_pricebook['vehicle_code'];
                                                                                            $name = $row_pricebook['name'];
                                                                                            $LOCATION = $row_pricebook['LOCATION'];
                                                                                            $vendor_branch_gst = $row_pricebook['vendor_branch_gst'];
                                                                                            $pricebook_type = $row_pricebook['pricebook_type'];
                                                                                            $pricebook_price = $row_pricebook['pricebook_price'];
                                                                                            $pricebook_time = $row_pricebook['pricebook_time'];
                                                                                            $pricebook_km = $row_pricebook['pricebook_km'];

                                                                                            $registration_number = $row_pricebook['registration_number'];
                                                                                            $state_code = substr($registration_number, 0, 2);
                                                                                            $selected_query = sqlQUERY_LABEL("SELECT `vendor_gst_percentage` FROM `dvi_vendor_details` where `deleted` = '0' and `vendor_id` = '$vendor_id'") or die("#1-getVEHICLE:UNABLE_TO_GET_VENDORID_DETAILS: " . sqlERROR_LABEL());
                                                                                            if (sqlNUMOFROW_LABEL($selected_query) > 0) :
                                                                                                while ($fetch_data = sqlFETCHARRAY_LABEL($selected_query)) :
                                                                                                    $vendor_gst_percentage = getGSTDETAILS($fetch_data['vendor_gst_percentage'], 'gst_value');
                                                                                                endwhile;
                                                                                            endif;
                                                                                            $vehicle_gst = 'vehicle_gst_' . $vehicle_type_id;
                                                                                            $$vehicle_gst = $vendor_gst_percentage;
                                                                                            if ($pricebook_price > 0) :
                                                                                                if ($pricebook_type == 'local') :
                                                                                                    $pricebook_time_value = getHOUR($pricebook_time, 'label');

                                                                                                    list($h1, $m1, $s1) = explode(':', $pricebook_time_value);
                                                                                                    $total_seconds = $h1 * 3600 + $m1 * 60 + $s1;
                                                                                                    // Convert total seconds back to hh:mm:ss format
                                                                                                    $total_time = sprintf('%02d:%02d:%02d', ($total_seconds / 3600), ($total_seconds / 60) % 60, $total_seconds % 60);

                                                                                                    $total_price = calculatePriceLocal($total_time_per_day, $pricebook_price, $total_time);

                                                                                                    $select_vehicle_data = sqlQUERY_LABEL("SELECT `vehicle_type_id`, `vehicle_count` FROM `dvi_itinerary_plan_vehicle_details` WHERE `status`='1' AND `deleted`='0' AND `itinerary_plan_id`='$itinerary_plan_ID' AND vehicle_type_id='$vehicle_type_id'") or die("#1-UNABLE_TO_COLLECT_PRICE_LIST:" . sqlERROR_LABEL());

                                                                                                    while ($row_vehicle = sqlFETCHARRAY_LABEL($select_vehicle_data)) :
                                                                                                        $vehicle_count = $row_vehicle['vehicle_count'];
                                                                                                    endwhile;
                                                                                                    $total_price = $total_price * $vehicle_count;

                                                                                                    $vehicle_wise_total = 'vehicle_wise_total_' . $vehicle_type_id;
                                                                                                    $$vehicle_wise_total += $total_price;

                                                                                                elseif ($pricebook_type == 'outstation') :
                                                                                                    $pricebook_time_value = getHOUR($pricebook_time, 'label');
                                                                                                    $pricebook_km_value = getKMLIMIT($pricebook_km, 'get_title', '');

                                                                                                    $total_price = calculatePriceOutstation($total_distance, $pricebook_price, $pricebook_time_value, $pricebook_km_value);

                                                                                                    $select_vehicle_data = sqlQUERY_LABEL("SELECT `vehicle_type_id`, `vehicle_count` FROM `dvi_itinerary_plan_vehicle_details` WHERE `status`='1' AND `deleted`='0' AND `itinerary_plan_id`='$itinerary_plan_ID' AND vehicle_type_id='$vehicle_type_id'") or die("#1-UNABLE_TO_COLLECT_PRICE_LIST:" . sqlERROR_LABEL());

                                                                                                    while ($row_vehicle = sqlFETCHARRAY_LABEL($select_vehicle_data)) :
                                                                                                        $vehicle_count = $row_vehicle['vehicle_count'];
                                                                                                    endwhile;
                                                                                                    $total_price = $total_price * $vehicle_count;

                                                                                                    $vehicle_wise_total = 'vehicle_wise_total_' . $vehicle_type_id;
                                                                                                    $$vehicle_wise_total += $total_price;
                                                                                                endif;

                                                                                                $overall_price_for_per_day += $total_price;
                                                                                                $overall_price += $total_price;
                                                                                            else :
                                                                                                $total_price = 0;

                                                                                                $overall_price_for_per_day += $total_price;
                                                                                                $overall_price += $total_price;
                                                                                            endif;

                                                                                            //PERMIT COST CALCULATION
                                                                                            $select_vehicle_permit_state = sqlQUERY_LABEL("SELECT `permit_state_id`, `state_name`  FROM `dvi_permit_state` WHERE `state_code`='$state_code' AND `deleted`='0' AND `status`='1'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                                                                                            while ($fetch_vehicle_state = sqlFETCHARRAY_LABEL($select_vehicle_permit_state)) :
                                                                                                $vehicle_state_id = $fetch_vehicle_state['permit_state_id'];
                                                                                            endwhile;
                                                                                            //echo "$vehicle_state_id == $destination_state_id && $source_state_id == $destination_state_id";
                                                                                            // echo "permit_cost_collected_" . $destination_state_id . "_" . $vehicle_type_id;
                                                                                            $permit_cost = 0;
                                                                                            if ($vehicle_state_id == $destination_state_id && $source_state_id == $destination_state_id) :
                                                                                                //echo "same";
                                                                                                //SAME STATE 
                                                                                                $permit_cost = 0;
                                                                                            else :
                                                                                                //echo "different  ";
                                                                                                // echo ${"permit_cost_collected_" . $destination_state_id . "_" . $vehicle_type_id};
                                                                                                //CALCULATE PERMIT COST FOR DIFFERENT STATE
                                                                                                if (${"permit_cost_collected_" . $destination_state_id . "_" . $vehicle_type_id} != 1) :
                                                                                                    $select_vehicle_permit_cost = sqlQUERY_LABEL("SELECT `permit_cost_id`, `vendor_id`, `vehicle_type_id`, `source_state_id`, `destination_state_id`, `permit_cost` FROM `dvi_permit_cost` WHERE `deleted`='0' AND `status`='1' AND `vendor_id`='$vendor_id' AND `vehicle_type_id` ='$vehicle_type_id' AND `source_state_id`='$vehicle_state_id' AND `destination_state_id`='$destination_state_id' ") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                                                                                                    while ($fetch_vehicle_permit_cost = sqlFETCHARRAY_LABEL($select_vehicle_permit_cost)) :
                                                                                                        $permit_cost = $fetch_vehicle_permit_cost['permit_cost'];
                                                                                                        ${"permit_cost_collected_" . $destination_state_id . "_" . $vehicle_type_id} = 1;
                                                                                                    endwhile;
                                                                                                endif;
                                                                                            endif;
                                                                                        ?>
                                                                                            <div class="row <?php if ($total_pricebook_count != $pricebook_counter) : echo 'border-bottom';
                                                                                                            endif; ?>">
                                                                                                <div class="col my-2">
                                                                                                    <h6 class="mb-0">#<?= $pricebook_counter; ?> - <b class="text-primary"><?= $vehicle_name; ?></b><span class="badge rounded-pill bg-label-primary mx-2">COUNT <?= $vehicle_count; ?></span><br />(Max Occupancy: <?= getOCCUPANCY($vehicle_type_id, 'get_occupancy'); ?>)</h6>

                                                                                                    <table class="table table-bordered text-center mt-1 mb-2">
                                                                                                        <tbody>
                                                                                                            <tr>
                                                                                                                <td>Permit Charges</td>
                                                                                                                <td><?= $permit_cost ?></td>
                                                                                                            </tr>
                                                                                                            <tr>
                                                                                                                <td>KM Charges</td>
                                                                                                                <td>
                                                                                                                    <?php
                                                                                                                    if ($total_price > 0) : echo number_format($total_price, 2);
                                                                                                                    else : echo 'N/A';
                                                                                                                    endif; ?>
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                        </tbody>
                                                                                                    </table>
                                                                                                </div>
                                                                                            </div>
                                                                                        <?php endwhile; ?>
                                                                                    </td>
                                                                                    <td rowspan="2" class="align-middle">
                                                                                        <div class="fw-bolder"><?= $global_currency_format . number_format($overall_price_for_per_day, 2); ?> </div>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr><!-- Add an empty row to maintain the structure -->
                                                                                    <td></td><!-- Empty cell -->
                                                                                </tr>
                                                                            <?php endwhile; ?>
                                                                        </tbody>
                                                                    </table>

                                                                </div>
                                                                <div class="p-3">
                                                                    <h5 class="card-header p-0 mb-2">Vehicle Details</h5>
                                                                    <div class="order-calculations">

                                                                        <?php
                                                                        $select_vehicle_data = sqlQUERY_LABEL("SELECT `vehicle_type_id`, `vehicle_count` FROM `dvi_itinerary_plan_vehicle_details` WHERE `status`='1' AND `deleted`='0' AND `itinerary_plan_id`='$itinerary_plan_ID'") or die("#1-UNABLE_TO_COLLECT_PRICE_LIST:" . sqlERROR_LABEL());

                                                                        while ($row_vehicle = sqlFETCHARRAY_LABEL($select_vehicle_data)) :
                                                                            $vehicle_type_id = $row_vehicle['vehicle_type_id'];
                                                                            $vehicle_name = getVEHICLETYPE($vehicle_type_id, 'get_vehicle_type_title');
                                                                            $vehicle_count = $row_vehicle['vehicle_count'];

                                                                            $variable_name = 'vehicle_wise_total_' . $vehicle_type_id;
                                                                            $value_vehicle = $$variable_name;
                                                                            $vehicle_gst_value = 'vehicle_gst_' . $vehicle_type_id;
                                                                            $value_vehicle_gst = $$vehicle_gst_value;
                                                                        ?>

                                                                            <div class="d-flex justify-content-between mb-2">
                                                                                <span class="text-heading"><?= $vehicle_name ?> * <?= $vehicle_count; ?></span>
                                                                                <h6 class="mb-0"><?= $global_currency_format . number_format($value_vehicle, 2); ?> (Incl. <?= $value_vehicle_gst; ?>%)</h6>
                                                                            </div>
                                                                        <?php
                                                                        endwhile;
                                                                        ?>
                                                                        <div class="d-flex justify-content-between mb-2">
                                                                            <span class="text-heading fw-bold">Total Vehicle Cost</span>
                                                                            <h6 class="mb-0 fw-bold"><?= $global_currency_format; ?> <span id="overall_vehicle_cost"><?= number_format($overall_price, 2); ?></sppan>
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php endif;*/

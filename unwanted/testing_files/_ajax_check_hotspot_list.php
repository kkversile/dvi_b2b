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

	if ($_GET['type'] == 'show_form') :
		$_itinerary_hotspot_type = $_POST['itinerary_hotspot_type'];
		$_itinerary_hotspot_places = $_POST['itinerary_hotspot_places'];
		$hidden_location_name = $_POST['hidden_location_name'];
		$hidden_itinerary_route_date = $_POST['hidden_itinerary_route_date'];
		$itinerary_route_ID = $_POST['itinerary_route_ID'];
		$itinerary_plan_ID = $_POST['itinerary_plan_ID'];
		$itinerary_count = $_POST['itinerary_count'];
		$next_visiting_location_name = $_POST['next_visiting_location_name'];
		$via_route_location_name = $_POST['via_route_location_name'];

		if ($_itinerary_hotspot_places != '') :

			if ($_itinerary_hotspot_type != '') :
				$filter_itinerary_hotspot_type = " and `hotspot_type`='$_itinerary_hotspot_type' ";
			else :
				$filter_itinerary_hotspot_type = " ";
			endif;
			// {$filter_itinerary_hotspot_type} 

			if ($via_route_location_name) :
				$add_filter_via_route_location = " OR `hotspot_location` LIKE '%$via_route_location_name%' ";
			endif;

			$select_hotspot_list_query = sqlQUERY_LABEL("SELECT `hotspot_ID`, `hotspot_place_id`, `hotspot_type`, `hotspot_name`, `hotspot_description`, `hotspot_address`, `hotspot_landmark`, `hotspot_adult_entry_cost`, `hotspot_child_entry_cost`, `hotspot_infant_entry_cost`, `hotspot_photo_url`, `hotspot_rating`, `hotspot_latitude`, `hotspot_longitude` FROM `dvi_hotspot_place` WHERE `deleted` = '0' and (`hotspot_name` LIKE '%$_itinerary_hotspot_places%') AND (`hotspot_location` LIKE '%$hidden_location_name%' OR `hotspot_location` LIKE '%$next_visiting_location_name%' {$add_filter_via_route_location})") or die("#1-UNABLE_TO_COLLECT_HOTSPOT_PLACE_LIST:" . sqlERROR_LABEL());
			$total_hotspot_list_num_rows_count = sqlNUMOFROW_LABEL($select_hotspot_list_query);
			if ($total_hotspot_list_num_rows_count > 0) :
?>
				<div class="row">
					<?php
					while ($fetch_hotspot_list_data = sqlFETCHARRAY_LABEL($select_hotspot_list_query)) :
						// Convert the date string to a Unix timestamp using strtotime
						$timestamp = strtotime($hidden_itinerary_route_date);

						if ($timestamp !== false) {
							// Get the numeric representation of the day of the week (0 for Sunday, 1 for Monday, etc.)
							$dayOfWeekNumeric = (int)date('w', $timestamp) - 1;

							//echo "Date: " . date('Y-m-d', $timestamp) . "<br>";
							//echo "Day of the week (numeric): $dayOfWeekNumeric<br>";

							// If you want to get the day name (Sunday, Monday, etc.), you can use:
							$dayOfWeekName = date('l', $timestamp);
							//echo "Day of the week (name): $dayOfWeekName";
						} else {
							//echo "Invalid date format.";
						}

						$hotspot_ID = $fetch_hotspot_list_data['hotspot_ID'];
						$hotspot_place_id = $fetch_hotspot_list_data['hotspot_place_id'];
						$hotspot_type = $fetch_hotspot_list_data['hotspot_type'];
						$hotspot_name = $fetch_hotspot_list_data['hotspot_name'];
						$hotspot_description = $fetch_hotspot_list_data['hotspot_description'];
						$hotspot_address = $fetch_hotspot_list_data['hotspot_address'];
						$hotspot_landmark = $fetch_hotspot_list_data['hotspot_landmark'];

						$hotspot_adult_entry_cost = $fetch_hotspot_list_data['hotspot_adult_entry_cost'];
						$hotspot_child_entry_cost = $fetch_hotspot_list_data['hotspot_child_entry_cost'];
						$hotspot_infant_entry_cost = $fetch_hotspot_list_data['hotspot_infant_entry_cost'];
						$hotspot_photo_url = $fetch_hotspot_list_data['hotspot_photo_url'];
						$hotspot_rating = $fetch_hotspot_list_data['hotspot_rating'];
						$hotspot_latitude = $fetch_hotspot_list_data['hotspot_latitude'];
						$hotspot_longitude = $fetch_hotspot_list_data['hotspot_longitude'];

						$select_hotspot_duplication_list_query = sqlQUERY_LABEL("SELECT `hotspot_ID`, `itinerary_route_ID` FROM `dvi_itinerary_route_hotspot_details` WHERE `deleted` = '0' and `itinerary_plan_ID`='$itinerary_plan_ID' and `hotspot_ID`='$hotspot_ID'") or die("#1-UNABLE_TO_COLLECT_HOTSPOT_PLACE_LIST:" . sqlERROR_LABEL());
						$total_hotspot_duplication_list_num_rows_count = sqlNUMOFROW_LABEL($select_hotspot_duplication_list_query);

						if ($dayOfWeekNumeric == "0") :
							$day = "Monday";
						elseif ($dayOfWeekNumeric == "1") :
							$day = "Tuesday";
						elseif ($dayOfWeekNumeric == "2") :
							$day = "Wednesday";
						elseif ($dayOfWeekNumeric == "3") :
							$day = "Thursday";
						elseif ($dayOfWeekNumeric == "4") :
							$day = "Friday";
						elseif ($dayOfWeekNumeric == "5") :
							$day = "Saturday";
						elseif ($dayOfWeekNumeric == "6") :
							$day = "Sunday";
						endif;

						$select_hotspot_timing_list_query = sqlQUERY_LABEL("SELECT `hotspot_timing_day`, `hotspot_start_time`, `hotspot_end_time`, `hotspot_closed`, `hotspot_open_all_time` FROM `dvi_hotspot_timing` WHERE `hotspot_ID`='$hotspot_ID' AND `hotspot_timing_day`='$dayOfWeekNumeric' AND `status`='1' AND `deleted` = '0' ") or die("#1-UNABLE_TO_COLLECT_HOTSPOT_PLACE_LIST:" . sqlERROR_LABEL());
						while ($fetch_hotspot_timing_list_data = sqlFETCHARRAY_LABEL($select_hotspot_timing_list_query)) :
							$hotspot_timing_day = $fetch_hotspot_timing_list_data['hotspot_timing_day'];
							$hotspot_start_time = $fetch_hotspot_timing_list_data['hotspot_start_time'];
							$hotspot_end_time = $fetch_hotspot_timing_list_data['hotspot_end_time'];
							$hotspot_closed = $fetch_hotspot_timing_list_data['hotspot_closed'];
							$hotspot_open_all_time = $fetch_hotspot_timing_list_data['hotspot_open_all_time'];

							if ($hotspot_closed == '1') :
								$hotspot_operating_hours .= 'Closed, ';
							elseif ($hotspot_closed == '1') :
								$hotspot_operating_hours = 'Open 24 Hours, ';
							else :
								$hotspot_operating_hours = date('g:i A', strtotime($hotspot_start_time)) . ' - ' . date('g:i A', strtotime($hotspot_end_time)) . ', ';
							endif;

							$hotspot_operating_hours = substr($hotspot_operating_hours, 0, -2);
						endwhile;

						if ($total_hotspot_duplication_list_num_rows_count == 0) :
					?>
							<div class="col-12 col-sm-12 col-md-4 col-lg-3 col-xl-3 mb-md-0 mb-2 pb-3">
								<div class="form-check custom-option custom-option-icon h-100 checked">
									<label class="form-check-label custom-option-content p-0" for="hotspotCheckbox1">
										<?php if ($hotspot_photo_url) : ?>
											<img src="uploads/hotspot_gallery/<?= $hotspot_photo_url; ?>" class="me-3" alt="Hotspot Img" height="180" width="100%">
										<?php else : ?>
											<img src="<?= BASEPATH . '/assets/img/no-image-found.png'; ?>" class="me-3" alt="Hotspot Img" height="180" width="100%">
										<?php endif; ?>
										<span class="custom-option-body px-2">
											<div class="d-flex justify-content-between align-items-center my-2">
												<h6 class="custom-option-title mb-0 text-start"><?= $hotspot_name; ?></h6>
												<p class="d-none"><?= $hotspot_address; ?></p>
												<!--<input class="form-check-input" type="checkbox" value="" id="hotspotCheckbox1">-->
											</div>
											<h6 class="text-primary mb-0 d-flex">
												<?php for ($rate_count = 1; $rate_count <= round($hotspot_rating); $rate_count++) : ?>
													<i class="ti ti-star-filled ti-xs"></i>
												<?php endfor; ?>
											</h6>
											<p class="my-1 d-flex">
												<span class="text-start"><?= $hotspot_operating_hours; ?></span>
											</p>

											<?php
											$select_itinerary_route_hotspot_list_query = sqlQUERY_LABEL("SELECT `route_hotspot_ID` FROM `dvi_itinerary_route_hotspot_details` WHERE `deleted` = '0' and `hotspot_ID`='$hotspot_ID' and `itinerary_plan_ID`='$itinerary_plan_ID' and `itinerary_route_ID`='$itinerary_route_ID' and `hotspot_entry_time_label`='$dayOfWeekNumeric'") or die("#1-UNABLE_TO_COLLECT_ITINERARY_ROUTE_HOTSPOT_LIST:" . sqlERROR_LABEL());
											$total_itinerary_route_hotspot_list_num_rows_count = sqlNUMOFROW_LABEL($select_itinerary_route_hotspot_list_query);
											if ($total_itinerary_route_hotspot_list_num_rows_count > 0) : ?>
												<button type="button" class="btn btn-primary waves-effect waves-light btn-sm d-none" id="add_itinerary_hotspot_<?= $hotspot_ID; ?>" onClick="add_itinerary_route_hotspot('<?= $hotspot_latitude; ?>', '<?= $hotspot_longitude; ?>',<?= $hotspot_ID; ?>, <?= $itinerary_route_ID; ?>, <?= $itinerary_plan_ID; ?>, <?= $dayOfWeekNumeric; ?>)">
													<span class="ti ti-circle-plus ti-xs me-1"></span> Add
												</button>
												<button type="button" class="btn btn-success waves-effect waves-light btn-sm" id="remove_itinerary_hotspot_<?= $hotspot_ID; ?>" onClick="remove_itinerary_route_hotspot(<?= $hotspot_ID; ?>, <?= $itinerary_route_ID; ?>, <?= $itinerary_plan_ID; ?>, <?= $dayOfWeekNumeric; ?>)">
													<span class="ti ti-discount-check-filled ti-xs me-1"></span> Added
												</button>
											<?php else : ?>
												<button type="button" class="btn btn-primary waves-effect waves-light btn-sm" id="add_itinerary_hotspot_<?= $hotspot_ID; ?>" onClick="add_itinerary_route_hotspot('<?= $hotspot_latitude; ?>', '<?= $hotspot_longitude; ?>',<?= $hotspot_ID; ?>, <?= $itinerary_route_ID; ?>, <?= $itinerary_plan_ID; ?>, <?= $dayOfWeekNumeric; ?>)">
													<span class="ti ti-circle-plus ti-xs me-1"></span> Add
												</button>
												<button type="button" class="btn btn-success waves-effect waves-light btn-sm d-none" id="remove_itinerary_hotspot_<?= $hotspot_ID; ?>" onClick="remove_itinerary_route_hotspot(<?= $hotspot_ID; ?>, <?= $itinerary_route_ID; ?>, <?= $itinerary_plan_ID; ?>, <?= $dayOfWeekNumeric; ?>)">
													<span class="ti ti-discount-check-filled ti-xs me-1"></span> Added
												</button>
											<?php endif; ?>
										</span>
									</label>
								</div>
							</div>
							<?php elseif ($total_hotspot_duplication_list_num_rows_count > 0) :
							$fetch_list_data = sqlFETCHARRAY_LABEL($select_hotspot_duplication_list_query);
							$itinerary_route_ID_record = $fetch_list_data['itinerary_route_ID'];
							if ($itinerary_route_ID_record == $itinerary_route_ID) : ?>
								<div class="col-12 col-sm-12 col-md-4 col-lg-3 col-xl-3 mb-md-0 mb-2 pb-3">
									<div class="form-check custom-option custom-option-icon h-100 checked">
										<label class="form-check-label custom-option-content p-0" for="hotspotCheckbox1">
											<?php if ($hotspot_photo_url) : ?>
												<img src="uploads/hotspot_gallery/<?= $hotspot_photo_url; ?>" class="me-3" alt="Hotspot Img" height="180" width="100%">
											<?php else : ?>
												<img src="<?= BASEPATH . '/assets/img/no-image-found.png'; ?>" class="me-3" alt="Hotspot Img" height="180" width="100%">
											<?php endif; ?>
											<span class="custom-option-body px-2">
												<div class="d-flex justify-content-between align-items-center my-2">
													<h6 class="custom-option-title mb-0 text-start"><?= $hotspot_name; ?></h6>
													<p class="d-none"><?= $hotspot_address; ?></p>
												</div>
												<h6 class="text-primary mb-0 d-flex">
													<?php for ($rate_count = 1; $rate_count <= round($hotspot_rating); $rate_count++) : ?>
														<i class="ti ti-star-filled ti-xs"></i>
													<?php endfor; ?>
												</h6>
												<p class="my-1 d-flex">
													<span class="text-start"><?= $hotspot_operating_hours; ?></span>
												</p>

												<?php
												$select_itinerary_route_hotspot_list_query = sqlQUERY_LABEL("SELECT `route_hotspot_ID` FROM `dvi_itinerary_route_hotspot_details` WHERE `deleted` = '0' and `hotspot_ID`='$hotspot_ID' and `itinerary_plan_ID`='$itinerary_plan_ID' and `itinerary_route_ID`='$itinerary_route_ID' and `hotspot_entry_time_label`='$dayOfWeekNumeric'") or die("#1-UNABLE_TO_COLLECT_ITINERARY_ROUTE_HOTSPOT_LIST:" . sqlERROR_LABEL());
												$total_itinerary_route_hotspot_list_num_rows_count = sqlNUMOFROW_LABEL($select_itinerary_route_hotspot_list_query);
												if ($total_itinerary_route_hotspot_list_num_rows_count > 0) : ?>
													<button type="button" class="btn btn-primary waves-effect waves-light btn-sm d-none" id="add_itinerary_hotspot_<?= $hotspot_ID; ?>" onClick="add_itinerary_route_hotspot('<?= $hotspot_latitude; ?>', '<?= $hotspot_longitude; ?>',<?= $hotspot_ID; ?>, <?= $itinerary_route_ID; ?>, <?= $itinerary_plan_ID; ?>, <?= $dayOfWeekNumeric; ?>)">
														<span class="ti ti-circle-plus ti-xs me-1"></span> Add
													</button>
													<button type="button" class="btn btn-success waves-effect waves-light btn-sm" id="remove_itinerary_hotspot_<?= $hotspot_ID; ?>" onClick="remove_itinerary_route_hotspot(<?= $hotspot_ID; ?>, <?= $itinerary_route_ID; ?>, <?= $itinerary_plan_ID; ?>, <?= $dayOfWeekNumeric; ?>)">
														<span class="ti ti-discount-check-filled ti-xs me-1"></span> Added
													</button>
												<?php else : ?>
													<button type="button" class="btn btn-primary waves-effect waves-light btn-sm" id="add_itinerary_hotspot_<?= $hotspot_ID; ?>" onClick="add_itinerary_route_hotspot('<?= $hotspot_latitude; ?>', '<?= $hotspot_longitude; ?>', <?= $hotspot_ID; ?>, <?= $itinerary_route_ID; ?>, <?= $itinerary_plan_ID; ?>, <?= $dayOfWeekNumeric; ?>)">
														<span class="ti ti-circle-plus ti-xs me-1"></span> Add
													</button>
													<button type="button" class="btn btn-success waves-effect waves-light btn-sm d-none" id="remove_itinerary_hotspot_<?= $hotspot_ID; ?>" onClick="remove_itinerary_route_hotspot(<?= $hotspot_ID; ?>, <?= $itinerary_route_ID; ?>, <?= $itinerary_plan_ID; ?>, <?= $dayOfWeekNumeric; ?>)">
														<span class="ti ti-discount-check-filled ti-xs me-1"></span> Added
													</button>
												<?php endif; ?>
											</span>
										</label>
									</div>
								</div>
					<?php
							endif;
						endif;
					endwhile; ?>
				</div>
				<?php
			else :
				$count_array = 0;
				if ($_itinerary_hotspot_places != '') :
					$location_array = [$hidden_location_name, $next_visiting_location_name, $via_route_location_name];
					print_r($location_array);

					$result = [];

					foreach ($location_array as $location) {
						$hotspotPlaces = searchHotspotPlacesByTypesAsync($location, [$_itinerary_hotspot_places], [$_itinerary_hotspot_type], $GOOGLEMAP_API_KEY);

						// Append the results for the current location to the main array
						$result = array_merge($result, $hotspotPlaces);
					}

					// Convert the date string to a Unix timestamp using strtotime
					$timestamp = strtotime($hidden_itinerary_route_date);

					if ($timestamp !== false) {
						// Get the numeric representation of the day of the week (0 for Sunday, 1 for Monday, etc.)
						$dayOfWeekNumeric = (int)date('w', $timestamp) - 1;

						//echo "Date: " . date('Y-m-d', $timestamp) . "<br>";
						//echo "Day of the week (numeric): $dayOfWeekNumeric<br>";

						// If you want to get the day name (Sunday, Monday, etc.), you can use:
						$dayOfWeekName = date('l', $timestamp);
						//echo "Day of the week (name): $dayOfWeekName";
					} else {
						//echo "Invalid date format.";
					}
				?>
					<div class="row">
						<?php
						if (empty($result["$_itinerary_hotspot_type"])) : ?>
							<div class="card p-5">
								<div class="text-center" role="alert">
									<img src="assets/img/illustrations/no-results.png" width="90" height="90">
									<h3>No Hotspots Found</h3>
								</div>
							</div>
							<?php else :
							if (count(array($result["$_itinerary_hotspot_type"])) > 0) :
								foreach ($result["$_itinerary_hotspot_type"] as $hotspot_place) :
									// Access the information for each hotspot_place
									$name = $hotspot_place['name'];
									$address = $hotspot_place['address'];
									$rating = $hotspot_place['rating'];
									$photoUrl = $hotspot_place['photo_url'];

									// Access the operating hours array
									$operatingHoursDAY = $hotspot_place['operating_hours'][$dayOfWeekNumeric];
									$operatingHours = $hotspot_place['operating_hours'];

									$place_id = $hotspot_place['place_id'];
									$landmark = $hotspot_place['landmark'];
									$latitude = $hotspot_place['latitude'];
									$longitude = $hotspot_place['longitude'];

									if ($hotspot_place['operating_hours'] != '') :
										$operating_hours = implode('|', $hotspot_place['operating_hours']);
										$hotspot_timing_status = '1';
									else :
										$operating_hours = '';
										$hotspot_timing_status = '0';
									endif;

									$select_hotspot_placeid_list_query = sqlQUERY_LABEL("SELECT `hotspot_place_id` FROM `dvi_hotspot_place` WHERE `deleted` = '0' and `hotspot_place_id`='$place_id'") or die("#1-UNABLE_TO_COLLECT_HOTSPOT_PLACE_LIST:" . sqlERROR_LABEL());
									$total_hotspot_placeid_list_num_rows_count = sqlNUMOFROW_LABEL($select_hotspot_placeid_list_query);

									if ($total_hotspot_placeid_list_num_rows_count == 0) :
										if ($photoUrl != '') :
											$upload_image_dir = '../../uploads/hotspot_gallery/';
											$filetype = 'png';
											$file_name = trim(str_replace(' ', '_', $name)) . "." . $filetype;
											$imageContent = file_get_contents($photoUrl);
											$move_file = file_put_contents($upload_image_dir . $file_name, $imageContent);

											if ($move_file) :

												$arrFields = array('`hotspot_place_id`', '`hotspot_type`', '`hotspot_name`', '`hotspot_description`', '`hotspot_address`', '`hotspot_landmark`', '`hotspot_location`', '`hotspot_operating_hours`', '`hotspot_timing_status`', '`hotspot_photo_url`', '`hotspot_rating`', '`hotspot_latitude`', '`hotspot_longitude`', '`createdby`', '`status`');

												$arrValues = array("$place_id", "$_itinerary_hotspot_type", "$name", "", "$address", "$landmark", "$hidden_location_name", "$operating_hours", "$hotspot_timing_status", "$file_name", "$rating", "$latitude", "$longitude", "$logged_user_id", "1");

												if (sqlACTIONS("INSERT", "dvi_hotspot_place", $arrFields, $arrValues, '')) :
													$hidden_HOTSPOT_ID = sqlINSERTID_LABEL();

													if ($operatingHours != '') :
														$arrFields_timing = array('`hotspot_ID`', '`hotspot_place_id`', '`hotspot_api_time`', '`hotspot_timing_day`', '`hotspot_start_time`', '`hotspot_end_time`', '`hotspot_closed`', '`hotspot_open_all_time`', '`createdby`', '`status`');

														// Get the length of the array
														$operatingHours_length = count($operatingHours);

														// Loop through each element in the array using a for loop
														for ($i = 0; $i < $operatingHours_length; $i++) {
															$hotspot_timing_day = '';
															$hotspot_start_time = '';
															$hotspot_end_time = '';

															$operating_hours_string = $operatingHours[$i];

															// Split the string into an array using the delimiter ":"
															$parts = explode(':', $operating_hours_string, 2);

															// Extract day and hours
															$day = trim($parts[0]);
															if ($day == "Monday") :
																$hotspot_timing_day = "0";
															elseif ($day == "Tuesday") :
																$hotspot_timing_day = "1";
															elseif ($day == "Wednesday") :
																$hotspot_timing_day = "2";
															elseif ($day == "Thursday") :
																$hotspot_timing_day = "3";
															elseif ($day == "Friday") :
																$hotspot_timing_day = "4";
															elseif ($day == "Saturday") :
																$hotspot_timing_day = "5";
															elseif ($day == "Sunday") :
																$hotspot_timing_day = "6";
															endif;
															$hours = trim($parts[1]);

															if ($hours != 'Open 24 hours' && $hours != 'Closed') :

																// Split the hours string into an array using the delimiter ","
																$hours_array = explode(',', $hours);

																// Trim each element in the array
																$hours_array = array_map('trim', $hours_array);

																// Initialize the result array with the day key
																$result = [$day => []];

																foreach ($hours_array as $time_range) {
																	// Split the time range into start and end times using the delimiter "-"
																	$time_range = str_replace(' ', '', $time_range);
																	$time_range = str_replace(' ', '', $time_range);
																	$time_parts = explode('–', $time_range);

																	// Trim each element in the time parts array
																	$time_parts = array_map('trim', $time_parts);
																	// Use regular expression to remove spaces and non-breaking spaces
																	$time_parts = array_map(function ($value) {
																		return preg_replace('/\s+/u', '', $value);
																	}, $time_parts);

																	// Create an array with start_time and end_time keys
																	$time_array = [
																		'start_time' => $time_parts[0],
																		'end_time' => $time_parts[1],
																	];

																	$hotspot_start_time = $time_parts[0];
																	$hotspot_end_time = $time_parts[1];

																	$hotspot_start_time = date("H:i:s", strtotime($hotspot_start_time));
																	$hotspot_end_time = date("H:i:s", strtotime($hotspot_end_time));

																	$arrValues_timing = array("$hidden_HOTSPOT_ID", "$place_id", "1", "$hotspot_timing_day", "$hotspot_start_time", "$hotspot_end_time", "", "", "$logged_user_id", "1");

																	if (sqlACTIONS("INSERT", "dvi_hotspot_timing", $arrFields_timing, $arrValues_timing, '')) :
																	endif;

																	// Append the time array to the result array
																	$result[$day][] = $time_array;
																}
															else :
																if ($hours == 'Open 24 hours') :
																	$arrValues_timing = array("$hidden_HOTSPOT_ID", "$place_id", "1", "$hotspot_timing_day", "12:00:00", "12:00:00", "", "1", "$logged_user_id", "1");
																	if (sqlACTIONS("INSERT", "dvi_hotspot_timing", $arrFields_timing, $arrValues_timing, '')) :
																	endif;

																elseif ($hours == 'Closed') :
																	$arrValues_timing = array("$hidden_HOTSPOT_ID", "$place_id", "1", "$hotspot_timing_day", "", "", "1", "", "$logged_user_id", "1");
																	if (sqlACTIONS("INSERT", "dvi_hotspot_timing", $arrFields_timing, $arrValues_timing, '')) :
																	endif;
																endif;
															endif;
														}
													endif;
												endif;
											endif;
										endif;
									endif;
							?>
									<div class="col-12 col-sm-12 col-md-4 col-lg-3 col-xl-3 mb-md-0 mb-2 pb-3">
										<div class="form-check custom-option custom-option-icon h-100 checked">
											<label class="form-check-label custom-option-content p-0" for="hotspotCheckbox1">
												<?php if ($file_name != '') : ?>
													<img src="uploads/hotspot_gallery/<?= $file_name; ?>" class="me-3" alt="Hotspot Img" height="180" width="100%">
												<?php else : ?>
													<img src="<?= BASEPATH . '/assets/img/no-image-found.png'; ?>" class="me-3" alt="Hotspot Img" height="180" width="100%">
												<?php endif; ?>
												<span class="custom-option-body px-2">
													<div class="d-flex justify-content-between align-items-center my-2">
														<h6 class="custom-option-title mb-0 text-start"><?= $name; ?></h6>
														<p class="d-none"><?= $address; ?></p>
														<!--<input class="form-check-input" type="checkbox" value="" id="hotspotCheckbox1">-->
													</div>
													<h6 class="text-primary mb-0 d-flex">
														<?php for ($rate_count = 1; $rate_count <= round($rating); $rate_count++) : ?>
															<i class="ti ti-star-filled ti-xs"></i>
														<?php endfor; ?>
													</h6>
													<p class="my-1 d-flex">
														<span class="text-start"><?= $operatingHoursDAY; ?></span>
													</p>

													<?php
													$select_itinerary_route_hotspot_list_query = sqlQUERY_LABEL("SELECT `route_hotspot_ID` FROM `dvi_itinerary_route_hotspot_details` WHERE `deleted` = '0' and `hotspot_ID`='$hidden_HOTSPOT_ID' and `itinerary_plan_ID`='$itinerary_plan_ID' and `itinerary_route_ID`='$itinerary_route_ID' and `hotspot_entry_time_label`='$dayOfWeekNumeric'") or die("#1-UNABLE_TO_COLLECT_ITINERARY_ROUTE_HOTSPOT_LIST:" . sqlERROR_LABEL());
													$total_itinerary_route_hotspot_list_num_rows_count = sqlNUMOFROW_LABEL($select_itinerary_route_hotspot_list_query);

													if ($total_itinerary_route_hotspot_list_num_rows_count > 0) : ?>
														<button type="button" class="btn btn-primary waves-effect waves-light btn-sm d-none" id="add_itinerary_hotspot_<?= $hidden_HOTSPOT_ID; ?>" onClick="add_itinerary_route_hotspot('<?= $latitude; ?>', '<?= $longitude; ?>', <?= $hidden_HOTSPOT_ID; ?>, <?= $itinerary_route_ID; ?>, <?= $itinerary_plan_ID; ?>, <?= $dayOfWeekNumeric; ?>)">
															<span class="ti ti-circle-plus ti-xs me-1"></span> Add
														</button>
														<button type="button" class="btn btn-success waves-effect waves-light btn-sm" id="remove_itinerary_hotspot_<?= $hidden_HOTSPOT_ID; ?>" onClick="remove_itinerary_route_hotspot(<?= $hidden_HOTSPOT_ID; ?>, <?= $itinerary_route_ID; ?>, <?= $itinerary_plan_ID; ?>, <?= $dayOfWeekNumeric; ?>)">
															<span class="ti ti-discount-check-filled ti-xs me-1"></span> Added
														</button>
													<?php else : ?>
														<button type="button" class="btn btn-primary waves-effect waves-light btn-sm" id="add_itinerary_hotspot_<?= $hidden_HOTSPOT_ID; ?>" onClick="add_itinerary_route_hotspot('<?= $latitude; ?>', '<?= $longitude; ?>', <?= $hidden_HOTSPOT_ID; ?>, <?= $itinerary_route_ID; ?>, <?= $itinerary_plan_ID; ?>, <?= $dayOfWeekNumeric; ?>)">
															<span class="ti ti-circle-plus ti-xs me-1"></span> Add
														</button>
														<button type="button" class="btn btn-success waves-effect waves-light btn-sm d-none" id="remove_itinerary_hotspot_<?= $hidden_HOTSPOT_ID; ?>" onClick="remove_itinerary_route_hotspot(<?= $hidden_HOTSPOT_ID; ?>, <?= $itinerary_route_ID; ?>, <?= $itinerary_plan_ID; ?>, <?= $dayOfWeekNumeric; ?>)">
															<span class="ti ti-discount-check-filled ti-xs me-1"></span> Added
														</button>
													<?php endif; ?>
												</span>
											</label>
										</div>
									</div>
								<?php
								endforeach;
							else :
								?>
								<div class="card p-5">
									<div class="text-center" role="alert">
										<img src="assets/img/illustrations/no-results.png" width="90" height="90">
										<h3>No Hotspots Found</h3>
										<h6>Unfortunately, there are currently no hotspots available in this area. Please try a different search or check back later.</h6>
									</div>
								</div>
						<?php endif;
						endif; ?>
					</div>
<?php
				endif;
			endif;
		endif;
	endif;
else :
	echo "Request Ignored";
endif;
?>
<script>
	function calculate_travel_distance_and_time(start_latitude, start_longitude, end_latitude, end_longitude) {
		const directionsService = new google.maps.DirectionsService();
		const start = new google.maps.LatLng(start_latitude, start_longitude);
		const end = new google.maps.LatLng(end_latitude, end_longitude);

		const request = {
			origin: start,
			destination: end,
			travelMode: google.maps.TravelMode.DRIVING
		};

		return new Promise((resolve, reject) => {
			directionsService.route(request, function(result, status) {
				if (status === google.maps.DirectionsStatus.OK) {
					const distance = result.routes[0].legs[0].distance.text;
					const duration = result.routes[0].legs[0].duration.text;

					resolve({
						distance: distance,
						duration: duration
					});
				} else {
					reject("Error calculating distance: " + status);
				}
			});
		});
	}


	function add_itinerary_route_hotspot(hotspot_latitude, hotspot_longitude, hotspot_id, itinerary_route_ID, itinerary_plan_ID, dayOfWeekNumeric) {
		console.log('dfdsf');
		$.ajax({
			type: 'post',
			url: 'engine/ajax/__ajax_manage_newitinerary.php?type=itinerary_calculate_start_and_end',
			data: {
				hotspot_latitude: hotspot_latitude,
				hotspot_longitude: hotspot_longitude,
				hotspot_id: hotspot_id,
				itinerary_route_ID: itinerary_route_ID,
				itinerary_plan_ID: itinerary_plan_ID,
				dayOfWeekNumeric: dayOfWeekNumeric
			},
			dataType: 'json',
			success: function(response) {
				if (!response.success) {
					// NOT SUCCESS RESPONSE
					if (response.errors.hotspot_id_required) {
						TOAST_NOTIFICATION('warning', 'Hotspot ID is Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
					} else if (response.errors.itinerary_route_ID_required) {
						TOAST_NOTIFICATION('warning', 'Itinerary Route ID is Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
					} else if (response.errors.itinerary_plan_ID_required) {
						TOAST_NOTIFICATION('warning', 'Itinerary Plan ID is Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
					} else if (response.errors.dayOfWeekNumeric_required) {
						TOAST_NOTIFICATION('warning', 'Day Of Week Numeric is Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
					}
				} else {
					calculate_travel_distance_and_time(response.start_latitude, response.start_longitude, hotspot_latitude, hotspot_longitude)
						.then(result => {
							$.ajax({
								type: 'post',
								url: 'engine/ajax/__ajax_manage_newitinerary.php?type=itinerary_route_hotspot_details',
								data: {
									hotspot_order: response.hotspot_order,
									distance: result.distance,
									time: result.duration,
									start_time: response.start_time,
									end_time: response.end_time,
									hotspot_id: hotspot_id,
									itinerary_route_ID: itinerary_route_ID,
									itinerary_plan_ID: itinerary_plan_ID,
									dayOfWeekNumeric: dayOfWeekNumeric,
									hotspot_duration: response.hotspot_duration
								},
								dataType: 'json',
								success: function(response) {
									if (!response.success) {
										// NOT SUCCESS RESPONSE
										if (response.errors.hotspot_id_required) {
											TOAST_NOTIFICATION('warning', 'Hotspot ID is Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
										} else if (response.errors.itinerary_route_ID_required) {
											TOAST_NOTIFICATION('warning', 'Itinerary Route ID is Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
										} else if (response.errors.itinerary_plan_ID_required) {
											TOAST_NOTIFICATION('warning', 'Itinerary Plan ID is Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
										} else if (response.errors.dayOfWeekNumeric_required) {
											TOAST_NOTIFICATION('warning', 'Day Of Week Numeric is Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
										}
									} else {
										// SUCCESS RESPOSNE
										if (response.i_result == true) {
											// alert();
											$('#add_itinerary_hotspot_' + hotspot_id).addClass('d-none');
											$('#remove_itinerary_hotspot_' + hotspot_id).removeClass('d-none');
											TOAST_NOTIFICATION('success', 'Hotspot Add Successfully', 'Success !!!', '', '', '', '', '', '', '', '', '');
											$('#overall_trip_cost').html(response.overall_trip_cost);

											if (response.activity_available == true) {
												showACTIVITYFORHOTSPOTMODAL(itinerary_plan_ID, itinerary_route_ID, response.route_hotspot_ID, hotspot_id, dayOfWeekNumeric, response.hotspot_start_time, response.hotspot_end_time);
											}

										} else if (response.i_result == false) {
											// RESULT FAILED
											if (response.hotspot_not_available_status == true) {
												TOAST_NOTIFICATION('warning', response.hotspot_not_available, 'Warning !!!', '', '', '', '', '', '', '', '', '');
											} else if (response.hotspot_day_time_over_status == true) {
												TOAST_NOTIFICATION('warning', response.hotspot_day_time_over, 'Warning !!!', '', '', '', '', '', '', '', '', '');
											} else {
												TOAST_NOTIFICATION('warning', 'Unable to Add Hotspot', 'Success !!!', '', '', '', '', '', '', '', '', '');

											}
										}
										if (response == "OK") {
											return true;
										} else {
											return false;
										}
									}
								}
							});
						})
						.catch(error => {
							console.error(error);
						});

					/*// SUCCESS RESPOSNE
					if (response.i_result == true) {
						// alert();
						$('#add_itinerary_hotspot_' + hotspot_id).addClass('d-none');
						$('#remove_itinerary_hotspot_' + hotspot_id).removeClass('d-none');
						TOAST_NOTIFICATION('success', 'Hotspot Add Successfully', 'Success !!!', '', '', '', '', '', '', '', '', '');
					} else if (response.i_result == false) {
						// RESULT FAILED
						TOAST_NOTIFICATION('warning', 'Unable to Add Hotspot', 'Success !!!', '', '', '', '', '', '', '', '', '');
					}*/
				}
				if (response == "OK") {
					return true;
				} else {
					return false;
				}
			}
		});
	}

	function remove_itinerary_route_hotspot(hotspot_id, itinerary_route_ID, itinerary_plan_ID, dayOfWeekNumeric) {
		$.ajax({
			type: 'post',
			url: 'engine/ajax/__ajax_manage_newitinerary.php?type=remove_itinerary_route_hotspot_details',
			data: {
				hotspot_id: hotspot_id,
				itinerary_route_ID: itinerary_route_ID,
				itinerary_plan_ID: itinerary_plan_ID,
				dayOfWeekNumeric: dayOfWeekNumeric
			},
			dataType: 'json',
			success: function(response) {
				if (!response.success) {
					// NOT SUCCESS RESPONSE
					if (response.errors.hotspot_id_required) {
						TOAST_NOTIFICATION('warning', 'Hotspot ID is Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
					} else if (response.errors.itinerary_route_ID_required) {
						TOAST_NOTIFICATION('warning', 'Itinerary Route ID is Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
					} else if (response.errors.itinerary_plan_ID_required) {
						TOAST_NOTIFICATION('warning', 'Itinerary Plan ID is Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
					} else if (response.errors.dayOfWeekNumeric_required) {
						TOAST_NOTIFICATION('warning', 'Day Of Week Numeric is Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
					}
				} else {
					// SUCCESS RESPOSNE
					if (response.i_result == true) {
						// alert();
						$('#remove_itinerary_hotspot_' + hotspot_id).addClass('d-none');
						$('#add_itinerary_hotspot_' + hotspot_id).removeClass('d-none');
						TOAST_NOTIFICATION('success', 'Hotspot Removed Successfully', 'Success !!!', '', '', '', '', '', '', '', '', '');
						$('#overall_trip_cost').html(response.overall_trip_cost);
					} else if (response.i_result == false) {
						// RESULT FAILED
						if (response.hotspot_not_available_status == true) {
							TOAST_NOTIFICATION('warning', response.hotspot_not_available, 'Warning !!!', '', '', '', '', '', '', '', '', '');
						} else if (response.hotspot_day_time_over_status == true) {
							TOAST_NOTIFICATION('warning', response.hotspot_day_time_over, 'Warning !!!', '', '', '', '', '', '', '', '', '');
						} else {
							TOAST_NOTIFICATION('warning', 'Unable to Add Hotspot', 'Success !!!', '', '', '', '', '', '', '', '', '');
						}
					}
				}
				if (response == "OK") {
					return true;
				} else {
					return false;
				}
			}
		});
	}
</script>
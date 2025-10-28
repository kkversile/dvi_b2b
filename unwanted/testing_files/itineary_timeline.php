<?php
                                                                            
                                                                            <ul class="timeline timeline_itinerary pt-3 px-3 mb-0 mt-3" id="response_for_the_added_hotspots">
                                                                                
                                                                                        <li class="timeline-item timeline-item-transparent">
                                                                                            <span class="timeline-indicator-advanced timeline-indicator-warning">
                                                                                                <i class="ti ti-road rounded-circle"></i>
                                                                                            </span>
                                                                                            <div class="timeline-event">
                                                                                                <div class="timeline-header mb-sm-0 mb-3">
                                                                                                    <?php
                                                                                                    $hours = date('H', strtotime($hotspot_traveling_time));
                                                                                                    $minutes = date('i', strtotime($hotspot_traveling_time));
                                                                                                    $seconds = date('s', strtotime($hotspot_traveling_time));

                                                                                                    $formattedDuration = '';

                                                                                                    if ($hours > 0) {
                                                                                                        $formattedDuration .= ltrim($hours, '0') . ' hour' . ($hours > 1 ? 's' : '');
                                                                                                    }

                                                                                                    if ($minutes > 0) {
                                                                                                        $formattedDuration .= ($formattedDuration ? ' ' : '') . ltrim($minutes, '0') . ' min' . ($minutes > 1 ? 's' : '');
                                                                                                    }

                                                                                                    if ($seconds > 0) {
                                                                                                        $formattedDuration .= ($formattedDuration ? ' ' : '') . ltrim($seconds, '0') . ' sec' . ($seconds > 1 ? 's' : '');
                                                                                                    }

                                                                                                    if (!$formattedDuration) {
                                                                                                        $formattedDuration = '0 mins';
                                                                                                    }
                                                                                                    ?>
                                                                                                    <h6 class="mb-0 text-warning">Travelling <span class="text-primary">distance <?= strtoupper($hotspot_travelling_distance); ?></span>, <span class="text-primary">estimated time <?= ucwords($formattedDuration); ?></span> and this may vary due to traffic conditions.</h6>
                                                                                                </div>
                                                                                                <div class="timeline-event-time timeline-event-time-itinerary"><?= date('g:i A', strtotime($hotspot_start_time . ' -' . $formattedDuration)); ?> To <?= date('g:i A', strtotime($hotspot_start_time)); ?></div>
                                                                                            </div>
                                                                                        </li>

                                                                                        <li class="timeline-item pb-4 timeline-item-success border-left-dashed">

                                                                                            <span class="timeline-indicator-advanced timeline-indicator-primary">
                                                                                                <i class="ti ti-map-pin rounded-circle text-primary"></i>
                                                                                            </span>
                                                                                            <div class="timeline-event pb-3">
                                                                                                <div class="d-flex flex-sm-row flex-column align-items-center">
                                                                                                    <div>
                                                                                                        <img src="uploads/hotspot_gallery/<?= $hotspot_photo_url; ?>" class="rounded me-3" alt="Show img" height="100" width="100" />
                                                                                                    </div>
                                                                                                    <div class="w-100">
                                                                                                        <div class="timeline-header flex-wrap mb-1 mt-3 mt-sm-0 align-items-center">
                                                                                                            <h6 class="mb-0 text-capitalize"><?= $hotspot_name; ?></h6>
                                                                                                            <button type="button" class="btn btn-icon btn-sm btn-outline-danger waves-effect border-0" href="javascript:void(0);" onclick="remove_itinerary_route_hotspot_in_list(<?= $hotspot_ID; ?>, <?= $itinerary_route_ID; ?>, <?= $itinerary_plan_ID; ?>, <?= $dayOfWeekNumeric; ?>, '<?= $TYPE; ?>')"><span class="ti ti-trash"></span></button>
                                                                                                        </div>
                                                                                                        <p class="my-1"><i class="ti ti-map-pin me-1 mb-1"></i><?= $hotspot_address; ?></p>
                                                                                                        <p class="my-1">
                                                                                                            <i class="ti ti-clock-filled me-1 mb-1"></i>
                                                                                                            <?php
                                                                                                            if ($hotspot_operating_hours[$dayOfWeekNumeric] != '') :
                                                                                                                $pattern = '/:\s*(.+)/';
                                                                                                                if (preg_match($pattern, $hotspot_operating_hours[$dayOfWeekNumeric], $matches)) {
                                                                                                                    // Get the matched data
                                                                                                                    $dataAfterColon = trim($matches[1]);
                                                                                                                    echo $dataAfterColon;
                                                                                                                } else {
                                                                                                                    echo "Time slots not available";
                                                                                                                }
                                                                                                            else :
                                                                                                                echo 'Time slots not available';
                                                                                                            endif;
                                                                                                            ?>
                                                                                                        </p>

                                                                                                        <div class="timeline-header flex-wrap mb-1 mt-3 mt-sm-0 align-items-center">
                                                                                                            <p class="mt-1 mb-0"><i class="ti ti-ticket me-1 ti-sm mb-1"></i>
                                                                                                                <?php if ($hotspot_amout == '' || $hotspot_amout == '0') :
                                                                                                                    echo 'No Fare';
                                                                                                                else :
                                                                                                                    echo $hotspot_amout;
                                                                                                                endif; ?>
                                                                                                            </p>
                                                                                                            <h6 class="text-primary mb-0">
                                                                                                                <?php for ($rate_count = 1; $rate_count <= round($hotspot_rating); $rate_count++) : ?>
                                                                                                                    <i class="ti ti-star-filled"></i>
                                                                                                                <?php endfor; ?>
                                                                                                            </h6>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <?php
                                                                                                if ($hotspot_description != '') : ?>
                                                                                                    <p class="mt-2" style="text-align: justify;">
                                                                                                        <?= $hotspot_description; ?>
                                                                                                    </p>
                                                                                                <?php endif; ?>

                                                                                                <div class="col-12 text-center">
                                                                                                    <?php
                                                                                                    $select_activity_query = sqlQUERY_LABEL("SELECT ACTIVITY.`activity_id`, ACTIVITY.`activity_title`, ACTIVITY.`hotspot_id`, ACTIVITY_TIME_SLOT.`time_slot_type`, ACTIVITY_TIME_SLOT.`special_date`,  ACTIVITY_TIME_SLOT.`start_time`, ACTIVITY_TIME_SLOT.`end_time` FROM `dvi_activity` AS ACTIVITY LEFT JOIN `dvi_activity_time_slot_details` AS ACTIVITY_TIME_SLOT ON ACTIVITY.`activity_id`=ACTIVITY_TIME_SLOT.`activity_id` WHERE ACTIVITY.`status` and ACTIVITY.`deleted` = '0' and ACTIVITY.`hotspot_ID`='$hotspot_ID' and ACTIVITY_TIME_SLOT.`status` and ACTIVITY_TIME_SLOT.`deleted` = '0' and ACTIVITY_TIME_SLOT.`start_time` <= '$hotspot_start_time' AND ACTIVITY_TIME_SLOT.`special_date`='$itinerary_route_date'") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
                                                                                                    $activity_count = sqlNUMOFROW_LABEL($select_activity_query);

                                                                                                    if ($activity_count == 0) :
                                                                                                        $select_activity_query = sqlQUERY_LABEL("SELECT ACTIVITY.`activity_id`, ACTIVITY.`activity_title`, ACTIVITY.`hotspot_id`, ACTIVITY_TIME_SLOT.`time_slot_type`, ACTIVITY_TIME_SLOT.`special_date`,  ACTIVITY_TIME_SLOT.`start_time`, ACTIVITY_TIME_SLOT.`end_time` FROM `dvi_activity` AS ACTIVITY LEFT JOIN `dvi_activity_time_slot_details` AS ACTIVITY_TIME_SLOT ON ACTIVITY.`activity_id`=ACTIVITY_TIME_SLOT.`activity_id` WHERE ACTIVITY.`status` and ACTIVITY.`deleted` = '0' and ACTIVITY.`hotspot_ID`='$hotspot_ID' and ACTIVITY_TIME_SLOT.`status` and ACTIVITY_TIME_SLOT.`deleted` = '0' and ACTIVITY_TIME_SLOT.`start_time` <= '$hotspot_start_time' AND ACTIVITY_TIME_SLOT.`special_date` IS NULL") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
                                                                                                        $activity_count = sqlNUMOFROW_LABEL($select_activity_query);
                                                                                                    endif;

                                                                                                    if ($activity_count > 0) :
                                                                                                    ?>
                                                                                                        <button type="button" class="btn btn-primary" onclick="showACTIVITYMODAL('<?= $itinerary_route_counter; ?>', '<?= $itinerary_plan_ID; ?>', '<?= $itinerary_route_ID; ?>', '<?= $route_hotspot_ID; ?>', '<?= $hotspot_ID; ?>', '<?= $dayOfWeekNumeric; ?>', '<?= $hotspot_start_time; ?>', '<?= $hotspot_end_time; ?>')">Add Activities </button>
                                                                                                    <?php endif; ?>
                                                                                                </div>
                                                                                                <div class="timeline-event-time timeline-event-time-itinerary"><?= date('g:i A', strtotime($hotspot_start_time)); ?> To <?= date('g:i A', strtotime($hotspot_end_time)); ?></div>
                                                                                            </div>


                                                                                            <?php
                                                                                            $selected_query = sqlQUERY_LABEL("SELECT ROUTE_ACTIVITY.`route_activity_ID`, ROUTE_ACTIVITY.`itinerary_plan_ID`, ROUTE_ACTIVITY.`itinerary_route_ID`, ROUTE_ACTIVITY.`hotspot_ID`, ROUTE_ACTIVITY.`route_hotspot_ID`, ROUTE_ACTIVITY.`activity_ID`, ROUTE_ACTIVITY.`activity_entry_time_label`, ROUTE_ACTIVITY.`activity_amout`, ROUTE_ACTIVITY.`activity_start_time`, ROUTE_ACTIVITY.`activity_end_time`, ACTIVITY.activity_id, ACTIVITY.activity_title, ACTIVITY.activity_description, ACTIVITY.hotspot_id, ACTIVITY.max_allowed_person_count FROM `dvi_itinerary_route_activity_details` ROUTE_ACTIVITY LEFT JOIN `dvi_activity` ACTIVITY ON ACTIVITY.activity_ID=ROUTE_ACTIVITY.activity_ID WHERE ROUTE_ACTIVITY.`itinerary_plan_ID`='$itinerary_plan_ID' AND ROUTE_ACTIVITY.`itinerary_route_ID`='$itinerary_route_ID' AND ROUTE_ACTIVITY.`hotspot_ID`='$hotspot_ID' AND ROUTE_ACTIVITY.`status`='1' AND ROUTE_ACTIVITY.`deleted`='0'") or die("#BRANCHLABEL-LABEL: SELECT_BRANCH_LABEL: " . sqlERROR_LABEL());
                                                                                            $activity_route_count = sqlNUMOFROW_LABEL($selected_query);

                                                                                            if ($activity_route_count > 0) :
                                                                                            ?>
                                                                                                <!-- Activities -->
                                                                                                <div class="row">
                                                                                                    <div class="col-12">
                                                                                                        <ul class="timeline timeline-center mt-1">
                                                                                                            <?php
                                                                                                            while ($fetch_route_hotspot_list_data = sqlFETCHARRAY_LABEL($selected_query)) :

                                                                                                                $activity_id = $fetch_route_hotspot_list_data['activity_id'];
                                                                                                                $activity_title = $fetch_route_hotspot_list_data['activity_title'];
                                                                                                                $activity_description = $fetch_route_hotspot_list_data['activity_description'];
                                                                                                                $max_allowed_person_count = $fetch_route_hotspot_list_data['max_allowed_person_count'];
                                                                                                                $route_activity_start_time = date('g:i A', strtotime($fetch_route_hotspot_list_data['activity_start_time']));
                                                                                                                $route_activity_end_time = date('g:i A', strtotime($fetch_route_hotspot_list_data['activity_end_time']));
                                                                                                                $activity_hotspot_location = getHOTSPOTDETAILS($fetch_route_hotspot_list_data['hotspot_ID'], 'label');

                                                                                                                $selected_activity_gallery_query = sqlQUERY_LABEL("SELECT `activity_image_gallery_details_id`,`activity_image_gallery_name` FROM `dvi_activity_image_gallery_details` WHERE `activity_id`='$activity_id' AND `status`='1' AND `deleted`='0' ORDER BY `activity_id` ASC") or die("#ACTIVITY_GALLERY-LABEL: SELECT_ACTIVITY_GALLERY_LABEL: " . sqlERROR_LABEL());
                                                                                                                while ($fetch_activity_gallery_list_data = sqlFETCHARRAY_LABEL($selected_activity_gallery_query)) :
                                                                                                                    $activity_image_gallery_details_id = $fetch_activity_gallery_list_data['activity_image_gallery_details_id'];
                                                                                                                    $activity_image_gallery_name = $fetch_activity_gallery_list_data['activity_image_gallery_name'];
                                                                                                                endwhile;
                                                                                                            ?>
                                                                                                                <li class="timeline-item timeline-item-activities">
                                                                                                                    <span class="timeline-indicator timeline-indicator-primary">
                                                                                                                        <i class="ti ti-trekking ti-sm"></i>
                                                                                                                    </span>
                                                                                                                    <div class="timeline-event timeline-event-activities pb-3 py-2 px-3">
                                                                                                                        <div class="timeline-header flex-wrap mb-1 mt-3 mt-sm-0 align-items-center">
                                                                                                                            <h6 class="mb-0 text-capitalize"><b><?= $activity_title; ?></b></h6>
                                                                                                                            <button type="button" class="btn btn-icon btn-sm btn-outline-danger waves-effect border-0" href="javascript:void(0);" onclick="remove_ITINEARY_ROUTE_ACTIVITY('<?= $route_hotspot_ID; ?>', '<?= $activity_id; ?>', '<?= $dayOfWeekNumeric; ?>', '<?= $itinerary_route_counter; ?>', '<?= $itinerary_route_date; ?>', '<?= $hotspot_ID; ?>')"><span class="ti ti-trash"></span></button>
                                                                                                                        </div>
                                                                                                                        <div class="d-flex flex-sm-row flex-column align-items-center">
                                                                                                                            <img src="uploads/activity_gallery/<?= $activity_image_gallery_name; ?>" class="rounded me-3" alt="Show img" height="80" width="80" />
                                                                                                                            <div class="w-100">
                                                                                                                                <p class="my-1"><i class="ti ti-clock-filled me-1 mb-1"></i><span class="mt-2">
                                                                                                                                        <?php
                                                                                                                                        $selected_time_slot_query = sqlQUERY_LABEL("SELECT `special_date`, `start_time`, `end_time` FROM `dvi_activity_time_slot_details` WHERE `activity_id`='$activity_id' AND `status` and `deleted` = '0' and `start_time` <= '$hotspot_start_time' and `special_date`='$itinerary_route_date'") or die("#BRANCHLABEL-LABEL: SELECT_BRANCH_LABEL: " . sqlERROR_LABEL());
                                                                                                                                        $activity_time_slot_query = sqlNUMOFROW_LABEL($selected_time_slot_query);

                                                                                                                                        if ($activity_time_slot_query == '0') :
                                                                                                                                            $selected_time_slot_query = sqlQUERY_LABEL("SELECT `special_date`, `start_time`, `end_time` FROM `dvi_activity_time_slot_details` WHERE `activity_id`='$activity_id' AND `status` and `deleted` = '0' and `start_time` <= '$hotspot_start_time' and `special_date` IS NULL") or die("#BRANCHLABEL-LABEL: SELECT_BRANCH_LABEL: " . sqlERROR_LABEL());
                                                                                                                                            $activity_time_slot_query = sqlNUMOFROW_LABEL($selected_time_slot_query);
                                                                                                                                        endif;
                                                                                                                                        if ($activity_time_slot_query > 0) :
                                                                                                                                            while ($fetch_time_slot_list_data = sqlFETCHARRAY_LABEL($selected_time_slot_query)) :
                                                                                                                                                $counter_time_slot++;
                                                                                                                                                $special_date = $fetch_time_slot_list_data['special_date'];

                                                                                                                                                $activity_start_time = date('H:i A', strtotime($fetch_time_slot_list_data['start_time']));
                                                                                                                                                $activity_end_time = date('H:i A', strtotime($fetch_time_slot_list_data['end_time']));
                                                                                                                                                if ($counter_time_slot == $activity_time_slot_query) :
                                                                                                                                                    echo $activity_start_time . ' to ' . $activity_end_time;
                                                                                                                                                else :
                                                                                                                                                    echo $activity_start_time . ' to ' . $activity_end_time . ', ';
                                                                                                                                                endif;
                                                                                                                                            endwhile;
                                                                                                                                        endif; ?>
                                                                                                                                    </span></p>
                                                                                                                                <p class="my-1"><i class="ti ti-users-group me-1 mb-1"></i><span class="mt-2">Maximum <?= $max_allowed_person_count; ?> Persons Allowed</span></p>
                                                                                                                                <div class="timeline-header flex-wrap mb-1 mt-3 mt-sm-0 align-items-center">
                                                                                                                                    <p class="mb-0"><i class="ti ti-ticket me-1 ti-sm"></i>
                                                                                                                                        <?php
                                                                                                                                        $month = date('F', strtotime($itinerary_route_date));
                                                                                                                                        $year = date('Y', strtotime($itinerary_route_date));
                                                                                                                                        $date = 'day_' . date('d', strtotime($itinerary_route_date));

                                                                                                                                        $selected_pricebook_query = sqlQUERY_LABEL("SELECT `year`, `month`, `price_type`, `$date` FROM `dvi_activity_pricebook` WHERE `activity_id`='$activity_id' AND `status`='1' and `deleted` = '0' AND `year`='$year' AND `month`='$month'") or die("#BRANCHLABEL-LABEL: SELECT_BRANCH_LABEL: " . sqlERROR_LABEL());
                                                                                                                                        $activity_pricebook_query = sqlNUMOFROW_LABEL($selected_pricebook_query);

                                                                                                                                        if ($activity_pricebook_query > 0) :
                                                                                                                                            while ($fetch_pricebook_list_data = sqlFETCHARRAY_LABEL($selected_pricebook_query)) :
                                                                                                                                                $price_type = $fetch_pricebook_list_data['price_type'];
                                                                                                                                                $price = $fetch_pricebook_list_data[$date];
                                                                                                                                                if ($price_type == '1') :
                                                                                                                                                    echo 'Adult: ' . $price;
                                                                                                                                                    $adult_present = true;
                                                                                                                                                elseif ($price_type == '2') :
                                                                                                                                                    if ($adult_present == true) :
                                                                                                                                                        echo ', Child: ' . $price;
                                                                                                                                                    else :
                                                                                                                                                        echo 'Child: ' . $price;
                                                                                                                                                    endif;
                                                                                                                                                    $child_present = true;
                                                                                                                                                elseif ($price_type == '3') :
                                                                                                                                                    if ($child_present == true) :
                                                                                                                                                        echo ', Infant: ' . $price;
                                                                                                                                                    else :
                                                                                                                                                        echo 'Infant: ' . $price;
                                                                                                                                                    endif;
                                                                                                                                                endif;
                                                                                                                                            endwhile;
                                                                                                                                        else :
                                                                                                                                            echo 'No Fare';
                                                                                                                                        endif; ?>
                                                                                                                                    </p>
                                                                                                                                    <h6 class="text-primary mb-0">
                                                                                                                                        <?php
                                                                                                                                        $selected_review_query = sqlQUERY_LABEL("SELECT `activity_rating` FROM `dvi_activity_review_details` WHERE `activity_id`='$activity_id' AND `status`='1' AND `deleted`='0'") or die("#BRANCHLABEL-LABEL: SELECT_BRANCH_LABEL: " . sqlERROR_LABEL());
                                                                                                                                        $activity_review_query = sqlNUMOFROW_LABEL($selected_review_query);

                                                                                                                                        if ($activity_review_query > 0) :
                                                                                                                                            while ($fetch_review_list_data = sqlFETCHARRAY_LABEL($selected_review_query)) :
                                                                                                                                                $totalRating += $fetch_review_list_data['activity_rating'];
                                                                                                                                            endwhile;
                                                                                                                                            $_rating = ($activity_review_query > 0) ? $totalRating / $activity_review_query : 0;
                                                                                                                                        endif;
                                                                                                                                        for ($rate_count = 1; $rate_count <= round($_rating); $rate_count++) : ?>
                                                                                                                                            <i class="ti ti-star-filled"></i>
                                                                                                                                        <?php endfor; ?>
                                                                                                                                    </h6>
                                                                                                                                    </h6>
                                                                                                                                </div>
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                        <?php if ($activity_description != '') : ?>
                                                                                                                            <p class="mt-2 mb-0" style="text-align: justify;">
                                                                                                                                <?= $activity_description; ?>
                                                                                                                            </p>
                                                                                                                        <?php endif; ?>
                                                                                                                        <div class="timeline-event-time timeline-event-time-activities"><?= $route_activity_start_time; ?> To <?= $route_activity_end_time; ?></div>
                                                                                                                    </div>
                                                                                                                </li>
                                                                                                            <?php endwhile; ?>
                                                                                                        </ul>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <!-- Activities -->
                                                                                            <?php endif; ?>
                                                                                        </li>
                                                                                    <?php endwhile; ?>
                                                                                <?php else : ?>
                                                                                    <li class="timeline-item timeline-item-transparent">
                                                                                        <span class="timeline-indicator-advanced timeline-indicator-warning">
                                                                                            <i class="ti ti-bell rounded-circle"></i>
                                                                                        </span>
                                                                                        <div class="timeline-event">
                                                                                            <div class="timeline-header mb-sm-0 mb-3">
                                                                                                <div class="d-flex align-items-center">
                                                                                                    <h6 class="mb-0 text-warning mt-1"><?= getGLOBALSETTING('custom_hotspot_or_activity'); ?>
                                                                                                    </h6>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="timeline-event-time timeline-event-time-itinerary"></div>
                                                                                        </div>
                                                                                    </li>
                                                                                <?php endif; ?>

                                                                                <li class="timeline-item timeline-item-transparent border-transparent">
                                                                                    <span class="timeline-point timeline-point-success"></span>
                                                                                    <div class="timeline-event">
                                                                                        <div class="timeline-header mb-sm-0 mb-3">
                                                                                            <h6 class="mb-0"><?= getGLOBALSETTING('accommodation_return'); ?></h6>
                                                                                        </div>
                                                                                        <div class="timeline-event-time timeline-event-time-itinerary">
                                                                                            <?php
                                                                                            if ($route_end_time != '') :
                                                                                                $select_itinerary_route_hotspot_details = sqlQUERY_LABEL("SELECT `route_hotspot_ID`, `hotspot_end_time` FROM `dvi_itinerary_route_hotspot_details` WHERE `deleted` = '0' and `status` = '1' and `itinerary_plan_ID` = '$itinerary_plan_ID' ORDER BY `route_hotspot_ID` ASC") or die("#1-UNABLE_TO_COLLECT_ROUTE_HOTSPOT_LIST:" . sqlERROR_LABEL());
                                                                                                $total_itinerary_route_hotspot_count = sqlNUMOFROW_LABEL($select_itinerary_route_hotspot_details);
                                                                                                while ($fetch_itinerary_route_hotspot_data = sqlFETCHARRAY_LABEL($select_itinerary_route_hotspot_details)) :
                                                                                                    $hotspot_end_time = $fetch_itinerary_route_data['hotspot_end_time'];
                                                                                                endwhile;
                                                                                                if ($total_itinerary_route_hotspot_count == 0) :
                                                                                                    $route_end_time_str = strtotime($route_end_time);

                                                                                                    // Set the end time to 11:59 PM
                                                                                                    $route_max_end_time_str = strtotime("11:59 PM");

                                                                                                    // Calculate the difference in seconds
                                                                                                    $time_difference = $route_max_end_time_str - $route_end_time_str;

                                                                                                    // If more than 1 hour remaining until 11:59 PM, adjust the end time
                                                                                                    if ($time_difference > 3600) : // 3600 seconds = 1 hour
                                                                                                        $end_time = $route_end_time_str + 3600; // Add 1 hour
                                                                                                    else :
                                                                                                        $end_time = $route_max_end_time_str; // No adjustment needed
                                                                                                    endif;

                                                                                                    // Format the times for display
                                                                                                    $start_time_formatted = date("g:i A", $route_end_time_str);
                                                                                                    $end_time_formatted = date("g:i A", $end_time);

                                                                                                    echo $start_time_formatted . ' To ' . $end_time_formatted;

                                                                                                else :
                                                                                                    echo date('g:i A', strtotime($route_end_time . ' -' . date('g', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . ' hour' . date('i', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . 'min')) . ' To ' . date('g:i A', strtotime($route_end_time));
                                                                                                endif;
                                                                                            else :
                                                                                                echo '<b class="text-muted">Need to update time !</b>';
                                                                                            endif;
                                                                                            ?>
                                                                                        </div>
                                                                                    </div>
                                                                                </li>
                                                                            </ul>
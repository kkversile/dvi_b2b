<?php

if ($_GET['type'] == 'itinerary_calculate_start_and_end') :

    $errors = [];
    $response = [];

    $end_latitude = $_POST['hotspot_latitude'];
    $end_longitude = $_POST['hotspot_longitude'];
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
    if ($_dayOfWeekNumeric == '') :
        $errors['dayOfWeekNumeric_required'] = true;
    endif;

    if (!empty($errors)) :
        //error call
        $response['success'] = false;
        $response['errors'] = $errors;
    else :
        //success call
        $response['success'] = true;

        $select_hotspot_list_query = sqlQUERY_LABEL("SELECT HOTSPOT_DETAILS.`hotspot_order`, HOTSPOT_DETAILS.`hotspot_ID`, HOTSPOT_PLACES.`hotspot_latitude`, HOTSPOT_PLACES.`hotspot_longitude`,HOTSPOT_PLACES.`hotspot_duration`, HOTSPOT_DETAILS.`hotspot_traveling_time`, HOTSPOT_DETAILS.`hotspot_travelling_distance`, HOTSPOT_DETAILS.`hotspot_start_time`, HOTSPOT_DETAILS.`hotspot_end_time` FROM `dvi_itinerary_route_hotspot_details` AS HOTSPOT_DETAILS LEFT JOIN `dvi_hotspot_place` AS HOTSPOT_PLACES ON HOTSPOT_PLACES.`hotspot_ID` = HOTSPOT_DETAILS.`hotspot_ID` WHERE HOTSPOT_DETAILS.`deleted` = '0' and HOTSPOT_DETAILS.`itinerary_plan_ID`='$_itinerary_plan_ID' and HOTSPOT_DETAILS.`itinerary_route_ID`='$_itinerary_route_ID' ORDER BY HOTSPOT_DETAILS.`hotspot_order` DESC LIMIT 1") or die("#1-UNABLE_TO_COLLECT_HOTSPOT_PLACE_LIST:" . sqlERROR_LABEL());
        $total_hotspot_list_num_rows_count = sqlNUMOFROW_LABEL($select_hotspot_list_query);
        if ($total_hotspot_list_num_rows_count > 0) :
            while ($fetch_hotspot_list_data = sqlFETCHARRAY_LABEL($select_hotspot_list_query)) :
                $hotspot_order = $fetch_hotspot_list_data['hotspot_order'] + 1;
                $hotspot_ID = $fetch_hotspot_list_data['hotspot_ID'];
                $start_latitude = $fetch_hotspot_list_data['hotspot_latitude'];
                $start_longitude = $fetch_hotspot_list_data['hotspot_longitude'];
                $hotspot_traveling_time = $fetch_hotspot_list_data['hotspot_traveling_time'];
                $hotspot_travelling_distance = $fetch_hotspot_list_data['hotspot_travelling_distance'];
                $start_time = $fetch_hotspot_list_data['hotspot_start_time'];
                $end_time = $fetch_hotspot_list_data['hotspot_end_time'];
                $hotspot_duration = $fetch_hotspot_list_data['hotspot_duration'];
            endwhile;
        else :
            $hotspot_order = '1';

            $select_itinerary_plan_query = sqlQUERY_LABEL("SELECT `location_name`, `location_latitude`, `location_longtitude`, `route_start_time`, `route_end_time` FROM `dvi_itinerary_route_details` WHERE `deleted` = '0' and `itinerary_route_ID`='$_itinerary_route_ID' and `itinerary_plan_ID` = '$_itinerary_plan_ID'") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
            $total_itinerary_plan_rows_count = sqlNUMOFROW_LABEL($select_itinerary_plan_query);
            if ($total_itinerary_plan_rows_count > 0) :
                while ($fetch_list_plan_data = sqlFETCHARRAY_LABEL($select_itinerary_plan_query)) :
                    $location_name = $fetch_list_plan_data['location_name'];
                    $start_latitude = $fetch_list_plan_data['location_latitude'];
                    $start_longitude = $fetch_list_plan_data['location_longtitude'];
                    $start_time = $fetch_list_plan_data['route_start_time'];
                    $start_time = date('H:i:s', strtotime($start_time . '+' . date('g', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . ' hour' . date('i', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . 'min'));
                    $end_time = $fetch_list_plan_data['route_end_time'];
                    $hotspot_duration = "";
                endwhile;
            endif;
        endif;

        $response['i_result'] = true;
        $response['result_success'] = true;
        $response['hotspot_order'] = $hotspot_order;
        $response['start_latitude'] = $start_latitude;
        $response['start_longitude'] = $start_longitude;
        $response['start_time'] = $start_time;
        $response['end_time'] = $end_time;
        $response['hotspot_duration'] = $hotspot_duration;
    endif;

    echo json_encode($response);

elseif ($_GET['type'] == 'itinerary_route_hotspot_details') :

    $errors = [];
    $response = [];

    $_hotspot_order = $_POST['hotspot_order'];
    $_distance = $_POST['distance'];
    $_time = $_POST['time'];
    $_start_time = $_POST['start_time'];
    $_end_time = $_POST['end_time'];
    $_hotspot_id = $_POST['hotspot_id'];
    $_itinerary_route_ID = $_POST['itinerary_route_ID'];
    $_itinerary_plan_ID = $_POST['itinerary_plan_ID'];
    $_dayOfWeekNumeric = $_POST['dayOfWeekNumeric'];
    $_hotspot_duration = $_POST['hotspot_duration'];

    if (empty($_hotspot_id)) :
        $errors['hotspot_id_required'] = true;
    endif;
    if (empty($_itinerary_route_ID)) :
        $errors['itinerary_route_ID_required'] = true;
    endif;
    if (empty($_itinerary_plan_ID)) :
        $errors['itinerary_plan_ID_required'] = true;
    endif;
    if ($_dayOfWeekNumeric == '') :
        $errors['dayOfWeekNumeric_required'] = true;
    endif;

    if (!empty($errors)) :
        //error call
        $response['success'] = false;
        $response['errors'] = $errors;
    else :
        //success call
        $response['success'] = true;

        // Extract hours and minutes from the duration string
        preg_match('/(\d+) hour/', $_time, $hours_match);
        preg_match('/(\d+) min/', $_time, $minutes_match);

        $hours = isset($hours_match[1]) ? $hours_match[1] : 0;
        $minutes = isset($minutes_match[1]) ? $minutes_match[1] : 0;

        // Format the time as H:i:s
        $formatted_time = sprintf('%02d:%02d:00', $hours, $minutes);

        if ($_hotspot_order == '1') :
            $hotspot_start_time = date('H:i:s', strtotime($_start_time . ' +' . $_time));
        else :
            $hotspot_start_time = date('H:i:s', strtotime($_end_time . ' +' . $_time));
        endif;
        if ($_hotspot_duration != "") :
            list($hours, $minutes, $seconds) = explode(':', $_hotspot_duration);
            $hours = intval($hours);
            $minutes = intval($minutes);
            $seconds = intval($seconds);
            if ($hours === 1) {
                $formatted_time = $hours . ' hour +' . $minutes . 'minutes';
            } else {
                $formatted_time = $hours . ' hours +' . $minutes . 'minutes';
            }
            $hotspot_end_time = date('H:i:s', strtotime($hotspot_start_time . $formatted_time));
        else :
            $hotspot_end_time = date('H:i:s', strtotime($hotspot_start_time . '+' . date('g', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . ' hour' . date('i', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . 'min'));
        endif;


        $hotspot_activity_skipping = '0';

        $select_itinerary_route_details_query = sqlQUERY_LABEL("SELECT `location_name`, `location_latitude`, `location_longtitude`, `route_start_time`, `route_end_time` FROM `dvi_itinerary_route_details` WHERE `deleted` = '0' and `itinerary_route_ID`='$_itinerary_route_ID' and `itinerary_plan_ID` = '$_itinerary_plan_ID'") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
        $fetch_route_details_list_plan_data = sqlFETCHARRAY_LABEL($select_itinerary_route_details_query);
        $route_day_end_time = $fetch_route_details_list_plan_data['route_end_time'];

        $select_hotspot_places_query = sqlQUERY_LABEL("SELECT `hotspot_timing_status` FROM `dvi_hotspot_place` WHERE `deleted` = '0' and `hotspot_ID`='$_hotspot_id'") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
        $fetch_hotspot_places_list_data = sqlFETCHARRAY_LABEL($select_hotspot_places_query);
        $hotspot_timing_status = $fetch_hotspot_places_list_data['hotspot_timing_status'];

        $select_itinerary_plan_query = sqlQUERY_LABEL("SELECT `hotspot_ID` FROM `dvi_hotspot_timing` WHERE `deleted` = '0' and `hotspot_ID`='$_hotspot_id' and `hotspot_timing_day` = '$_dayOfWeekNumeric' and ((hotspot_start_time <= '$hotspot_start_time' AND hotspot_end_time >= '$hotspot_start_time') OR `hotspot_open_all_time` = '1' )") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
        $total_itinerary_plan_rows_count = sqlNUMOFROW_LABEL($select_itinerary_plan_query);
        if ($total_itinerary_plan_rows_count > 0) :

            if (date('H:i:s', strtotime($route_day_end_time . ' -' . date('g', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . ' hour' . date('i', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . 'min')) > $hotspot_end_time) :

                $select_itinerary_plan_details_list_query = sqlQUERY_LABEL("SELECT `total_adult`, `total_children`, `total_infants` FROM `dvi_itinerary_plan_details` WHERE `deleted` = '0' and `itinerary_plan_ID` = '$_itinerary_plan_ID'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                while ($fetch_itinerary_plan_details_list_data = sqlFETCHARRAY_LABEL($select_itinerary_plan_details_list_query)) :
                    $total_adult = $fetch_itinerary_plan_details_list_data['total_adult'];
                    $total_children = $fetch_itinerary_plan_details_list_data['total_children'];
                    $total_infants = $fetch_itinerary_plan_details_list_data['total_infants'];
                endwhile;

                $select_hotspot_place_list_query = sqlQUERY_LABEL("SELECT `hotspot_adult_entry_cost`, `hotspot_child_entry_cost`, `hotspot_infant_entry_cost` FROM `dvi_hotspot_place` WHERE `deleted` = '0' and `hotspot_ID`='$_hotspot_id'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                while ($fetch_hotspot_place_list_data = sqlFETCHARRAY_LABEL($select_hotspot_place_list_query)) :
                    $hotspot_total_adult_entry_cost = $fetch_hotspot_place_list_data['hotspot_adult_entry_cost'] * $total_adult;
                    $hotspot_total_child_entry_cost = $fetch_hotspot_place_list_data['hotspot_child_entry_cost'] * $total_children;
                    $hotspot_total_infant_entry_cost = $fetch_hotspot_place_list_data['hotspot_infant_entry_cost'] * $total_infants;
                endwhile;

                $_hotspot_amout = $hotspot_total_adult_entry_cost + $hotspot_total_child_entry_cost + $hotspot_total_infant_entry_cost;

                $arrFields = array('`itinerary_plan_ID`', '`itinerary_route_ID`', '`hotspot_order`', '`hotspot_ID`', '`hotspot_entry_time_label`', '`hotspot_amout`', '`hotspot_traveling_time`', '`hotspot_travelling_distance`', '`hotspot_start_time`', '`hotspot_end_time`', '`hotspot_activity_skipping`', '`createdby`', '`status`');
                $arrValues = array("$_itinerary_plan_ID", "$_itinerary_route_ID", "$_hotspot_order", "$_hotspot_id", "$_dayOfWeekNumeric", "$_hotspot_amout", "$formatted_time", "$_distance", "$hotspot_start_time", "$hotspot_end_time", "$hotspot_activity_skipping", "$logged_user_id", "1");

                //INSERT
                if (sqlACTIONS("INSERT", "dvi_itinerary_route_hotspot_details", $arrFields, $arrValues, '')) :
                    $route_hotspot_ID = sqlINSERTID_LABEL();
                    $response['i_result'] = true;
                    $response['result_success'] = true;
                    $response['overall_trip_cost'] = getOVERLALLTRIPCOST($_itinerary_plan_ID);

                    $select_itinerary_route_details_list_query = sqlQUERY_LABEL("SELECT `itinerary_route_date` FROM `dvi_itinerary_route_details` WHERE `deleted` = '0' and `itinerary_route_ID` = '$_itinerary_route_ID' and `itinerary_plan_ID`='$_itinerary_plan_ID'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                    $fetch_itinerary_route_details_list_data = sqlFETCHARRAY_LABEL($select_itinerary_route_details_list_query);
                    $itinerary_route_date = $fetch_itinerary_route_details_list_data['itinerary_route_date'];
                    $itinerary_route_date = date('Y-m-d', strtotime($itinerary_route_date));

                    $select_activity_query = sqlQUERY_LABEL("SELECT ACTIVITY.`activity_id`, ACTIVITY.`activity_title`, ACTIVITY.`hotspot_id`, ACTIVITY_TIME_SLOT.`time_slot_type`, ACTIVITY_TIME_SLOT.`special_date`, ACTIVITY_TIME_SLOT.`start_time`, ACTIVITY_TIME_SLOT.`end_time` FROM `dvi_activity` AS ACTIVITY LEFT JOIN `dvi_activity_time_slot_details` AS ACTIVITY_TIME_SLOT ON ACTIVITY.`activity_id`=ACTIVITY_TIME_SLOT.`activity_id` WHERE ACTIVITY.`status` and ACTIVITY.`deleted` = '0' and ACTIVITY.`hotspot_id`='$_hotspot_id' and ACTIVITY_TIME_SLOT.`status`='1' and ACTIVITY_TIME_SLOT.`deleted` = '0' and ACTIVITY_TIME_SLOT.`start_time` <= '$hotspot_start_time' AND ACTIVITY_TIME_SLOT.`special_date`='$itinerary_route_date'") or die(" #1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
                    $total_activity_rows_count = sqlNUMOFROW_LABEL($select_activity_query);
                    if ($total_activity_rows_count > 0) :
                        $response['activity_available'] = true;
                        $response['route_hotspot_ID'] = $route_hotspot_ID;
                        $response['hotspot_start_time'] = $hotspot_start_time;
                        $response['hotspot_end_time'] = $hotspot_end_time;
                    else :
                        $select_activity_without_date_query = sqlQUERY_LABEL("SELECT ACTIVITY.`activity_id`, ACTIVITY.`activity_title`, ACTIVITY.`hotspot_id`, ACTIVITY_TIME_SLOT.`time_slot_type`, ACTIVITY_TIME_SLOT.`special_date`, ACTIVITY_TIME_SLOT.`start_time`, ACTIVITY_TIME_SLOT.`end_time` FROM `dvi_activity` AS ACTIVITY LEFT JOIN `dvi_activity_time_slot_details` AS ACTIVITY_TIME_SLOT ON ACTIVITY.`activity_id`=ACTIVITY_TIME_SLOT.`activity_id` WHERE ACTIVITY.`status` and ACTIVITY.`deleted` = '0' and ACTIVITY.`hotspot_id`='$_hotspot_id' and ACTIVITY_TIME_SLOT.`status`='1' and ACTIVITY_TIME_SLOT.`deleted` = '0' and ACTIVITY_TIME_SLOT.`start_time` <= '$hotspot_start_time' AND ACTIVITY_TIME_SLOT.`special_date` IS NULL") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
                        $total_activity_without_date_rows_count = sqlNUMOFROW_LABEL($select_activity_without_date_query);
                        if ($total_activity_without_date_rows_count > 0) :
                            $response['activity_available'] = true;
                            $response['route_hotspot_ID'] = $route_hotspot_ID;
                            $response['hotspot_start_time'] = $hotspot_start_time;
                            $response['hotspot_end_time'] = $hotspot_end_time;
                        else :
                            $response['activity_available'] = false;
                        endif;
                    endif;
                else :
                    $response['i_result'] = false;
                    $response['result_success'] = false;
                    $response['activity_available'] = false;
                endif;
            else :
                $response['i_result'] = false;
                $response['result_success'] = false;
                $response['hotspot_day_time_over_status'] = true;
                $response['hotspot_day_time_over'] = 'Tour ends at ' . date('g:i A', strtotime($route_day_end_time . ' -' . date('g', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . ' hour' . date('i', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . 'min')) . ' for that day; please update day end time for hotspot additions.';
            endif;
        else :

            $response['i_result'] = false;
            $response['result_success'] = false;
            $response['hotspot_not_available_status'] = true;

            $select_itinerary_plan_query = sqlQUERY_LABEL("SELECT `hotspot_start_time`, `hotspot_end_time` FROM `dvi_hotspot_timing` WHERE `deleted` = '0' and `hotspot_ID`='$_hotspot_id' and `hotspot_timing_day` = '$_dayOfWeekNumeric'") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
            $total_itinerary_plan_rows_count = sqlNUMOFROW_LABEL($select_itinerary_plan_query);
            while ($fetch_list_plan_data = sqlFETCHARRAY_LABEL($select_itinerary_plan_query)) :
                $counter++;
                $table_hotspot_start_time = $fetch_list_plan_data['hotspot_start_time'];
                $table_hotspot_end_time = $fetch_list_plan_data['hotspot_end_time'];

                $time .= date('g:i A', strtotime($table_hotspot_start_time)) . ' to ' . date('g:i A', strtotime($table_hotspot_end_time));

                if ($total_itinerary_plan_rows_count != $counter) :
                    $time .= ' ,';
                endif;
            endwhile;
            //Next available time: ' . $time . '.
            $response['hotspot_not_available'] = 'Please Update the Hotspot Available Time First !!!';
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
    if ($_dayOfWeekNumeric == '') :
        $errors['dayOfWeekNumeric_required'] = true;
    endif;

    if (!empty($errors)) :
        //error call
        $response['success'] = false;
        $response['errors'] = $errors;
    else :
        //success call
        $response['success'] = true;

        $select_route_hotspot_list_query = sqlQUERY_LABEL("SELECT HOTSPOT_DETAILS.`route_hotspot_ID`, HOTSPOT_DETAILS.`itinerary_plan_ID`, HOTSPOT_DETAILS.`itinerary_route_ID`, HOTSPOT_DETAILS.`hotspot_order`, HOTSPOT_DETAILS.`hotspot_ID`, HOTSPOT_DETAILS.`hotspot_traveling_time`, HOTSPOT_DETAILS.`hotspot_travelling_distance`, HOTSPOT_DETAILS.`hotspot_start_time`, HOTSPOT_DETAILS.`hotspot_end_time`, HOTSPOT_PLACES.`hotspot_latitude`, HOTSPOT_PLACES.`hotspot_longitude` FROM `dvi_itinerary_route_hotspot_details` AS HOTSPOT_DETAILS LEFT JOIN `dvi_hotspot_place` AS HOTSPOT_PLACES ON HOTSPOT_PLACES.`hotspot_ID` = HOTSPOT_DETAILS.`hotspot_ID` WHERE HOTSPOT_DETAILS.`itinerary_plan_ID`='$_itinerary_plan_ID' AND HOTSPOT_DETAILS.`itinerary_route_ID`='$_itinerary_route_ID' AND HOTSPOT_DETAILS.`status`='1' AND HOTSPOT_DETAILS.`deleted`='0'") or die("#1-UNABLE_TO_COLLECT_LIST:" . sqlERROR_LABEL());
        $total_route_hotspot_list_num_rows_count = sqlNUMOFROW_LABEL($select_route_hotspot_list_query);

        if ($total_route_hotspot_list_num_rows_count > 0) :
            while ($fetch_route_hotspot_list_data = sqlFETCHARRAY_LABEL($select_route_hotspot_list_query)) :
                $counter++;
                $route_hotspot_ID = $fetch_route_hotspot_list_data['route_hotspot_ID'];
                $itinerary_plan_ID = $fetch_route_hotspot_list_data['itinerary_plan_ID'];
                $itinerary_route_ID = $fetch_route_hotspot_list_data['itinerary_route_ID'];
                $hotspot_order = $fetch_route_hotspot_list_data['hotspot_order'];
                $hotspot_id = $fetch_route_hotspot_list_data['hotspot_ID'];
                $hotspot_traveling_time = $fetch_route_hotspot_list_data['hotspot_traveling_time'];
                $hotspot_travelling_distance = $fetch_route_hotspot_list_data['hotspot_travelling_distance'];
                $hotspot_start_time = $fetch_route_hotspot_list_data['hotspot_start_time'];
                $hotspot_end_time = $fetch_route_hotspot_list_data['hotspot_end_time'];
                $end_latitude = $fetch_route_hotspot_list_data['hotspot_latitude'];
                $end_longitude = $fetch_route_hotspot_list_data['hotspot_longitude'];

                if ($hotspot_id == $_hotspot_id) :
                    $re_order = '1';
                    $update_hotpot_order = $hotspot_order;
                    $sqlWhere = " `itinerary_plan_ID`='$_itinerary_plan_ID' AND `itinerary_route_ID`='$_itinerary_route_ID' AND `hotspot_ID`='$_hotspot_id' AND `hotspot_entry_time_label`='$_dayOfWeekNumeric' ";

                    //INSERT
                    if (sqlACTIONS("DELETE", "dvi_itinerary_route_hotspot_details", '', '', $sqlWhere)) :

                        $sqlWhere = " `itinerary_plan_ID`='$_itinerary_plan_ID' AND `itinerary_route_ID`='$_itinerary_route_ID' AND `hotspot_ID`='$_hotspot_id' AND `activity_entry_time_label`='$_dayOfWeekNumeric' ";
                        if (sqlACTIONS("DELETE", "dvi_itinerary_route_activity_details", '', '', $sqlWhere)) :
                        endif;

                        if ($total_route_hotspot_list_num_rows_count == $counter) :
                            $response['i_result'] = true;
                            $response['result_success'] = true;
                            $response['overall_trip_cost'] = getOVERLALLTRIPCOST($_itinerary_plan_ID);
                        endif;

                    endif;
                elseif ($re_order == '1') :
                    $previous_hotpot_order = $update_hotpot_order - 1;

                    $select_hotspot_list_query = sqlQUERY_LABEL("SELECT HOTSPOT_DETAILS.`hotspot_order`, HOTSPOT_DETAILS.`hotspot_ID`, HOTSPOT_PLACES.`hotspot_latitude`, HOTSPOT_PLACES.`hotspot_longitude`, HOTSPOT_DETAILS.`hotspot_traveling_time`, HOTSPOT_DETAILS.`hotspot_travelling_distance`, HOTSPOT_DETAILS.`hotspot_start_time`, HOTSPOT_DETAILS.`hotspot_end_time` FROM `dvi_itinerary_route_hotspot_details` AS HOTSPOT_DETAILS LEFT JOIN `dvi_hotspot_place` AS HOTSPOT_PLACES ON HOTSPOT_PLACES.`hotspot_ID` = HOTSPOT_DETAILS.`hotspot_ID` WHERE HOTSPOT_DETAILS.`deleted` = '0' and HOTSPOT_DETAILS.`itinerary_plan_ID`='$_itinerary_plan_ID' and HOTSPOT_DETAILS.`itinerary_route_ID`='$_itinerary_route_ID' and HOTSPOT_DETAILS.`hotspot_order`='$previous_hotpot_order' ORDER BY HOTSPOT_DETAILS.`hotspot_order`") or die("#1-UNABLE_TO_COLLECT_HOTSPOT_PLACE_LIST:" . sqlERROR_LABEL());

                    $total_hotspot_list_num_rows_count = sqlNUMOFROW_LABEL($select_hotspot_list_query);
                    if ($total_hotspot_list_num_rows_count > 0 && $previous_hotpot_order != '0') :
                        while ($fetch_hotspot_list_data = sqlFETCHARRAY_LABEL($select_hotspot_list_query)) :
                            $update_hotpot_order = $fetch_hotspot_list_data['hotspot_order'] + 1;
                            $hotspot_ID = $fetch_hotspot_list_data['hotspot_ID'];
                            $start_latitude = $fetch_hotspot_list_data['hotspot_latitude'];
                            $start_longitude = $fetch_hotspot_list_data['hotspot_longitude'];
                            $hotspot_traveling_time = $fetch_hotspot_list_data['hotspot_traveling_time'];
                            $hotspot_travelling_distance = $fetch_hotspot_list_data['hotspot_travelling_distance'];
                            $start_time = $fetch_hotspot_list_data['hotspot_start_time'];
                            $end_time = $fetch_hotspot_list_data['hotspot_end_time'];
                        endwhile;
                    else :
                        $update_hotpot_order = '1';

                        $select_itinerary_plan_query = sqlQUERY_LABEL("SELECT `location_name`, `location_latitude`, `location_longtitude`, `route_start_time`, `route_end_time` FROM `dvi_itinerary_route_details` WHERE `deleted` = '0' and `itinerary_route_ID`='$_itinerary_route_ID' and `itinerary_plan_ID` = '$_itinerary_plan_ID'") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
                        $total_itinerary_plan_rows_count = sqlNUMOFROW_LABEL($select_itinerary_plan_query);
                        if ($total_itinerary_plan_rows_count > 0) :
                            while ($fetch_list_plan_data = sqlFETCHARRAY_LABEL($select_itinerary_plan_query)) :
                                $location_name = $fetch_list_plan_data['location_name'];
                                $start_latitude = $fetch_list_plan_data['location_latitude'];
                                $start_longitude = $fetch_list_plan_data['location_longtitude'];
                                $start_time = $fetch_list_plan_data['route_start_time'];
                                $start_time = date('H:i:s', strtotime($start_time . ' +' . date('g', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . ' hour' . date('i', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . 'min'));
                                $end_time = $fetch_list_plan_data['route_end_time'];
                            endwhile;
                        endif;
                    endif;

                    $travel_distance = calculateTravelDistanceAndTime($start_latitude, $start_longitude, $end_latitude, $end_longitude, $GOOGLEMAP_API_KEY);
                    $_hotspot_order = $update_hotpot_order;
                    $_distance = $travel_distance['distance'];
                    $_time = $travel_distance['duration'];
                    $_start_time = $start_time;
                    $_end_time = $end_time;
                    $_hotspot_id = $hotspot_id;
                    $_itinerary_route_ID = $_itinerary_route_ID;
                    $_itinerary_plan_ID = $_itinerary_plan_ID;
                    $_dayOfWeekNumeric = $_dayOfWeekNumeric;

                    // Extract hours and minutes from the duration string
                    preg_match('/(\d+) hour/', $_time, $hours_match);
                    preg_match('/(\d+) min/', $_time, $minutes_match);

                    $hours = isset($hours_match[1]) ? $hours_match[1] : 0;
                    $minutes = isset($minutes_match[1]) ? $minutes_match[1] : 0;

                    // Format the time as H:i:s
                    $formatted_time = sprintf('%02d:%02d:00', $hours, $minutes);

                    if ($_hotspot_order == '1') :
                        $hotspot_start_time = date('H:i:s', strtotime($_start_time . ' +' . $_time));
                    else :
                        $hotspot_start_time = date('H:i:s', strtotime($_end_time . ' +' . $_time));
                    endif;
                    $hotspot_end_time = date('H:i:s', strtotime($hotspot_start_time . ' +' . date('g', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . ' hour' . date('i', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . 'min'));
                    $hotspot_activity_skipping = '0';

                    $select_itinerary_route_details_query = sqlQUERY_LABEL("SELECT `location_name`, `location_latitude`, `location_longtitude`, `route_start_time`, `route_end_time` FROM `dvi_itinerary_route_details` WHERE `deleted` = '0' and `itinerary_route_ID`='$_itinerary_route_ID' and `itinerary_plan_ID` = '$_itinerary_plan_ID'") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
                    $fetch_route_details_list_plan_data = sqlFETCHARRAY_LABEL($select_itinerary_route_details_query);
                    $route_day_end_time = $fetch_route_details_list_plan_data['route_end_time'];

                    $select_hotspot_places_query = sqlQUERY_LABEL("SELECT `hotspot_timing_status` FROM `dvi_hotspot_place` WHERE `deleted` = '0' and `hotspot_ID`='$_hotspot_id'") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
                    $fetch_hotspot_places_list_data = sqlFETCHARRAY_LABEL($select_hotspot_places_query);
                    $hotspot_timing_status = $fetch_hotspot_places_list_data['hotspot_timing_status'];

                    $select_itinerary_plan_query = sqlQUERY_LABEL("SELECT `hotspot_ID` FROM `dvi_hotspot_timing` WHERE `deleted` = '0' and `hotspot_ID`='$_hotspot_id' and `hotspot_timing_day` = '$_dayOfWeekNumeric' and ((hotspot_start_time <= '$hotspot_start_time' AND hotspot_end_time>= '$hotspot_end_time') OR `hotspot_open_all_time` = '1' )") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
                    $total_itinerary_plan_rows_count = sqlNUMOFROW_LABEL($select_itinerary_plan_query);
                    if ($total_itinerary_plan_rows_count > 0 || $hotspot_timing_status == '0') :
                        if (date('H:i:s', strtotime($route_day_end_time . ' -' . date('g', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . ' hour' . date('i', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . 'min')) > $hotspot_end_time) :

                            $select_itinerary_plan_details_list_query = sqlQUERY_LABEL("SELECT `total_adult`, `total_children`, `total_infants` FROM `dvi_itinerary_plan_details` WHERE `deleted` = '0' and `itinerary_plan_ID` = '$_itinerary_plan_ID'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                            while ($fetch_itinerary_plan_details_list_data = sqlFETCHARRAY_LABEL($select_itinerary_plan_details_list_query)) :
                                $total_adult = $fetch_itinerary_plan_details_list_data['total_adult'];
                                $total_children = $fetch_itinerary_plan_details_list_data['total_children'];
                                $total_infants = $fetch_itinerary_plan_details_list_data['total_infants'];
                            endwhile;

                            $select_hotspot_place_list_query = sqlQUERY_LABEL("SELECT `hotspot_adult_entry_cost`, `hotspot_child_entry_cost`, `hotspot_infant_entry_cost` FROM `dvi_hotspot_place` WHERE `deleted` = '0' and `hotspot_ID`='$_hotspot_id'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                            while ($fetch_hotspot_place_list_data = sqlFETCHARRAY_LABEL($select_hotspot_place_list_query)) :
                                $hotspot_total_adult_entry_cost = $fetch_hotspot_place_list_data['hotspot_adult_entry_cost'] * $total_adult;
                                $hotspot_total_child_entry_cost = $fetch_hotspot_place_list_data['hotspot_child_entry_cost'] * $total_children;
                                $hotspot_total_infant_entry_cost = $fetch_hotspot_place_list_data['hotspot_infant_entry_cost'] * $total_infants;
                            endwhile;

                            $_hotspot_amout = $hotspot_total_adult_entry_cost + $hotspot_total_child_entry_cost + $hotspot_total_infant_entry_cost;

                            $arrFields = array('`itinerary_plan_ID`', '`itinerary_route_ID`', '`hotspot_order`', '`hotspot_ID`', '`hotspot_entry_time_label`', '`hotspot_amout`', '`hotspot_traveling_time`', '`hotspot_travelling_distance`', '`hotspot_start_time`', '`hotspot_end_time`', '`hotspot_activity_skipping`', '`createdby`', '`status`');
                            $arrValues = array("$_itinerary_plan_ID", "$_itinerary_route_ID", "$_hotspot_order", "$_hotspot_id", "$_dayOfWeekNumeric", "$_hotspot_amout", "$formatted_time", "$_distance", "$hotspot_start_time", "$hotspot_end_time", "$hotspot_activity_skipping", "$logged_user_id", "1");
                            $sqlWhere = " `itinerary_plan_ID`='$_itinerary_plan_ID' AND `itinerary_route_ID`='$_itinerary_route_ID' AND `hotspot_ID`='$_hotspot_id' AND `hotspot_entry_time_label`='$_dayOfWeekNumeric' AND `route_hotspot_ID`='$route_hotspot_ID' ";

                            //INSERT
                            if (sqlACTIONS("UPDATE", "dvi_itinerary_route_hotspot_details", $arrFields, $arrValues, $sqlWhere)) :
                                $response['i_result'] = true;
                                $response['result_success'] = true;
                                $response['overall_trip_cost'] = getOVERLALLTRIPCOST($_itinerary_plan_ID);
                            else :
                                $response['i_result'] = false;
                                $response['result_success'] = false;
                            endif;
                        else :
                            $response['i_result'] = false;
                            $response['result_success'] = false;
                            $response['hotspot_day_time_over_status'] = true;
                            $response['hotspot_day_time_over'] = 'Tour ends at ' . date('g:i A', strtotime($route_day_end_time . ' -' . date('g', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . ' hour' . date('i', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . 'min')) . ' for that day; please update day end time for hotspot additions.';
                        endif;
                    else :
                        $response['i_result'] = false;
                        $response['result_success'] = false;
                        $response['hotspot_not_available_status'] = true;

                        $select_itinerary_plan_query = sqlQUERY_LABEL("SELECT `hotspot_start_time`, `hotspot_end_time` FROM `dvi_hotspot_timing` WHERE `deleted` = '0' and `hotspot_ID`='$_hotspot_id' and `hotspot_timing_day` = '$_dayOfWeekNumeric'") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
                        $total_itinerary_plan_rows_count = sqlNUMOFROW_LABEL($select_itinerary_plan_query);
                        while ($fetch_list_plan_data = sqlFETCHARRAY_LABEL($select_itinerary_plan_query)) :
                            $counter++;
                            $table_hotspot_start_time = $fetch_list_plan_data['hotspot_start_time'];
                            $table_hotspot_end_time = $fetch_list_plan_data['hotspot_end_time'];

                            $time .= date('g:i A', strtotime($table_hotspot_start_time)) . ' to ' . date('g:i A', strtotime($table_hotspot_end_time));

                            if ($total_itinerary_plan_rows_count != $counter) :
                                $time .= ' ,';
                            endif;
                        endwhile;

                        $response['hotspot_not_available'] = 'Next available time: ' . $time . '.';
                    endif;

                endif;
            endwhile;
        endif;
    endif;

    echo json_encode($response);

elseif ($_GET['type'] == 'itinerary_route_activity_details') :

    $errors = [];
    $response = [];

    $_route_hotspot_ID = $_POST['route_hotspot_ID'];
    $_activity_id = $_POST['activity_id'];
    $_dayOfWeekNumeric = $_POST['dayOfWeekNumeric'];
    $_hotspot_id = $_POST['hotspot_id'];

    if (empty($_route_hotspot_ID)) :
        $errors['route_hotspot_ID_required'] = true;
    endif;
    if (empty($_activity_id)) :
        $errors['activity_id_required'] = true;
    endif;
    if ($_dayOfWeekNumeric == '') :
        $errors['dayOfWeekNumeric_required'] = true;
    endif;

    if (!empty($errors)) :
        //error call
        $response['success'] = false;
        $response['errors'] = $errors;
    else :
        //success call
        $response['success'] = true;

        $select_route_activity_list_query = sqlQUERY_LABEL("SELECT `route_hotspot_ID`, `itinerary_plan_ID`, `itinerary_route_ID`, `hotspot_ID`, `hotspot_start_time`, `hotspot_end_time`, `hotspot_activity_skipping` FROM `dvi_itinerary_route_hotspot_details` WHERE `route_hotspot_ID`='$_route_hotspot_ID' AND `status`='1' AND `deleted`='0'") or die("#1-UNABLE_TO_COLLECT_LIST:" . sqlERROR_LABEL());
        $total_route_activity_list_num_rows_count = sqlNUMOFROW_LABEL($select_route_activity_list_query);
        if ($total_route_activity_list_num_rows_count > 0) :
            while ($fetch_route_activity_list_data = sqlFETCHARRAY_LABEL($select_route_activity_list_query)) :
                $counter++;
                $_itinerary_plan_ID = $fetch_route_activity_list_data['itinerary_plan_ID'];
                $_itinerary_route_ID = $fetch_route_activity_list_data['itinerary_route_ID'];
                //$_hotspot_id = $fetch_route_activity_list_data['hotspot_ID'];
                $_start_time = $fetch_route_activity_list_data['hotspot_start_time'];
                $_hotspot_end_time = $fetch_route_activity_list_data['hotspot_end_time'];
                $_hotspot_activity_skipping = $fetch_route_activity_list_data['hotspot_activity_skipping'];
            endwhile;
        endif;

        $select_route_hotspot_list_query = sqlQUERY_LABEL("SELECT HOTSPOT_DETAILS.`route_hotspot_ID`, HOTSPOT_DETAILS.`itinerary_plan_ID`, HOTSPOT_DETAILS.`itinerary_route_ID`, HOTSPOT_DETAILS.`hotspot_order`, HOTSPOT_DETAILS.`hotspot_ID`, HOTSPOT_DETAILS.`hotspot_traveling_time`, HOTSPOT_DETAILS.`hotspot_travelling_distance`, HOTSPOT_DETAILS.`hotspot_start_time`, HOTSPOT_DETAILS.`hotspot_end_time`, HOTSPOT_PLACES.`hotspot_latitude`, HOTSPOT_PLACES.`hotspot_longitude` FROM `dvi_itinerary_route_hotspot_details` AS HOTSPOT_DETAILS LEFT JOIN `dvi_hotspot_place` AS HOTSPOT_PLACES ON HOTSPOT_PLACES.`hotspot_ID` = HOTSPOT_DETAILS.`hotspot_ID` WHERE HOTSPOT_DETAILS.`itinerary_plan_ID`='$_itinerary_plan_ID' AND HOTSPOT_DETAILS.`itinerary_route_ID`='$_itinerary_route_ID' AND HOTSPOT_DETAILS.`status`='1' AND HOTSPOT_DETAILS.`deleted`='0'") or die("#1-UNABLE_TO_COLLECT_LIST:" . sqlERROR_LABEL());
        $total_route_hotspot_list_num_rows_count = sqlNUMOFROW_LABEL($select_route_hotspot_list_query);

        if ($total_route_hotspot_list_num_rows_count > 0) :
            while ($fetch_route_hotspot_list_data = sqlFETCHARRAY_LABEL($select_route_hotspot_list_query)) :
                $route_hotspot_ID = $fetch_route_hotspot_list_data['route_hotspot_ID'];
                $itinerary_plan_ID = $fetch_route_hotspot_list_data['itinerary_plan_ID'];
                $itinerary_route_ID = $fetch_route_hotspot_list_data['itinerary_route_ID'];
                $hotspot_order = $fetch_route_hotspot_list_data['hotspot_order'];
                $hotspot_id = $fetch_route_hotspot_list_data['hotspot_ID'];
                $hotspot_traveling_time = $fetch_route_hotspot_list_data['hotspot_traveling_time'];
                $hotspot_travelling_distance = $fetch_route_hotspot_list_data['hotspot_travelling_distance'];
                $hotspot_start_time = $fetch_route_hotspot_list_data['hotspot_start_time'];
                $hotspot_end_time = $fetch_route_hotspot_list_data['hotspot_end_time'];
                $end_latitude = $fetch_route_hotspot_list_data['hotspot_latitude'];
                $end_longitude = $fetch_route_hotspot_list_data['hotspot_longitude'];

                if ($hotspot_id == $_hotspot_id) :
                    $reorder_hotspot = '1';
                    $start_latitude = $fetch_route_hotspot_list_data['hotspot_latitude'];
                    $start_longitude = $fetch_route_hotspot_list_data['hotspot_longitude'];

                    $select_activity_list_query = sqlQUERY_LABEL("SELECT `route_activity_ID`, `activity_order`, `activity_ID`, `activity_entry_time_label`, `activity_start_time`, `activity_end_time` FROM dvi_itinerary_route_activity_details WHERE `hotspot_ID`='$_hotspot_id' AND `itinerary_plan_ID`= '$_itinerary_plan_ID' AND `itinerary_route_ID`='$_itinerary_route_ID' AND `route_hotspot_ID`='$_route_hotspot_ID' AND `status`='1' AND `deleted`='0'") or die("#1-UNABLE_TO_COLLECT_LIST:" . sqlERROR_LABEL());
                    $total_activity_count = sqlNUMOFROW_LABEL($select_activity_list_query);

                    if ($total_activity_count > 0) :
                        while ($fetch_activity_data = sqlFETCHARRAY_LABEL($select_activity_list_query)) :
                            $_route_activity_ID = $fetch_activity_data['route_activity_ID'];
                            $_activity_order = $fetch_activity_data['activity_order'];
                            $_activity_ID = $fetch_activity_data['activity_ID'];
                            $_activity_entry_time_label = $fetch_activity_data['activity_entry_time_label'];
                            $_activity_start_time = $fetch_activity_data['activity_start_time'];
                            $_activity_end_time = $fetch_activity_data['activity_end_time'];

                            /*if ($_activity_id == $_activity_ID) :
                $_reorder_activity = '1';
                $update_activity_order = $_activity_order;
                $previous_activity_start_time = $fetch_activity_data['activity_start_time'];

                $sqlWhere = " `itinerary_plan_ID`='$_itinerary_plan_ID' AND `itinerary_route_ID`='$_itinerary_route_ID' AND `hotspot_ID`='$_hotspot_id' AND `activity_entry_time_label`='$_dayOfWeekNumeric' AND `activity_ID`='$_activity_id' ";

                //DELETE
                if (sqlACTIONS("DELETE", "dvi_itinerary_route_activity_details", '', '', $sqlWhere)) :
                if ($total_activity_count == '1') :
                $activity_end_time = $previous_activity_start_time;
                endif;

                $response['i_result'] = true;
                $response['result_success'] = true;
                $response['itinerary_plan_ID'] = $_itinerary_plan_ID;
                $response['itinerary_route_ID'] = $_itinerary_route_ID;
                $response['overall_trip_cost'] = getOVERLALLTRIPCOST($_itinerary_plan_ID);
                else :
                $response['i_result'] = false;
                $response['result_success'] = false;
                endif;
                elseif ($_reorder_activity == '1') :*/
                            $previous_activity_order = $update_activity_order - 1;

                            $activity_start_time = $previous_activity_start_time;

                            $activity_duration = getACTIVITYDETAILS($_activity_ID, 'activity_duration');
                            $activity_duration = date('H', strtotime($activity_duration)) . 'hours ' . date('i', strtotime($activity_duration)) . 'mins';

                            $activity_end_time = date('H:i:s', strtotime($previous_activity_start_time . ' +' . $activity_duration));

                            $select_itinerary_plan_details_list_query = sqlQUERY_LABEL("SELECT `total_adult`, `total_children`, `total_infants` FROM `dvi_itinerary_plan_details` WHERE `deleted` = '0' and `itinerary_plan_ID` = '$_itinerary_plan_ID'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                            while ($fetch_itinerary_plan_details_list_data = sqlFETCHARRAY_LABEL($select_itinerary_plan_details_list_query)) :
                                $total_adult = $fetch_itinerary_plan_details_list_data['total_adult'];
                                $total_children = $fetch_itinerary_plan_details_list_data['total_children'];
                                $total_infants = $fetch_itinerary_plan_details_list_data['total_infants'];
                            endwhile;

                            $select_itinerary_route_details_list_query = sqlQUERY_LABEL("SELECT `itinerary_route_date` FROM `dvi_itinerary_route_details` WHERE `deleted` = '0' and `itinerary_route_ID` = '$_itinerary_route_ID' and `itinerary_plan_ID`='$_itinerary_plan_ID'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                            $fetch_itinerary_route_details_list_data = sqlFETCHARRAY_LABEL($select_itinerary_route_details_list_query);
                            $itinerary_route_date = $fetch_itinerary_route_details_list_data['itinerary_route_date'];

                            $month = date('F', strtotime($itinerary_route_date));
                            $year = date('Y', strtotime($itinerary_route_date));
                            $date = 'day_' . date('d', strtotime($itinerary_route_date));
                            $itinerary_date = date('Y-m-d', strtotime($itinerary_route_date));

                            $selected_pricebook_query = sqlQUERY_LABEL("SELECT `year`, `month`, `price_type`, `$date` FROM `dvi_activity_pricebook` WHERE `activity_id`='$_activity_ID' AND `status`='1' and `deleted` = '0' AND `year`='$year' AND `month`='$month'") or die("#BRANCHLABEL-LABEL: SELECT_BRANCH_LABEL: " . sqlERROR_LABEL());
                            $activity_pricebook_query = sqlNUMOFROW_LABEL($selected_pricebook_query);

                            if ($activity_pricebook_query > 0) :
                                while ($fetch_pricebook_list_data = sqlFETCHARRAY_LABEL($selected_pricebook_query)) :
                                    $price_type = $fetch_pricebook_list_data['price_type'];
                                    $price = $fetch_pricebook_list_data[$date];
                                    if ($price_type == '1') :
                                        $activity_total_adult_entry_cost = $price * $total_adult;
                                    elseif ($price_type == '2') :
                                        $activity_total_child_entry_cost = $price * $total_children;
                                    elseif ($price_type == '3') :
                                        $activity_total_infant_entry_cost = $price * $total_infants;
                                    endif;
                                endwhile;
                                $_activity_amout = $activity_total_adult_entry_cost + $activity_total_child_entry_cost + $activity_total_infant_entry_cost;
                            else :
                                $_activity_amout = 0;
                            endif;

                            $arrFields_activity = array('`itinerary_plan_ID`', '`itinerary_route_ID`', '`hotspot_ID`', '`route_hotspot_ID`', '`activity_order`', '`activity_ID`', '`activity_entry_time_label`', '`activity_amout`', '`activity_start_time`', '`activity_end_time`', '`createdby`', '`status`');
                            $arrValues_activity = array("$_itinerary_plan_ID", "$_itinerary_route_ID", "$_hotspot_id", "$_route_hotspot_ID", "$previous_activity_order", "$_activity_ID", "$_dayOfWeekNumeric", "$_activity_amout", "$activity_start_time", "$activity_end_time", "$logged_user_id", "1");

                            $sqlWhere_activity = " `itinerary_plan_ID`='$_itinerary_plan_ID' AND `itinerary_route_ID`='$_itinerary_route_ID' AND `hotspot_ID`='$_hotspot_id' AND `activity_entry_time_label`='$_dayOfWeekNumeric' AND `route_hotspot_ID`='$_route_hotspot_ID' AND `activity_ID`='$_activity_ID' ";

                            //UPDATE
                            if (sqlACTIONS("UPDATE", "dvi_itinerary_route_activity_details", $arrFields_activity, $arrValues_activity, $sqlWhere_activity)) :
                                $response['i_result'] = true;
                                $response['result_success'] = true;
                                $response['itinerary_plan_ID'] = $_itinerary_plan_ID;
                                $response['itinerary_route_ID'] = $_itinerary_route_ID;
                                $response['overall_trip_cost'] = getOVERLALLTRIPCOST($_itinerary_plan_ID);
                            else :
                                $response['i_result'] = false;
                                $response['result_success'] = false;
                            endif;
                        //endif;
                        //$update_activity_order++;
                        endwhile;
                        $end_time = $activity_end_time;
                        $arrFields = array('`hotspot_end_time`');
                        $arrValues = array("$activity_end_time");
                        $sqlWhere = " `itinerary_plan_ID`='$_itinerary_plan_ID' AND `itinerary_route_ID`='$_itinerary_route_ID' AND `hotspot_ID`='$_hotspot_id' AND `hotspot_entry_time_label`='$_dayOfWeekNumeric' AND `route_hotspot_ID`='$_route_hotspot_ID' ";

                        //UPDATE
                        if (sqlACTIONS("UPDATE", "dvi_itinerary_route_hotspot_details", $arrFields, $arrValues, $sqlWhere)) :
                        endif;
                    else :
                        $_activity_order = 1;
                        $activity_start_time = date('H:i:s', strtotime($_start_time . ' +' . date('g', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . ' hour' . date('i', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . 'min'));

                        $activity_duration = getACTIVITYDETAILS($_activity_id, 'activity_duration');

                        $activity_duration = date('H', strtotime($activity_duration)) . 'hours ' . date('i', strtotime($activity_duration)) . 'mins';

                        $activity_end_time = date('H:i:s', strtotime($activity_start_time . ' +' . $activity_duration));
                        $end_time = $activity_end_time;

                        $select_itinerary_plan_details_list_query = sqlQUERY_LABEL("SELECT `total_adult`, `total_children`, `total_infants` FROM `dvi_itinerary_plan_details` WHERE `deleted` = '0' and `itinerary_plan_ID` = '$_itinerary_plan_ID'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                        while ($fetch_itinerary_plan_details_list_data = sqlFETCHARRAY_LABEL($select_itinerary_plan_details_list_query)) :
                            $total_adult = $fetch_itinerary_plan_details_list_data['total_adult'];
                            $total_children = $fetch_itinerary_plan_details_list_data['total_children'];
                            $total_infants = $fetch_itinerary_plan_details_list_data['total_infants'];
                        endwhile;

                        $select_itinerary_route_details_list_query = sqlQUERY_LABEL("SELECT `itinerary_route_date` FROM `dvi_itinerary_route_details` WHERE `deleted` = '0' and `itinerary_route_ID` = '$_itinerary_route_ID' and `itinerary_plan_ID`='$_itinerary_plan_ID'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                        $fetch_itinerary_route_details_list_data = sqlFETCHARRAY_LABEL($select_itinerary_route_details_list_query);
                        $itinerary_route_date = $fetch_itinerary_route_details_list_data['itinerary_route_date'];

                        $month = date('F', strtotime($itinerary_route_date));
                        $year = date('Y', strtotime($itinerary_route_date));
                        $date = 'day_' . date('d', strtotime($itinerary_route_date));
                        $itinerary_date = date('Y-m-d', strtotime($itinerary_route_date));

                        $selected_pricebook_query = sqlQUERY_LABEL("SELECT `year`, `month`, `price_type`, `$date` FROM `dvi_activity_pricebook` WHERE `activity_id`='$_activity_id' AND `status`='1' and `deleted` = '0' AND `year`='$year' AND `month`='$month'") or die("#BRANCHLABEL-LABEL: SELECT_BRANCH_LABEL: " . sqlERROR_LABEL());
                        $activity_pricebook_query = sqlNUMOFROW_LABEL($selected_pricebook_query);

                        if ($activity_pricebook_query > 0) :
                            while ($fetch_pricebook_list_data = sqlFETCHARRAY_LABEL($selected_pricebook_query)) :
                                $price_type = $fetch_pricebook_list_data['price_type'];
                                $price = $fetch_pricebook_list_data[$date];
                                if ($price_type == '1') :
                                    $activity_total_adult_entry_cost = $price * $total_adult;
                                elseif ($price_type == '2') :
                                    $activity_total_child_entry_cost = $price * $total_children;
                                elseif ($price_type == '3') :
                                    $activity_total_infant_entry_cost = $price * $total_infants;
                                endif;
                            endwhile;
                            $_activity_amout = $activity_total_adult_entry_cost + $activity_total_child_entry_cost + $activity_total_infant_entry_cost;
                        else :
                            $_activity_amout = 0;
                        endif;

                        $arrFields = array('`itinerary_plan_ID`', '`itinerary_route_ID`', '`hotspot_ID`', '`route_hotspot_ID`', '`activity_order`', '`activity_ID`', '`activity_entry_time_label`', '`activity_amout`', '`activity_start_time`', '`activity_end_time`', '`createdby`', '`status`');
                        $arrValues = array("$_itinerary_plan_ID", "$_itinerary_route_ID", "$_hotspot_id", "$_route_hotspot_ID", "$_activity_order", "$_activity_id", "$_dayOfWeekNumeric", "$_activity_amout", "$activity_start_time", "$activity_end_time", "$logged_user_id", "1");

                        //INSERT
                        if (sqlACTIONS("INSERT", "dvi_itinerary_route_activity_details", $arrFields, $arrValues, '')) :
                            $arrFields_hotspot = array('`hotspot_end_time`');
                            $arrValues_hotspot = array("$activity_end_time");
                            $sqlWhere_hotspot = " `itinerary_plan_ID`='$_itinerary_plan_ID' AND `itinerary_route_ID`='$_itinerary_route_ID' AND `hotspot_ID`='$_hotspot_id' AND `hotspot_entry_time_label`='$_dayOfWeekNumeric' AND `route_hotspot_ID`='$_route_hotspot_ID' ";

                            //INSERT
                            if (sqlACTIONS("UPDATE", "dvi_itinerary_route_hotspot_details", $arrFields_hotspot, $arrValues_hotspot, $sqlWhere_hotspot)) :
                            endif;
                            $response['i_result'] = true;
                            $response['result_success'] = true;
                            $response['itinerary_plan_ID'] = $_itinerary_plan_ID;
                            $response['itinerary_route_ID'] = $_itinerary_route_ID;
                            $response['overall_trip_cost'] = getOVERLALLTRIPCOST($_itinerary_plan_ID);
                        else :
                            $response['i_result'] = false;
                            $response['result_success'] = false;
                        endif;

                    endif;
                elseif ($reorder_hotspot == '1') :
                    $travel_distance = calculateTravelDistanceAndTime($start_latitude, $start_longitude, $end_latitude, $end_longitude, $GOOGLEMAP_API_KEY);
                    $_distance = $travel_distance['distance'];
                    $_time = $travel_distance['duration'];
                    $_end_time = $end_time;
                    $_hotspot_id = $hotspot_id;
                    $_itinerary_route_ID = $_itinerary_route_ID;
                    $_itinerary_plan_ID = $_itinerary_plan_ID;
                    $_dayOfWeekNumeric = $_dayOfWeekNumeric;

                    // Extract hours and minutes from the duration string
                    preg_match('/(\d+) hour/', $_time, $hours_match);
                    preg_match('/(\d+) min/', $_time, $minutes_match);

                    $hours = isset($hours_match[1]) ? $hours_match[1] : 0;
                    $minutes = isset($minutes_match[1]) ? $minutes_match[1] : 0;

                    // Format the time as H:i:s
                    $formatted_time = sprintf('%02d:%02d:00', $hours, $minutes);

                    $hotspot_start_time = date('H:i:s', strtotime($_end_time . ' +' . $_time));
                    $hotspot_end_time = date('H:i:s', strtotime($hotspot_start_time . ' +' . date('g', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . ' hour' . date('i', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . 'min'));
                    $hotspot_activity_skipping = '0';

                    $select_itinerary_route_details_query = sqlQUERY_LABEL("SELECT `location_name`, `location_latitude`, `location_longtitude`, `route_start_time`, `route_end_time` FROM `dvi_itinerary_route_details` WHERE `deleted` = '0' and `itinerary_route_ID`='$_itinerary_route_ID' and `itinerary_plan_ID` = '$_itinerary_plan_ID'") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
                    $fetch_route_details_list_plan_data = sqlFETCHARRAY_LABEL($select_itinerary_route_details_query);
                    $route_day_end_time = $fetch_route_details_list_plan_data['route_end_time'];

                    $select_hotspot_places_query = sqlQUERY_LABEL("SELECT `hotspot_timing_status` FROM `dvi_hotspot_place` WHERE `deleted` = '0' and `hotspot_ID`='$_hotspot_id'") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
                    $fetch_hotspot_places_list_data = sqlFETCHARRAY_LABEL($select_hotspot_places_query);
                    $hotspot_timing_status = $fetch_hotspot_places_list_data['hotspot_timing_status'];

                    $select_itinerary_plan_query = sqlQUERY_LABEL("SELECT `hotspot_ID` FROM `dvi_hotspot_timing` WHERE `deleted` = '0' and `hotspot_ID`='$_hotspot_id' and `hotspot_timing_day` = '$_dayOfWeekNumeric' and ((hotspot_start_time <= '$hotspot_start_time' AND hotspot_end_time>= '$hotspot_end_time') OR `hotspot_open_all_time` = '1' )") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
                    $total_itinerary_plan_rows_count = sqlNUMOFROW_LABEL($select_itinerary_plan_query);
                    if ($total_itinerary_plan_rows_count > 0 || $hotspot_timing_status == '0') :
                        if (date('H:i:s', strtotime($route_day_end_time . ' -' . date('g', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . ' hour' . date('i', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . 'min')) > $hotspot_end_time) :
                            $arrFields = array('`hotspot_traveling_time`', '`hotspot_travelling_distance`', '`hotspot_start_time`', '`hotspot_end_time`', '`hotspot_activity_skipping`', '`createdby`', '`status`');
                            $arrValues = array("$formatted_time", "$_distance", "$hotspot_start_time", "$hotspot_end_time", "$hotspot_activity_skipping", "$logged_user_id", "1");
                            $sqlWhere = " `itinerary_plan_ID`='$_itinerary_plan_ID' AND `itinerary_route_ID`='$_itinerary_route_ID' AND `hotspot_ID`='$_hotspot_id' AND `hotspot_entry_time_label`='$_dayOfWeekNumeric' AND `route_hotspot_ID`='$route_hotspot_ID' ";

                            //INSERT
                            if (sqlACTIONS("UPDATE", "dvi_itinerary_route_hotspot_details", $arrFields, $arrValues, $sqlWhere)) :
                                $response['i_result'] = true;
                                $response['result_success'] = true;
                                $response['overall_trip_cost'] = getOVERLALLTRIPCOST($_itinerary_plan_ID);
                            else :
                                $response['i_result'] = false;
                                $response['result_success'] = false;
                            endif;
                        else :
                            $response['i_result'] = false;
                            $response['result_success'] = false;
                            $response['hotspot_day_time_over_status'] = true;
                            $response['hotspot_day_time_over'] = 'Tour ends at ' . date('g:i A', strtotime($route_day_end_time . ' -' . date('g', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . ' hour' . date('i', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . 'min')) . ' for that day; please update day end time for hotspot additions.';
                        endif;
                    else :
                        $response['i_result'] = false;
                        $response['result_success'] = false;
                        $response['hotspot_not_available_status'] = true;

                        $select_itinerary_plan_query = sqlQUERY_LABEL("SELECT `hotspot_start_time`, `hotspot_end_time` FROM `dvi_hotspot_timing` WHERE `deleted` = '0' and `hotspot_ID`='$_hotspot_id' and `hotspot_timing_day` = '$_dayOfWeekNumeric'") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
                        $total_itinerary_plan_rows_count = sqlNUMOFROW_LABEL($select_itinerary_plan_query);
                        while ($fetch_list_plan_data = sqlFETCHARRAY_LABEL($select_itinerary_plan_query)) :
                            $counter++;
                            $table_hotspot_start_time = $fetch_list_plan_data['hotspot_start_time'];
                            $table_hotspot_end_time = $fetch_list_plan_data['hotspot_end_time'];

                            $time .= date('g:i A', strtotime($table_hotspot_start_time)) . ' to ' . date('g:i A', strtotime($table_hotspot_end_time));

                            if ($total_itinerary_plan_rows_count != $counter) :
                                $time .= ' ,';
                            endif;
                        endwhile;

                        $response['hotspot_not_available'] = 'Next available time: ' . $time . '.';
                    endif;
                endif;
            endwhile;
        endif;


    endif;

    echo json_encode($response);

elseif ($_GET['type'] == 'remove_itineary_route_activity_details') :
    $errors = [];
    $response = [];

    $_hotspot_id = $_POST['hotspot_id'];
    $_route_hotspot_ID = $_POST['route_hotspot_ID'];
    $_activity_id = $_POST['activity_id'];
    $_dayOfWeekNumeric = $_POST['dayOfWeekNumeric'];
    $_hotspot_id = $_POST['hotspot_id'];

    if (empty($_route_hotspot_ID)) :
        $errors['route_hotspot_ID_required'] = true;
    endif;
    if (empty($_activity_id)) :
        $errors['activity_id_required'] = true;
    endif;
    if ($_dayOfWeekNumeric == '') :
        $errors['dayOfWeekNumeric_required'] = true;
    endif;

    if (!empty($errors)) :
        //error call
        $response['success'] = false;
        $response['errors'] = $errors;
    else :
        //success call
        $response['success'] = true;

        $select_route_activity_list_query = sqlQUERY_LABEL("SELECT `route_hotspot_ID`, `itinerary_plan_ID`, `itinerary_route_ID`, `hotspot_ID` FROM `dvi_itinerary_route_hotspot_details` WHERE `route_hotspot_ID`='$_route_hotspot_ID' AND `status`='1' AND `deleted`='0'") or die("#1-UNABLE_TO_COLLECT_LIST:" . sqlERROR_LABEL());
        $total_route_activity_list_num_rows_count = sqlNUMOFROW_LABEL($select_route_activity_list_query);
        if ($total_route_activity_list_num_rows_count > 0) :
            while ($fetch_route_activity_list_data = sqlFETCHARRAY_LABEL($select_route_activity_list_query)) :
                $counter++;
                $_itinerary_plan_ID = $fetch_route_activity_list_data['itinerary_plan_ID'];
                $_itinerary_route_ID = $fetch_route_activity_list_data['itinerary_route_ID'];
            endwhile;
        endif;


        $select_route_hotspot_list_query = sqlQUERY_LABEL("SELECT HOTSPOT_DETAILS.`route_hotspot_ID`, HOTSPOT_DETAILS.`itinerary_plan_ID`, HOTSPOT_DETAILS.`itinerary_route_ID`, HOTSPOT_DETAILS.`hotspot_order`, HOTSPOT_DETAILS.`hotspot_ID`, HOTSPOT_DETAILS.`hotspot_traveling_time`, HOTSPOT_DETAILS.`hotspot_travelling_distance`, HOTSPOT_DETAILS.`hotspot_start_time`, HOTSPOT_DETAILS.`hotspot_end_time`, HOTSPOT_PLACES.`hotspot_latitude`, HOTSPOT_PLACES.`hotspot_longitude` FROM `dvi_itinerary_route_hotspot_details` AS HOTSPOT_DETAILS LEFT JOIN `dvi_hotspot_place` AS HOTSPOT_PLACES ON HOTSPOT_PLACES.`hotspot_ID` = HOTSPOT_DETAILS.`hotspot_ID` WHERE HOTSPOT_DETAILS.`itinerary_plan_ID`='$_itinerary_plan_ID' AND HOTSPOT_DETAILS.`itinerary_route_ID`='$_itinerary_route_ID' AND HOTSPOT_DETAILS.`status`='1' AND HOTSPOT_DETAILS.`deleted`='0'") or die("#1-UNABLE_TO_COLLECT_LIST:" . sqlERROR_LABEL());
        $total_route_hotspot_list_num_rows_count = sqlNUMOFROW_LABEL($select_route_hotspot_list_query);

        if ($total_route_hotspot_list_num_rows_count > 0) :
            while ($fetch_route_hotspot_list_data = sqlFETCHARRAY_LABEL($select_route_hotspot_list_query)) :
                $route_hotspot_ID = $fetch_route_hotspot_list_data['route_hotspot_ID'];
                $itinerary_plan_ID = $fetch_route_hotspot_list_data['itinerary_plan_ID'];
                $itinerary_route_ID = $fetch_route_hotspot_list_data['itinerary_route_ID'];
                $hotspot_order = $fetch_route_hotspot_list_data['hotspot_order'];
                $hotspot_id = $fetch_route_hotspot_list_data['hotspot_ID'];
                $hotspot_traveling_time = $fetch_route_hotspot_list_data['hotspot_traveling_time'];
                $hotspot_travelling_distance = $fetch_route_hotspot_list_data['hotspot_travelling_distance'];
                $hotspot_start_time = $fetch_route_hotspot_list_data['hotspot_start_time'];
                $hotspot_end_time = $fetch_route_hotspot_list_data['hotspot_end_time'];
                $end_latitude = $fetch_route_hotspot_list_data['hotspot_latitude'];
                $end_longitude = $fetch_route_hotspot_list_data['hotspot_longitude'];

                if ($hotspot_id == $_hotspot_id) :
                    $reorder_hotspot = '1';
                    $start_latitude = $fetch_route_hotspot_list_data['hotspot_latitude'];
                    $start_longitude = $fetch_route_hotspot_list_data['hotspot_longitude'];

                    $select_activity_list_query = sqlQUERY_LABEL("SELECT `route_activity_ID`, `activity_order`, `activity_ID`, `activity_entry_time_label`, `activity_start_time`, `activity_end_time` FROM dvi_itinerary_route_activity_details WHERE `hotspot_ID`='$_hotspot_id' AND `itinerary_plan_ID`= '$_itinerary_plan_ID' AND `itinerary_route_ID`='$_itinerary_route_ID' AND `route_hotspot_ID`='$_route_hotspot_ID' AND `status`='1' AND `deleted`='0'") or die("#1-UNABLE_TO_COLLECT_LIST:" . sqlERROR_LABEL());
                    $total_activity_count = sqlNUMOFROW_LABEL($select_activity_list_query);
                    if ($total_activity_count > 0) :
                        while ($fetch_activity_data = sqlFETCHARRAY_LABEL($select_activity_list_query)) :
                            $_route_activity_ID = $fetch_activity_data['route_activity_ID'];
                            $_activity_order = $fetch_activity_data['activity_order'];
                            $_activity_ID = $fetch_activity_data['activity_ID'];
                            $_activity_entry_time_label = $fetch_activity_data['activity_entry_time_label'];
                            $_activity_start_time = $fetch_activity_data['activity_start_time'];
                            $_activity_end_time = $fetch_activity_data['activity_end_time'];

                            if ($_activity_id == $_activity_ID) :
                                $_reorder_activity = '1';
                                $update_activity_order = $_activity_order;
                                $previous_activity_start_time = $fetch_activity_data['activity_start_time'];

                                $sqlWhere = " `itinerary_plan_ID`='$_itinerary_plan_ID' AND `itinerary_route_ID`='$_itinerary_route_ID' AND `hotspot_ID`='$_hotspot_id' AND `activity_entry_time_label`='$_dayOfWeekNumeric' AND `activity_ID`='$_activity_id' ";

                                //DELETE
                                if (sqlACTIONS("DELETE", "dvi_itinerary_route_activity_details", '', '', $sqlWhere)) :
                                    if ($total_activity_count == '1') :
                                        $activity_end_time = $previous_activity_start_time;
                                    endif;

                                    $response['i_result'] = true;
                                    $response['result_success'] = true;
                                    $response['itinerary_plan_ID'] = $_itinerary_plan_ID;
                                    $response['itinerary_route_ID'] = $_itinerary_route_ID;
                                    $response['overall_trip_cost'] = getOVERLALLTRIPCOST($_itinerary_plan_ID);
                                else :
                                    $response['i_result'] = false;
                                    $response['result_success'] = false;
                                endif;
                            elseif ($_reorder_activity == '1') :
                                $previous_activity_order = $update_activity_order - 1;

                                $activity_start_time = $previous_activity_start_time;

                                $activity_duration = getACTIVITYDETAILS($_activity_ID, 'activity_duration');
                                $activity_duration = date('H', strtotime($activity_duration)) . 'hours ' . date('i', strtotime($activity_duration)) . 'mins';

                                $activity_end_time = date('H:i:s', strtotime($previous_activity_start_time . ' +' . $activity_duration));

                                $select_itinerary_plan_details_list_query = sqlQUERY_LABEL("SELECT `total_adult`, `total_children`, `total_infants` FROM `dvi_itinerary_plan_details` WHERE `deleted` = '0' and `itinerary_plan_ID` = '$_itinerary_plan_ID'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                                while ($fetch_itinerary_plan_details_list_data = sqlFETCHARRAY_LABEL($select_itinerary_plan_details_list_query)) :
                                    $total_adult = $fetch_itinerary_plan_details_list_data['total_adult'];
                                    $total_children = $fetch_itinerary_plan_details_list_data['total_children'];
                                    $total_infants = $fetch_itinerary_plan_details_list_data['total_infants'];
                                endwhile;

                                $select_itinerary_route_details_list_query = sqlQUERY_LABEL("SELECT `itinerary_route_date` FROM `dvi_itinerary_route_details` WHERE `deleted` = '0' and `itinerary_route_ID` = '$_itinerary_route_ID' and `itinerary_plan_ID`='$_itinerary_plan_ID'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                                $fetch_itinerary_route_details_list_data = sqlFETCHARRAY_LABEL($select_itinerary_route_details_list_query);
                                $itinerary_route_date = $fetch_itinerary_route_details_list_data['itinerary_route_date'];

                                $month = date('F', strtotime($itinerary_route_date));
                                $year = date('Y', strtotime($itinerary_route_date));
                                $date = 'day_' . date('d', strtotime($itinerary_route_date));
                                $itinerary_date = date('Y-m-d', strtotime($itinerary_route_date));

                                $selected_pricebook_query = sqlQUERY_LABEL("SELECT `year`, `month`, `price_type`, `$date` FROM `dvi_activity_pricebook` WHERE `activity_id`='$_activity_ID' AND `status`='1' and `deleted` = '0' AND `year`='$year' AND `month`='$month'") or die("#BRANCHLABEL-LABEL: SELECT_BRANCH_LABEL: " . sqlERROR_LABEL());
                                $activity_pricebook_query = sqlNUMOFROW_LABEL($selected_pricebook_query);

                                if ($activity_pricebook_query > 0) :
                                    while ($fetch_pricebook_list_data = sqlFETCHARRAY_LABEL($selected_pricebook_query)) :
                                        $price_type = $fetch_pricebook_list_data['price_type'];
                                        $price = $fetch_pricebook_list_data[$date];
                                        if ($price_type == '1') :
                                            $activity_total_adult_entry_cost = $price * $total_adult;
                                        elseif ($price_type == '2') :
                                            $activity_total_child_entry_cost = $price * $total_children;
                                        elseif ($price_type == '3') :
                                            $activity_total_infant_entry_cost = $price * $total_infants;
                                        endif;
                                    endwhile;
                                    $_activity_amout = $activity_total_adult_entry_cost + $activity_total_child_entry_cost + $activity_total_infant_entry_cost;
                                else :
                                    $_activity_amout = 0;
                                endif;

                                $arrFields_activity = array('`itinerary_plan_ID`', '`itinerary_route_ID`', '`hotspot_ID`', '`route_hotspot_ID`', '`activity_order`', '`activity_ID`', '`activity_entry_time_label`', '`activity_amout`', '`activity_start_time`', '`activity_end_time`', '`createdby`', '`status`');
                                $arrValues_activity = array("$_itinerary_plan_ID", "$_itinerary_route_ID", "$_hotspot_id", "$_route_hotspot_ID", "$previous_activity_order", "$_activity_ID", "$_dayOfWeekNumeric", "$_activity_amout", "$activity_start_time", "$activity_end_time", "$logged_user_id", "1");

                                $sqlWhere_activity = " `itinerary_plan_ID`='$_itinerary_plan_ID' AND `itinerary_route_ID`='$_itinerary_route_ID' AND `hotspot_ID`='$_hotspot_id' AND `activity_entry_time_label`='$_dayOfWeekNumeric' AND `route_hotspot_ID`='$_route_hotspot_ID' AND `activity_ID`='$_activity_ID' ";

                                //UPDATE
                                if (sqlACTIONS("UPDATE", "dvi_itinerary_route_activity_details", $arrFields_activity, $arrValues_activity, $sqlWhere_activity)) :
                                    $response['i_result'] = true;
                                    $response['result_success'] = true;
                                    $response['itinerary_plan_ID'] = $_itinerary_plan_ID;
                                    $response['itinerary_route_ID'] = $_itinerary_route_ID;
                                    $response['overall_trip_cost'] = getOVERLALLTRIPCOST($_itinerary_plan_ID);
                                else :
                                    $response['i_result'] = false;
                                    $response['result_success'] = false;
                                endif;
                            endif;
                            $update_activity_order++;
                        endwhile;
                        $end_time = $activity_end_time;
                        $arrFields = array('`hotspot_end_time`');
                        $arrValues = array("$activity_end_time");
                        $sqlWhere = " `itinerary_plan_ID`='$_itinerary_plan_ID' AND `itinerary_route_ID`='$_itinerary_route_ID' AND `hotspot_ID`='$_hotspot_id' AND `hotspot_entry_time_label`='$_dayOfWeekNumeric' AND `route_hotspot_ID`='$_route_hotspot_ID' ";

                        //UPDATE
                        if (sqlACTIONS("UPDATE", "dvi_itinerary_route_hotspot_details", $arrFields, $arrValues, $sqlWhere)) :
                        endif;
                    endif;
                elseif ($reorder_hotspot == '1') :
                    $travel_distance = calculateTravelDistanceAndTime($start_latitude, $start_longitude, $end_latitude, $end_longitude, $GOOGLEMAP_API_KEY);
                    $_distance = $travel_distance['distance'];
                    $_time = $travel_distance['duration'];
                    $_end_time = $end_time;
                    $_hotspot_id = $hotspot_id;
                    $_itinerary_route_ID = $_itinerary_route_ID;
                    $_itinerary_plan_ID = $_itinerary_plan_ID;
                    $_dayOfWeekNumeric = $_dayOfWeekNumeric;

                    // Extract hours and minutes from the duration string
                    preg_match('/(\d+) hour/', $_time, $hours_match);
                    preg_match('/(\d+) min/', $_time, $minutes_match);

                    $hours = isset($hours_match[1]) ? $hours_match[1] : 0;
                    $minutes = isset($minutes_match[1]) ? $minutes_match[1] : 0;

                    // Format the time as H:i:s
                    $formatted_time = sprintf('%02d:%02d:00', $hours, $minutes);

                    //INSERT
                    if (sqlACTIONS("DELETE", "dvi_itinerary_route_activity_details", '', '', $sqlWhere)) :

                        $response['i_result'] = true;
                        $response['result_success'] = true;
                        $response['itinerary_plan_ID'] = $_itinerary_plan_ID;
                        $response['itinerary_route_ID'] = $_itinerary_route_ID;
                        $response['overall_trip_cost'] = getOVERLALLTRIPCOST($_itinerary_plan_ID);
                    else :
                        $response['i_result'] = false;
                        $response['result_success'] = false;
                    endif;

                    $hotspot_start_time = date('H:i:s', strtotime($_end_time . ' +' . $_time));
                    $hotspot_end_time = date('H:i:s', strtotime($hotspot_start_time . ' +' . date('g', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . ' hour' . date('i', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . 'min'));
                    $hotspot_activity_skipping = '0';

                    $select_itinerary_route_details_query = sqlQUERY_LABEL("SELECT `location_name`, `location_latitude`, `location_longtitude`, `route_start_time`, `route_end_time` FROM `dvi_itinerary_route_details` WHERE `deleted` = '0' and `itinerary_route_ID`='$_itinerary_route_ID' and `itinerary_plan_ID` = '$_itinerary_plan_ID'") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
                    $fetch_route_details_list_plan_data = sqlFETCHARRAY_LABEL($select_itinerary_route_details_query);
                    $route_day_end_time = $fetch_route_details_list_plan_data['route_end_time'];

                    $select_hotspot_places_query = sqlQUERY_LABEL("SELECT `hotspot_timing_status` FROM `dvi_hotspot_place` WHERE `deleted` = '0' and `hotspot_ID`='$_hotspot_id'") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
                    $fetch_hotspot_places_list_data = sqlFETCHARRAY_LABEL($select_hotspot_places_query);
                    $hotspot_timing_status = $fetch_hotspot_places_list_data['hotspot_timing_status'];

                    $select_itinerary_plan_query = sqlQUERY_LABEL("SELECT `hotspot_ID` FROM `dvi_hotspot_timing` WHERE `deleted` = '0' and `hotspot_ID`='$_hotspot_id' and `hotspot_timing_day` = '$_dayOfWeekNumeric' and ((hotspot_start_time <= '$hotspot_start_time' AND hotspot_end_time>= '$hotspot_end_time') OR `hotspot_open_all_time` = '1' )") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
                    $total_itinerary_plan_rows_count = sqlNUMOFROW_LABEL($select_itinerary_plan_query);
                    if ($total_itinerary_plan_rows_count > 0 || $hotspot_timing_status == '0') :
                        if (date('H:i:s', strtotime($route_day_end_time . ' -' . date('g', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . ' hour' . date('i', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . 'min')) > $hotspot_end_time) :
                            $arrFields = array('`hotspot_traveling_time`', '`hotspot_travelling_distance`', '`hotspot_start_time`', '`hotspot_end_time`', '`hotspot_activity_skipping`', '`createdby`', '`status`');
                            $arrValues = array("$formatted_time", "$_distance", "$hotspot_start_time", "$hotspot_end_time", "$hotspot_activity_skipping", "$logged_user_id", "1");
                            $sqlWhere = " `itinerary_plan_ID`='$_itinerary_plan_ID' AND `itinerary_route_ID`='$_itinerary_route_ID' AND `hotspot_ID`='$_hotspot_id' AND `hotspot_entry_time_label`='$_dayOfWeekNumeric' AND `route_hotspot_ID`='$route_hotspot_ID' ";

                            //INSERT
                            if (sqlACTIONS("UPDATE", "dvi_itinerary_route_hotspot_details", $arrFields, $arrValues, $sqlWhere)) :
                                $response['i_result'] = true;
                                $response['result_success'] = true;
                                $response['overall_trip_cost'] = getOVERLALLTRIPCOST($_itinerary_plan_ID);
                            else :
                                $response['i_result'] = false;
                                $response['result_success'] = false;
                            endif;
                        else :
                            $response['i_result'] = false;
                            $response['result_success'] = false;
                            $response['hotspot_day_time_over_status'] = true;
                            $response['hotspot_day_time_over'] = 'Tour ends at ' . date('g:i A', strtotime($route_day_end_time . ' -' . date('g', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . ' hour' . date('i', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . 'min')) . ' for that day; please update day end time for hotspot additions.';
                        endif;
                    else :
                        $response['i_result'] = false;
                        $response['result_success'] = false;
                        $response['hotspot_not_available_status'] = true;
                        $select_itinerary_plan_query = sqlQUERY_LABEL("SELECT `hotspot_start_time`, `hotspot_end_time` FROM `dvi_hotspot_timing` WHERE `deleted` = '0' and `hotspot_ID`='$_hotspot_id' and `hotspot_timing_day` = '$_dayOfWeekNumeric'") or die("#1-UNABLE_TO_ITINERARY_PLAN:" . sqlERROR_LABEL());
                        $total_itinerary_plan_rows_count = sqlNUMOFROW_LABEL($select_itinerary_plan_query);
                        while ($fetch_list_plan_data = sqlFETCHARRAY_LABEL($select_itinerary_plan_query)) :
                            $counter++;
                            $table_hotspot_start_time = $fetch_list_plan_data['hotspot_start_time'];
                            $table_hotspot_end_time = $fetch_list_plan_data['hotspot_end_time'];

                            $time .= date('g:i A', strtotime($table_hotspot_start_time)) . ' to ' . date('g:i A', strtotime($table_hotspot_end_time));

                            if ($total_itinerary_plan_rows_count != $counter) :
                                $time .= ' ,';
                            endif;
                        endwhile;

                        $response['hotspot_not_available'] = 'Next available time: ' . $time . '.';
                    endif;
                endif;

            endwhile;
        endif;
    endif;
    echo json_encode($response);

elseif ($_GET['type'] == 'hotspot_route_time') :

    $errors = [];
    $response = [];

    $_itinerary_route_ID = $_POST['itinerary_route_ID'];
    $_itinerary_plan_ID = $_POST['itinerary_plan_ID'];
    $_itinerary_route_counter = $_POST['itinerary_route_counter'];
    $_hotspot_start_time = $_POST['hotspot_start_time'];
    $_hotspot_end_time = $_POST['hotspot_end_time'];
    $_total_itinerary_route_count = $_POST['total_itinerary_route_count'];

    if (empty($_itinerary_route_ID)) :
        $errors['itinerary_route_ID_required'] = true;
    endif;
    if (empty($_itinerary_plan_ID)) :
        $errors['itinerary_plan_ID_required'] = true;
    endif;
    if (empty($_itinerary_route_counter)) :
        $errors['itinerary_route_counter_required'] = true;
    endif;

    $select_hotel_list_query = sqlQUERY_LABEL("SELECT `trip_start_date_and_time`, `trip_end_date_and_time` FROM `dvi_itinerary_plan_details` WHERE `deleted` = '0' and `itinerary_plan_ID` = '$_itinerary_plan_ID'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
    while ($fetch_list_data = sqlFETCHARRAY_LABEL($select_hotel_list_query)) :
        $trip_start_date_and_time = date('H:i:s', strtotime($fetch_list_data['trip_start_date_and_time']));
        $trip_end_date_and_time = date('H:i:s', strtotime($fetch_list_data['trip_end_date_and_time']));
    endwhile;

    $_hotspot_start_time = date('H:i:s', strtotime($_hotspot_start_time));
    $_hotspot_end_time = date('H:i:s', strtotime($_hotspot_end_time));

    if ($_hotspot_start_time != '') :
        if ($_itinerary_route_counter == $_total_itinerary_route_count && ($_hotspot_start_time >= $trip_end_date_and_time)) :
            $errors['hotspot_start_time_exceed'] = true;
        endif;

        if ($_hotspot_start_time >= $_hotspot_end_time) :
            $errors['hotspot_start_and_end_time_exceed'] = true;
        endif;
    else :
        if ($_hotspot_start_time == '' && $_hotspot_end_time == '') :
            $errors['hotspot_end_time_required'] = true;
            $errors['hotspot_start_time_required'] = true;
        elseif ($_hotspot_start_time == '') :
            $errors['hotspot_start_time_required'] = true;
        endif;
    endif;

    if ($_hotspot_end_time != '') :
        if ($_itinerary_route_counter == '1' && ($_hotspot_end_time <= $trip_start_date_and_time)) : $errors['hotspot_end_time_exceed'] = true;
        endif;
        if ($_hotspot_start_time >= $_hotspot_end_time) :
            $errors['hotspot_start_and_end_time_exceed'] = true;
        endif;
    else :
        if ($_hotspot_start_time == '' && $_hotspot_end_time == '') :
            $errors['hotspot_start_time_required'] = true;
            $errors['hotspot_end_time_required'] = true;
        elseif ($_hotspot_end_time == '') :
            $errors['hotspot_end_time_required'] = true;
        endif;
    endif;

    $minimum_hotspot_ending_hour = date('H:i:s', strtotime($_hotspot_start_time . ' +' . date('g', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . ' hour' . date('i', strtotime(getGLOBALSETTING('itinerary_common_buffer_time'))) . 'min'));

    if ($_hotspot_end_time < $minimum_hotspot_ending_hour) : $errors['hotspot_minimum_hotspot_ending_hour_required'] = true;
    endif;
    if (!empty($errors)) : //error call
        $response['success'] = false;
        $response['errors'] = $errors;
    else : //success call
        $response['success'] = true;
        $arrFields = array('`route_start_time`', '`route_end_time`', '`createdby`', '`status`');
        $arrValues = array("$_hotspot_start_time", "$_hotspot_end_time", "$logged_user_id", "1");
        if ($_itinerary_route_ID != '' && $_itinerary_route_ID != 0 && $_itinerary_plan_ID != '' && $_itinerary_plan_ID != 0) : $sqlWhere = " `itinerary_route_ID` = '$_itinerary_route_ID' AND `itinerary_plan_ID` = '$_itinerary_plan_ID' "; //UPDATE 
            if (sqlACTIONS("UPDATE", "dvi_itinerary_route_details", $arrFields, $arrValues, $sqlWhere)) : $response['u_result'] = true;
                $response['result_success'] = true;
            else : $response['u_result'] = false;
                $response['result_success'] = false;
            endif;
        endif;
    endif;
    echo json_encode($response);
elseif ($_GET['type'] == 'skip_activty') : $errors = [];
    $response = [];
    $_itinerary_plan_ID = $_POST['itinerary_plan_ID'];
    $_itinerary_route_ID = $_POST['itinerary_route_ID'];
    $_route_hotspot_ID = $_POST['route_hotspot_ID'];
    $_hotspot_id = $_POST['hotspot_id'];
    if (empty($_itinerary_plan_ID)) : $errors['itinerary_plan_ID_required'] = true;
    endif;
    if (empty($_itinerary_route_ID)) : $errors['itinerary_route_ID_required'] = true;
    endif;
    if (empty($_route_hotspot_ID)) : $errors['route_hotspot_ID_required'] = true;
    endif;
    if (empty($_hotspot_id)) : $errors['hotspot_id_required'] = true;
    endif;
    if (!empty($errors)) : //error call 
        $response['success'] = false;
        $response['errors'] = $errors;
    else :
        //success call 
        $response['success'] = true;
        $arrFields = array('`hotspot_activity_skipping`');
        $arrValues = array("1");
        $sqlwhere = " `itinerary_plan_ID`='$_itinerary_plan_ID' AND `itinerary_route_ID`='$_itinerary_route_ID' AND `route_hotspot_ID`='$_route_hotspot_ID' "; //INSERT 
        if (sqlACTIONS("UPDATE", "dvi_itinerary_route_hotspot_details", $arrFields, $arrValues, $sqlwhere)) : $response['u_result'] = true;
            $response['result_success'] = true;
            $response['success_message'] = 'Activity is skipped for hotspot - <b>' . getHOTSPOTDETAILS($_hotspot_id, 'label') . '</b>';
        else : $response['result_success'] = false;
            $response['u_result'] = false;
        endif;
    endif;
    echo json_encode($response);
endif;

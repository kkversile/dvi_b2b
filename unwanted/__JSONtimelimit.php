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

if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) : //CHECK AJAX REQUEST

    echo "{";
    echo '"data":[';

    $vendor_id = $_GET['ID'];

    $select_timeLIMITLIST_query = sqlQUERY_LABEL("SELECT `time_limit_id`, `time_limit_for`,`start_time`, `end_time`, `status` FROM `dvi_time_limit` WHERE `deleted` = '0' AND `vendor_id`= '$vendor_id' ORDER BY `time_limit_id` DESC") or die("#1-UNABLE_TO_COLLECT_COURSE_LIST:" . sqlERROR_LABEL());
    while ($fetch_list_data = sqlFETCHARRAY_LABEL($select_timeLIMITLIST_query)) :
        $counter++;
        $time_limit_id = $fetch_list_data['time_limit_id'];
        $time_limit_for = $fetch_list_data['time_limit_for'];

        if ($time_limit_for == '1') {
            $time_limit_forLABEL = getTIMELIMIT_TYPE($time_limit_for, 'label');
            $time_limit_fortitle = " <span class='badge bg-label-info me-1'>$time_limit_forLABEL</span>";
        } else {
            $time_limit_forLABEL = getTIMELIMIT_TYPE($time_limit_for, 'label');
            $time_limit_fortitle = " <span class='badge bg-label-primary me-1'>$time_limit_forLABEL</span>";
        }

        $start_time = date('h:i A', strtotime($fetch_list_data['start_time']));
        $end_time = date('h:i A', strtotime($fetch_list_data['end_time']));
        $status = $fetch_list_data['status'];
        $status_label = $fetch_list_data["status"];

        $datas .= "{";
        $datas .= '"count": "' . $counter . '",';
        $datas .= '"time_limit_for": "' . $time_limit_fortitle . '",';
        $datas .= '"start_time": "' . $start_time . '",';
        $datas .= '"end_time": "' . $end_time . '",';
        $datas .= '"status": "' . $status . '",';
        // $datas .= '"status_label": "' . $status_label . '",';
        $datas .= '"modify": "' . $time_limit_id . '"';
        $datas .= " },";

    endwhile; //end of while loop

    $data_formatted = substr(trim($datas), 0, -1);
    echo $data_formatted;
    echo "]}";
else :
    echo "Request Ignored !!!";
endif;

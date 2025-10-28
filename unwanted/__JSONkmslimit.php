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

    $select_kmsLIMITLIST_query = sqlQUERY_LABEL("SELECT `kms_limit_id`, `kms_limit_title`, `kms_limit`, `status` FROM `dvi_kms_limit` WHERE `deleted` = '0' ORDER BY `kms_limit_id` DESC") or die("#1-UNABLE_TO_COLLECT_COURSE_LIST:" . sqlERROR_LABEL());
    while ($fetch_list_data = sqlFETCHARRAY_LABEL($select_kmsLIMITLIST_query)) :
        $counter++;
        $kms_limit_id = $fetch_list_data['kms_limit_id'];
        $kms_limit_title = $fetch_list_data['kms_limit_title'];
        $kms_limit = $fetch_list_data['kms_limit'];
        $status = $fetch_list_data['status'];
        $status_label = $fetch_list_data["status"];

        $datas .= "{";
        $datas .= '"count": "' . $counter . '",';
        $datas .= '"kms_limit_title": "' . $kms_limit_title . '",';
        $datas .= '"kms_limit": "' . $kms_limit . '",';
        $datas .= '"status": "' . $status . '",';
        // $datas .= '"status_label": "' . $status_label . '",';
        $datas .= '"modify": "' . $kms_limit_id . '"';
        $datas .= " },";

    endwhile; //end of while loop

    $data_formatted = substr(trim($datas), 0, -1);
    echo $data_formatted;
    echo "]}";
else :
    echo "Request Ignored !!!";
endif;

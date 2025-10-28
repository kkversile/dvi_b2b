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

    $select_route_config_query = sqlQUERY_LABEL("SELECT `route_configuration_id`, `route_config_title`, `route_perday_km`, `radius_distance`, `status` FROM `dvi_route_configuration` ORDER BY `route_configuration_id` DESC") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
    while ($fetch_list_data = sqlFETCHARRAY_LABEL($select_route_config_query)) :
        $counter++;
        $route_configuration_id = $fetch_list_data['route_configuration_id'];
        $route_config_title = $fetch_list_data['route_config_title'];
        $route_perday_km = $fetch_list_data['route_perday_km'];
        $status = $fetch_list_data['status'];

        $datas .= "{";
        $datas .= '"count": "' . $counter . '",';
        $datas .= '"route_config_title": "' . $route_config_title . '",';
        $datas .= '"route_perday_km": "' . $route_perday_km . ' KM'. '",';
        $datas .= '"status": "' . $status . '",';
        $datas .= '"modify": "' . $route_configuration_id . '"';
        $datas .= " },";

    endwhile; //end of while loop

    $data_formatted = substr(trim($datas), 0, -1);
    echo $data_formatted;
    echo "]}";
else :
    echo "Request Ignored !!!";
endif;

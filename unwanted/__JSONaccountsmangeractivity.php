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

use function PHPSTORM_META\type;

include_once('../../jackus.php');

if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) : //CHECK AJAX REQUEST

    echo "{";
    echo '"data":[';

    $itinerary_ID = $_GET['ID'];

    $select_accountsmanagerLIST_query = sqlQUERY_LABEL("SELECT `accounts_itinerary_activity_details_ID`, `itinerary_plan_ID`, `itinerary_route_ID`, `hotspot_ID`, `activity_ID`, `activity_amount`, `total_payable`, `total_paid`, `total_balance`, `createdby`, `createdon`, `updatedon`, `status`, `deleted` FROM `dvi_accounts_itinerary_activity_details` WHERE `deleted` = '0' AND `itinerary_plan_ID` = '$itinerary_ID' AND `activity_amount` > 0") or die("#1-UNABLE_TO_COLLECT_COURSE_LIST:" . sqlERROR_LABEL());
    while ($fetch_list_data = sqlFETCHARRAY_LABEL($select_accountsmanagerLIST_query)) :
        $counter++;
        $accounts_itinerary_activity_details_ID = $fetch_list_data['accounts_itinerary_activity_details_ID'];
        $itinerary_plan_ID = $fetch_list_data['itinerary_plan_ID'];
        $itinerary_route_ID = $fetch_list_data['itinerary_route_ID'];
        $hotspot_ID = $fetch_list_data['hotspot_ID'];
        $activity_ID = $fetch_list_data['activity_ID'];
        $itinerary_route_date = getITINEARY_CONFIRMED_ROUTE_DETAILS($itinerary_plan_ID, $itinerary_route_ID, 'get_route_date', '');
        $activity_amount = $fetch_list_data['activity_amount'];
        $total_payable = $fetch_list_data['total_payable'];
        $total_paid = $fetch_list_data['total_paid'];
        $total_balance = $fetch_list_data['total_balance'];
        $hotspot_name = getHOTSPOTDETAILS($hotspot_ID, 'label');
        $activity_name = getACTIVITYDETAILS($activity_ID, 'label', '');


        $datas .= "{";
        $datas .= '"count": "' . $counter . '",';
        $datas .= '"itinerary_plan_ID": "' . $itinerary_plan_ID . '",';
        $datas .= '"itinerary_route_date": "' . date('d-m-Y', strtotime($itinerary_route_date)) . '",';
        $datas .= '"activity_ID": "' . $activity_ID . '",';
        $datas .= '"hotspot_name": "' . $hotspot_name . '",';
        $datas .= '"activity_name": "' . $activity_name . '",';
        $datas .= '"numeric_total_balance": "' . round($total_balance) . '",';
        $datas .= '"numeric_total_payable": "' . round($total_payable) . '",';
        $datas .= '"total_payable": " ' . general_currency_symbol . ' ' . number_format(round($total_payable), 2) . '",';
        $datas .= '"total_paid": "' . general_currency_symbol . ' ' . number_format(round($total_paid), 2) . '",';
        $datas .= '"total_balance": "' . general_currency_symbol . ' ' . number_format(round($total_balance), 2) . '",';
        $datas .= '"modify": "' . $accounts_itinerary_activity_details_ID . '"';
        $datas .= " },";

    endwhile; //end of while loop

    $data_formatted = substr(trim($datas), 0, -1);
    echo $data_formatted;
    echo "]}";
else :
    echo "Request Ignored !!!";
endif;

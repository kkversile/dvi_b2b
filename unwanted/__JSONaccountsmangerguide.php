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

    $select_accountsmanagerLIST_query = sqlQUERY_LABEL("SELECT `accounts_itinerary_guide_details_ID`, `accounts_itinerary_details_ID`, `cnf_itinerary_guide_slot_cost_details_ID`, `itinerary_plan_ID`, `itinerary_route_ID`, `guide_slot_cost_details_ID`, `route_guide_ID`, `guide_id`, `itinerary_route_date`, `guide_type`, `guide_slot`, `guide_slot_cost`, `total_payable`, `total_paid`, `total_balance` FROM `dvi_accounts_itinerary_guide_details` WHERE `deleted` = '0' AND `itinerary_plan_ID` = '$itinerary_ID'") or die("#1-UNABLE_TO_COLLECT_COURSE_LIST:" . sqlERROR_LABEL());
    while ($fetch_list_data = sqlFETCHARRAY_LABEL($select_accountsmanagerLIST_query)) :
        $counter++;
        $accounts_itinerary_guide_details_ID = $fetch_list_data['accounts_itinerary_guide_details_ID'];
        $itinerary_plan_ID = $fetch_list_data['itinerary_plan_ID'];
        $itinerary_route_ID = $fetch_list_data['itinerary_route_ID'];
        $guide_id = $fetch_list_data['guide_id'];
        $itinerary_route_date = $fetch_list_data['itinerary_route_date'];
        $guide_slot = $fetch_list_data['guide_slot'];
        $guide_slot_cost = $fetch_list_data['guide_slot_cost'];
        $total_payable = $fetch_list_data['total_payable'];
        $total_paid = $fetch_list_data['total_paid'];
        $total_balance = $fetch_list_data['total_balance'];
        $guide_name = getGUIDEDETAILS($guide_id, 'label');
        $guide_language = getACCOUNTS_MANAGER_DETAILS($itinerary_plan_ID, $itinerary_route_ID ,'guide_language');
        $get_guide_language = getGUIDE_LANGUAGE_DETAILS($guide_language, 'label');

        if($guide_slot == 0):
            $guide_slot_label = 'Slot 1: 8 AM to 1 PM, </br>Slot 2: 1 PM to 6 PM, </br>Slot 3: 6 PM to 9 PM';  
        elseif($guide_slot == 1):
            $guide_slot_label = 'Slot 1: 8 AM to 1 PM';  
        elseif($guide_slot == 2):
            $guide_slot_label = 'Slot 2: 1 PM to 6 PM';  
        elseif($guide_slot == 3):
            $guide_slot_label = 'Slot 3: 6 PM to 9 PM';  
        endif;

        $datas .= "{";
        $datas .= '"count": "' . $counter . '",';
        $datas .= '"itinerary_plan_ID": "' . $itinerary_plan_ID . '",';
        $datas .= '"itinerary_route_date": "' . date('d-m-Y', strtotime($itinerary_route_date)) . '",';
        $datas .= '"guide_id": "' . $guide_id . '",';
        $datas .= '"guide_name": "' . $guide_name . '",';
        $datas .= '"guide_language": "' . $get_guide_language . '",';
        $datas .= '"guide_slot_label": "' . $guide_slot_label . '",';
        $datas .= '"numeric_total_balance": "' . round($total_balance) . '",';
        $datas .= '"numeric_total_payable": "' . round($total_payable) . '",';
        $datas .= '"total_payable": " ' . general_currency_symbol . ' ' . number_format(round($total_payable), 2) . '",';
        $datas .= '"total_paid": "' . general_currency_symbol . ' ' . number_format(round($total_paid), 2) . '",';
        $datas .= '"total_balance": "' . general_currency_symbol . ' ' . number_format(round($total_balance), 2) . '",';
        $datas .= '"modify": "' . $accounts_itinerary_guide_details_ID . '"';
        $datas .= " },";

    endwhile; //end of while loop

    $data_formatted = substr(trim($datas), 0, -1);
    echo $data_formatted;
    echo "]}";
else :
    echo "Request Ignored !!!";
endif;

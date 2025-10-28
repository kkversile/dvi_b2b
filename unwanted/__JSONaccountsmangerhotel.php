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

    $select_accountsmanagerLIST_query = sqlQUERY_LABEL("SELECT `accounts_itinerary_hotel_details_ID`, `itinerary_plan_ID`, `hotel_id`, `total_hotel_cost`, `total_hotel_tax_amount`, `total_payable`, `total_paid`, `total_balance` FROM `dvi_accounts_itinerary_hotel_details` WHERE `deleted` = '0' AND `itinerary_plan_ID` = '$itinerary_ID' ORDER BY `accounts_itinerary_details_ID` DESC") or die("#1-UNABLE_TO_COLLECT_COURSE_LIST:" . sqlERROR_LABEL());
    while ($fetch_list_data = sqlFETCHARRAY_LABEL($select_accountsmanagerLIST_query)) :
        $counter++;
        $accounts_itinerary_hotel_details_ID = $fetch_list_data['accounts_itinerary_hotel_details_ID'];
        $itinerary_plan_ID = $fetch_list_data['itinerary_plan_ID'];
        $hotel_id = $fetch_list_data['hotel_id'];
        $total_hotel_cost = $fetch_list_data['total_hotel_cost'];
        $total_hotel_tax_amount = $fetch_list_data['total_hotel_tax_amount'];
        $total_payable = $fetch_list_data['total_payable'];
        $total_paid = $fetch_list_data['total_paid'];
        $total_balance = $fetch_list_data['total_balance'];
        $hotel_name = getHOTEL_DETAIL($hotel_id, '', 'label');
        $room_type_id = get_CONFIRMED_ITINEARY_HOTEL_ROOM_DETAILS($itinerary_plan_ID, $itinerary_route_date, 'get_room_type_id');
        $room_type_name  = getROOMTYPE_DETAILS($room_type_id, 'room_type_title');


        $select_itinerary_hotel_daywise_details = sqlQUERY_LABEL("SELECT `accounts_itinerary_hotel_details_ID`, `accounts_itinerary_details_ID`, `itinerary_route_date`, `itinerary_route_id` FROM `dvi_accounts_itinerary_hotel_daywise_history` WHERE `deleted` = '0' and `itinerary_plan_ID` = '$itinerary_ID' and `hotel_id` = '$hotel_id' and `accounts_itinerary_hotel_details_ID` = '$accounts_itinerary_hotel_details_ID'") or die("#1-UNABLE_TO_COLLECT_ITINERARY_HOTSPOT_LIST:" . sqlERROR_LABEL());
        if (sqlNUMOFROW_LABEL($select_itinerary_hotel_daywise_details) > 0):
            while ($fetch_hotel_details = sqlFETCHARRAY_LABEL($select_itinerary_hotel_daywise_details)):
                $accounts_itinerary_hotel_details_ID = $fetch_hotel_details['accounts_itinerary_hotel_details_ID'];
                $accounts_itinerary_details_ID = $fetch_hotel_details['accounts_itinerary_details_ID'];
                $itinerary_route_date = $fetch_hotel_details['itinerary_route_date'];
                $itinerary_route_id = $fetch_hotel_details['itinerary_route_id'];
            endwhile;
        endif;
        $itinerary_route_location = get_ASSIGNED_HOTEL_FOR_ITINEARY_CONFIRMED_PLAN_DETAILS('', $itinerary_ID, $itinerary_route_id, '', '', '', 'itinerary_route_location');

        $datas .= "{";
        $datas .= '"count": "' . $counter . '",';
        $datas .= '"itinerary_plan_ID": "' . $itinerary_plan_ID . '",';
        $datas .= '"itinerary_route_date": "' . date('d-m-Y', strtotime($itinerary_route_date)) . '",';
        $datas .= '"itinerary_route_location": "' . $itinerary_route_location . '",';
        $datas .= '"hotel_id": "' . $hotel_id . '",';
        $datas .= '"hotel_name": "' . $hotel_name . '",';
        $datas .= '"room_type_name": "' . $room_type_name . '",';
        $datas .= '"numeric_total_balance": "' . round($total_balance) . '",';
        $datas .= '"numeric_total_payable": "' . round($total_payable) . '",';
        $datas .= '"total_payable": " ' . general_currency_symbol . ' ' . number_format(round($total_payable), 2) . '",';
        $datas .= '"total_paid": "' . general_currency_symbol . ' ' . number_format(round($total_paid), 2) . '",';
        $datas .= '"total_balance": "' . general_currency_symbol . ' ' . number_format(round($total_balance), 2) . '",';
        $datas .= '"modify": "' . $accounts_itinerary_hotel_details_ID . '"';
        $datas .= " },";

    endwhile; //end of while loop

    $data_formatted = substr(trim($datas), 0, -1);
    echo $data_formatted;
    echo "]}";
else :
    echo "Request Ignored !!!";
endif;

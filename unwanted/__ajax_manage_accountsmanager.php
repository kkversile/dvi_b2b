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

    if ($_GET['type'] == 'hotel_basic_info') :

        $errors = [];
        $response = [];

        $processed_by = trim($_POST['processed_by']);
        $mode_of_payment = trim($_POST['mode_of_payment']);
        $utr_number = trim($_POST['utr_number']);
        $payment_amount = trim($_POST['payment_amount']);
        $hidden_itinerary_ID = trim($_POST['hidden_itinerary_ID']);
        $hotel_ID = trim($_POST['hidden_hotel_id']);
        $acc_hotel_detail_id = $_POST['hidden_acc_hotel_detail_id'];
        $new_file_name = trim($_FILES['accounts_uploadimage']['name']);

        if (empty($processed_by)) :
            $errors['hotel_processed_by_required'] = true;
        endif;
        if (empty($mode_of_payment)) :
            $errors['hotel_mode_of_payment_required'] = true;
        endif;
        if (empty($utr_number)) :
            $errors['hotel_utr_number_required'] = true;
        endif;
        if (empty($payment_amount)) :
            $errors['hotel_payment_amount_required'] = true;
        endif;


        // File upload paths
        $uploadDir = '../../uploads/accounts_payment/';

        // Handle site logo upload
        if (!empty($_FILES['accounts_uploadimage']['name'])) {
            $_payment_screenshot = uploadFile('accounts_uploadimage', $uploadDir, $errors, 'accounts_uploadimage');
        } else {
            $_payment_screenshot = $new_file_name; // Use existing logo if no new file is uploaded
        }

        if (!empty($errors)) :
            //error call
            $response['success'] = false;
            $response['errors'] = $errors;
        else :
            //success call		
            $response['success'] = true;

            if ($payment_amount != '' && $payment_amount != 0) :

                $payout_amount = getACCOUNTS_MANAGER_DETAILS($hidden_itinerary_ID, $hotel_ID, 'total_payout_amount');
                $total_payout_amount = $payout_amount + $payment_amount;

                $arrFields = array('`total_payout_amount`');
                $arrValues = array("$total_payout_amount");
                $sqlWhere = " `itinerary_plan_ID` = '$hidden_itinerary_ID'";
                //UPDATE HOTEL DETAILS
                if (sqlACTIONS("UPDATE", "dvi_accounts_itinerary_details", $arrFields, $arrValues, $sqlWhere)) :
                    $total_balance = getACCOUNTS_MANAGER_DETAILS($hidden_itinerary_ID, $hotel_ID, 'total_balance');
                    $total_balance_amount = $total_balance - $payment_amount;

                    $paid_amount = getACCOUNTS_MANAGER_DETAILS($hidden_itinerary_ID, $hotel_ID, 'total_paid_hotel_amount');
                    $total_paid_amount = $paid_amount + $payment_amount;

                    $arrhotelFields = array('`total_paid`', '`total_balance`');
                    $arrhotelValues = array("$total_paid_amount", "$total_balance_amount");
                    $sqlhotelWhere = " `itinerary_plan_ID` = '$hidden_itinerary_ID' AND `hotel_id` = '$hotel_ID' AND `accounts_itinerary_hotel_details_ID` = '$acc_hotel_detail_id' ";
                    if (sqlACTIONS("UPDATE", "dvi_accounts_itinerary_hotel_details", $arrhotelFields, $arrhotelValues, $sqlhotelWhere)) :
                    endif;

                    $select_itinerary_hotel_daywise_details = sqlQUERY_LABEL("SELECT `accounts_itinerary_hotel_details_ID`, `accounts_itinerary_details_ID` FROM `dvi_accounts_itinerary_hotel_daywise_history` WHERE `deleted` = '0' and `itinerary_plan_ID` = '$hidden_itinerary_ID' and `hotel_id` = '$hotel_ID' and `accounts_itinerary_hotel_details_ID` = '$acc_hotel_detail_id'") or die("#1-UNABLE_TO_COLLECT_ITINERARY_HOTSPOT_LIST:" . sqlERROR_LABEL());
                    if (sqlNUMOFROW_LABEL($select_itinerary_hotel_daywise_details) > 0):
                        while ($fetch_hotel_details = sqlFETCHARRAY_LABEL($select_itinerary_hotel_daywise_details)):
                            $accounts_itinerary_hotel_details_ID = $fetch_hotel_details['accounts_itinerary_hotel_details_ID'];
                            $accounts_itinerary_details_ID = $fetch_hotel_details['accounts_itinerary_details_ID'];
                        endwhile;
                    endif;

                    $current_date = date("Y-m-d H:i:s");
                    $arrhoteltransactionFields = array('`accounts_itinerary_hotel_details_ID`', '`accounts_itinerary_details_ID`', '`transaction_amount`', '`transaction_date`', '`transaction_done_by`', '`mode_of_pay`', '`transaction_utr_no`', '`transaction_attachment`', '`createdby`', '`status`');
                    $arrhoteltransactionValues = array("$accounts_itinerary_hotel_details_ID", "$accounts_itinerary_details_ID", "$payment_amount", "$current_date", "$processed_by", "$mode_of_payment", "$utr_number", "$_payment_screenshot", "$logged_user_id", "1");

                    if (sqlACTIONS("INSERT", "dvi_accounts_itinerary_hotel_transaction_history", $arrhoteltransactionFields, $arrhoteltransactionValues, '')) :
                    endif;

                    $response['u_result'] = true;
                    $response['result_success'] = true;
                else :
                    $response['u_result'] = false;
                    $response['result_success'] = false;
                endif;
            endif;
        endif;

        echo json_encode($response);

    elseif ($_GET['type'] == 'vehicle_basic_info') :

        $errors = [];
        $response = [];

        $processed_by = trim($_POST['processed_by']);
        $mode_of_payment = trim($_POST['mode_of_payment']);
        $utr_number = trim($_POST['utr_number']);
        $payment_amount = trim($_POST['payment_amount_vehicle']);
        $hidden_itinerary_ID = trim($_POST['hidden_itinerary_ID']);
        $vehicle_ID = trim($_POST['hidden_vehicle_id']);

        $new_file_name = trim($_FILES['accounts_vehicle_uploadimage']['name']);


        if (empty($processed_by)) :
            $errors['vehicle_processed_by_required'] = true;
        endif;
        if (empty($mode_of_payment)) :
            $errors['vehicle_mode_of_payment_required'] = true;
        endif;
        if (empty($utr_number)) :
            $errors['vehicle_utr_number_required'] = true;
        endif;
        if (empty($payment_amount)) :
            $errors['vehicle_payment_amount_required'] = true;
        endif;


        // File upload paths
        $uploadDir = '../../uploads/accounts_payment/';

        // Handle site logo upload
        if (!empty($_FILES['accounts_vehicle_uploadimage']['name'])) {
            $_payment_screenshot = uploadFile('accounts_vehicle_uploadimage', $uploadDir, $errors, 'accounts_vehicle_uploadimage');
        } else {
            $_payment_screenshot = $new_file_name; // Use existing logo if no new file is uploaded
        }

        if (!empty($errors)) :
            //error call
            $response['success'] = false;
            $response['errors'] = $errors;
        else :
            //success call		
            $response['success'] = true;

            if ($payment_amount != '' && $payment_amount != 0) :

                $payout_amount = getACCOUNTS_MANAGER_DETAILS($hidden_itinerary_ID, '', 'total_payout_amount');
                $total_payout_amount = $payout_amount + $payment_amount;

                $arrFields = array('`total_payout_amount`');
                $arrValues = array("$total_payout_amount");
                $sqlWhere = " `itinerary_plan_ID` = '$hidden_itinerary_ID'";
                //UPDATE HOTEL DETAILS
                if (sqlACTIONS("UPDATE", "dvi_accounts_itinerary_details", $arrFields, $arrValues, $sqlWhere)) :

                    $total_balance = getACCOUNTS_MANAGER_DETAILS($hidden_itinerary_ID, $vehicle_ID, 'total_balance_vehicle');
                    $total_balance_amount = $total_balance - $payment_amount;

                    $paid_amount = getACCOUNTS_MANAGER_DETAILS($hidden_itinerary_ID, $vehicle_ID, 'total_paid_vehicle_amount');
                    $total_paid_amount = $paid_amount + $payment_amount;

                    $arrvehicleFields = array('`total_paid`', '`total_balance`');
                    $arrvehicleValues = array("$total_paid_amount", "$total_balance_amount");
                    $sqlvehicleWhere = "`itinerary_plan_ID` = '$hidden_itinerary_ID' AND `vehicle_id` = '$vehicle_ID'";
                    if (sqlACTIONS("UPDATE", "dvi_accounts_itinerary_vehicle_details", $arrvehicleFields, $arrvehicleValues, $sqlvehicleWhere)) :

                        $select_itinerary_vehicle_details = sqlQUERY_LABEL("SELECT `accounts_itinerary_vehicle_details_ID`, `accounts_itinerary_details_ID` FROM `dvi_accounts_itinerary_vehicle_details` WHERE `deleted` = '0' and `itinerary_plan_ID` = '$hidden_itinerary_ID' and `vehicle_id` = '$vehicle_ID'") or die("#1-UNABLE_TO_COLLECT_ITINERARY_HOTSPOT_LIST:" . sqlERROR_LABEL());
                        if (sqlNUMOFROW_LABEL($select_itinerary_vehicle_details) > 0):
                            while ($fetch_vehicle_details = sqlFETCHARRAY_LABEL($select_itinerary_vehicle_details)):
                                $accounts_itinerary_vehicle_details_ID = $fetch_vehicle_details['accounts_itinerary_vehicle_details_ID'];
                                $accounts_itinerary_details_ID = $fetch_vehicle_details['accounts_itinerary_details_ID'];
                            endwhile;
                        endif;

                        $current_date = date("Y-m-d H:i:s");
                        $arrvehicletransactionFields = array('`accounts_itinerary_details_ID`', '`accounts_itinerary_vehicle_details_ID`', '`transaction_amount`', '`transaction_date`', '`transaction_done_by`', '`mode_of_pay`', '`transaction_utr_no`', '`transaction_attachment`', '`createdby`', '`status`');
                        $arrvehicletransactionValues = array("$accounts_itinerary_details_ID", "$accounts_itinerary_vehicle_details_ID", "$payment_amount", "$current_date", "$processed_by", "$mode_of_payment", "$utr_number", "$_payment_screenshot", "$logged_user_id", "1");

                        if (sqlACTIONS("INSERT", "dvi_accounts_itinerary_vehicle_transaction_history", $arrvehicletransactionFields, $arrvehicletransactionValues, '')) :
                        endif;
                    endif;

                    $response['u_result'] = true;
                    $response['result_success'] = true;
                else :
                    $response['u_result'] = false;
                    $response['result_success'] = false;
                endif;
            endif;
        endif;

        echo json_encode($response);

    elseif ($_GET['type'] == 'guide_basic_info') :

        $errors = [];
        $response = [];

        $processed_by = trim($_POST['processed_by']);
        $mode_of_payment = trim($_POST['mode_of_payment']);
        $utr_number = trim($_POST['utr_number']);
        $payment_amount = trim($_POST['payment_amount_guide']);
        $hidden_itinerary_ID = trim($_POST['hidden_itinerary_ID']);
        $guide_ID = trim($_POST['hidden_guide_id']);
        $acc_guide_detail_id = trim($_POST['hidden_acc_guide_detail_id']);

        $new_file_name = trim($_FILES['accounts_uploadimage_guide']['name']);

        if (empty($processed_by)) :
            $errors['guide_processed_by_required'] = true;
        endif;
        if (empty($mode_of_payment)) :
            $errors['guide_mode_of_payment_required'] = true;
        endif;
        if (empty($utr_number)) :
            $errors['guide_utr_number_required'] = true;
        endif;
        if (empty($payment_amount)) :
            $errors['guide_payment_amount_required'] = true;
        endif;


        // File upload paths
        $uploadDir = '../../uploads/accounts_payment/';

        // Handle site logo upload
        if (!empty($_FILES['accounts_uploadimage_guide']['name'])) {
            $_payment_screenshot = uploadFile('accounts_uploadimage_guide', $uploadDir, $errors, 'accounts_uploadimage_guide');
        } else {
            $_payment_screenshot = $new_file_name; // Use existing logo if no new file is uploaded
        }

        if (!empty($errors)) :
            //error call
            $response['success'] = false;
            $response['errors'] = $errors;
        else :
            //success call		
            $response['success'] = true;

            if ($payment_amount != '' && $payment_amount != 0) :

                $payout_amount = getACCOUNTS_MANAGER_DETAILS($hidden_itinerary_ID, '', 'total_payout_amount');
                $total_payout_amount = $payout_amount + $payment_amount;

                $arrFields = array('`total_payout_amount`');
                $arrValues = array("$total_payout_amount");
                $sqlWhere = " `itinerary_plan_ID` = '$hidden_itinerary_ID'";
                //UPDATE HOTEL DETAILS
                if (sqlACTIONS("UPDATE", "dvi_accounts_itinerary_details", $arrFields, $arrValues, $sqlWhere)) :

                    $total_balance = getACCOUNTS_MANAGER_DETAILS($hidden_itinerary_ID, $acc_guide_detail_id, 'total_balance_guide');
                    $total_balance_amount = $total_balance - $payment_amount;

                    $paid_amount = getACCOUNTS_MANAGER_DETAILS($hidden_itinerary_ID, $acc_guide_detail_id, 'total_paid_guide_amount');
                    $total_paid_amount = $paid_amount + $payment_amount;

                    $arrguideFields = array('`total_paid`', '`total_balance`');
                    $arrguideValues = array("$total_paid_amount", "$total_balance_amount");
                    $sqlguideWhere = "`itinerary_plan_ID` = '$hidden_itinerary_ID' AND `guide_id` = '$guide_ID' AND `accounts_itinerary_guide_details_ID` = '$acc_guide_detail_id'";
                    if (sqlACTIONS("UPDATE", "dvi_accounts_itinerary_guide_details", $arrguideFields, $arrguideValues, $sqlguideWhere)) :
                        $select_itinerary_guide_details = sqlQUERY_LABEL("SELECT `accounts_itinerary_guide_details_ID`, `accounts_itinerary_details_ID` FROM `dvi_accounts_itinerary_guide_details` WHERE `deleted` = '0' and `itinerary_plan_ID` = '$hidden_itinerary_ID' and `accounts_itinerary_guide_details_ID` = '$acc_guide_detail_id'") or die("#1-UNABLE_TO_COLLECT_ITINERARY_HOTSPOT_LIST:" . sqlERROR_LABEL());
                        if (sqlNUMOFROW_LABEL($select_itinerary_guide_details) > 0):
                            while ($fetch_guide_details = sqlFETCHARRAY_LABEL($select_itinerary_guide_details)):
                                $accounts_itinerary_guide_details_ID = $fetch_guide_details['accounts_itinerary_guide_details_ID'];
                                $accounts_itinerary_details_ID = $fetch_guide_details['accounts_itinerary_details_ID'];
                            endwhile;
                        endif;
                        $current_date = date("Y-m-d H:i:s");
                        $arrguidetransactionFields = array('`accounts_itinerary_details_ID`', '`accounts_itinerary_guide_details_ID`', '`transaction_amount`', '`transaction_date`', '`transaction_done_by`', '`mode_of_pay`', '`transaction_utr_no`', '`transaction_attachment`', '`createdby`', '`status`');
                        $arrguidetransactionValues = array("$accounts_itinerary_details_ID", "$accounts_itinerary_guide_details_ID", "$payment_amount", "$current_date", "$processed_by", "$mode_of_payment", "$utr_number", "$_payment_screenshot", "$logged_user_id", "1");

                        if (sqlACTIONS("INSERT", "dvi_accounts_itinerary_guide_transaction_history", $arrguidetransactionFields, $arrguidetransactionValues, '')) :
                        endif;

                    endif;
                    $response['u_result'] = true;
                    $response['result_success'] = true;
                else :
                    $response['u_result'] = false;
                    $response['result_success'] = false;
                endif;
            endif;
        endif;

        echo json_encode($response);

    elseif ($_GET['type'] == 'hotspot_basic_info') :

        $errors = [];
        $response = [];

        $processed_by = trim($_POST['processed_by']);
        $mode_of_payment = trim($_POST['mode_of_payment']);
        $utr_number = trim($_POST['utr_number']);
        $payment_amount = trim($_POST['payment_amount_hotspot']);
        $hidden_itinerary_ID = trim($_POST['hidden_itinerary_ID']);
        $hidden_hotspot_id = trim($_POST['hidden_hotspot_id']);
        $acc_hotspot_detail_id = trim($_POST['hidden_acc_hotspot_detail_id']);

        $new_file_name = trim($_FILES['accounts_uploadimage_hotspot']['name']);

        if (empty($processed_by)) :
            $errors['hotspot_processed_by_required'] = true;
        endif;
        if (empty($mode_of_payment)) :
            $errors['hotspot_mode_of_payment_required'] = true;
        endif;
        if (empty($utr_number)) :
            $errors['hotspot_utr_number_required'] = true;
        endif;
        if (empty($payment_amount)) :
            $errors['hotspot_payment_amount_required'] = true;
        endif;


        // File upload paths
        $uploadDir = '../../uploads/accounts_payment/';

        // Handle site logo upload
        if (!empty($_FILES['accounts_uploadimage_hotspot']['name'])) {
            $_payment_screenshot = uploadFile('accounts_uploadimage_hotspot', $uploadDir, $errors, 'accounts_uploadimage_hotspot');
        } else {
            $_payment_screenshot = $new_file_name; // Use existing logo if no new file is uploaded
        }

        if (!empty($errors)) :
            //error call
            $response['success'] = false;
            $response['errors'] = $errors;
        else :
            //success call		
            $response['success'] = true;

            if ($payment_amount != '' && $payment_amount != 0) :

                $payout_amount = getACCOUNTS_MANAGER_DETAILS($hidden_itinerary_ID, '', 'total_payout_amount');
                $total_payout_amount = $payout_amount + $payment_amount;

                $arrFields = array('`total_payout_amount`');
                $arrValues = array("$total_payout_amount");
                $sqlWhere = " `itinerary_plan_ID` = '$hidden_itinerary_ID'";
                //UPDATE HOTEL DETAILS
                if (sqlACTIONS("UPDATE", "dvi_accounts_itinerary_details", $arrFields, $arrValues, $sqlWhere)) :

                    $total_balance = getACCOUNTS_MANAGER_DETAILS($hidden_itinerary_ID, $acc_hotspot_detail_id, 'total_balance_hotspot');
                    $total_balance_amount = $total_balance - $payment_amount;

                    $paid_amount = getACCOUNTS_MANAGER_DETAILS($hidden_itinerary_ID, $acc_hotspot_detail_id, 'total_paid_hotspot_amount');
                    $total_paid_amount = $paid_amount + $payment_amount;

                    $arrhotspotFields = array('`total_paid`', '`total_balance`');
                    $arrhotspotValues = array("$total_paid_amount", "$total_balance_amount");
                    $sqlhotspotWhere = "`itinerary_plan_ID` = '$hidden_itinerary_ID' AND `hotspot_ID` = '$hidden_hotspot_id' AND `accounts_itinerary_hotspot_details_ID` = '$acc_hotspot_detail_id'";

                    if (sqlACTIONS("UPDATE", "dvi_accounts_itinerary_hotspot_details", $arrhotspotFields, $arrhotspotValues, $sqlhotspotWhere)) :
                        $select_itinerary_hotspot_details = sqlQUERY_LABEL("SELECT `accounts_itinerary_hotspot_details_ID`, `accounts_itinerary_details_ID` FROM `dvi_accounts_itinerary_hotspot_details` WHERE `deleted` = '0' and `itinerary_plan_ID` = '$hidden_itinerary_ID' and `accounts_itinerary_hotspot_details_ID` = '$acc_hotspot_detail_id'") or die("#1-UNABLE_TO_COLLECT_ITINERARY_HOTSPOT_LIST:" . sqlERROR_LABEL());
                        if (sqlNUMOFROW_LABEL($select_itinerary_hotspot_details) > 0):
                            while ($fetch_hotspot_details = sqlFETCHARRAY_LABEL($select_itinerary_hotspot_details)):
                                $accounts_itinerary_hotspot_details_ID = $fetch_hotspot_details['accounts_itinerary_hotspot_details_ID'];
                                $accounts_itinerary_details_ID = $fetch_hotspot_details['accounts_itinerary_details_ID'];
                            endwhile;
                        endif;
                        $current_date = date("Y-m-d H:i:s");
                        $arrhotspottransactionFields = array('`accounts_itinerary_details_ID`', '`accounts_itinerary_hotspot_details_ID`', '`transaction_amount`', '`transaction_date`', '`transaction_done_by`', '`mode_of_pay`', '`transaction_utr_no`', '`transaction_attachment`', '`createdby`', '`status`');
                        $arrhotspottransactionValues = array("$accounts_itinerary_details_ID", "$accounts_itinerary_hotspot_details_ID", "$payment_amount", "$current_date", "$processed_by", "$mode_of_payment", "$utr_number", "$_payment_screenshot", "$logged_user_id", "1");

                        if (sqlACTIONS("INSERT", "dvi_accounts_itinerary_hotspot_transaction_history", $arrhotspottransactionFields, $arrhotspottransactionValues, '')) :
                        endif;
                    endif;
                    $response['u_result'] = true;
                    $response['result_success'] = true;
                else :
                    $response['u_result'] = false;
                    $response['result_success'] = false;
                endif;
            endif;
        endif;

        echo json_encode($response);
    elseif ($_GET['type'] == 'activity_basic_info') :

        $errors = [];
        $response = [];

        $processed_by = trim($_POST['processed_by']);
        $mode_of_payment = trim($_POST['mode_of_payment']);
        $utr_number = trim($_POST['utr_number']);
        $payment_amount = trim($_POST['payment_amount_activity']);
        $hidden_itinerary_ID = trim($_POST['hidden_itinerary_ID']);
        $hidden_activity_id = trim($_POST['hidden_activity_id']);
        $acc_activity_detail_id = trim($_POST['hidden_acc_activity_detail_id']);

        $new_file_name = trim($_FILES['accounts_uploadimage_activity']['name']);

        if (empty($processed_by)) :
            $errors['activity_processed_by_required'] = true;
        endif;
        if (empty($mode_of_payment)) :
            $errors['activity_mode_of_payment_required'] = true;
        endif;
        if (empty($utr_number)) :
            $errors['activity_utr_number_required'] = true;
        endif;
        if (empty($payment_amount)) :
            $errors['activity_payment_amount_required'] = true;
        endif;


        // File upload paths
        $uploadDir = '../../uploads/accounts_payment/';

        // Handle site logo upload
        if (!empty($_FILES['accounts_uploadimage_activity']['name'])) {
            $_payment_screenshot = uploadFile('accounts_uploadimage_activity', $uploadDir, $errors, 'accounts_uploadimage_activity');
        } else {
            $_payment_screenshot = $new_file_name; // Use existing logo if no new file is uploaded
        }

        if (!empty($errors)) :
            //error call
            $response['success'] = false;
            $response['errors'] = $errors;
        else :
            //success call		
            $response['success'] = true;

            if ($payment_amount != '' && $payment_amount != 0) :

                $payout_amount = getACCOUNTS_MANAGER_DETAILS($hidden_itinerary_ID, '', 'total_payout_amount');
                $total_payout_amount = $payout_amount + $payment_amount;

                $arrFields = array('`total_payout_amount`');
                $arrValues = array("$total_payout_amount");
                $sqlWhere = " `itinerary_plan_ID` = '$hidden_itinerary_ID'";
                //UPDATE HOTEL DETAILS
                if (sqlACTIONS("UPDATE", "dvi_accounts_itinerary_details", $arrFields, $arrValues, $sqlWhere)) :

                    $total_balance = getACCOUNTS_MANAGER_DETAILS($hidden_itinerary_ID, $acc_activity_detail_id, 'total_balance_activity');
                    $total_balance_amount = $total_balance - $payment_amount;

                    $paid_amount = getACCOUNTS_MANAGER_DETAILS($hidden_itinerary_ID, $acc_activity_detail_id, 'total_paid_activity_amount');
                    $total_paid_amount = $paid_amount + $payment_amount;

                    $arractivityFields = array('`total_paid`', '`total_balance`');
                    $arractivityValues = array("$total_paid_amount", "$total_balance_amount");
                    $sqlactivityWhere = "`itinerary_plan_ID` = '$hidden_itinerary_ID' AND `activity_ID` = '$hidden_activity_id' AND `accounts_itinerary_activity_details_ID` = '$acc_activity_detail_id'";

                    if (sqlACTIONS("UPDATE", "dvi_accounts_itinerary_activity_details", $arractivityFields, $arractivityValues, $sqlactivityWhere)) :
                        $select_itinerary_activity_details = sqlQUERY_LABEL("SELECT `accounts_itinerary_activity_details_ID`, `accounts_itinerary_details_ID` FROM `dvi_accounts_itinerary_activity_details` WHERE `deleted` = '0' and `itinerary_plan_ID` = '$hidden_itinerary_ID' and `accounts_itinerary_activity_details_ID` = '$acc_activity_detail_id'") or die("#1-UNABLE_TO_COLLECT_ITINERARY_HOTSPOT_LIST:" . sqlERROR_LABEL());
                        if (sqlNUMOFROW_LABEL($select_itinerary_activity_details) > 0):
                            while ($fetch_activity_details = sqlFETCHARRAY_LABEL($select_itinerary_activity_details)):
                                $accounts_itinerary_activity_details_ID = $fetch_activity_details['accounts_itinerary_activity_details_ID'];
                                $accounts_itinerary_details_ID = $fetch_activity_details['accounts_itinerary_details_ID'];
                            endwhile;
                        endif;
                        $current_date = date("Y-m-d H:i:s");
                        $arractivitytransactionFields = array('`accounts_itinerary_details_ID`', '`accounts_itinerary_activity_details_ID`', '`transaction_amount`', '`transaction_date`', '`transaction_done_by`', '`mode_of_pay`', '`transaction_utr_no`', '`transaction_attachment`', '`createdby`', '`status`');
                        $arractivitytransactionValues = array("$accounts_itinerary_details_ID", "$accounts_itinerary_activity_details_ID", "$payment_amount", "$current_date", "$processed_by", "$mode_of_payment", "$utr_number", "$_payment_screenshot", "$logged_user_id", "1");

                        if (sqlACTIONS("INSERT", "dvi_accounts_itinerary_activity_transaction_history", $arractivitytransactionFields, $arractivitytransactionValues, '')) :
                        endif;
                    endif;
                    $response['u_result'] = true;
                    $response['result_success'] = true;
                else :
                    $response['u_result'] = false;
                    $response['result_success'] = false;
                endif;
            endif;
        endif;

        echo json_encode($response);

    endif;
else :
    echo "Request Ignored";
endif;
function uploadFile($inputName, $uploadDir, $errors, $errorKey)
{
    $file = $_FILES[$inputName];
    $tmpFile = $file['tmp_name'];
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $validExtensions = ['jpg', 'jpeg', 'png'];

    if (!in_array($fileExtension, $validExtensions)) {
        $errors[$errorKey . '_invalid_type'] = true;
        return '';
    }

    $fileName = uniqid() . '.' . $fileExtension;
    $filePath = $uploadDir . $fileName;

    if (move_uploaded_file($tmpFile, $filePath)) {
        return $fileName;
    } else {
        $errors[$errorKey . '_upload_error'] = true;
        return '';
    }
}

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

// ini_set('display_errors', 1);
// ini_set('log_errors', 1);
include_once('../../jackus.php');

if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) : //CHECK AJAX REQUEST

    if ($_GET['type'] == 'show_form_all') :

        $ID = $_GET['id'] ? $_GET['id'] : '';

        $agent_name = $_POST['agent_name'] ? trim($_POST['agent_name']) : '';
        $quote_id = $_POST['quote_id'] ? trim($_POST['quote_id']) : '';

        if (!empty($quote_id)):
            $from_date =  '';
            $to_date =  '';
        else:
            $from_date = $_POST['from_date'] ? trim($_POST['from_date']) : '';
            $to_date = $_POST['to_date'] ? trim($_POST['to_date']) : '';
            $formatted_from_date = dateformat_database($from_date);
            $formatted_to_date = dateformat_database($to_date);
        endif;

        if (!empty($quote_id)):
            $coupon_discount_amount = round(get_ITINEARY_CONFIRMED_PLAN_DETAILS($itinerary_plan_ID, 'itinerary_total_coupon_discount_amount'));
            $get_quote_ID = $quote_id;
            $get_from_date = '';
            $get_to_date = '';
        else:
            $coupon_discount_amount = getACCOUNTSMANAGER_COUPENDISCOUNT_AMOUNT($formatted_from_date, $formatted_to_date, 'itinerary_total_coupon_discount_amount');
            $get_quote_ID = '';
            $get_from_date = $formatted_from_date;
            $get_to_date = $formatted_to_date;
        endif;

        $TOTAL_BILLED = getACCOUNTS_MANAGER_SUMMARY_DETAILS($get_quote_ID, $get_from_date, $get_to_date, 'TOTAL_BILLED');
        $TOTAL_RECEIVED = getACCOUNTS_MANAGER_SUMMARY_DETAILS($get_quote_ID, $get_from_date, $get_to_date, 'TOTAL_RECEIVED');
        $TOTAL_RECEIVABLE = getACCOUNTS_MANAGER_SUMMARY_DETAILS($get_quote_ID, $get_from_date, $get_to_date, 'TOTAL_RECEIVABLE');
        $TOTAL_PAYOUT = getACCOUNTS_MANAGER_SUMMARY_DETAILS($get_quote_ID, $get_from_date, $get_to_date, 'TOTAL_PAYOUT');
        $TOTAL_PAYABLE = getACCOUNTS_MANAGER_SUMMARY_DETAILS($get_quote_ID, $get_from_date, $get_to_date, 'TOTAL_PAYABLE');
        $TOTAL_INHAND = $TOTAL_RECEIVED - $TOTAL_PAYOUT;
        $TOTAL_PROFIT = $TOTAL_BILLED - $TOTAL_PAYABLE;

        if ($TOTAL_PROFIT == 0):
            $profit_label = "text-danger";
            $profit_card = "danger";
        else:
            $profit_label = "text-success";
            $profit_card = "success";
        endif;
?>
        <div class="row g-4 mb-4">
            <div class="col-md-3 col-lg-3 col-xxl-3">
                <div class="card card-border-shadow-primary">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-start justify-content-center">
                            <div class="content-left">
                                <span class="text-muted">Total Billed</span>
                                <div class="text-center mt-2">
                                    <h4 class="mb-0 me-2"><?= general_currency_symbol ?> <?= formatIndianCurrency($TOTAL_BILLED, 2); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-lg-3 col-xxl-3">
                <div class="card card-border-shadow-warning">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-start justify-content-center">
                            <div class="content-left">
                                <span class="text-muted">Total Received</span>
                                <div class="text-center mt-2">
                                    <h4 class="mb-0 me-2"><?= general_currency_symbol ?> <?= formatIndianCurrency($TOTAL_RECEIVED, 2); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-lg-3 col-xxl-3">
                <div class="card card-border-shadow-info">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-start justify-content-center">
                            <div class="content-left">
                                <span class="text-muted">Total Receivable</span>
                                <div class="text-center mt-2">
                                    <h4 class="mb-0 me-2"><?= general_currency_symbol ?> <?= formatIndianCurrency($TOTAL_RECEIVABLE, 2); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-lg-3 col-xxl-3">
                <div class="card card-border-shadow-success">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-start justify-content-center">
                            <div class="content-left">
                                <span class="text-muted">Total Payout</span>
                                <div class="text-center mt-2">
                                    <h4 class="mb-0 me-2"><?= general_currency_symbol ?> <?= formatIndianCurrency($TOTAL_PAYOUT, 2); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-lg-3 col-xxl-3">
                <div class="card card-border-shadow-danger">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-start justify-content-center">
                            <div class="content-left">
                                <span class="text-muted">Total Payable</span>
                                <div class="text-center mt-2">
                                    <h4 class="mb-0 me-2"><?= general_currency_symbol ?> <?= formatIndianCurrency($TOTAL_PAYABLE, 2); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-lg-3 col-xxl-3">
                <div class="card card-border-shadow-primary">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-start justify-content-center">
                            <div class="content-left">
                                <span class="text-muted">In Hand Amount</span>
                                <div class="text-center mt-2">
                                    <h4 class="mb-0 me-2"><?= general_currency_symbol ?> <?= formatIndianCurrency($TOTAL_INHAND, 2); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-lg-3 col-xxl-3">
                <div class="card card-border-shadow-primary">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-start justify-content-center">
                            <div class="content-left">
                                <span class="text-muted">Total Coupon Discount</span>
                                <div class="text-center mt-2">
                                    <h4 class="mb-0 me-2"><?= general_currency_symbol ?> <?= formatIndianCurrency($coupon_discount_amount, 2); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-lg-3 col-xxl-3">
                <div class="card card-border-shadow-<?= $profit_card; ?>">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-start justify-content-center">
                            <div class="content-left">
                                <span class="text-muted">Total Profit</span>
                                <div class="text-center mt-2">
                                    <h4 class="mb-0 me-2 <?= $profit_label; ?>"><?= general_currency_symbol ?> <?= formatIndianCurrency($TOTAL_PROFIT, 2); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php
    endif;
endif;
?>
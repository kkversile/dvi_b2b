<?php
/*
* JACKUS - An In-house Framework for TDS Apps
*
* Author: Touchmark Descience Private Limited. 
* https://touchmarkdes.com
* Version 5.0.1
* Copyright (c) 2010-2022 Touchmark De`Science
*
*/
include_once('./jackus.php');
$current_page = 'vendor_preview.php'; // Set the current page variable
$vendor_id = $_GET['id'];

?>
<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact " dir="ltr" data-theme="theme-default" data-assets-path="./assets/" data-template="vertical-menu-template">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Vendor</title>

    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&amp;ampdisplay=swap" rel="stylesheet">

    <link rel="icon" type="image/x-icon" href="./assets/img/favicon/favicon.ico" />

    <!-- Icons -->
    <link rel="stylesheet" href="./assets/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="./assets/vendor/fonts/tabler-icons.css" />
    <link rel="stylesheet" href="./assets/vendor/fonts/flag-icons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="./assets/vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="./assets/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="./assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="./assets/vendor/libs/node-waves/node-waves.css" />
    <link rel="stylesheet" href="./assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="./assets/vendor/libs/typeahead-js/typeahead.css" />
    <link rel="stylesheet" href="./assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css">
    <link rel="stylesheet" href="./assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css">
    <link rel="stylesheet" href="./assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css">
    <link rel="stylesheet" href="./assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css">
    <link rel="stylesheet" href="./assets/vendor/libs/flatpickr/flatpickr.css" />
    <link rel="stylesheet" href="./assets/vendor/libs/tagify/tagify.css" />
    <link rel="stylesheet" href="././assets/vendor/libs/select2/select2.css" />

    <!-- Row Group CSS -->
    <link rel="stylesheet" href="./assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css">
    <!-- Form Validation -->
    <link rel="stylesheet" href="./assets/vendor/libs/%40form-validation/umd/styles/index.min.css" />
    <link rel="stylesheet" href="./assets/css/_css_jquery.dataTables.min.css" />
    <link rel="stylesheet" href="./assets/css/_1.13.6_css_jquery.dataTables.min.css" />
    <link rel="stylesheet" href="./assets/css/style.css" />
    <link rel="stylesheet" type="text/css" href="./assets/css/parsley_validation.css">
    <link rel="stylesheet" type="text/css" href="./assets/js/selectize/selectize.bootstrap5.css">
    <link rel="stylesheet" href="./assets/vendor/libs/bs-stepper/bs-stepper.css" />
    <link rel="stylesheet" href="./assets/css/style.css" />
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar  ">
        <div class="layout-container">

            <!-- Menu -->
            <?php include_once('./public/__sidebar.php'); ?>
            <!-- / Menu -->
            <?php include('public/__sidebar.php'); ?>
            <?php
            $select_Vendor_list = sqlQUERY_LABEL("SELECT `vendor_id`, `vendor_name`, `vendor_code`, `vendor_primary_mobile_number`, `vendor_alternative_mobile_number`, `vendor_email`, `vendor_gstin`, `vendor_gstin_address`, `vendor_pan_card`, `vendor_faxnumber`, `vendor_country_id`, `vendor_state_id`, `vendor_city_id`, `vendor_address`, `vendor_pincode`, `gst_country`, `gst_state`, `gst_city`, `createdon`, `updatedon`, `createdby`, `status`, `deleted` FROM `dvi_vendor_details` WHERE  `deleted` = '0'  and `vendor_id`= '$vendor_id' ") or die("Unable to get CATEGORY:" . sqlERROR_LABEL());
            while ($row = sqlFETCHARRAY_LABEL($select_Vendor_list)) :
                $vendor_id = $row["vendor_id"];
                $vendor_name = $row["vendor_name"];
                $vendor_code = $row["vendor_code"];
                $vendor_primary_mobile_number = $row["vendor_primary_mobile_number"];
                $vendor_alternative_mobile_number = $row["vendor_alternative_mobile_number"];
                $vendor_email = $row["vendor_email"];
                $vendor_gstin = $row["vendor_gstin"];
                $vendor_gstin_address = $row["vendor_gstin_address"];
                $vendor_pan_card = $row["vendor_pan_card"];
                $vendor_faxnumber = $row["vendor_faxnumber"];
                $vendor_country_id = $row["vendor_country_id"];
                $vendor_state_id = $row["vendor_state_id"];
                $vendor_city_id = $row["vendor_city_id"];
                $vendor_address = $row["vendor_address"];
                $vendor_pincode = $row["vendor_pincode"];
                $gst_country = $row["gst_country"];
                $gst_state = $row["gst_state"];
                $gst_city = $row["gst_city"];
            endwhile;
            ?>

            <!-- Layout container -->
            <div class="layout-page">

                <!-- Navbar -->
                <?php include_once('./public/__topbar.php'); ?>
                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">

                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class=" d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="font-weight-bold">Vendor Preview</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div id="wizard-validation" class="bs-stepper mt-2">
                                    <div class="bs-stepper-header border-0 justify-content-start py-2">
                                        <div class="step" data-target="#account-details-validation">
                                            <a type="button" href="vendor-branch.php" class="step-trigger">
                                                <span class="bs-stepper-circle  disble-stepper-title">1</span>
                                                <span class="bs-stepper-label mt-3 ">
                                                    <h5 class="bs-stepper-title disble-stepper-title">Vendor Basic Info</h5>
                                                    <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                                </span>
                                            </a>
                                        </div>
                                        <div class="line">
                                            <i class="ti ti-chevron-right"></i>
                                        </div>
                                        <div class="step" data-target="#account-details-validation">
                                            <a type="button" href="vendor-branch.php" class="step-trigger">
                                                <span class="bs-stepper-circle  disble-stepper-title">2</span>
                                                <span class="bs-stepper-label mt-3 ">
                                                    <h5 class="bs-stepper-title disble-stepper-title">Branch Details</h5>


                                                    <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                                </span>
                                            </a>
                                        </div>
                                        <div class="line">
                                            <i class="ti ti-chevron-right"></i>
                                        </div>
                                        <div class="step" data-target="#account-details-validation">
                                            <a type="button" href="vehicle_new.php" class="step-trigger">
                                                <span class="bs-stepper-circle  disble-stepper-title">3</span>
                                                <span class="bs-stepper-label mt-3 ">
                                                    <h5 class="bs-stepper-title disble-stepper-title">Vehicle</h5>


                                                    <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                                </span>
                                            </a>
                                        </div>
                                        <div class="line">
                                            <i class="ti ti-chevron-right"></i>
                                        </div>
                                        <div class="step" data-target="#account-details-validation">

                                            <a type="button" href="vendor.php?route=add&formtype=permit_cost" class="step-trigger">
                                                <span class="bs-stepper-circle">4</span>
                                                <span class="bs-stepper-label mt-3 ">
                                                    <h5 class="bs-stepper-title disble-stepper-title">Permit Details</h5>


                                                    <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                                </span>
                                            </a>
                                        </div>
                                        <div class="line">
                                            <i class="ti ti-chevron-right"></i>
                                        </div>

                                        <div class="step" data-target="#price-book">
                                            <a href="" type="button" class="step-trigger">
                                                <span class="bs-stepper-circle active-stepper">5</span>
                                                <span class="bs-stepper-label mt-3">
                                                    <h5 class="bs-stepper-title">Preview</h5>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="card mb-4 p-4">
                                    <div class="row">
                                        <h5 class="text-primary">Vendor Basic Info</h5>
                                        <div class="col-md-3">
                                            <label>Vendor Name</label>
                                            <p class="text-light" class="vendor_name"><?= $vendor_name; ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Email Id</label>
                                            <p class="text-light" class="vendor_code"><?= $vendor_code; ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Primary Mobile</label>
                                            <p class="text-light" class="vendor_primary_mobile_number"><?= $vendor_primary_mobile_number; ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Alternative Mobile</label>
                                            <p class="text-light" class="vendor_alternative_mobile_number"><?= $vendor_alternative_mobile_number; ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Country</label>
                                            <p class="text-light" class="vendor_country_id"><?= $vendor_country_id; ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>State</label>
                                            <p class="text-light" class="vendor_state_id"><?= $vendor_state_id; ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>City</label>
                                            <p class="text-light" class="vendor_city_id"><?= $vendor_city_id ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Pincode</label>
                                            <p class="text-light" class="vendor_pincode"><?= $vendor_pincode ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Fax Number</label>
                                            <p class="text-light" class="vendor_faxnumber"><?= $vendor_faxnumber ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Address</label>
                                            <p class="text-light" class="vendor_address"><?= $vendor_address ?></p>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <h5 class="text-primary">GSTIN Details</h5>

                                        <div class="col-md-3">
                                            <label>GSTIN</label>
                                            <p class="text-light" class="vendor_gstin"><?= $vendor_gstin ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Pan Number</label>
                                            <p class="text-light" class="vendor_pan_card"><?= $vendor_pan_card ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Country</label>
                                            <p class="text-light" class="gst_country"><?= $gst_country ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>State</label>
                                            <p class="text-light" class="gst_state"><?= $gst_state ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>City</label>
                                            <p class="text-light" class="gst_city"><?= $gst_city ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Pincode</label>
                                            <p class="text-light" class="vendor_pincode"><?= $vendor_pincode ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Address</label>
                                            <p class="text-light" class="vendor_gstin_address"><?= $vendor_gstin_address ?></p>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <h5 class="text-primary">Branch Details</h5>
                                        <?php
                                        $select_Vendor_branch_list = sqlQUERY_LABEL("SELECT `vendor_branch_id`, `vendor_branch_code`, `vendor_id`, `vendor_branch_name`, `branch_primary_mobile_number`, `branch_alternative_mobile_number`, `branch_emailid`, `branch_country_id`, `branch_state_id`, `branch_city_id`, `branch_place`, `branch_primary_address`, `branch_pincode` FROM `dvi_vendor_branches` WHERE  `deleted` = '0'  and `vendor_id`= '1' ") or die("Unable to get CATEGORY:" . sqlERROR_LABEL());
                                        ?>
                                        <div class="p-3">
                                            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                                <?php
                                                $firstTabActive = true; // Flag to track the first tab
                                                while ($row = sqlFETCHARRAY_LABEL($select_Vendor_branch_list)) :
                                                    $vendor_branch_id = $row["vendor_branch_id"];
                                                    $vendor_branch_name = $row["vendor_branch_name"];
                                                ?>
                                                    <li class="nav-item" role="presentation">
                                                        <button class="vendor-preview-tap nav-tabs nav-link <?= $firstTabActive ? 'active' : ''; ?>" data-bs-toggle="pill" data-bs-target="#branch_<?= $vendor_branch_id; ?>" type="button" role="tab" aria-controls="branch_<?= $vendor_branch_id; ?>" aria-selected="<?= $firstTabActive ? 'true' : 'false'; ?>"><?= $vendor_branch_name ?></button>
                                                    </li>
                                                <?php
                                                    $firstTabActive = false; // Set the flag to false after the first tab
                                                endwhile;
                                                ?>
                                            </ul>
                                        </div>

                                        <div class="tab-content p-3" id="pills-tabContent">
                                            <?php
                                            $firstTabActive = true; // Reset the flag for the tab content
                                            $select_Vendor_branch_list_new = sqlQUERY_LABEL("SELECT `vendor_branch_id`, `vendor_branch_code`, `vendor_id`, `vendor_branch_name`, `branch_primary_mobile_number`, `branch_alternative_mobile_number`, `branch_emailid`, `branch_country_id`, `branch_state_id`, `branch_city_id`, `branch_place`, `branch_primary_address`, `branch_pincode` FROM `dvi_vendor_branches` WHERE  `deleted` = '0'  and `vendor_id`= '1' ") or die("Unable to get CATEGORY:" . sqlERROR_LABEL());

                                            while ($row_branch = sqlFETCHARRAY_LABEL($select_Vendor_branch_list_new)) :
                                                $vendor_branch_id = $row_branch["vendor_branch_id"];
                                                $vendor_branch_name = $row_branch["vendor_branch_name"];
                                                $branch_primary_mobile_number = $row_branch["branch_primary_mobile_number"];
                                                $branch_alternative_mobile_number = $row_branch["branch_alternative_mobile_number"];
                                                $branch_emailid = $row_branch["branch_emailid"];
                                                $branch_country_id = $row_branch["branch_country_id"];
                                                $branch_state_id = $row_branch["branch_state_id"];
                                                $branch_city_id = $row_branch["branch_city_id"];
                                                $branch_place = $row_branch["branch_place"];
                                                $branch_primary_address = $row_branch["branch_primary_address"];
                                                $branch_pincode = $row_branch["branch_pincode"];
                                            ?>
                                                <div class="tab-pane fade <?= $firstTabActive ? 'show active' : ''; ?>" id="branch_<?= $vendor_branch_id; ?>" role="tabpanel" aria-labelledby="branch_<?= $vendor_branch_id; ?>-tab">
                                                    <div class=" row ">
                                                        <div class="col-md-3">
                                                            <label>Branch Name</label>
                                                            <p class="text-light"><?= $vendor_branch_name ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Email id</label>
                                                            <p class="text-light"><?= $vendor_gstin ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Primary Mobile</label>
                                                            <p class="text-light" name="branch_primary_mobile_number"><?= $branch_primary_mobile_number ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Alternative Mobile</label>
                                                            <p class="text-light" name="branch_alternative_mobile_number"><?= $branch_alternative_mobile_number ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Country</label>
                                                            <p class="text-light"><?= $branch_country_id ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>State</label>
                                                            <p class="text-light"><?= $branch_state_id ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>City</label>
                                                            <p class="text-light"><?= $branch_city_id ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Place</label>
                                                            <p class="text-light"><?= $branch_place ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Pincode</label>
                                                            <p class="text-light"><?= $branch_pincode ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Address</label>
                                                            <p class="text-light"><?= $branch_primary_address ?></p>
                                                        </div>
                                                    </div>
                                                    <div class="row justify-content-between mt-4">
                                                        <?php
                                                        $select_Vendor_list = sqlQUERY_LABEL("SELECT `vehicle_id`, `vendor_id`, `vendor_branch_id`, `vehicle_code`, `vehicle_type_id`, `registration_number`, `registration_date`, `engine_number`, `owner_name`, `vehicle_name`, `fuel_type`, `model_name`, `chassis_number`, `insurance_policy_number`, `insurance_start_date`, `insurance_expiry_date`, `insurance_company_name`, `vehicle_fc_expiry_date`, `RTO_code`, `vehicle_RTO` FROM `dvi_vehicle` WHERE  `deleted` = '0'  and  `vendor_branch_id`= '$vendor_branch_id' ") or die("Unable to get CATEGORY:" . sqlERROR_LABEL());
                                                        $count_rows = sqlNUMOFROW_LABEL($select_Vendor_list);
                                                        while ($row_vehicle = sqlFETCHARRAY_LABEL($select_Vendor_list)) :
                                                            $vehicle_id = $row_vehicle["vehicle_id"];
                                                            $vendor_id = $row_vehicle["vendor_id"];
                                                            $vendor_branch_id = $row_vehicle["vendor_branch_id"];
                                                        ?>
                                                            <div class="col-md-6">
                                                                <h5 class="vehicle-count">Vehicle / <?= $count_rows ?></h5>
                                                            </div>

                                                    </div>
                                                    <div id="vechicle_details">
                                                        <div class="row mt-4">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <table id="vehicle_LIST" class="table table-flush-spacing border table-responsive">
                                                                        <thead class="table-head">
                                                                            <tr>
                                                                                <th>S.No</th>
                                                                                <th>Vehicle Number</th>
                                                                                <th>Vehicle Type</th>
                                                                                <th>Vehicle Details</th>
                                                                                <th>Insurance Details</th>
                                                                                <th>Image</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php
                                                                            if ($count_rows > 0) :
                                                                                while ($row = sqlFETCHARRAY_LABEL($select_Vendor_list)) :
                                                                                    $counter++;
                                                                                    $vehicle_id = $row["vehicle_id"];
                                                                                    $vehicle_name = $row["vehicle_name"];
                                                                                    $vehicle_type_id = $row["vehicle_type_id"];
                                                                                    $vehicle_type_title = getVEHICLETYPE($vehicle_type_id, 'get_vehicle_type_title');
                                                                                    $registration_number = $row["registration_number"];
                                                                                    $registration_date = $row["registration_date"];
                                                                                    $engine_number = $row["engine_number"];
                                                                                    $owner_name = $row["owner_name"];
                                                                                    $fuel_type = $row["fuel_type"];
                                                                                    $model_name = $row["model_name"];
                                                                                    $chassis_number = $row["chassis_number"];
                                                                                    $vehicle_fc_expiry_date = $row["vehicle_fc_expiry_date"];
                                                                                    $RTO_code = $row["RTO_code"];
                                                                                    $insurance_policy_number = $row["insurance_policy_number"];
                                                                                    $insurance_start_date = $row["insurance_start_date"];
                                                                                    $insurance_expiry_date = $row["insurance_expiry_date"];
                                                                                    $insurance_company_name = $row["insurance_company_name"];
                                                                            ?>
                                                                                    <tr>
                                                                                        <td><?= $counter; ?></td>
                                                                                        <td><?= $registration_number; ?>
                                                                                        </td>
                                                                                        <td><?= $vehicle_type_title; ?></td>
                                                                                        <td>
                                                                                            <div class="table-responsive text-nowrap">
                                                                                                <table class="table">
                                                                                                    <tbody class="table-border-bottom-0">
                                                                                                        <tr class="table-light">
                                                                                                            <td class="p-2"><b>Vechile Name</b></td>
                                                                                                            <td class="p-2"><?= $vehicle_name; ?></td>
                                                                                                        </tr>
                                                                                                        <tr class="table-light">
                                                                                                            <td class="p-2"><b>Reg Date</b></td>
                                                                                                            <td class="p-2"><?= $registration_date; ?></td>
                                                                                                        </tr>
                                                                                                        <tr class="table-light">
                                                                                                            <td class="p-2"><b>Engine Number</b></td>
                                                                                                            <td class="p-2"><?= $engine_number; ?></td>
                                                                                                        </tr>
                                                                                                        <tr class="table-light">
                                                                                                            <td class="p-2"><b>Fuel Type</b></td>
                                                                                                            <td class="p-2">Petrol</td>
                                                                                                        </tr>
                                                                                                        <tr class="table-light">
                                                                                                            <td class="p-2"><b>Model Name</b></td>
                                                                                                            <td class="p-2">--</td>
                                                                                                        </tr>
                                                                                                        <tr class="table-light">
                                                                                                            <td class="p-2"><b>Chasis Number</b></td>
                                                                                                            <td class="p-2"><?= $chassis_number; ?></td>
                                                                                                        </tr>
                                                                                                    </tbody>
                                                                                                </table>
                                                                                            </div>
                                                                                        </td>
                                                                                        <td class="p-2">
                                                                                            <div class="table-responsive text-nowrap">
                                                                                                <table class="table">
                                                                                                    <tbody class="table-border-bottom-0">
                                                                                                        <tr class="table-light">
                                                                                                            <td class="p-2"><b>Policy Number</b></td>
                                                                                                            <td class="p-2">66734232243</td>
                                                                                                        </tr>
                                                                                                        <tr class="table-light">
                                                                                                            <td class="p-2"><b>Start Date</b></td>
                                                                                                            <td class="p-2"><?= $insurance_start_date; ?></td>
                                                                                                        </tr>
                                                                                                        <tr class="table-light">
                                                                                                            <td class="p-2"><b>Expiry Date</b></td>
                                                                                                            <td class="p-2"><?= $insurance_expiry_date; ?></td>
                                                                                                        </tr>
                                                                                                        <tr class="table-light">
                                                                                                            <td class="p-2"><b>Company Number</b></td>
                                                                                                            <td class="p-2"><?= $insurance_company_name; ?></td>
                                                                                                        </tr>
                                                                                                        <tr class="table-light">
                                                                                                            <td class="p-2"><b>RTO Code</b></td>
                                                                                                            <td class="p-2"><?= $RTO_code; ?></td>
                                                                                                        </tr>
                                                                                                    </tbody>
                                                                                                </table>
                                                                                            </div>
                                                                                        </td>
                                                                                        <td>
                                                                                            <button id="add_hotel" class="btn btn-label-primary waves-effect me-2" onclick="show_VEHICLE_GALLERY('<?= $vehicle_id; ?>')">View Image</button>
                                                                                        </td>
                                                                                    </tr>
                                                                                <?php
                                                                                endwhile;
                                                                            else : ?>
                                                                                <tr class="odd">
                                                                                    <td valign="top" colspan="6" class="dataTables_empty text-center">No data available in table</td>
                                                                                </tr>
                                                                            <?php endif;
                                                                            ?>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="row mt-5">
                                                            <div class="d-flex justify-content-between">
                                                                <h5 class="card-title mb-4 text-primary">Permit Details</h5>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="p-0">

                                                                    <div class="dataTable_select text-nowrap">
                                                                        <div class="table-responsive text-nowrap">
                                                                            <table class="table table-flush-spacing border table-bordered" id="permit_cost_LIST">
                                                                                <thead class="table-head">
                                                                                    <tr>
                                                                                        <th scope="col">S.No</th><!-- 1 -->
                                                                                        <th scope="col">Vehicle Type</th><!-- 2 -->
                                                                                        <th scope="col">Source State</th><!-- 3 -->
                                                                                        <th scope="col">Destination States and Permit Cost</th><!-- 4 -->
                                                                                    </tr>
                                                                                </thead>
                                                                                <!-- <tbody>
                                                        <?php
                                                            $select_PERMITCOSTLIST_query = sqlQUERY_LABEL("SELECT `permit_cost_id`,`vehicle_type_id`, `source_state_id`, `destination_state_id`, `permit_cost` FROM `dvi_permit_cost` WHERE `deleted` = '0' ORDER BY `permit_cost_id` DESC") or die("#1-UNABLE_TO_COLLECT_COURSE_LIST:" . sqlERROR_LABEL());
                                                            $counter = 0;
                                                            $currentSourceState = '';
                                                            while ($fetch_list_data = sqlFETCHARRAY_LABEL($select_PERMITCOSTLIST_query)) {
                                                                $vehicle_type_id = $fetch_list_data['vehicle_type_id'];
                                                                $vehicle_type_name = getVEHICLETYPE($vehicle_type_id, 'get_vehicle_type_title');
                                                                $source_state_name = getSTATE_DETAILS($fetch_list_data['source_state_id'], 'label');
                                                                $destination_state_name = getSTATE_DETAILS($fetch_list_data['destination_state_id'], 'label');
                                                                $permit_cost = $fetch_list_data['permit_cost'];
                                                                if ($currentSourceState != $source_state_name) {
                                                                    if ($currentSourceState != '') {
                                                                        echo '</td></tr>';
                                                                    }
                                                                    $counter++;
                                                                    echo "<tr>";
                                                                    echo "<td>{$counter}</td>";
                                                                    echo "<td>{$vehicle_type_name}</td>";
                                                                    echo "<td>{$source_state_name}</td>";
                                                                    echo '<td>';
                                                                    echo '<div class="card-body w-75 h-75 bg-label-secondary rounded p-3">';
                                                                    $currentSourceState = $source_state_name;
                                                                }

                                                                if (!empty($permit_cost)) {
                                                                    $permit_cost_display = "₹ {$permit_cost}";
                                                                    echo "{$destination_state_name} :{$permit_cost_display}<br>";
                                                                    echo '<hr class="mt-2 me-0 ms-0 mb-2 text-light">';
                                                                }
                                                            }
                                                            if ($currentSourceState != '') {
                                                                echo '</div></td></tr>';
                                                            }
                                                        ?>
                                                    </tbody> -->
                                                                                <tbody><?php
                                                                                        $select_PERMITCOSTLIST_query = sqlQUERY_LABEL("SELECT `permit_cost_id`,`vehicle_type_id`, `source_state_id`, `destination_state_id`, `permit_cost` FROM `dvi_permit_cost` WHERE `deleted` = '0' AND `vendor_id` = '$vendor_id'ORDER BY `permit_cost_id` DESC") or die("#1-UNABLE_TO_COLLECT_COURSE_LIST:" . sqlERROR_LABEL());
                                                                                        $counter = 0;
                                                                                        $currentSourceState = '';
                                                                                        while ($fetch_list_data = sqlFETCHARRAY_LABEL($select_PERMITCOSTLIST_query)) {
                                                                                            $vehicle_type_id = $fetch_list_data['vehicle_type_id'];
                                                                                            $vehicle_type_name = getVEHICLETYPE($vehicle_type_id, 'get_vehicle_type_title');
                                                                                            $source_state_name = getSTATE_DETAILS($fetch_list_data['source_state_id'], 'label');
                                                                                            $destination_state_name = getSTATE_DETAILS($fetch_list_data['destination_state_id'], 'label');
                                                                                            $permit_cost = $fetch_list_data['permit_cost'];
                                                                                            if ($currentSourceState != $source_state_name) {
                                                                                                if ($currentSourceState != '') {
                                                                                                    echo '</div></td></tr>';
                                                                                                }
                                                                                                $counter++;
                                                                                                echo "<tr>";
                                                                                                echo "<td>{$counter}</td>";
                                                                                                echo "<td>{$vehicle_type_name}</td>";
                                                                                                echo "<td>{$source_state_name}</td>";
                                                                                                echo '<td>';
                                                                                                echo '<div class="card-body w-75 h-75 bg-label-dark rounded p-3">';
                                                                                                $currentSourceState = $source_state_name;
                                                                                            }

                                                                                            if (!empty($permit_cost)) {
                                                                                                $permit_cost_display = "₹ {$permit_cost}";
                                                                                                if ($currentSourceState == $source_state_name) {
                                                                                                    echo '<div class="row">';
                                                                                                    echo '<div class="col-md-6 fw-bold">';
                                                                                                    echo "{$destination_state_name}";
                                                                                                    echo '</div>';

                                                                                                    echo '<div class="col-md-6">';
                                                                                                    echo "{$permit_cost_display}";
                                                                                                    echo '</div>';
                                                                                                    echo '<hr class="mt-2 me-0 ms-0 mb-2 text-light">';
                                                                                                    echo '</div>';
                                                                                                }
                                                                                            }
                                                                                        }
                                                                                        if ($currentSourceState != '') {
                                                                                            echo '</div></td></tr>';
                                                                                        }
                                                                                        ?>

                                                                                </tbody>


                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                        <?php
                                                            $firstTabActive = false; // Set the flag to false after the first tab content
                                                        endwhile;
                                                    endwhile;
                                        ?>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-5">
                                        <a href="vendor.php?route=add&formtype=permit_cost_list&ID=<?= $vendor_id; ?>" type="button" class="btn btn-label-github waves-effect ps-3"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-narrow-left me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 12l14 0"></path>
                                                <path d="M5 12l4 4"></path>
                                                <path d="M5 12l4 -4"></path>
                                            </svg>Back</a>
                                        <a href="vendor.php" class=" btn btn-primary waves-effect waves-light">Submit</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- / Content -->
                <!-- Footer -->
            </div>
            <?php include_once('public/__footer.php'); ?>
            <!-- / Footer -->
            <!-- Content wrapper -->
            <!-- / Layout page -->
        </div>
    </div>


    <div class="modal-onboarding modal fade animate__animated" id="showSWIPERGALLERYMODAL" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true" style="z-index: 999999;">
        <div class="modal-dialog modal-md modal-dialog-center">
            <div class="modal-content receiving-swiper-room-form-data">
            </div>
        </div>
    </div>
    <!-- / Layout wrapper -->
    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->

    <script src="./assets/vendor/libs/jquery/jquery.js"></script>
    <script src="./assets/vendor/libs/popper/popper.js"></script>
    <script src="./assets/vendor/js/bootstrap.js"></script>
    <script src="./assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="./assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="./assets/vendor/libs/hammer/hammer.js"></script>
    <script src="./assets/vendor/libs/i18n/i18n.js"></script>
    <script src="./assets/vendor/libs/typeahead-js/typeahead.js"></script>
    <script src="./assets/vendor/js/menu.js"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="./assets/vendor/libs/moment/moment.js"></script>
    <script src="./assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>
    <script src="./assets/vendor/libs/%40form-validation/umd/bundle/popular.min.js"></script>
    <script src="./assets/vendor/libs/%40form-validation/umd/plugin-bootstrap5/index.min.js"></script>
    <script src="./assets/vendor/libs/%40form-validation/umd/plugin-auto-focus/index.min.js"></script>
    <script src="./assets/vendor/libs/cleavejs/cleave.js"></script>
    <script src="./assets/vendor/libs/cleavejs/cleave-phone.js"></script>
    <script src="./assets/js/selectize/selectize.min.js"></script>
    <script src="./assets/vendor/libs/select2/select2.js"></script>
    <script src="./assets/vendor/libs/dropzone/dropzone.js"></script>
    <script src="./assets/js/forms-file-upload.js"></script>
    <!-- Main JS -->
    <script src="./assets/js/main.js"></script>
    <script>
        $(document).ready(function() {
            $(".form-select").selectize();

            $('#vehicle_name_reg').change(function() {
                const selectedOption = $(this).val();
                const vendor_branch_id = $(this).attr('branch_id');

                const selected_type_option = $('#vehicle_type').val();

                // Make an AJAX request to a PHP script to get updated content

                $.ajax({
                    type: 'post',
                    url: 'engine/ajax/__ajax_vehicle_details_preview.php?type=show_details&vendor_branch_id=' + vendor_branch_id + '&selected_ID=' + selectedOption + '&selected_type_id=' + selected_type_option,
                    success: function(response) {
                        $('#vechicle_details').html('');
                        $('#vechicle_details').html(response);
                    }
                });
            });

            $('#vehicle_type').change(function() {
                const selectedOption = $(this).val();
                const vendor_branch_id = $(this).attr('branch_id');

                const selected_reg_option = $('#vehicle_name_reg').val();

                // Make an AJAX request to a PHP script to get updated content

                $.ajax({
                    type: 'post',
                    url: 'engine/ajax/__ajax_vehicle_details_preview.php?type=show_details&vendor_branch_id=' + vendor_branch_id + '&selected_type_id=' + selectedOption + '&selected_ID=' + selected_reg_option,
                    success: function(response) {
                        $('#vechicle_details').html('');
                        $('#vechicle_details').html(response);
                    }
                });
            });
        });

        function show_VEHICLE_GALLERY(VEHICLE_ID) {
            $('.receiving-swiper-room-form-data').load('engine/ajax/__ajax_vehicle_preview.php?type=show_vehicle_gallery_all_type&ID=' + VEHICLE_ID, function() {
                const container = document.getElementById("showSWIPERGALLERYMODAL");
                const modal = new bootstrap.Modal(container);
                modal.show();
            });
        }
    </script>

</body>

</html>

<!-- beautify ignore:end -->
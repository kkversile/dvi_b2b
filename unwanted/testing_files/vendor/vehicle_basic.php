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
include_once('jackus.php');

$branch_id = $_GET['branch_id'];
$vendor_id  = $_GET['vendor_id'];
$vehicle_id = $_GET['id'];

if ($vehicle_id != '' && $vehicle_id != 0) :

  $select_vehicle_list_query = sqlQUERY_LABEL("SELECT `vehicle_id`, `vendor_id`, `vendor_branch_id`, `vehicle_code`, `vehicle_type_id`, `registration_number`, `registration_date`, `engine_number`, `owner_name`, `vehicle_name`, `fuel_type`, `model_name`, `chassis_number`, `insurance_policy_number`, `insurance_start_date`, `insurance_expiry_date`, `insurance_company_name`, `vehicle_fc_expiry_date`, `RTO_code`, `vehicle_RTO` FROM `dvi_vehicle` WHERE `deleted` = '0' and `vehicle_id` = '$vehicle_id'") or die("#1-UNABLE_TO_COLLECT_HOTEL_ROOM_LIST:" . sqlERROR_LABEL());

  $total_vehicle_list_num_rows_count = sqlNUMOFROW_LABEL($select_vehicle_list_query);
endif;
if ($total_vehicle_list_num_rows_count > 0) :
  while ($fetch_data = sqlFETCHARRAY_LABEL($select_vehicle_list_query)) :
    $vehicle_id =  $fetch_data['vehicle_id'];
    $vendor_id =  $fetch_data['vendor_id'];
    $vendor_branch_id =  $fetch_data['vendor_branch_id'];
    $vehicle_code =  $fetch_data['vehicle_code'];
    $vehicle_type_id =  $fetch_data['vehicle_type_id'];
    $registration_number =  $fetch_data['registration_number'];
    $registration_date =  $fetch_data['registration_date'];
    $engine_number =  $fetch_data['engine_number'];
    $owner_name =  $fetch_data['owner_name'];
    $vehicle_name =  $fetch_data['vehicle_name'];
    $fuel_type =  $fetch_data['fuel_type'];
    $model_name =  $fetch_data['model_name'];
    $chassis_number =  $fetch_data['chassis_number'];
    $insurance_policy_number =  $fetch_data['insurance_policy_number'];
    $insurance_start_date =  $fetch_data['insurance_start_date'];
    $insurance_expiry_date =  $fetch_data['insurance_expiry_date'];
    $insurance_company_name =  $fetch_data['insurance_company_name'];
    $vehicle_fc_expiry_date =  $fetch_data['vehicle_fc_expiry_date'];
    $RTO_code =  $fetch_data['RTO_code'];
    $vehicle_RTO =  $fetch_data['vehicle_RTO'];

  endwhile;
endif;




admin_reguser_protect();

?>
<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact " dir="ltr" data-theme="theme-default" data-assets-path="assets/" data-template="vertical-menu-template">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title><?php include adminpublicpath('__pagetitle.php'); ?> - <?= $_SITETITLE; ?></title>

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="assets/img/favicon/favicon.ico" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com/">
  <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&amp;ampdisplay=swap" rel="stylesheet">

  <!-- Icons -->
  <link rel="stylesheet" href="assets/vendor/fonts/fontawesome.css" />
  <link rel="stylesheet" href="assets/vendor/fonts/tabler-icons.css" />
  <link rel="stylesheet" href="assets/vendor/fonts/flag-icons.css" />

  <!-- Core CSS -->
  <link rel="stylesheet" href="assets/vendor/css/rtl/core.css" class="template-customizer-core-css" />
  <link rel="stylesheet" href="assets/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
  <link rel="stylesheet" href="assets/css/demo.css" />

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="assets/vendor/libs/node-waves/node-waves.css" />
  <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
  <link rel="stylesheet" href="assets/vendor/libs/typeahead-js/typeahead.css" />
  <link rel="stylesheet" href="assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css">
  <link rel="stylesheet" href="assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css">
  <link rel="stylesheet" href="assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css">
  <link rel="stylesheet" href="assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css">
  <link rel="stylesheet" href="assets/vendor/libs/flatpickr/flatpickr.css" />
  <link rel="stylesheet" href="assets/vendor/libs/tagify/tagify.css" />
  <!-- Row Group CSS -->
  <link rel="stylesheet" href="assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css">
  <!-- Form Validation -->
  <link rel="stylesheet" href="assets/vendor/libs/%40form-validation/umd/styles/index.min.css" />
  <link rel="stylesheet" href="assets/css/_css_jquery.dataTables.min.css" />
  <link rel="stylesheet" href="assets/css/_1.13.6_css_jquery.dataTables.min.css" />
  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="stylesheet" type="text/css" href="assets/css/parsley_validation.css">
  <link rel="stylesheet" type="text/css" href="assets/js/selectize/selectize.bootstrap5.css">
  <link rel="stylesheet" href="assets/vendor/libs/bs-stepper/bs-stepper.css" />

  <!-- Helpers -->
  <script src="assets/vendor/js/helpers.js"></script>
</head>
<style>
  .close {
    border-radius: 50%;
    border: none;
    font-size: 19px;
    position: absolute;
    top: -15px;
    right: -14px;
    display: flex;
    padding: 0px 7px;
    background-color: #ff6d6d;
  }
</style>

<body>
  <div class="layout-wrapper layout-content-navbar ">
    <div class="layout-container">

      <!-- Menu -->
      <?php include_once('public/__sidebar.php'); ?>
      <!-- / Menu -->

      <!-- Layout container -->
      <div class="layout-page">
        <!-- Navbar -->
        <?php include_once('public/__topbar.php'); ?>
        <!-- / Navbar -->

        <!-- Content wrapper -->
        <div class="content-wrapper">
          <!-- Content -->
          <div class="container-xxl flex-grow-1 container-p-y">
            <div class=" d-flex justify-content-between align-items-center">
              <h4>Vehicle</h4>
              <?php include adminpublicpath('__breadcrumb.php'); ?>
            </div>

            <div class="row" id="basic_card">
              <div class="col-md-12">
                <div class="card p-4">
                  <form id="form_vendor_branch_form" method="POST">
                    <div class="row g-3">
                      <h5 class="text-primary mt-3 mb-0">Basic Info</h5>
                      <div class="col-md-4">
                        <label class="form-label" for="modalAddCard">Vehicle Name<span class=" text-danger"> *</span></label>
                        <div class="form-group">
                          <!-- <input type="text" name="vehicle_name" id="vehicle_name" class="form-control" placeholder="Enter Vehicle Name" /> -->
                          <select class="form-control" name="vehicle_name" id="vehicle_name">
                            <?= getVEHICLETYPE($vehicle_type_id, 'select');   ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label" for="registration_number">Registration Number<span class=" text-danger"> *</span></label>
                        <div class="form-group">
                          <input type="text" name="registration_number" id="registration_number" class="form-control" placeholder="Enter the Registration Number" value="<?= $registration_number; ?>" />
                        </div>
                      </div>
                      <div class="col-md-4 position-relative">
                        <label class="form-label" for="registration-date">Registration Date<span class="text-danger"> *</span></label>
                        <div class="form-group">
                          <input type="text" name="registration_date" id="registration_date" class="form-control" placeholder="Enter Registration Date" value="<?= $registration_date; ?>" />
                          <span class="calender-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.com/svgjs" width="20px" height="20px" x="0" y="0" viewBox="0 0 682.667 682.667" style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                              <g>
                                <defs>
                                  <clipPath id="a" clipPathUnits="userSpaceOnUse">
                                    <path d="M0 512h512V0H0Z" fill="#7367f0" data-original="#000000" opacity="1"></path>
                                  </clipPath>
                                </defs>
                                <g clip-path="url(#a)" transform="matrix(1.33333 0 0 -1.33333 0 682.667)">
                                  <path d="M0 0h39.333m78.895 0h39.333M-118 0h39.333M0 118h39.333m78.895 0h39.333M-118 118h39.333m-137.666 98.667h472.227M-137.439-98H177c43.572 0 78.894 35.322 78.894 78.895v274.877c0 43.572-35.322 78.895-78.894 78.895h-314.439c-43.572 0-78.894-35.323-78.894-78.895V-19.105c0-43.573 35.322-78.895 78.894-78.895zm275.333 373.667V374m-236.227-98.333V374" style="stroke-width:40;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1" transform="translate(236.333 118)" fill="none" stroke="#7367f0" stroke-width="40" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-dasharray="none" stroke-opacity="" data-original="#000000" opacity="1" class=""></path>
                                </g>
                              </g>
                            </svg>
                          </span>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label" for="engine_number">Engine Number<span class=" text-danger"> *</span></label>
                        <div class="form-group">
                          <input type="text" name="engine_number" id="engine_number" class="form-control" placeholder="Enter the Engine Number" value="<?= $engine_number; ?>" />
                        </div>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label" for="owner_Name">Owner Name<span class=" text-danger"> *</span></label>
                        <div class="form-group">
                          <input type="text" name="owner_Name" id="owner_Name" class="form-control" placeholder="Enter the Owner Name" value="<?= $owner_name; ?>" />
                        </div>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label" for="fuel_type">Fuel Type<span class=" text-danger"> *</span></label>
                        <div class="form-group">
                          <select class="form-control" name="fuel_type" id="fuel_type">
                            <?= getfuelType($fuel_type, 'select');   ?>
                          </select>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label" for="chassis_number">Chassis Number<span class=" text-danger"> *</span></label>
                        <div class="form-group">
                          <input type="text" name="chassis_number" id="chassis_number" class="form-control" placeholder="Enter the Chassis Number" value="<?= $chassis_number; ?>" />
                        </div>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label" for="chassis_number">vehicle Expiry Date <span class=" text-danger"> *</span></label>
                        <div class="form-group">
                          <input type="text" name="fc_expiry_date" id="fc_expiry_date" class="form-control" placeholder="Enter Registration Date" value="<?= $vehicle_fc_expiry_date; ?>" />
                          <span class="calender-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.com/svgjs" width="20px" height="20px" x="0" y="0" viewBox="0 0 682.667 682.667" style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                              <g>
                                <defs>
                                  <clipPath id="a" clipPathUnits="userSpaceOnUse">
                                    <path d="M0 512h512V0H0Z" fill="#7367f0" data-original="#000000" opacity="1"></path>
                                  </clipPath>
                                </defs>
                                <g clip-path="url(#a)" transform="matrix(1.33333 0 0 -1.33333 0 682.667)">
                                  <path d="M0 0h39.333m78.895 0h39.333M-118 0h39.333M0 118h39.333m78.895 0h39.333M-118 118h39.333m-137.666 98.667h472.227M-137.439-98H177c43.572 0 78.894 35.322 78.894 78.895v274.877c0 43.572-35.322 78.895-78.894 78.895h-314.439c-43.572 0-78.894-35.323-78.894-78.895V-19.105c0-43.573 35.322-78.895 78.894-78.895zm275.333 373.667V374m-236.227-98.333V374" style="stroke-width:40;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1" transform="translate(236.333 118)" fill="none" stroke="#7367f0" stroke-width="40" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-dasharray="none" stroke-opacity="" data-original="#000000" opacity="1" class=""></path>
                                </g>
                              </g>
                            </svg>
                          </span>
                        </div>
                      </div>
                      <div class="divider">
                        <div class="divider-text text-primary">
                          <i class="ti ti-star"></i>
                        </div>
                      </div>
                      <h5 class="text-primary m-0">Insurance & FC Details</h5>
                      <div class="col-md-4">
                        <label class="form-label" for="insurance_policy_number">Insurance Policy Number<span class=" text-danger"> *</span></label>
                        <div class="form-group">
                          <input type="text" name="insurance_policy_number" id="insurance_policy_number" class="form-control" placeholder="Enter the Insurance Policy Number" value="<?= $insurance_policy_number; ?>" />
                        </div>
                      </div>
                      <div class="col-md-4 position-relative">
                        <label class="form-label" for="insurance_start_date">Insurance Start Date<span class=" text-danger"> *</span></label>
                        <div class="form-group">
                          <input type="text" name="insurance_start_date" id="insurance_start_date" class="form-control" placeholder="Enter Insurance Start Date" value="<?= $insurance_start_date; ?>" />
                          <span class="calender-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.com/svgjs" width="20px" height="20px" x="0" y="0" viewBox="0 0 682.667 682.667" style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                              <g>
                                <defs>
                                  <clipPath id="a" clipPathUnits="userSpaceOnUse">
                                    <path d="M0 512h512V0H0Z" fill="#7367f0" data-original="#000000" opacity="1"></path>
                                  </clipPath>
                                </defs>
                                <g clip-path="url(#a)" transform="matrix(1.33333 0 0 -1.33333 0 682.667)">
                                  <path d="M0 0h39.333m78.895 0h39.333M-118 0h39.333M0 118h39.333m78.895 0h39.333M-118 118h39.333m-137.666 98.667h472.227M-137.439-98H177c43.572 0 78.894 35.322 78.894 78.895v274.877c0 43.572-35.322 78.895-78.894 78.895h-314.439c-43.572 0-78.894-35.323-78.894-78.895V-19.105c0-43.573 35.322-78.895 78.894-78.895zm275.333 373.667V374m-236.227-98.333V374" style="stroke-width:40;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1" transform="translate(236.333 118)" fill="none" stroke="#7367f0" stroke-width="40" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-dasharray="none" stroke-opacity="" data-original="#000000" opacity="1" class=""></path>
                                </g>
                              </g>
                            </svg>
                          </span>
                        </div>
                      </div>
                      <div class="col-md-4 position-relative">
                        <label class="form-label" for="insurance_expiry_date">Insurance Expiry Date<span class=" text-danger"> *</span></label>
                        <div class="form-group">
                          <input type="text" name="insurance_expiry_date" id="insurance_expiry_date" class="form-control" placeholder="Enter Insurance Expiry Date" value="<?= $insurance_expiry_date; ?>" />
                          <span class="calender-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.com/svgjs" width="20px" height="20px" x="0" y="0" viewBox="0 0 682.667 682.667" style="enable-background:new 0 0 512 512" xml:space="preserve" class="">
                              <g>
                                <defs>
                                  <clipPath id="a" clipPathUnits="userSpaceOnUse">
                                    <path d="M0 512h512V0H0Z" fill="#7367f0" data-original="#000000" opacity="1"></path>
                                  </clipPath>
                                </defs>
                                <g clip-path="url(#a)" transform="matrix(1.33333 0 0 -1.33333 0 682.667)">
                                  <path d="M0 0h39.333m78.895 0h39.333M-118 0h39.333M0 118h39.333m78.895 0h39.333M-118 118h39.333m-137.666 98.667h472.227M-137.439-98H177c43.572 0 78.894 35.322 78.894 78.895v274.877c0 43.572-35.322 78.895-78.894 78.895h-314.439c-43.572 0-78.894-35.323-78.894-78.895V-19.105c0-43.573 35.322-78.895 78.894-78.895zm275.333 373.667V374m-236.227-98.333V374" style="stroke-width:40;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1" transform="translate(236.333 118)" fill="none" stroke="#7367f0" stroke-width="40" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-dasharray="none" stroke-opacity="" data-original="#000000" opacity="1" class=""></path>
                                </g>
                              </g>
                            </svg>
                          </span>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label" for="insurance_company_number">Insurance Company Number<span class=" text-danger"> *</span></label>
                        <div class="form-group">
                          <input type="text" name="insurance_company_number" id="insurance_company_number" class="form-control" placeholder="Enter the Insurance Company Number" value="<?= $insurance_company_name; ?>" />
                        </div>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label" for="rto_code">RTO Code<span class=" text-danger"> *</span></label>
                        <div class="form-group">
                          <input type="text" name="rto_code" id="rto_code" class="form-control" placeholder="Enter the RTO Code" value="<?= $RTO_code; ?>" />
                        </div>
                      </div>




                      <input type="hidden" name="vehicle_id" id="vehicle_id" value="<?= $vehicle_id; ?>" />
                      <input type="hidden" name="vendor_id" id="vendor_id" value="<?= $vendor_id; ?>" />
                      <input type="hidden" name="branch_id" id="branch_id" value="<?= $vendor_branch_id; ?>" />
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                      <button type="button" class="btn btn-label-github waves-effect ps-3"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-narrow-left me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                          <path d="M5 12l14 0"></path>
                          <path d="M5 12l4 4"></path>
                          <path d="M5 12l4 -4"></path>
                        </svg>Back</button>
                      <?php
                      if ($vehicle_id != '') :
                        $value = 'Update';
                      else :
                        $value = 'Save';
                      endif;
                      ?>
                      <button type="submit" id="submit_vendor_vehicle" class="btn btn-primary waves-effect waves-light pe-3"><?= $value; ?><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-narrow-right ms-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                          <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                          <path d="M5 12l14 0"></path>
                          <path d="M15 16l4 -4"></path>
                          <path d="M15 8l4 4"></path>
                        </svg></button>

                    </div>
                  </form>
                </div>
              </div>
            </div>
            <div class="row" id="upload_div">
              <div class="col-md-12">
                <div class="card p-4">
                  <h5 class="text-primary m-0 mb-3">Image & Video Upload</h5>
                  <div class="row">
                    <div class="col-12">
                      <div class="justify-content-center bulk-upload-body" id="file_upload">
                        <div class="card-body bulk-import-body text-center p-5" id="uploadButtonContainer">
                          <svg xmlns="http://www.w3.org/2000/svg" height="150" version="1.1" viewBox="-23 0 512 512" width="150">
                            <g id="surface1">
                              <path d="M 337.953125 230.601562 C 404.113281 239.886719 455.015625 296.65625 455.015625 365.378906 C 455.015625 440.503906 394.082031 501.4375 318.957031 501.4375 C 267.3125 501.4375 222.277344 472.625 199.335938 430.152344 C 188.878906 410.839844 182.902344 388.75 182.902344 365.273438 C 182.902344 290.148438 243.835938 229.214844 318.957031 229.214844 C 325.363281 229.320312 331.660156 229.75 337.953125 230.601562 Z M 337.953125 230.601562 " style="stroke:none;fill-rule:nonzero;fill:#fff;fill-opacity:1;"></path>
                              <path d="M 337.953125 230.601562 C 331.765625 229.75 325.363281 229.320312 318.957031 229.320312 C 243.835938 229.320312 182.902344 290.253906 182.902344 365.378906 C 182.902344 388.855469 188.878906 410.945312 199.335938 430.257812 L 199.121094 430.367188 L 57.199219 430.367188 C 31.265625 430.367188 10.242188 409.34375 10.242188 383.414062 L 10.242188 57.730469 C 10.242188 31.800781 31.265625 10.777344 57.199219 10.777344 L 229.429688 10.777344 L 229.429688 88.464844 C 229.429688 108.523438 245.648438 124.746094 265.710938 124.746094 L 337.953125 124.746094 Z M 337.953125 230.601562 " style=" stroke:none;fill-rule:nonzero;fill:#fff;fill-opacity:1;"></path>
                              <path d="M 229.429688 10.777344 L 337.953125 124.746094 L 265.710938 124.746094 C 245.648438 124.746094 229.429688 108.523438 229.429688 88.464844 Z M 229.429688 10.777344 " style=" stroke:none;fill-rule:nonzero;fill:#fff;fill-opacity:1;"></path>
                              <path d="M 348.945312 221.640625 L 348.945312 124.746094 C 348.945312 121.96875 347.664062 119.410156 345.851562 117.382812 L 237.21875 3.308594 C 235.191406 1.175781 232.308594 0 229.429688 0 L 57.199219 0 C 25.398438 0 0 25.929688 0 57.730469 L 0 383.414062 C 0 415.214844 25.398438 440.71875 57.199219 440.71875 L 193.148438 440.71875 C 219.609375 485.535156 267.203125 512 318.960938 512 C 399.847656 512 465.6875 446.265625 465.6875 365.273438 C 465.6875 329.632812 452.988281 295.375 429.511719 268.59375 C 408.277344 244.476562 379.890625 228.042969 348.945312 221.640625 Z M 240.101562 37.457031 L 312.984375 114.179688 L 265.710938 114.179688 C 251.625 114.179688 240.097656 102.550781 240.097656 88.464844 L 240.097656 37.457031 Z M 21.34375 383.414062 L 21.34375 57.730469 C 21.34375 37.667969 37.242188 21.34375 57.199219 21.34375 L 218.757812 21.34375 L 218.757812 88.464844 C 218.757812 114.394531 239.78125 135.523438 265.710938 135.523438 L 327.605469 135.523438 L 327.605469 218.863281 C 324.402344 218.757812 321.839844 218.332031 319.066406 218.332031 C 281.824219 218.332031 247.570312 232.628906 221.746094 255.039062 L 86.222656 255.039062 C 80.355469 255.039062 75.550781 259.839844 75.550781 265.710938 C 75.550781 271.582031 80.351562 276.382812 86.222656 276.382812 L 201.898438 276.382812 C 194.320312 287.054688 188.023438 297.726562 183.117188 309.464844 L 86.222656 309.464844 C 80.355469 309.464844 75.550781 314.265625 75.550781 320.132812 C 75.550781 326.003906 80.351562 330.804688 86.222656 330.804688 L 176.179688 330.804688 C 173.511719 341.476562 172.125 353.320312 172.125 365.167969 C 172.125 383.839844 175.644531 402.300781 182.476562 419.375 L 57.199219 419.375 C 37.242188 419.375 21.34375 403.367188 21.34375 383.414062 Z M 318.960938 490.765625 C 272.96875 490.765625 230.601562 465.582031 208.621094 425.136719 C 198.695312 406.890625 193.46875 386.292969 193.46875 365.378906 C 193.46875 296.230469 249.703125 239.992188 318.851562 239.992188 C 324.722656 239.992188 330.589844 240.421875 336.351562 241.167969 C 366.019531 245.328125 393.335938 260.054688 413.183594 282.679688 C 433.246094 305.515625 444.238281 334.859375 444.238281 365.378906 C 444.34375 434.527344 388.109375 490.765625 318.960938 490.765625 Z M 318.960938 490.765625" style="stroke:none;fill-rule:nonzero;fill-opacity:1;" fill="#f4f4f7" data-original="#000000"></path>
                              <path d="M 86.222656 223.027344 L 194.320312 223.027344 C 200.191406 223.027344 204.992188 218.222656 204.992188 212.355469 C 204.992188 206.484375 200.191406 201.683594 194.320312 201.683594 L 86.222656 201.683594 C 80.355469 201.683594 75.550781 206.484375 75.550781 212.355469 C 75.550781 218.222656 80.355469 223.027344 86.222656 223.027344 Z M 86.222656 223.027344 " style="stroke:none;fill-rule:nonzero;fill-opacity:1;" fill="#f4f4f7" data-original="#000000"></path>
                              <path d="M 326.535156 286.625 C 324.507812 284.492188 321.734375 283.210938 318.746094 283.210938 C 315.757812 283.210938 312.984375 284.492188 310.957031 286.625 L 248.425781 353.746094 C 244.367188 358.015625 244.6875 364.84375 248.957031 368.792969 C 250.984375 370.714844 253.652344 371.675781 256.214844 371.675781 C 259.09375 371.675781 262.082031 370.5 264.21875 368.257812 L 308.394531 320.984375 L 308.394531 437.515625 C 308.394531 443.382812 313.199219 448.1875 319.066406 448.1875 C 324.9375 448.1875 329.738281 443.382812 329.738281 437.515625 L 329.738281 320.988281 L 373.597656 368.261719 C 377.652344 372.527344 384.269531 372.847656 388.644531 368.792969 C 392.910156 364.738281 393.125 358.015625 389.175781 353.746094 Z M 326.535156 286.625 " style="stroke:none;fill-rule:nonzero;fill-opacity:1;" fill="#f4f4f7" data-original="#000000"></path>
                            </g>
                          </svg>
                          <div class="mt-2">
                            <h5>No Documents Found</h5>
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#upload_document_modal">+ Upload File</button>
                          </div>
                        </div>
                      </div>
                      <div class="card-body p-0 pt-2" id="file-upload2" style="display: none;">
                        <div class="d-flex justify-content-between">
                          <p>Uploaded Files</p>
                          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#upload_document_modal">
                            + Upload Again
                          </button>
                        </div>
                        <div id="uploadedFilesArea" class="mt-3">
                          <div class="row" id="uploadedFileList"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <!-- / Content -->
          <!-- Footer -->
          <?php include_once('public/__footer.php'); ?>
          <!-- / Footer -->
        </div>
        <!-- Content wrapper -->
      </div>
      <!-- / Layout page -->
    </div>
  </div>
  <!-- / Layout wrapper -->
  <!-- Add Amenities List Modal -->
  <div class="modal fade" id="addAMENITIESLISTFORM" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered1 modal-simple">
      <div class="modal-content p-3 p-md-5">
        <div class="receiving-amenities-category-form-data">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
      </div>
    </div>
  </div>
  <!--Delte Amenities List Modal -->
  <!--  DELETE COURSE MODAL -->
  <div class="modal fade" id="confirmDELETEINFODATA" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-simple modal-enable-otp modal-dialog-centered">
      <div class="modal-content p-0">
        <div class="modal-body receiving-confirm-delete-form-data">
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="upload_document_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content p-4">
        <div class="modal-body receiving-subject-form-data"> <!-- Plugins css Ends-->
          <form id="ajax_upload_document_form" enctype="multipart/form-data">
            <div class="modal-header pt-0 border-0">
              <h4 class="modal-title mx-auto" style="color:black">Document Upload</h4>
            </div>
            <div class="row mt-2">
              <div class="col-12 mb-3">
                <label class="form-label" for="formValidationUsername">Document Type<span class=" text-danger"> *</span></label>
                <div class="form-group">
                  <select id="document_type" name="document_type" class="form-control" required>
                    <option value="">Choose the File Type</option>
                    <option value="1">Exterior</option>
                    <option value="2">Interior</option>
                    <option value="3">Video</option>
                  </select>
                </div>
              </div>
              <div class="col-12">
                <label class="form-label" for="formValidationUsername">Upload Document<span class=" text-danger"> *</span></label>
                <div class="form-group">
                  <input type="file" class="input-file" id="fileInput" name="file">
                </div>
              </div>
              <input type="hidden" name="hidden_driver_ID" id="hidden_driver_ID" class="form-control" value="<?= $driver_ID; ?>" />
              <input type="hidden" name="hidden_driver_ID" id="hidden_driver_ID" class="form-control" value="<?= $driver_ID; ?>" />
              <input type="hidden" name="hidden_driver_ID" id="hidden_driver_ID" class="form-control" value="<?= $driver_ID; ?>" />
            </div>
            <div class="d-flex justify-content-center pt-4">
              <button type="button" class="btn btn-label-github waves-effect mx-1" data-bs-dismiss="modal" aria-label="Close">Close</button>
              <button type="submit" id="submit_driver_upload_document_btn" class="btn btn-primary btn-md">
                <!-- <button type="button" class="btn btn-primary mx-1"> -->
                Save</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>


  <!-- Core JS -->
  <!-- build:js assets/vendor/js/core.js -->

  <script src="assets/vendor/libs/jquery/jquery.js"></script>
  <script src="assets/vendor/libs/popper/popper.js"></script>
  <script src="assets/vendor/js/bootstrap.js"></script>
  <script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
  <script src="assets/vendor/libs/i18n/i18n.js"></script>
  <script src="assets/vendor/js/menu.js"></script>

  <!-- endbuild -->
  <script src="assets/vendor/libs/flatpickr/flatpickr.js"></script>
  <script src="assets/vendor/libs/tagify/tagify.js"></script>

  <!-- Form Validation -->
  <script src="assets/js/code.jquery.com_jquery-3.7.0.js"></script>
  <!-- Vendors JS -->
  <script src="assets/js/_jquery.dataTables.min.js"></script>
  <script src="assets/js/_dataTables.buttons.min.js"></script>
  <script src="assets/js/_jszip_3.10.1_jszip.min.js"></script>
  <script src="assets/js/_pdfmake_0.1.53_pdfmake.min.js"></script>
  <script src="assets/js/_libs_pdfmake_0.1.53_vfs_fonts.js"></script>
  <script src="assets/js/_js_buttons.html5.min.js"></script>
  <script src="assets/js/selectize/selectize.min.js"></script>
  <script src="assets/js/jquery.easy-autocomplete.min.js"></script>
  <script src="assets/vendor/libs/toastr/toastr.js"></script>
  <script src="assets/js/footerscript.js"></script>
  <script src="assets/vendor/libs/dropzone/dropzone.js"></script>
  <script src="assets/vendor/libs/fullcalendar/fullcalendar.js"></script>
  <!-- <script src="assets/js/app-hotel-calendar.js"></script> -->
  <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script> -->
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
  <script>
    // Initialize Flatpickr
    flatpickr('#registration_date', {
      dateFormat: 'd-m-Y', // Change this format to your desired date format
      // Other options go here
    });

    flatpickr('#insurance_start_date', {
      dateFormat: 'd-m-Y', // Change this format to your desired date format
      // Other options go here
    });
    flatpickr('#insurance_expiry_date', {
      dateFormat: 'd-m-Y', // Change this format to your desired date format
      // Other options go here
    });
    flatpickr('#fc_expiry_date', {
      dateFormat: 'd-m-Y', // Change this format to your desired date format
      // Other options go here
    });



    $(document).ready(function() {
      const uploadedFileList = $('#uploadedFileList');
      let selectedFiles = [];

      // Function to display uploaded files with download icons
      // Function to display uploaded files with download icons
      function displayUploadedFiles() {
        // Clear the existing file list
        uploadedFileList.empty();

        // Get the selected file type


        // Display all selected files with download icons in rows with three columns
        for (let i = 0; i < selectedFiles.length; i++) {
          const file = selectedFiles[i];
          const fileName = file.name;
          const selectedFileType = $('#Vehicle-file-type').find('option:selected').text();

          // Append the selected file type to the file name
          const modifiedFileName = selectedFileType + '-' + fileName;

          const fileItem = $('<div class="col-md-4 mb-3"></div>');
          const fileCard = $('<div class="p-2  border-dashed rounded position-relative"></div>');
          const fileCardBody = $('<div class="d-flex p-0"></div>');

          // // Close button (X) to delete the file
          // const closeButton = $('<button type="button" class="close" aria-label="Close"></button>');
          // closeButton.html('<span aria-hidden="true">&times;</span>');
          // closeButton.click(function() {
          //   // Remove the file from the selectedFiles array
          //   selectedFiles = selectedFiles.filter(selectedFile => selectedFile !== file);
          //   displayUploadedFiles();
          // });
          const fileNameElement = $('<p class="card-text"></p>');
          fileNameElement.text(modifiedFileName);

          const downloadLink = $('<a class="download-link" href="#"><i class="fas fa-download ml-2"></i></a>');
          downloadLink.click(function(e) {
            e.preventDefault(); // Prevent the link from navigating to a new page
            // Create a temporary URL for the file and trigger the download
            const fileURL = URL.createObjectURL(file);
            const link = document.createElement('a');
            link.href = fileURL;
            link.download = fileName;
            link.click();
            URL.revokeObjectURL(fileURL); // Clean up the temporary URL
          });

          const closeButton = $('<button type="button" class="close" aria-label="Close"></button>');
          closeButton.html('<span aria-hidden="true">&times;</span>');
          closeButton.click(function() {
            // Remove the file from the selectedFiles array
            selectedFiles = selectedFiles.filter(selectedFile => selectedFile !== file);
            displayUploadedFiles();
          });

          fileCardBody.append(fileNameElement, downloadLink, closeButton);
          fileCard.append(fileCardBody);
          fileItem.append(fileCard);
          uploadedFileList.append(fileItem);
        }
      }

      // Initially, hide the download links
      $('.download-link').hide();
      $('#uploadButton').click(function() {
        const newlySelectedFiles = $('#fileInput').prop('files');

        if (newlySelectedFiles.length > 0) {
          // Get the newly selected files and add them to the list
          selectedFiles = selectedFiles.concat(Array.from(newlySelectedFiles));
          displayUploadedFiles();

          // Hide the file_upload card and show the file_upload2 card
          $('#file_upload').hide();
          $('#file-upload2').show();

          // Close the modal
          $('#fileUploadModal').modal('hide');
        } else {
          alert('Please select one or more files to upload.');
        }
      });

    });
    $(document).ready(function() {
      $('#upload_div').hide();
      // $(".form-select").selectize();
      //AJAX FORM SUBMIT
      $("#form_vendor_branch_form").submit(function(event) {

        var form = $('#form_vendor_branch_form')[0];

        var data = new FormData(form);

        $(this).find("button[id='submit_vendor_vehicle']").prop('disabled', true);

        $.ajax({
          type: "post",
          url: 'engine/ajax/__ajax_manage_vendor.php?type=vendor_vehicle',
          data: data,
          processData: false,
          contentType: false,
          cache: false,
          timeout: 80000,
          dataType: 'json',
          encode: true,
        }).done(function(response) {
          if (!response.success) {
            //NOT SUCCESS RESPONSE
            if (response.errros.hotel_room_type_title_required) {
              TOAST_NOTIFICATION('warning', 'Room Type Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
            } else if (response.errros.preferred_for_required) {
              TOAST_NOTIFICATION('warning', 'Choose Preferred for Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
            } else if (response.errros.hotel_room_title_required) {
              TOAST_NOTIFICATION('warning', 'Room Title Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
            } else if (response.errros.air_conditioner_avilability_required) {
              TOAST_NOTIFICATION('warning', 'Air Conditioner Availability Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
            } else if (response.errros.room_status_required) {
              TOAST_NOTIFICATION('warning', 'Status Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
            } else if (response.errros.room_ref_code_required) {
              TOAST_NOTIFICATION('warning', 'Room Code Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
            } else if (response.errros.total_max_adult_required) {
              TOAST_NOTIFICATION('warning', 'Max Adults Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
            } else if (response.errros.total_max_children_required) {
              TOAST_NOTIFICATION('warning', 'Max Children Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
            } else if (response.errros.check_in_time_required) {
              TOAST_NOTIFICATION('warning', 'Check-In Time Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
            } else if (response.errros.check_out_time_required) {
              TOAST_NOTIFICATION('warning', 'Check-Out Time Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
            }
          } else {
            //     //SUCCESS RESPOSNE
            if (response.i_result == true) {
              //RESULT SUCCESS
              TOAST_NOTIFICATION('success', 'Room Details Added', 'Success !!!', '', '', '', '', '', '', '', '', '');
              location.assign(response.redirect_URL);

            } else if (response.u_result == true) {

              //RESULT SUCCESS
              TOAST_NOTIFICATION('success', 'Room Details Updated', 'Success !!!', '', '', '', '', '', '', '', '', '');
              location.assign(response.redirect_URL);

            } else if (response.i_result == false) {
              //RESULT FAILED
              TOAST_NOTIFICATION('success', 'Unable to Add Room Details', 'Success !!!', '', '', '', '', '', '', '', '', '');
            } else if (response.u_result == false) {
              //RESULT FAILED
              TOAST_NOTIFICATION('success', 'Unable to Update Room Details', 'Success !!!', '', '', '', '', '', '', '', '', '');
            }
          }
          if (response == "OK") {
            return true;
          } else {
            return false;
          }
        });
        event.preventDefault();
      });
      $("#ajax_upload_document_form").submit(function(event) {
        var form = $('#ajax_upload_document_form')[0];
        var data = new FormData(form);

        $(this).find("button[id='submit_driver_upload_document_btn']").prop('disabled', true);
        $.ajax({
          type: "post",
          url: 'engine/ajax/__ajax_manage_vendor.php?type=vehicle_upload_document',
          data: data,
          processData: false,
          contentType: false,
          cache: false,
          timeout: 80000,
          dataType: 'json',
          encode: true,
        }).done(function(response) {
          if (!response.success) {
            //NOT SUCCESS RESPONSE
            if (response.errros.document_type_required) {
              TOAST_NOTIFICATION('warning', 'Document Type Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
            } else if (response.errros.driver_document_required) {
              TOAST_NOTIFICATION('warning', 'Driver Document Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
            }
          } else {
            //SUCCESS RESPOSNE
            if (response.i_result == true) {

              //SUCCESS RESPOSNE
              $("button[id='submit_driver_upload_document_btn']").prop('disabled', false);
              $('#ajax_upload_document_form')[0].reset();
              $('#upload_document_modal').modal('hide');
              // upload_document_div(<?= $_GET['ID'] ?>);

              $.ajax({
                type: 'post',
                url: 'engine/ajax/__ajax_driver_upload_document.php?type=show_image&driver_ID=<?= $_GET['ID']; ?>',
                success: function(response) {
                  $('#upload_document_image').html('');
                  $('#upload_document_image').html(response);
                }
              });
              TOAST_NOTIFICATION('success', 'Upload Document Created Successfully', 'Success !!!', '', '', '', '', '', '', '', '', '');

            } else if (response.u_result == true) {
              //RESULT SUCCESS
              $("button[id='submit_driver_upload_document_btn']").prop('disabled', false);
              $('#ajax_upload_document_form')[0].reset();
              $('#upload_document_modal').modal('hide');
              // upload_document_div(<?= $_GET['ID'] ?>);
              $.ajax({
                type: 'post',
                url: 'engine/ajax/__ajax_driver_upload_document.php?type=show_image&driver_ID=<?= $_GET['ID']; ?>',
                success: function(response) {
                  $('#upload_document_image').html('');
                  $('#upload_document_image').html(response);
                }
              });
              TOAST_NOTIFICATION('success', 'Upload Document Updated Successfully', 'Success !!!', '', '', '', '', '', '', '', '', '');
            } else if (response.i_result == false) {
              //RESULT FAILED
              TOAST_NOTIFICATION('warning', 'Unable to Add Driver Upload Document Details', 'Success !!!', '', '', '', '', '', '', '', '', '');
            } else if (response.u_result == false) {
              //RESULT FAILED
              TOAST_NOTIFICATION('warning', 'Unable to Add Driver Upload Document Details', 'Success !!!', '', '', '', '', '', '', '', '', '');
            }
          }
          if (response == "OK") {
            return true;
          } else {
            return false;
          }
        });
        event.preventDefault();
      });
    });
  </script>

</body>

</html>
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
admin_reguser_protect();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $uploadDir = "uploads/"; // Specify your upload directory

  if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true); // Create the upload directory if it doesn't exist
  }

  $uploadedFiles = $_FILES["images"];

  foreach ($uploadedFiles["error"] as $key => $error) {
    if ($error == UPLOAD_ERR_OK) {
      $tmp_name = $uploadedFiles["tmp_name"][$key];
      $name = basename($uploadedFiles["name"][$key]);
      move_uploaded_file($tmp_name, "$uploadDir/$name");
      // You can save the file path in a database or do other processing here
    }
  }

  // Redirect or display a success message after uploading
  header("Location: index.html");
  exit();

  error_reporting(E_ALL);
  ini_set('display_errors', '1');
}
?>
<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact " dir="ltr" data-theme="theme-default" data-assets-path="assets/" data-template="vertical-menu-template">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>Vendor - <?= $_SITETITLE; ?></title>
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="assets/img/favicon/favicon.ico" />
  <link rel="apple-touch-icon" sizes="180x180" href="assets/img/favicon/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="assets/img/favicon/favicon-16x16.png">
  <link rel="manifest" href="assets/img/favicon/site.webmanifest">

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
  <!-- <link rel='stylesheet' type='text/css' media='screen' href='assets/css/easy-autocomplete.css'> -->

  <!-- Helpers -->
  <script src="assets/vendor/js/helpers.js"></script>
</head>
<style>
  #image-preview {
    display: flex;
    flex-wrap: wrap;
  }

  .image-preview-item {
    margin: 10px;
  }

  .image-preview-item img {
    max-width: 100px;
    max-height: 100px;
    border-radius: 5px;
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

              <div>
                <h4>Add Vendor Details</h4>

              </div>
              <div class="my-3">

              </div>
            </div>

            <div class="row">
              <div class="col-12">
                <div id="wizard-validation" class="bs-stepper">
                  <div class="bs-stepper-header border-0 justify-content-start py-2">
                    <div class="step" data-target="#account-details-validation">
                      <a type="button" href="vendor-branch.php" class="step-trigger">
                        <span class="bs-stepper-circle disble-stepper-title">1</span>
                        <span class="bs-stepper-label mt-3 ">
                          <h5 class="bs-stepper-title  disble-stepper-title">Vendor Basic Info</h5>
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
                      <a type="button" href="vehicle1.php" class="step-trigger">
                        <span class="bs-stepper-circle active-stepper">3</span>
                        <span class="bs-stepper-label mt-3 ">
                          <h5 class="bs-stepper-title">Vehicle</h5>
                          <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                        </span>
                      </a>
                    </div>
                    <div class="line">
                      <i class="ti ti-chevron-right"></i>
                    </div>
                    <div class="step" data-target="#account-details-validation">
                      <a type="button" href="vehicle_new.php" class="step-trigger">
                        <span class="bs-stepper-circle disble-stepper-title">4</span>
                        <span class="bs-stepper-label mt-3 ">
                          <h5 class="bs-stepper-title disble-stepper-title">Vehicle</h5>
                          <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                        </span>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row mt-3">
              <div class="col-md-12">
                <div class="">
                  <div class="accordion mt-3" id="accordionExample">
                    <div class="card accordion-item active">
                      <h2 class="accordion-header" id="headingOne">
                        <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionOne" aria-expanded="true" aria-controls="accordionOne">
                          Branch 1
                        </button>
                      </h2>

                      <div id="accordionOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          <div class="d-flex justify-content-end">
                            <button onclick="addForm()" data-repeater-create type="button" class="btn btn-primary waves-effect waves-light">+ Add Vehicle</button>
                          </div>
                          <div id="form-container" class="mt-4">
                            <form class="" id="form_hotel_room_hotel" action="upload.php" method="post" enctype="multipart/form-data">
                              <div class="row g-3">
                                <div class="col-md-4">
                                  <label class="form-label" for="modalAddCard">Vehicle Type<span class=" text-danger"> *</span></label>
                                  <div class="form-group">
                                    <select id="vendor_city" class=" form-control">
                                      <option value="">Choose the Vehicle Type</option>
                                      <option value="1">Toyoto Enovo</option>
                                      <option value="2">Mahendra Thar</option>
                                      <option value="3">TATA Punch</option>
                                    </select>
                                  </div>
                                </div>
                                <div class="col-md-4">
                                  <label class="form-label" for="registration_number">Registration Number<span class=" text-danger"> *</span></label>
                                  <div class="form-group">
                                    <input type="text" name="registration_number" id="registration_number" class="form-control" placeholder="TN 50 S 6666" />
                                  </div>
                                </div>
                                <div class="col-md-4 position-relative">
                                  <label class="form-label" for="registration-date">Registration Date<span class=" text-danger"> *</span></label>
                                  <div class="form-group">
                                    <input type="text" name="registration-date" id="registration-date" class="form-control" placeholder="Enter Registration Date" />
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
                                    <input type="text" name="engine_number" id="engine_number" class="form-control" placeholder="Enter the Engine Number" />
                                  </div>
                                </div>
                                <div class="col-md-4">
                                  <label class="form-label" for="owner_Name">Owner Name<span class=" text-danger"> *</span></label>
                                  <div class="form-group">
                                    <input type="text" name="owner_Name" id="owner_Name" class="form-control" placeholder="Enter the Owner Name" />
                                  </div>
                                </div>
                                <div class="col-md-4">
                                  <label class="form-label" for="fuel_type">Fuel Type<span class=" text-danger"> *</span></label>
                                  <div class="form-group">
                                    <input type="text" name="fuel_type" id="fuel_type" class="form-control" placeholder="Enter the Fuel Type" />
                                  </div>
                                </div>
                                <div class="col-md-4">
                                  <label class="form-label" for="model_name">Model Name<span class=" text-danger"> *</span></label>
                                  <div class="form-group">
                                    <input type="text" name="model_name" id="model_name" class="form-control" placeholder="Enter the Modle Name" />
                                  </div>
                                </div>
                                <div class="col-md-4">
                                  <label class="form-label" for="chassis_number">Chassis Number<span class=" text-danger"> *</span></label>
                                  <div class="form-group">
                                    <input type="text" name="chassis_number" id="chassis_number" class="form-control" placeholder="Enter the Chassis Number" />
                                  </div>
                                </div>
                                <div class="col-md-4">
                                  <label class="form-label" for="insurance_policy_number">Insurance Policy Number<span class=" text-danger"> *</span></label>
                                  <div class="form-group">
                                    <input type="text" name="insurance_policy_number" id="insurance_policy_number" class="form-control" placeholder="Enter the Insurance Policy Number" />
                                  </div>
                                </div>
                                <div class="col-md-4 position-relative">
                                  <label class="form-label" for="insurance_start_date">Insurance Start Date<span class=" text-danger"> *</span></label>
                                  <div class="form-group">
                                    <input type="text" name="insurance_start_date" id="insurance_start_date" class="form-control" placeholder="Enter Insurance Start Date" />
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
                                    <input type="text" name="insurance_expiry_date" id="insurance_expiry_date" class="form-control" placeholder="Enter Insurance Expiry Date" />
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
                                    <input type="text" name="insurance_company_number" id="insurance_company_number" class="form-control" placeholder="Enter the Insurance Company Number" />
                                  </div>
                                </div>
                                <div class="col-md-4 position-relative">
                                  <label class="form-label" for="fc_expiry_date">Vehicle FC Expiry Date<span class=" text-danger"> *</span></label>
                                  <div class="form-group">
                                    <input type="text" name="fc_expiry_date" id="fc_expiry_date" class="form-control" placeholder="Enter the Vehicle FC Expiry Date" />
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
                                  <label class="form-label" for="rto_code">RTO Code<span class=" text-danger"> *</span></label>
                                  <div class="form-group">
                                    <input type="text" name="rto_code" id="rto_code" class="form-control" placeholder="Enter the RTO Code" />
                                  </div>
                                </div>
                                <div class="col-md-4">
                                  <label class="form-label" for="vehicle-image-for">Image for<span class=" text-danger"> *</span></label>
                                  <select id="vehicle-image-for" class=" form-control">
                                    <option value="">Choose the Image For</option>
                                    <option value="1">Interior</option>
                                    <option value="2">Exterior</option>
                                  </select>
                                </div>
                                <div class="col-md-4">
                                  <label class="form-label" for="file">Choose the Image</label>
                                  <div class="form-group d-flex">
                                    <input type="file" class="input-file" name="images[]" id="image-input" multiple accept="image/*">
                                  </div>
                                </div>
                                <div class="row mt-2">
                                  <div class="">
                                    <div id="image-preview">
                                    </div>
                                  </div>
                                </div>
                                <div class="d-flex justify-content-end">
                                  <button type="button" class="btn btn-label-danger mt-4 remove_item_btn"><i class="ti ti-x ti-xs me-1"></i><span class="align-middle">Delete</span></button>
                                </div>
                                <div class="border-bottom border-bottom-dashed my-4"></div>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="card accordion-item">
                      <h2 class="accordion-header" id="headingTwo">
                        <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="false" aria-controls="accordionTwo">
                          Branch 2
                        </button>
                      </h2>
                      <div id="accordionTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          Dessert ice cream donut oat cake jelly-o pie sugar plum cheesecake. Bear claw dragée oat cake dragée ice
                          cream halvah tootsie roll. Danish cake oat cake pie macaroon tart donut gummies. Jelly beans candy canes
                          carrot cake. Fruitcake chocolate chupa chups.
                        </div>
                      </div>
                    </div>
                    <div class="card accordion-item">
                      <h2 class="accordion-header" id="headingThree">
                        <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionThree" aria-expanded="false" aria-controls="accordionThree">
                          Branch 3
                        </button>
                      </h2>
                      <div id="accordionThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          Oat cake toffee chocolate bar jujubes. Marshmallow brownie lemon drops cheesecake. Bonbon gingerbread
                          marshmallow sweet jelly beans muffin. Sweet roll bear claw candy canes oat cake dragée caramels. Ice cream
                          wafer danish cookie caramels muffin.
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="d-flex justify-content-between mt-4">
                    <a href="vendor-branch.php" type="button" class="btn btn-label-github waves-effect ps-3"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-narrow-left me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M5 12l14 0"></path>
                        <path d="M5 12l4 4"></path>
                        <path d="M5 12l4 -4"></path>
                      </svg>Back</a>
                    <a href="vehicle_new.php" type="button" class="btn btn-primary waves-effect waves-light pe-3">Save &
                      Continue<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-narrow-right ms-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M5 12l14 0"></path>
                        <path d="M15 16l4 -4"></path>
                        <path d="M15 8l4 4"></path>
                      </svg></a>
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

  <!-- Core JS -->
  <!-- build:js assets/vendor/js/core.js -->

  <script src="assets/vendor/libs/jquery/jquery.js"></script>
  <script src="assets/vendor/libs/popper/popper.js"></script>
  <script src="assets/vendor/js/bootstrap.js"></script>
  <script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
  <script src="assets/vendor/libs/i18n/i18n.js"></script>
  <script src="assets/vendor/libs/typeahead-js/typeahead.js"></script>
  <script src="assets/vendor/js/menu.js"></script>
  <script src="assets/vendor/libs/tagify/tagify.js"></script>
  <script src="assets/js/forms-tagify.js"></script>


  <!-- endbuild -->
  <script src="assets/vendor/libs/flatpickr/flatpickr.js"></script>
  <!-- Form Validation -->
  <script src="assets/js/code.jquery.com_jquery-3.7.0.js"></script>
  <script src="assets/js/parsley.min.js"></script>
  <script src="assets/js/custom-common-script.js"></script>
  <!-- Vendors JS -->
  <script src="assets/vendor/libs/jquery-repeater/jquery-repeater.js"></script>
  <script src="assets/js/selectize/selectize.min.js"></script>
  <script src="assets/js/jquery.easy-autocomplete.min.js"></script>

  <script>
    // Initialize Flatpickr
    flatpickr('#registration-date', {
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
  </script>
  <script>
    function addForm() {
      // Clone the original form
      const originalForm = document.querySelector('form');
      const clonedForm = originalForm.cloneNode(true);

      // Clear input values in the cloned form (optional)
      clonedForm.querySelectorAll('input').forEach(input => {
        input.value = '';
      });

      // Append the cloned form to the form container
      document.getElementById('form-container').appendChild(clonedForm);
    }

    function deleteForm(button) {
      // Get the form element associated with the clicked "Delete" button
      const form = button.parentElement;

      // Remove the form from the container
      document.getElementById('form-container').removeChild(form);
    }

    $(document).on('click', '.remove_item_btn', function(e) {
      e.preventDefault();
      let row_item = $(this).parent().parent();
      $(row_item).remove();
    });


    document.getElementById('image-input').addEventListener('change', function() {
      const preview = document.getElementById('image-preview');

      // Clear existing previews
      while (preview.firstChild) {
        preview.removeChild(preview.firstChild);
      }

      const files = this.files;

      for (let i = 0; i < files.length; i++) {
        const file = files[i];
        if (file.type.startsWith('image/')) {
          const reader = new FileReader();
          reader.onload = function() {
            const img = document.createElement('img');
            img.src = reader.result;
            const previewItem = document.createElement('div');
            previewItem.classList.add('image-preview-item');
            previewItem.appendChild(img);
            preview.appendChild(previewItem);
          };
          reader.readAsDataURL(file);
        }
      }
    });
  </script>


</body>

</html>
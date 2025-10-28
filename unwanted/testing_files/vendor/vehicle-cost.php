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
?>
<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact " dir="ltr" data-theme="theme-default" data-assets-path="assets/" data-template="vertical-menu-template">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>Vehicle</title>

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
  <!-- <link rel='stylesheet' type='text/css' media='screen' href='assets/css/easy-autocomplete.css'> -->

  <!-- Helpers -->
  <script src="assets/vendor/js/helpers.js"></script>
</head>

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
                <h4 class="font-weight-bold">Vehicle</h4>
              </div>
              <div class="my-3">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">
                        <i class="tf-icons ti ti-home mx-2"></i>
                      </a>
                    </li>
                    <li class="breadcrumb-item " aria-current="page">Dashboard</li>
                    <li class="breadcrumb-item active" aria-current="page">Vehicle</li>
                  </ol>
                </nav>
              </div>
            </div>

            <div class="row">
              <div class="col-12">
                <div id="wizard-validation" class="bs-stepper mt-2">
                  <div class="bs-stepper-header border-0 justify-content-start py-2">
                    <div class="step" data-target="#account-details-validation">
                      <a href="vehicle-basic-info.php" type="button" class="step-trigger">
                        <span class="bs-stepper-circle active-stepper">1</span>
                        <span class="bs-stepper-label mt-3 ">
                          <h5 class="bs-stepper-title">Vehicle Basic Info</h5>
                          <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                        </span>
                      </a>
                    </div>
                    <div class="line">
                      <i class="ti ti-chevron-right"></i>
                    </div>
                    <div class="step" data-target="#personal-info-validation">
                      <a href="vehicle-cost.php" type="button" class="step-trigger">
                        <span class="bs-stepper-circle active-stepper">2</span>
                        <span class="bs-stepper-label mt-3">
                          <h5 class="bs-stepper-title ">Vehicle Cost</h5>
                          <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                        </span>
                      </a>
                    </div>
                    <div class="line">
                      <i class="ti ti-chevron-right"></i>
                    </div>
                    <div class="step" data-target="#social-links-validation">
                      <a href="vehicle-gallery.php" type="button" class="step-trigger">
                        <span class="bs-stepper-circle disble-stepper-num">3</span>
                        <span class="bs-stepper-label mt-3">
                          <h5 class="bs-stepper-title  disble-stepper-title">Vehicle Gallery</h5>
                          <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                        </span>
                      </a>
                    </div>
                    <div class="line">
                      <i class="ti ti-chevron-right"></i>
                    </div>
                    <div class="step" data-target="#price-book">
                      <a href="vehicle-permit-cost.php" type="button" class="step-trigger">
                        <span class="bs-stepper-circle disble-stepper-num">4</span>
                        <span class="bs-stepper-label mt-3">
                          <h5 class="bs-stepper-title disble-stepper-num">Permit Cost</h5>
                        </span>
                      </a>
                    </div>
                    <div class="line">
                      <i class="ti ti-chevron-right"></i>
                    </div>
                    <div class="step" data-target="#price-book">
                      <a href="vehicle-preview.php" type="button" class="step-trigger">
                        <span class="bs-stepper-circle disble-stepper-title">5</span>
                        <span class="bs-stepper-label mt-3">
                          <h5 class="bs-stepper-title disble-stepper-title">Preview</h5>
                        </span>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row mt-3">
              <div class="col-md-12">
                <div class="card p-4">
                  <form class="" id="form_vehicle_cost" method="post">
                    <div class="row g-3">
                      <div class="col-md-4">
                        <label class="form-label" for="vehicle-cost-city">City<span class=" text-danger"> *</span></label>
                        <select id="vehicle-cost-city" class="form-select">
                          <option value="">Choose the City</option>
                          <option value="1">chennai</option>
                          <option value="2">podicherry</option>
                        </select>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label" for="vehicle_occupancy">Vehicle Occupancy<span class=" text-danger"> *</span></label>
                        <div class="form-group">
                          <input type="text" name="vehicle_occupancy" id="vehicle_occupancy" class="form-control" placeholder="Enter Vehicle Occupancy" />
                        </div>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label" for="per_kilometer_cost">Per Kilometer Cost<span class=" text-danger"> *</span></label>
                        <div class="form-group">
                          <input type="text" name="per_kilometer_cost" id="per_kilometer_cost" class="form-control" placeholder="Enter the Per Kilometer Cost" />
                        </div>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label" for="per_day_cost">Per Day Cost<span class=" text-danger"> *</span></label>
                        <div class="form-group">
                          <input type="text" name="per_day_cost" id="per_day_cost" class="form-control" placeholder="Enter the Per Day Cost" />
                        </div>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label" for="maximum_kilometer">Maximum Kilometer<span class=" text-danger"> *</span></label>
                        <div class="form-group">
                          <input type="text" name="maximum_kilometer" id="maximum_kilometer" class="form-control" placeholder="Enter the maximum Kilometer" />
                        </div>
                      </div>
                    </div>
                  </form>
                  <div class="d-flex justify-content-between mt-4">
                    <a href="vehicle-basic-info.php" type="button" class="btn btn-label-github waves-effect">Back</a>
                    <a href="vehicle-gallery.php" type="button" class="btn btn-primary waves-effect waves-light">Save &
                      Continue</a>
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
  </script>


</body>

</html>
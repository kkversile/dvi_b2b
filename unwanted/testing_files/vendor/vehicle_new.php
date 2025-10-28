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
                        <span class="bs-stepper-circle disble-stepper-title">3</span>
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
                      <a type="button" href="vehicle_new.php" class="step-trigger">
                        <span class="bs-stepper-circle active-stepper">4</span>
                        <span class="bs-stepper-label mt-3 ">
                          <h5 class="bs-stepper-title">New_Vehicle</h5>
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
                <div class="row g-3">
                  <div class="col-12">
                    <di class="card p-4">
                      <div class="row g-3">
                        <h4 class="mb-1">List of Branches</h4>
                        <div class="col-12 col-lg-3">
                          <a href="list_of_vehicle.php" class="d-flex justify-content-between vehicle-branches-card p-3">
                            <div class="d-flex">
                              <div class="avatar me-3">
                                <span class="avatar-initial rounded bg-label-primary fs-4">E</span>
                              </div>
                              <div>
                                <h5 class="mb-1 fs-5">Ekkattuthangal</h5>
                                <p class="m-0 fs-6">Ekt0025</p>
                              </div>
                            </div>
                            <div class="d-flex align-items-center text-primary">
                              <i class="ti ti-chevron-right me-1"></i>
                            </div>
                          </a>
                        </div>
                        <div class="col-12 col-lg-3">
                          <div class="d-flex justify-content-between vehicle-branches-card p-3">
                            <div class="d-flex">
                              <div class="avatar me-3">
                                <span class="avatar-initial rounded bg-label-primary fs-4">G</span>
                              </div>
                              <div>
                                <h5 class="mb-1 fs-5">Guindy</h5>
                                <p class="m-0 fs-6">GUI0025</p>
                              </div>
                            </div>
                            <div class="d-flex align-items-center text-primary">
                              <i class="ti ti-chevron-right me-1"></i>
                            </div>
                          </div>
                        </div>
                        <div class="col-12 col-lg-3">
                          <div class="d-flex justify-content-between vehicle-branches-card p-3">
                            <div class="d-flex">
                              <div class="avatar me-3">
                                <span class="avatar-initial rounded bg-label-primary fs-4">K</span>
                              </div>
                              <div>
                                <h5 class="mb-1 fs-5">Koyambedu</h5>
                                <p class="m-0 fs-6">Koy0025</p>
                              </div>
                            </div>
                            <div class="d-flex align-items-center text-primary">
                              <i class="ti ti-chevron-right me-1"></i>
                            </div>
                          </div>
                        </div>
                        <div class="col-12 col-lg-3">
                          <div class="d-flex justify-content-between vehicle-branches-card p-3">
                            <div class="d-flex">
                              <div class="avatar me-3">
                                <span class="avatar-initial rounded bg-label-primary fs-4">E</span>
                              </div>
                              <div>
                                <h5 class="mb-1 fs-5">ECR</h5>
                                <p class="m-0 fs-6">ECR0025</p>
                              </div>
                            </div>
                            <div class="d-flex align-items-center text-primary">
                              <i class="ti ti-chevron-right me-1"></i>
                            </div>
                          </div>
                        </div>
                        <div class="col-12 col-lg-3">
                          <div class="d-flex justify-content-between vehicle-branches-card p-3">
                            <div class="d-flex">
                              <div class="avatar me-3">
                                <span class="avatar-initial rounded bg-label-primary fs-4">T</span>
                              </div>
                              <div>
                                <h5 class="mb-1 fs-5">Tambaram</h5>
                                <p class="m-0 fs-6">TAM0025</p>
                              </div>
                            </div>
                            <div class="d-flex align-items-center text-primary">
                              <i class="ti ti-chevron-right me-1"></i>
                            </div>
                          </div>
                        </div>
                        <div class="col-12 col-lg-3">
                          <div class="d-flex justify-content-between vehicle-branches-card p-3">
                            <div class="d-flex">
                              <div class="avatar me-3">
                                <span class="avatar-initial rounded bg-label-primary fs-4">C</span>
                              </div>
                              <div>
                                <h5 class="mb-1 fs-5">Changalpattu</h5>
                                <p class="m-0 fs-6">CHA0025</p>
                              </div>
                            </div>
                            <div class="d-flex align-items-center text-primary">
                              <i class="ti ti-chevron-right me-1"></i>
                            </div>
                          </div>
                        </div>
                        <div class="col-12 col-lg-3">
                          <div class="d-flex justify-content-between vehicle-branches-card p-3">
                            <div class="d-flex">
                              <div class="avatar me-3">
                                <span class="avatar-initial rounded bg-label-primary fs-4">O</span>
                              </div>
                              <div>
                                <h5 class="mb-1 fs-5">OMR</h5>
                                <p class="m-0 fs-6">OMR0025</p>
                              </div>
                            </div>
                            <div class="d-flex align-items-center text-primary">
                              <i class="ti ti-chevron-right me-1"></i>
                            </div>
                          </div>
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

</body>

</html>
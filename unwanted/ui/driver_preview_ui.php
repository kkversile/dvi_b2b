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
include_once('../jackus.php');
?>
<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact " dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>driver</title>

    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&amp;ampdisplay=swap" rel="stylesheet">

    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico" />

    <!-- Icons -->
    <link rel="stylesheet" href="../assets/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="../assets/vendor/fonts/tabler-icons.css" />
    <link rel="stylesheet" href="../assets/vendor/fonts/flag-icons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../assets/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../assets/vendor/libs/node-waves/node-waves.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/typeahead-js/typeahead.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css">
    <link rel="stylesheet" href="../assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css">
    <link rel="stylesheet" href="../assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css">
    <link rel="stylesheet" href="../assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css">
    <link rel="stylesheet" href="../assets/vendor/libs/flatpickr/flatpickr.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/tagify/tagify.css" />
    <link rel="stylesheet" href="../../assets/vendor/libs/select2/select2.css" />

    <!-- Row Group CSS -->
    <link rel="stylesheet" href="../assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css">
    <!-- Form Validation -->
    <link rel="stylesheet" href="../assets/vendor/libs/%40form-validation/umd/styles/index.min.css" />
    <link rel="stylesheet" href="../assets/css/_css_jquery.dataTables.min.css" />
    <link rel="stylesheet" href="../assets/css/_1.13.6_css_jquery.dataTables.min.css" />
    <link rel="stylesheet" href="../assets/css/style.css" />
    <link rel="stylesheet" type="text/css" href="../assets/css/parsley_validation.css">
    <link rel="stylesheet" type="text/css" href="../assets/js/selectize/selectize.bootstrap5.css">
    <link rel="stylesheet" href="../assets/vendor/libs/bs-stepper/bs-stepper.css" />
    <link rel="stylesheet" href="../assets/css/style.css" />

</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar  ">
        <div class="layout-container">

            <!-- Menu -->
            <?php include_once('../public/__sidebar.php'); ?>
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">

                <!-- Navbar -->
                <?php include_once('../public/__topbar.php'); ?>
                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">

                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class=" d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="font-weight-bold">Preview </h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div id="wizard-validation" class="bs-stepper mt-2">
                                    <div class="bs-stepper-header border-0 justify-content-start py-2">
                                        <div class="step" data-target="#account-details-validation">
                                            <a href="#" type="button" class="step-trigger">
                                                <span class="bs-stepper-circle disble-stepper-title">1</span>
                                                <span class="bs-stepper-label mt-3 ">
                                                    <h5 class="bs-stepper-title disble-stepper-title">Driver Basic Info</h5>
                                                    <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                                </span>
                                            </a>
                                        </div>
                                        <div class="line">
                                            <i class="ti ti-chevron-right"></i>
                                        </div>
                                        <div class="step" data-target="#personal-info-validation">
                                            <a href="" type="button" class="step-trigger">
                                                <span class="bs-stepper-circle disble-stepper-num">2</span>
                                                <span class="bs-stepper-label mt-3">
                                                    <h5 class="bs-stepper-title disble-stepper-num">Cost Details</h5>
                                                    <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                                </span>
                                            </a>
                                        </div>
                                        <div class="line">
                                            <i class="ti ti-chevron-right"></i>
                                        </div>
                                        <div class="step" data-target="#social-links-validation">
                                            <a href="" type="button" class="step-trigger">
                                                <span class="bs-stepper-circle disble-stepper-num">3</span>
                                                <span class="bs-stepper-label mt-3">
                                                    <h5 class="bs-stepper-title disble-stepper-num">Upload Document</h5>
                                                    <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                                </span>
                                            </a>
                                        </div>
                                        <div class="step" data-target="#social-links-validation">
                                            <a href="" type="button" class="step-trigger">
                                                <span class="bs-stepper-circle disble-stepper-num">4</span>
                                                <span class="bs-stepper-label mt-3">
                                                    <h5 class="bs-stepper-title disble-stepper-num">Renewal History</h5>
                                                    <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                                </span>
                                            </a>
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
                                        <h4 class="text-primary">Driver Basic Info</h4>
                                        <div class="col-md-3 rounded-circle">
                                            <div class="wrapper mb-3">
                                                <img src="../assets/img/profile.jpg" class="driver-profile">
                                            </div>
                                        </div>
                                        <div class="col-md-3 mt-4">
                                            <label>Vendor Name</label>
                                            <p class="text-light">Fast Track</p>
                                        </div>
                                        <div class="col-md-3 mt-4">
                                            <label>Driver Name</label>
                                            <p class="text-light">Kumar</p>
                                        </div>
                                        <div class="col-md-3 mt-4">
                                            <label>Date Of Birth</label>
                                            <p class="text-light">14-08-2000</p>
                                        </div>
                                        <div class="col-md-3 ">
                                            <label>Blood Group</label>
                                            <p class="text-light">B+</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Gender</label>
                                            <p class="text-light">Male</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Primary Mobile Number</label>
                                            <p class="text-light">908267829</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Alternative Mobile Number</label>
                                            <p class="text-light">Rajapalayam</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Email ID</label>
                                            <p class="text-light">kumar@gmail.com</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Aadhar Card Number</label>
                                            <p class="text-light">892256592</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Pan Card Number</label>
                                            <p class="text-light">893799393</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Voder Id Number</label>
                                            <p class="text-light">908378393</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>License Number</label>
                                            <p class="text-light">345654646</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>License Issue Date</label>
                                            <p class="text-light">14-08-2023</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>License Expire Date</label>
                                            <p class="text-light">14-08-2040</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Address</label>
                                            <p class="text-light">anna nagar chennai</p>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <h4 class="text-primary">Cost Details</h4>

                                        <div class="col-md-3">
                                            <label>Driver Salary ₹</label>
                                            <p class="text-light">990282</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Food Cost ₹</label>
                                            <p class="text-light">100</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Accomdation ₹</label>
                                            <p class="text-light">300</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Bhatta Cost ₹</label>
                                            <p class="text-light">200</p>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <h4 class="text-primary">Document Upload</h4>

                                        <div class="col-md-3">
                                            <div class="my-2">
                                                <label>Aadhar Card</label>
                                            </div>
                                            <img src="../assets/img/interior (1).jpg" onclick="openModal();currentSlide(1)" class="room-details-shadow  cursor rounded" width="200px" height="120px">
                                        </div>
                                        <div class="col-md-3 ">
                                            <div class="my-2">
                                                <label>Pan Card</label>
                                            </div>
                                            <img src="../assets/img/interior (2).jpg" onclick="openModal();currentSlide(2)" class="room-details-shadow cursor  rounded" width="200px" height="120px">
                                        </div>
                                        <div class="col-md-3">
                                            <div class="my-2">
                                                <label>Voter Id</label>
                                            </div>
                                            <img src="../assets/img/interior (3).jpg" onclick="openModal();currentSlide(3)" class="room-details-shadow  cursor rounded" width="200px" height="120px">
                                        </div>
                                        <div class="col-md-3 ">
                                            <div class="my-2">
                                                <label>License Card</label>
                                            </div>
                                            <img src="../assets/img/interior (4).jpg" onclick="openModal();currentSlide(4)" class="room-details-shadow  cursor rounded" width="200px" height="120px">
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <h4 class="text-primary">Renewal History</h4>

                                        <div class="col-md-3">
                                            <label>License Number</label>
                                            <p class="text-light">990282</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Expired On</label>
                                            <p class="text-light">100</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Renewal On</label>
                                            <p class="text-light">300</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label> License Status</label>
                                            <p class="text-success fw-bold"><span class="badge bg-label-success me-1">Active</span></p>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between mt-5">
                                        <button type="button" class="btn btn-light waves-effect waves-light">Edit</button>
                                        <button type="button" class="btn btn-primary waves-effect waves-light">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    <?php include_once('public/__footer.php'); ?>
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>

        <!-- Drag Target Area To SlideIn Menu On Small Screens -->
        <div class="drag-target"></div>

    </div>
    <!-- / Layout wrapper -->
    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->

    <script src="../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../assets/vendor/libs/hammer/hammer.js"></script>
    <script src="../assets/vendor/libs/i18n/i18n.js"></script>
    <script src="../assets/vendor/libs/typeahead-js/typeahead.js"></script>
    <script src="../assets/vendor/js/menu.js"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="../assets/vendor/libs/moment/moment.js"></script>
    <script src="../assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>
    <script src="../assets/vendor/libs/%40form-validation/umd/bundle/popular.min.js"></script>
    <script src="../assets/vendor/libs/%40form-validation/umd/plugin-bootstrap5/index.min.js"></script>
    <script src="../assets/vendor/libs/%40form-validation/umd/plugin-auto-focus/index.min.js"></script>
    <script src="../assets/vendor/libs/cleavejs/cleave.js"></script>
    <script src="../assets/vendor/libs/cleavejs/cleave-phone.js"></script>
    <script src="../assets/js/selectize/selectize.min.js"></script>
    <script src="../assets/vendor/libs/select2/select2.js"></script>
    <script src="../assets/vendor/libs/dropzone/dropzone.js"></script>
    <script src="../assets/js/forms-file-upload.js"></script>
    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>
    <script>
        $(document).ready(function() {
            $(".form-select").selectize();
        });
    </script>

</body>

</html>

<!-- beautify ignore:end -->
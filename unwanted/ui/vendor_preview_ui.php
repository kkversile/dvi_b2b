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
$current_page = 'hotel_gallery.php'; // Set the current page variable
?>
<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact " dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Vendor</title>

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
                                                    <h5 class="bs-stepper-title disble-stepper-title">Vendor Basic Info</h5>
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
                                                    <h5 class="bs-stepper-title disble-stepper-num">Branch Details</h5>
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
                                                    <h5 class="bs-stepper-title disble-stepper-num">Vehicle</h5>
                                                    <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                                </span>
                                            </a>
                                        </div>
                                        <div class="step" data-target="#price-book">
                                            <a href="" type="button" class="step-trigger">
                                                <span class="bs-stepper-circle active-stepper">6</span>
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
                                        <h4 class="text-primary">Vendor Basic Info</h4>
                                        <div class="col-md-3">
                                            <label>Vendor Name</label>
                                            <p class="text-light">Fast Track</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Email Id</label>
                                            <p class="text-light">a@gmail.com</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Primary Mobile</label>
                                            <p class="text-light">908763783</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Alternative Mobile</label>
                                            <p class="text-light">870063783</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Country</label>
                                            <p class="text-light">India</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>State</label>
                                            <p class="text-light">Tamilnadu</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>City</label>
                                            <p class="text-light">Rajapalayam</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Pincode</label>
                                            <p class="text-light">666666</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Fax Number</label>
                                            <p class="text-light">892292</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Address</label>
                                            <p class="text-light">202 anna nagar street chennai</p>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <h4 class="text-primary">GSTIN Details</h4>

                                        <div class="col-md-3">
                                            <label>GSTIN</label>
                                            <p class="text-light">990282</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Pan Number</label>
                                            <p class="text-light">GTY90282902</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Country</label>
                                            <p class="text-light">India</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>State</label>
                                            <p class="text-light">Tamilnadu</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>City</label>
                                            <p class="text-light">Rajaplayam</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Pincode</label>
                                            <p class="text-light">666666</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Address</label>
                                            <p class="text-light">201 anna nagar street chennai</p>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <h4 class="text-primary">Branch Details</h4>
                                        <div class="p-3">
                                            <ul class="nav nav-pills  " id="pills-tab" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="vendor-preview-tap nav-tabs nav-link active vendor-preview-tap-button" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#branch1" type="button" role="tab" aria-controls="branch1" aria-selected="true">Branch 1</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="vendor-preview-tap nav-tabs nav-link vendor-preview-tap-button" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#branch2" type="button" role="tab" aria-controls="branch2" aria-selected="false">Branch 2</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="vendor-preview-tap nav-tabs nav-link vendor-preview-tap-button" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Branch 3</button>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="tab-content p-3" id="pills-tabContent">
                                            <div class="tab-pane fade show active" id="branch1" role="tabpanel" aria-labelledby="pills-home-tab">
                                                <div class=" row ">
                                                    <div class="col-md-3">
                                                        <label>Branch Name</label>
                                                        <p class="text-light">vadapalani</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Email id</label>
                                                        <p class="text-light">a@gmail.com</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Primary Mobile</label>
                                                        <p class="text-light">9082278220</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Alternative Mobile</label>
                                                        <p class="text-light">8134278220</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Country</label>
                                                        <p class="text-light">India</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>State</label>
                                                        <p class="text-light">Tamilnadu</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>City</label>
                                                        <p class="text-light">chennai</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Place</label>
                                                        <p class="text-light">vadapalani</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Pincode</label>
                                                        <p class="text-light">666666</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Address</label>
                                                        <p class="text-light">201 anna nagar street chennai</p>
                                                    </div>
                                                </div>

                                                <div class="">
                                                    <div class="row justify-content-between mt-4">
                                                        <div class="col-md-6">
                                                            <h5 class="vehicle-count">Vehicle 1/20</h5>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <select id="multicol-country" class=" form-select " data-allow-clear="true">
                                                                <option value="">Select Vehicle</option>
                                                                <option value="vehicle1">vehicle 1</option>
                                                                <option value="vehicle2">vehicle 2</option>
                                                                <option value="vehicle3">vehicle 3</option>
                                                                <option value="vehicle4">vehicle 4</option>

                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-4">
                                                        <h5 class="text-primary">Basic Info</h5>

                                                        <div class="col-md-3">
                                                            <label>Vehicle Type</label>
                                                            <p class="text-light">Indica</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Registration Number</label>
                                                            <p class="text-light">92029022</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Registration Date</label>
                                                            <p class="text-light">09-09-2022</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Engine Number</label>
                                                            <p class="text-light">8134278220</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Owner Name</label>
                                                            <p class="text-light">kumar</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Fuel Type</label>
                                                            <p class="text-light">Petrol</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Modal Name</label>
                                                            <p class="text-light">xyz</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Chassis Number</label>
                                                            <p class="text-light">666666</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Vehicle FC Expiry Date</label>
                                                            <p class="text-light">09-09-2022</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>RTO Code</label>
                                                            <p class="text-light">9292</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Insurance Policy Number</label>
                                                            <p class="text-light">920829</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Insurance Start Date</label>
                                                            <p class="text-light">09-09-2022</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Insurance Expiry Date </label>
                                                            <p class="text-light">08-06-2023</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Insurance Company Number</label>
                                                            <p class="text-light">a2z</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>RTO Code</label>
                                                            <p class="text-light">46456</p>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div>
                                                            <h5 class="text-primary">Interior Images</h5>

                                                        </div>
                                                        <div class="col-md-1  my-2">
                                                            <div class="room-details-image-head">
                                                                <img src="../assets/img/interior (1).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1  my-2 ">
                                                            <div>
                                                                <img src="../assets/img/interior (2).jpg" class="room-details-shadow cursor img-fluid rounded">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1  my-2">
                                                            <div>
                                                                <img src="../assets/img/interior (3).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1  my-2 ">
                                                            <div>
                                                                <img src="../assets/img/interior (4).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1  my-2 ">
                                                            <div>
                                                                <img src="../assets/img/interior (5).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <h5 class="text-primary">Exterior Images</h5>
                                                        <div class="col-md-1  my-2">
                                                            <div class="room-details-image-head">
                                                                <img src="../assets/img/exterior (1).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1  my-2 ">
                                                            <div>
                                                                <img src="../assets/img/exterior (2).jpg" class="room-details-shadow cursor img-fluid rounded">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1  my-2">
                                                            <div>
                                                                <img src="../assets/img/exterior (3).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-1  my-2">
                                                            <h5 class="text-primary">Video</h5>

                                                            <div class="modal fade p-0" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                                                                <div class="modal-dialog modal-xl modal-dialog-centered">
                                                                    <div class="modal-content p-0">
                                                                        <div class="card shadow-none p-0">
                                                                            <div class="card-body p-0">
                                                                                <video class="w-100" poster="../../../../cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-HD.jpg" id="plyr-video-player" playsinline controls>
                                                                                    <source src="../assets/videos/pexels-taryn-elliott-5309381 (1080p).mp4" type="video/mp4" />
                                                                                </video>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <a data-bs-toggle="modal" href="#exampleModalToggle" role="button" class="vehicle-preview-gallery-head">
                                                                <i class="tf-icons ti ti-player-play-filled vehicle-preview-galley me-2"></i>
                                                                <img src="../assets/img/exterior (1).jpg" class="room-details-shadow cursor rounded" width="230px" height="130px">

                                                            </a>
                                                        </div>


                                                    </div>
                                                    <hr />

                                                </div>
                                            </div>


                                            <div class="tab-pane fade show " id="branch2" role="tabpanel" aria-labelledby="pills-home-tab">
                                                <div class=" row ">
                                                    <div class="col-md-3">
                                                        <label>Branch Name</label>
                                                        <p class="text-light">vadapalani</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Email id</label>
                                                        <p class="text-light">a@gmail.com</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Primary Mobile</label>
                                                        <p class="text-light">9082278220</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Alternative Mobile</label>
                                                        <p class="text-light">8134278220</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Country</label>
                                                        <p class="text-light">India</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>State</label>
                                                        <p class="text-light">Tamilnadu</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>City</label>
                                                        <p class="text-light">chennai</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Place</label>
                                                        <p class="text-light">vadapalani</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Pincode</label>
                                                        <p class="text-light">666666</p>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label>Address</label>
                                                        <p class="text-light">201 anna nagar street chennai</p>
                                                    </div>
                                                </div>
                                                <div>
                                                    <h4 class="text-primary">Branch 1 Vehicle</h4>
                                                </div>
                                                <div class="">
                                                    <div class="row justify-content-between">
                                                        <div class="col-md-6">
                                                            <h5 class="vehicle-count">Vehicle 1/20</h5>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <select id="multicol-country" class=" form-select " data-allow-clear="true">
                                                                <option value="">Select Vehicle</option>
                                                                <option value="vehicle1">vehicle 1</option>
                                                                <option value="vehicle2">vehicle 2</option>
                                                                <option value="vehicle3">vehicle 3</option>
                                                                <option value="vehicle4">vehicle 4</option>

                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-4">
                                                        <div class="col-md-3">
                                                            <label>Vehicle Name</label>
                                                            <p class="text-light">Abcd</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Registration Number</label>
                                                            <p class="text-light">92029022</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Registration Date</label>
                                                            <p class="text-light">09-09-2022</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Engine Number</label>
                                                            <p class="text-light">8134278220</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Owner Name</label>
                                                            <p class="text-light">kumar</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Fuel Type</label>
                                                            <p class="text-light">Petrol</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Modal Name</label>
                                                            <p class="text-light">xyz</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Chassis Number</label>
                                                            <p class="text-light">666666</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Vehicle FC Expiry Date</label>
                                                            <p class="text-light">09-09-2022</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>RTO Code</label>
                                                            <p class="text-light">9292</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Insurance Policy Number</label>
                                                            <p class="text-light">920829</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Insurance Start Date</label>
                                                            <p class="text-light">09-09-2022</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Insurance Expiry Date </label>
                                                            <p class="text-light">08-06-2023</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Insurance Company Number</label>
                                                            <p class="text-light">a2z</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>RTO Code</label>
                                                            <p class="text-light">46456</p>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div>
                                                            <h5 class="text-primary">Interior Images</h5>

                                                        </div>
                                                        <div class="col-md-1  my-2">
                                                            <div class="room-details-image-head">
                                                                <img src="../assets/img/interior (1).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1  my-2 ">
                                                            <div>
                                                                <img src="../assets/img/interior (2).jpg" class="room-details-shadow cursor img-fluid rounded">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1  my-2">
                                                            <div>
                                                                <img src="../assets/img/interior (3).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1  my-2 ">
                                                            <div>
                                                                <img src="../assets/img/interior (4).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1  my-2 ">
                                                            <div>
                                                                <img src="../assets/img/interior (5).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <h5 class="text-primary">Exterior Images</h5>
                                                        <div class="col-md-1  my-2">
                                                            <div class="room-details-image-head">
                                                                <img src="../assets/img/exterior (1).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1  my-2 ">
                                                            <div>
                                                                <img src="../assets/img/exterior (2).jpg" class="room-details-shadow cursor img-fluid rounded">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1  my-2">
                                                            <div>
                                                                <img src="../assets/img/exterior (3).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <hr />
                                                    <div class="row">
                                                        <div class="col-md-1  my-2">
                                                            <h5 class="text-primary">Gallery</h5>

                                                            <div class="modal fade p-0" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                                                                <div class="modal-dialog modal-xl modal-dialog-centered">
                                                                    <div class="modal-content p-0">
                                                                        <div class="card shadow-none p-0">
                                                                            <div class="card-body p-0">
                                                                                <video class="w-100" poster="../../../../cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-HD.jpg" id="plyr-video-player" playsinline controls>
                                                                                    <source src="../assets/videos/pexels-taryn-elliott-5309381 (1080p).mp4" type="video/mp4" />
                                                                                </video>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <a data-bs-toggle="modal" href="#exampleModalToggle" role="button" class="vehicle-preview-gallery-head">
                                                                <i class="tf-icons ti ti-player-play-filled vehicle-preview-galley me-2"></i>
                                                                <img src="../assets/img/exterior (1).jpg" class="room-details-shadow cursor rounded" width="230px" height="130px">

                                                            </a>
                                                        </div>


                                                    </div>
                                                    <hr />
                                                    <!-- <div class="mt-2">
                                                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                                            <li class="nav-item" role="presentation">
                                                                <button class="vendor-preview-tap nav-tabs nav-link active vendor-preview-tap-button" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#vehicle-basic-info" type="button" role="tab" aria-controls="vehicle-basic-info" aria-selected="true">Basic Info</button>
                                                            </li>
                                                            <li class="nav-item" role="presentation">
                                                                <button class="vendor-preview-tap nav-tabs nav-link  vendor-preview-tap-button" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#insurance-details" type="button" role="tab" aria-controls="insurance-details" aria-selected="false">Insurance & Fc Details</button>
                                                            </li>
                                                            <li class="nav-item" role="presentation">
                                                                <button class="vendor-preview-tap nav-tabs nav-link  vendor-preview-tap-button" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#vehicle-gallery" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Gallery</button>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="tab-content p-0 mt-4" id="pills-tabContent">
                                                        <div class="tab-pane fade show active" id="vehicle-basic-info" role="tabpanel" aria-labelledby="pills-home-tab">
                                                            <div class="row p-1 ">
                                                                <div class="col-md-3">
                                                                    <label>Vehicle Name</label>
                                                                    <p class="text-light">Abcd</p>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label>Registration Number</label>
                                                                    <p class="text-light">92029022</p>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label>Registration Date</label>
                                                                    <p class="text-light">09-09-2022</p>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label>Engine Number</label>
                                                                    <p class="text-light">8134278220</p>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label>Owner Name</label>
                                                                    <p class="text-light">kumar</p>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label>Fuel Type</label>
                                                                    <p class="text-light">Petrol</p>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label>Modal Name</label>
                                                                    <p class="text-light">xyz</p>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label>Chassis Number</label>
                                                                    <p class="text-light">666666</p>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label>Vehicle FC Expiry Date</label>
                                                                    <p class="text-light">09-09-2022</p>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label>RTO Code</label>
                                                                    <p class="text-light">9292</p>
                                                                </div>

                                                            </div>
                                                        </div>
                                                        <div class="tab-pane fade" id="insurance-details" role="tabpanel" aria-labelledby="pills-profile-tab">
                                                            <div class="row">

                                                                <div class="col-md-3">
                                                                    <label>Insurance Policy Number</label>
                                                                    <p class="text-light">920829</p>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label>Insurance Start Date</label>
                                                                    <p class="text-light">09-09-2022</p>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label>Insurance Expiry Date </label>
                                                                    <p class="text-light">08-06-2023</p>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label>Insurance Company Number</label>
                                                                    <p class="text-light">a2z</p>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label>RTO Code</label>
                                                                    <p class="text-light">46456</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="tab-pane fade" id="vehicle-gallery" role="tabpanel" aria-labelledby="pills-contact-tab">
                                                            <div class="row">
                                                                <div>
                                                                    <h5 class="text-primary">Interior Images</h5>

                                                                </div>
                                                                <div class="col-md-1  my-2">
                                                                    <div class="room-details-image-head">
                                                                        <img src="../assets/img/interior (1).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-1  my-2 ">
                                                                    <div>
                                                                        <img src="../assets/img/interior (2).jpg" class="room-details-shadow cursor img-fluid rounded">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-1  my-2">
                                                                    <div>
                                                                        <img src="../assets/img/interior (3).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-1  my-2 ">
                                                                    <div>
                                                                        <img src="../assets/img/interior (4).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-1  my-2 ">
                                                                    <div>
                                                                        <img src="../assets/img/interior (5).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <hr />
                                                            <div class="row">
                                                                <h5 class="text-primary">Exterior Images</h5>
                                                                <div class="col-md-1  my-2">
                                                                    <div class="room-details-image-head">
                                                                        <img src="../assets/img/exterior (1).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-1  my-2 ">
                                                                    <div>
                                                                        <img src="../assets/img/exterior (2).jpg" class="room-details-shadow cursor img-fluid rounded">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-1  my-2">
                                                                    <div>
                                                                        <img src="../assets/img/exterior (3).jpg" class="room-details-shadow img-fluid cursor rounded">
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <hr />
                                                            <div class="row">
                                                                <div class="col-md-1  my-2">
                                                                    <h5 class="text-primary">Gallery</h5>

                                                                    <div class="modal fade p-0" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                                                                        <div class="modal-dialog modal-xl modal-dialog-centered">
                                                                            <div class="modal-content p-0">
                                                                                <div class="card shadow-none p-0">
                                                                                    <div class="card-body p-0">
                                                                                        <video class="w-100" poster="../../../../cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-HD.jpg" id="plyr-video-player" playsinline controls>
                                                                                            <source src="../assets/videos/pexels-taryn-elliott-5309381 (1080p).mp4" type="video/mp4" />
                                                                                        </video>
                                                                                    </div>
                                                                                </div>

                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <a data-bs-toggle="modal" href="#exampleModalToggle" role="button" class="vehicle-preview-gallery-head">
                                                                        <i class="tf-icons ti ti-player-play-filled vehicle-preview-galley me-2"></i>
                                                                        <img src="../assets/img/exterior (1).jpg" class="room-details-shadow cursor rounded" width="230px" height="130px">

                                                                    </a>
                                                                </div>


                                                            </div>
                                                            <hr />
                                                        </div>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>

                                    </div>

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
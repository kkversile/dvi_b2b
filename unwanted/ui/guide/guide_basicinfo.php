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
admin_reguser_protect(); ?>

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
    <link rel="stylesheet" href="assets/vendor/js/bootstrap.min.js" />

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

    <link rel="stylesheet" href="assets/vendor/libs/select2/select2.css" />
    <link rel="stylesheet" href="assets/vendor/libs/bootstrap-select/bootstrap-select.css" />
    <link rel="stylesheet" href="assets/vendor/libs/typeahead-js/typeahead.css" />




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

    <!-- Bootstrap-timepicker CSS -->
    <link rel="stylesheet" href="assets/vendor/libs/bootstarp-timepicker/bootstrap-timepicker.min.css">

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
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4>Add Guide Details</h4>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div id="wizard-validation" class="bs-stepper mt-2">
                                    <div class="bs-stepper-header border-0 justify-content-start py-2">
                                        <div class="step" data-target="#account-details-validation">
                                            <a type="button" href="guide_basicinfo.php" class="step-trigger">
                                                <span class="bs-stepper-circle  active-stepper">1</span>
                                                <span class="bs-stepper-label mt-3 ">
                                                    <h5 class="bs-stepper-title">Guide Basic Info</h5>
                                                    <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                                </span>
                                            </a>
                                        </div>
                                        <div class="line">
                                            <i class="ti ti-chevron-right"></i>
                                        </div>
                                        <div class="step" data-target="#account-details-validation">
                                            <a type="button" href="guide_pricebook.php" class="step-trigger">
                                                <span class="bs-stepper-circle  disble-stepper-title">2</span>
                                                <span class="bs-stepper-label mt-3 ">
                                                    <h5 class="bs-stepper-title disble-stepper-title">Pricebook</h5>

                                                    <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                                </span>
                                            </a>
                                        </div>
                                        <div class="line">
                                            <i class="ti ti-chevron-right"></i>
                                        </div>
                                        <div class="step" data-target="#account-details-validation">
                                            <a type="button" href="guide_feedback.php" class="step-trigger">
                                                <span class="bs-stepper-circle  disble-stepper-title">3</span>
                                                <span class="bs-stepper-label mt-3 ">
                                                    <h5 class="bs-stepper-title disble-stepper-title">FeedBack & Review</h5>

                                                    <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                                </span>
                                            </a>
                                        </div>
                                        <div class="line">
                                            <i class="ti ti-chevron-right"></i>
                                        </div>
                                        <div class="step" data-target="#account-details-validation">
                                            <a type="button" href="guide_preview.php" class="step-trigger">
                                                <span class="bs-stepper-circle  disble-stepper-title">4</span>
                                                <span class="bs-stepper-label mt-3 ">
                                                    <h5 class="bs-stepper-title disble-stepper-title">Guide Preview</h5>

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
                                <div class="card p-4">
                                    <form class="" id="form_vendor_basic" method="post">
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label" for="guide_name">Guide Name<span class=" text-danger"> *</span></label>
                                                <div class="form-group">
                                                    <input type="text" name="guide_name" id="guide_name" class="form-control" placeholder="Enter the guide name" required />
                                                </div>
                                            </div>
                                            <div class="col-md-4 position-relative">
                                                <label class="form-label" for="guide_dob">Date of Birth<span class=" text-danger"> *</span></label>
                                                <div class="form-group">
                                                    <input type="text" name="guide_dob" id="guide_dob" class="form-control" placeholder="DD/MM/YYY" required />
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
                                                <label class="form-label" for="blood_group">Blood Group<span class=" text-danger"> *</span></label>
                                                <div class="form-group">
                                                    <select id="blood_group" name="blood_group" class="form-select" required>
                                                        <?= getBLOOD_GROUP($guide_blood_group, 'select') ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="guide_gender">Gender<span class=" text-danger"> *</span></label>
                                                <div class="form-group">
                                                    <select id="guide_gender" name="guide_gender" class="form-select" required>
                                                        <?= getGENDERLIST($guide_gender, 'select') ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="guide_primary_mobile_no">Primary Mobile Number<span class=" text-danger"> *</span></label>
                                                <div class="form-group">
                                                    <input type="text" name="guide_primary_mobile_no" id="guide_primary_mobile_no" class="form-control" placeholder="Enter the mobile number" data-parsley-type="number" data-parsley-trigger="keyup" autocomplete="off" required maxlength="10" />
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label" for="guide_alternativr_mobile_no">Alternative Mobile Number<span class=" text-danger"> *</span></label>
                                                <div class="form-group">
                                                    <input type="text" name="guide_alternativr_mobile_no" id="guide_alternativr_mobile_no" class="form-control" placeholder="Enter the mobile number" data-parsley-type="number" data-parsley-trigger="keyup" autocomplete="off" required maxlength="10" />
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="guide_email_id">Email ID<span class=" text-danger"> *</span></label>
                                                <div class="form-group">
                                                    <input type="text" name="guide_email_id" id="guide_email_id" class="form-control" placeholder="Enter the Email ID" />
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="infant_far">Emergency Mobile Number<span class=" text-danger"> *</span></label>
                                                <div class="form-group">
                                                    <input type="text" name="infant_far" id="infant_far" class="form-control" placeholder="Enter the Emg.Mobile Num" data-parsley-type="number" data-parsley-trigger="keyup" autocomplete="off" required maxlength="10" />
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="guide_aadhar_no">Aadhar Card No<span class=" text-danger"> *</span></label>
                                                <div class="form-group">
                                                    <input type="text" name="guide_aadhar_no" id="guide_aadhar_no" class="form-control" placeholder="8526 5258 9666" autocomplete="off" required />
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="language_proficiency">Language Proficiency<span class=" text-danger"> *</span></label>
                                                <div class="form-group">
                                                    <textarea id="language_proficiency" name="language_proficiency" class="form-control" placeholder="Enter the Language Proficiency" type="text" required></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="guide_experience">Experience<span class=" text-danger"> *</span></label>
                                                <div class="form-group">
                                                    <input type="text" name="guide_experience" id="guide_experience" class="form-control" placeholder="Enter the Experience" />
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="guide_country">Country<span class=" text-danger"> *</span></label>
                                                <div class="form-group">
                                                    <select class="form-select" name="guide_country" id="guide_country" onchange="CHOOSEN_COUNTRY()" data-parsley-trigger="keyup">
                                                        <?= getCOUNTRYLIST($guide_country, 'select_country'); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="guide_state">State<span class=" text-danger"> *</span></label>
                                                <div class="form-group">
                                                    <select class="form-select" name="guide_state" id="guide_state" onchange="CHOOSEN_STATE()" data-parsley-trigger="keyup">
                                                        <option value="">Please Choose State</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="guide_city">City<span class=" text-danger"> *</span></label>
                                                <div class="form-group">
                                                    <select class="form-select" name="guide_city" id="guide_city" onchange="CHOOSEN_CITY()" data-parsley-trigger="keyup">
                                                        <option value="">Please Choosen City</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="guide_gst_percentage">GST%<span class=" text-danger"> *</span></label>
                                                <div class="form-group">
                                                    <select id="guide_gst_percentage" class="form-control form-select">
                                                        <option value="">Choose the GST%</option>
                                                        <option value="1">20%</option>
                                                        <option value="2">15%</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="guide_slot">Guide Available Slots<span class=" text-danger"> *</span></label>
                                                <div class="form-group">
                                                    <select id="guide_slot" class="form-control form-select" multiple>
                                                        <option value="">Choose the Guide Slot</option>
                                                        <option value="1">Slot-1</option>
                                                        <option value="2">Slot-2</option>
                                                        <option value="3">Slot-3</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="divider">
                                                <div class="divider-text">
                                                    <div class="badge rounded bg-label-primary p-1"><i class="ti ti-star ti-sm"></i></div>
                                                </div>
                                            </div>

                                            <!-- bank details  -->

                                            <h5 class="text-primary m-0">Bank Details</h5>
                                            <div class="col-md-4">
                                                <label class="form-label" for="guide_bank_name">Bank Name<span class="text-danger">*</span></label>
                                                <div class="form-group">
                                                    <input type="text" name="guide_bank_name" id="guide_bank_name" class="form-control timepicker" placeholder="Enter the Bank Name" />
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="guide_branch_name">Branch Name<span class="text-danger">*</span></label>
                                                <div class="form-group">
                                                    <input type="text" name="guide_branch_name" id="guide_branch_name" class="form-control timepicker" placeholder="Enter the Branch Name" />
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="guide_IFSC_code">IFSC Code<span class="text-danger">*</span></label>
                                                <div class="form-group">
                                                    <input type="text" name="guide_IFSC_code" id="guide_IFSC_code" class="form-control timepicker" placeholder="CUB00202" />
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="guide_account_no">Account Number<span class="text-danger">*</span></label>
                                                <div class="form-group">
                                                    <input type="text" name="guide_account_no" id="guide_account_no" class="form-control timepicker" placeholder="Eg:51000200230002000" />
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="guide_confirm_account_no">Confirm Account Number<span class="text-danger">*</span></label>
                                                <div class="form-group">
                                                    <input type="text" name="guide_confirm_account_no" id="guide_confirm_account_no" class="form-control timepicker" placeholder="Eg:51000200230002000" />
                                                </div>
                                            </div>
                                            <div class="divider">
                                                <div class="divider-text">
                                                    <div class="badge rounded bg-label-primary p-1"><i class="ti ti-star ti-sm"></i></div>
                                                </div>
                                            </div>
                                            <div>
                                                <h5 class="text-primary m-0">Guide Prefered For</h5>
                                            </div>
                                            <div class="col-md-4 d-flex gap-3">
                                                <div class="form-group">
                                                    <input class="form-check-input me-1" type="checkbox" value="hotspot" id="hotspotCheckbox" onclick="showDetails('hotspot_check')">
                                                    Hotspot
                                                </div>
                                                <div class="form-group">
                                                    <input class="form-check-input me-1" type="checkbox" value="activity" id="activityCheckbox" onclick="showDetails('activity_check')">
                                                    Activity
                                                </div>
                                                <div class="form-group">
                                                    <input class="form-check-input me-1" type="checkbox" value="itinerary" id="itineraryCheckbox" onclick="showDetails('itinerary_check')">
                                                    Itinerary
                                                </div>
                                            </div>
                                            <div class="row mt-4">
                                                <div class="col-md-4" id="hotspot_check" style="display: none;">
                                                    <label class="form-label" for="hotspotSelect">Hotspot Place<span class=" text-danger"> *</span></label>
                                                    <div class="form-group">
                                                        <select id="hotspotSelect" class="form-control form-select" multiple>
                                                            <option value="">Choose the Hotspot Place</option>
                                                            <option value="1">Marina</option>
                                                            <option value="2">St.Thomas Mount</option>
                                                            <option value="3">Vadapalani</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-4" id="activity_check" style="display: none;">
                                                    <label class="form-label" for="activitySelect">Activity<span class=" text-danger"> *</span></label>
                                                    <div class="form-group">
                                                        <select id="activitySelect" class="form-control form-select" multiple>
                                                            <option value="">Choose the Activity</option>
                                                            <option value="1">Light House Visit</option>
                                                            <option value="2">Special Prayer</option>
                                                            <option value="3">Special Dharisanam</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-8 mt-2" id="itinerary_check" style="display: none;">
                                                    <h6 class="alert alert-primary">From the beginning to the end of each day, the itinerary and all the hotspots serve as a guide for the entire journey.</h6>
                                                </div>
                                            </div>
                                        </div>

                                        <div class=" d-flex justify-content-between mt-4">
                                            <a href="guide.php" type="button" class="btn btn-label-github waves-effect ps-3"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-narrow-left me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <path d="M5 12l14 0"></path>
                                                    <path d="M5 12l4 4"></path>
                                                    <path d="M5 12l4 -4"></path>
                                                </svg>Back</a>
                                            <a href="guide_pricebook.php" type="button" class="btn btn-primary waves-effect waves-light pe-3">Save &
                                                Continue<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-narrow-right ms-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <path d="M5 12l14 0"></path>
                                                    <path d="M15 16l4 -4"></path>
                                                    <path d="M15 8l4 4"></path>
                                                </svg></a>
                                        </div>
                                    </form>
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
    <script src="assets/js/parsley.min.js"></script>


    <!-- endbuild -->
    <script src="assets/vendor/libs/flatpickr/flatpickr.js"></script>
    <!-- Form Validation -->
    <script src="assets/js/code.jquery.com_jquery-3.7.0.js"></script>
    <script src="assets/js/parsley.min.js"></script>
    <script src="assets/js/custom-common-script.js"></script>
    <script src="assets/js/easy-autocomplete.min.js"></script>
    <!-- Vendors JS -->
    <script src="assets/vendor/libs/jquery-repeater/jquery-repeater.js"></script>
    <script src="assets/js/selectize/selectize.min.js"></script>
    <script src="assets/js/jquery.easy-autocomplete.min.js"></script>
    <script src="assets/vendor/libs/bootstarp-timepicker/bootstrap-timepicker.min.js"></script>
    <script src="assets/vendor/libs/hammer/hammer.js"></script>
    <script src="assets/vendor/libs/select2/select2.js"></script>
    <script src="assets/vendor/libs/bootstrap-select/bootstrap-select.js"></script>
    <script src="assets/vendor/libs/bloodhound/bloodhound.js"></script>

    <!-- Main JS -->
    <script src="assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="assets/js/forms-selects.js"></script>
    <script src="assets/js/forms-typeahead.js"></script>

    <script>
        //Initialize Flatpickr
        flatpickr('#guide_dob', {
            dateFormat: 'd/m/Y',
        });

        $('#guide_slot').selectize();
        $('#hotspotSelect').selectize();
        $('#activitySelect').selectize();

        (function() {
            var tagify_language_proficiency = document.querySelector("#language_proficiency");
            var tagifyMobile = new Tagify(tagify_language_proficiency);


            var tagify_slot_select = document.querySelector("#");
            var tagifyGuideSlot = new Tagify(tagify_slot_select, {
                dropdown: {
                    enabled: 0, // disabling the dropdown
                    closeOnSelect: false // keep the dropdown open after selecting a tag
                }
            });
        })();

        function CHOOSEN_COUNTRY() {
            var state_selectize = $("#guide_state")[0].selectize;
            var COUNTRY_ID = $('#guide_country').val();
            // Get the response from the server.
            $.ajax({
                url: 'engine/ajax/__ajax_fetch_state_n_city.php?type=selectize_country&COUNTRY_ID=' + COUNTRY_ID,
                type: "GET",
                success: function(response) {
                    // Append the response to the dropdown.
                    state_selectize.clear();
                    state_selectize.clearOptions();
                    state_selectize.addOption(response);
                    <?php if ($guide_state) : ?>
                        state_selectize.setValue('<?= $guide_state; ?>');
                    <?php endif; ?>
                }
            });
        }

        function CHOOSEN_STATE() {
            var city_selectize = $("#guide_city")[0].selectize;
            var STATE_ID = $('#guide_state').val();
            // Get the response from the server.
            $.ajax({
                url: 'engine/ajax/__ajax_fetch_state_n_city.php?type=selectize_state&STATE_ID=' + STATE_ID,
                type: "GET",
                success: function(response) {
                    // Append the response to the dropdown.
                    city_selectize.clear();
                    city_selectize.clearOptions();
                    city_selectize.addOption(response);
                    <?php if ($guide_city) : ?>
                        city_selectize.setValue('<?= $guide_city; ?>');
                    <?php endif; ?>
                }
            });
        }

        function CHOOSEN_CITY() {
            var guide_city = $("#guide_city").val();
            $.ajax({
                url: 'engine/ajax/__ajax_fetch_generate_code.php?type=show_hotel_code',
                type: "post",
                data: {
                    guide_city: guide_city,
                    hotel_id: '<?= $hotel_ID; ?>'
                },
                success: function(response) {
                    $("#hotel_code").val(response);
                }
            });
        }

        function showDetails(selectedCheckbox) {
            var detailsDivs = ['hotspot_check', 'activity_check', 'itinerary_check'];
            var checkboxes = ['hotspotCheckbox', 'activityCheckbox', 'itineraryCheckbox'];

            for (var i = 0; i < detailsDivs.length; i++) {
                var detailsDiv = document.getElementById(detailsDivs[i]);
                var checkbox = document.getElementById(checkboxes[i]);

                if (detailsDivs[i] === selectedCheckbox) {
                    detailsDiv.style.display = 'block';
                    checkbox.checked = true;
                } else {
                    detailsDiv.style.display = 'none';
                    checkbox.checked = false;
                }
            }
        }
    </script>


</body>

</html>
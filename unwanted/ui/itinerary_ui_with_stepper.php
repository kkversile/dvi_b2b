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
include_once '../jackus.php'; ?>
<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact " dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Itinerary</title>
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
    <link rel="stylesheet" href="../assets/vendor/libs/mapbox-gl/mapbox-gl.css" />

    <!-- Page CSS -->

    <link rel="stylesheet" href="../assets/vendor/css/pages/app-logistics-fleet.css" />

    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>
    <script src="../assets/js/config.js"></script>
    <link rel="stylesheet" href="../assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css">
    <link rel="stylesheet" href="../assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css">
    <link rel="stylesheet" href="../assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css">
    <link rel="stylesheet" href="../assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css">
    <link rel="stylesheet" href="../assets/vendor/libs/flatpickr/flatpickr.css" />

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
    <link rel="stylesheet" href="../assets/vendor/css/pages/app-chat.css">
    <link rel="stylesheet" href="../assets/vendor/libs/select2/select2.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/tagify/tagify.css" />

</head>

<body>
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5DDHKGP" height="0" width="0" style="display: none; visibility: hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar  ">
        <div class="layout-container">
            <!-- Menu -->
            <?php include_once '../public/__sidebar.php'; ?>
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">

                <!-- Navbar -->
                <?php include_once '../public/__topbar.php'; ?>
                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class=" d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="font-weight-bold">Itinerary </h4>
                            </div>
                        </div>
                        <?php if (
                            $_GET['route'] == 'add' &&
                            $_GET['formtype'] == ''
                        ) : ?>
                            <div class="row">
                                <div class="col-12">
                                    <div id="wizard-validation" class="bs-stepper mt-2">
                                        <div class="bs-stepper-header border-0 justify-content-start py-2">
                                            <div class="step" data-target="#account-details-validation">
                                                <a href="#" type="button" class="step-trigger">
                                                    <span class="bs-stepper-circle active-stepper">1</span>
                                                    <span class="bs-stepper-label mt-3 ">
                                                        <h5 class="bs-stepper-title disble-stepper-title">Basic Info</h5>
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
                                                        <h5 class="bs-stepper-title disble-stepper-num">Itinerary Details</h5>
                                                        <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                                    </span>
                                                </a>
                                            </div>
                                            <div class="line">
                                                <i class="ti ti-chevron-right"></i>
                                            </div>
                                            <div class="step" data-target="#price-book">
                                                <a href="" type="button" class="step-trigger">
                                                    <span class="bs-stepper-circle disble-stepper-num">3</span>
                                                    <span class="bs-stepper-label mt-3">
                                                        <h5 class="bs-stepper-title disble-stepper-num">Preview</h5>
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
                                        <form id="form_itinerary" method="POST" data-parsley-validate>
                                            <div class="row g-3">
                                                <!-- <div class="col-md-4">
                                                    <label class="driver-text-label w-100" for="vendor_id">Choose Vendor<span class=" text-danger"> *</span></label>
                                                    <div class="form-group">
                                                        <select id="vendor_id" name="vendor_id" required class="form-select form-control">
                                                            <?= getVENDOR_DETAILS(
                                                                $vendor_id,
                                                                'select'
                                                            ) ?>
                                                        </select>
                                                    </div>
                                                </div> -->
                                                <div class="col-md-12">
                                                    <label class="itinerary-text-label w-100 text-black" for="itinerary_name">Itinerary Name<span class=" text-danger"> *</span></label>
                                                    <div class="form-group">
                                                        <input type="text" name="itinerary_name" id="itinerary_name" placeholder="Enter Itinerary Name" value="<?= $itinerary_name ?>" required autocomplete="off" class="form-control" />
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="itinerary-source-text-label w-100 text-black" for="itinerary_source">Source<span class=" text-danger"> *</span></label>
                                                    <select id="itinerary_source" name="itinerary_source" required class="form-select">
                                                        <option value="">Select Source</option>
                                                        <option value="1">Chennai</option>
                                                        <option value="2">Kanyakumari</option>
                                                        <option value="3">Puducherry</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="itinerary-destination-text-label w-100 text-black" for="itinerary_destination">Destination<span class=" text-danger"> *</span></label>
                                                    <select id="itinerary_destination" name="itinerary_destination" required class="form-select">
                                                        <option value="">Select Destination</option>
                                                        <option value="1">Chennai</option>
                                                        <option value="2">Kanyakumari</option>
                                                        <option value="3">Puducherry</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 position-relative">
                                                    <label class="itinerary-from-date-text-label text-black" for="formValidationUsername">From Date<span class=" text-danger"> *</span></label>
                                                    <div class="form-group">
                                                        <input type="text" name="itinerary_from_date" id="itinerary_from_date" class="form-control" placeholder="Enter From Date" required value="<?= $itinerary_from_date ?>" />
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
                                                <div class="col-md-6 position-relative">
                                                    <label class="driver-text-label text-black" for="itinerary_to_date">To Date<span class=" text-danger"> *</span></label>
                                                    <div class="form-group">
                                                        <input type="text" name="itinerary_to_date" id="itinerary_to_date" class="form-control" placeholder="Enter To Date" required value="<?= $itinerary_to_date ?>" />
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
                                                    <label class="itinerary-destination-text-label w-100 text-black" for="itinerary_travel_mode">Travel Mode<span class=" text-danger"> *</span></label>
                                                    <select id="itinerary_travel_mode" name="itinerary_travel_mode" required class="form-select">
                                                        <option value="">Select Travel Mode</option>
                                                        <option value="1">Flight</option>
                                                        <option value="2">Cab</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="itinerary-destination-text-label w-100 text-black" for="itinerary_arriving_time">Arriving Time<span class=" text-danger"> *</span></label>
                                                    <input type="text" class="form-control" placeholder="HH:MM" id="flatpickr_arriving_time" />
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="itinerary-destination-text-label w-100 text-black" for="itinerary_trip_initial_location">Trip Initial Location<span class=" text-danger"> *</span></label>
                                                    <select id="itinerary_trip_initial_location" name="itinerary_trip_initial_location" required class="form-select">
                                                        <option value="">Select Trip Initial Location</option>
                                                        <option value="1">Flight</option>
                                                        <option value="2">Cab</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-12">
                                                    <label class="itinerary-text-label w-100 mb-2 text-black" for="itinerary_preferred_for">Preferred For<span class=" text-danger"> *</span></label>

                                                    <!-- <input
                                                        id="TagifyCustomListSuggestion"
                                                        name="TagifyCustomListSuggestion"
                                                        class="form-control"
                                                        placeholder="select technologies"
                                                        value="css, html, php"
                                                    /> -->
                                                    <!-- <select
                                                        id="select2Multiple"
                                                        class="select2 form-select"
                                                        multiple
                                                    >
                                                        <option value="Family">Family</option>
                                                        <option value="Friends">Friends</option>
                                                        <option value="Adults">Adults</option>
                                                        <option value="Couples">Couples</option>
                                                    </select> -->

                                                    <div class="form-check form-check-inline mt-3">
                                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1" />
                                                        <label class="form-check-label" for="inlineCheckbox1">Family</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox2" value="option2" />
                                                        <label class="form-check-label" for="inlineCheckbox2">Friends</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox3" value="option3" />
                                                        <label class="form-check-label" for="inlineCheckbox3">Adults</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox4" value="option4" />
                                                        <label class="form-check-label" for="inlineCheckbox4">Couples</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <label class="itinerary-text-label w-100 mb-2 text-black" for="itinerary_preferred_for">Suggested Activity</label>

                                                    <div class="row">
                                                        <div class="col-md-auto mb-2">
                                                            <div class="form-check custom-option custom-option-basic">
                                                                <label class="form-check-label custom-option-content" for="customCheckTemp10">
                                                                    <input class="form-check-input" type="checkbox" value="" id="customCheckTemp10" checked />
                                                                    <span class="custom-option-header">
                                                                        <span class="h6 mb-0">Hospitals</span>
                                                                        <i class="ti ti-building-hospital"></i>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-auto mb-2">
                                                            <div class="form-check custom-option custom-option-basic">
                                                                <label class="form-check-label custom-option-content" for="customCheckTemp1">
                                                                    <input class="form-check-input" type="checkbox" value="" id="customCheckTemp1" />
                                                                    <span class="custom-option-header">
                                                                        <span class="h6 mb-0">Theater</span>
                                                                        <i class="ti ti-theater"></i>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-auto mb-2">
                                                            <div class="form-check custom-option custom-option-basic">
                                                                <label class="form-check-label custom-option-content" for="customCheckTemp2">
                                                                    <input class="form-check-input" type="checkbox" value="" id="customCheckTemp2" />
                                                                    <span class="custom-option-header">
                                                                        <span class="h6 mb-0">Cafe</span>
                                                                        <i class="ti ti-coffee"></i>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-auto mb-2">
                                                            <div class="form-check custom-option custom-option-basic">
                                                                <label class="form-check-label custom-option-content" for="customCheckTemp1">
                                                                    <input class="form-check-input" type="checkbox" value="" id="customCheckTemp1" />
                                                                    <span class="custom-option-header">
                                                                        <span class="h6 mb-0">Hotel</span>
                                                                        <i class="ti ti-tools-kitchen-2"></i>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-auto mb-2">
                                                            <div class="form-check custom-option custom-option-basic">
                                                                <label class="form-check-label custom-option-content" for="customCheckTemp3">
                                                                    <input class="form-check-input" type="checkbox" value="" id="customCheckTemp3" />
                                                                    <span class="custom-option-header">
                                                                        <span class="h6 mb-0">Petrol Bunk</span>
                                                                        <i class="ti ti-gas-station"></i>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-auto mb-2">
                                                            <div class="form-check custom-option custom-option-basic">
                                                                <label class="form-check-label custom-option-content" for="customCheckTemp3">
                                                                    <input class="form-check-input" type="checkbox" value="" id="customCheckTemp3" />
                                                                    <span class="custom-option-header">
                                                                        <span class="h6 mb-0">Events</span>
                                                                        <i class="ti ti-calendar-event"></i>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-auto mb-2">
                                                            <div class="form-check custom-option custom-option-basic">
                                                                <label class="form-check-label custom-option-content" for="customCheckTemp3">
                                                                    <input class="form-check-input" type="checkbox" value="" id="customCheckTemp3" />
                                                                    <span class="custom-option-header">
                                                                        <span class="h6 mb-0">Parks</span>
                                                                        <i class="ti ti-trees"></i>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-auto mb-2">
                                                            <div class="form-check custom-option custom-option-basic">
                                                                <label class="form-check-label custom-option-content" for="customCheckTemp3">
                                                                    <input class="form-check-input" type="checkbox" value="" id="customCheckTemp3" />
                                                                    <span class="custom-option-header">
                                                                        <span class="h6 mb-0">Museums</span>
                                                                        <i class="ti ti-building-bank"></i>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-auto mb-2">
                                                            <div class="form-check custom-option custom-option-basic">
                                                                <label class="form-check-label custom-option-content" for="customCheckTemp3">
                                                                    <input class="form-check-input" type="checkbox" value="" id="customCheckTemp3" />
                                                                    <span class="custom-option-header">
                                                                        <span class="h6 mb-0">Activity</span>
                                                                        <i class="ti ti-kayak"></i>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class=" mt-5">
                                                <div class="d-flex justify-content-between py-3">
                                                    <div>
                                                        <a href="itinerary_ui.php?route=add" class="btn btn-label-github waves-effect ps-3"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-narrow-left me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                                <path d="M5 12l14 0"></path>
                                                                <path d="M5 12l4 4"></path>
                                                                <path d="M5 12l4 -4"></path>
                                                            </svg>Back
                                                        </a>
                                                    </div>
                                                    <div>
                                                        <a href="itinerary_ui.php?route=add&formtype=itinerary_details" class="btn  btn-primary btn-label-github waves-effect ps-3">
                                                            Save & Continue
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-narrow-right ms-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                                <path d="M5 12l14 0"></path>
                                                                <path d="M15 16l4 -4"></path>
                                                                <path d="M15 8l4 4"></path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        <!-- <div class="d-flex justify-content-between mt-4">
                                            <a href="" type="button" class="btn btn-label-github waves-effect ps-3"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-narrow-left me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <path d="M5 12l14 0"></path>
                                                    <path d="M5 12l4 4"></path>
                                                    <path d="M5 12l4 -4"></path>
                                                </svg>Back</a>
                                            <a href="" type="button" class="btn btn-primary waves-effect waves-light pe-3">Save &
                                                Continue<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-narrow-right ms-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <path d="M5 12l14 0"></path>
                                                    <path d="M15 16l4 -4"></path>
                                                    <path d="M15 8l4 4"></path>
                                                </svg></a>
                                        </div> -->
                                    </div>
                                </div>
                            </div>

                        <?php elseif (
                            $_GET['route'] == 'add' &&
                            $_GET['formtype'] == 'itinerary_details'
                        ) : ?>
                            <div class="row">
                                <div class="col-12">
                                    <div id="wizard-validation" class="bs-stepper mt-2">
                                        <div class="bs-stepper-header border-0 justify-content-start py-2">
                                            <div class="step" data-target="#account-details-validation">
                                                <a href="#" type="button" class="step-trigger">
                                                    <span class="bs-stepper-circle">1</span>
                                                    <span class="bs-stepper-label mt-3 ">
                                                        <h5 class="bs-stepper-title disble-stepper-title">Basic Info</h5>
                                                        <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                                    </span>
                                                </a>
                                            </div>
                                            <div class="line">
                                                <i class="ti ti-chevron-right"></i>
                                            </div>
                                            <div class="step" data-target="#personal-info-validation">
                                                <a href="" type="button" class="step-trigger">
                                                    <span class="bs-stepper-circle active-stepper">2</span>
                                                    <span class="bs-stepper-label mt-3">
                                                        <h5 class="bs-stepper-title">Itinerary Details</h5>
                                                        <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                                    </span>
                                                </a>
                                            </div>
                                            <div class="line">
                                                <i class="ti ti-chevron-right"></i>
                                            </div>
                                            <div class="step" data-target="#price-book">
                                                <a href="" type="button" class="step-trigger">
                                                    <span class="bs-stepper-circle disble-stepper-num">3</span>
                                                    <span class="bs-stepper-label mt-3">
                                                        <h5 class="bs-stepper-title disble-stepper-num">Preview</h5>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <div class="card overflow-hidden">
                                        <!-- Map Menu Wrapper -->
                                        <div class="row app-logistics-fleet-wrapper">
                                            <!-- Map Menu Button when screen is < md -->
                                            <div class="flex-shrink-0 position-fixed m-4 d-md-none w-auto zindex-1">
                                                <button class="btn btn-label-white border border-2 zindex-2 p-2" data-bs-toggle="sidebar" data-overlay="" data-target="#app-logistics-fleet-sidebar"><i class="ti ti-menu-2"></i></button>
                                            </div>

                                            <!-- Map Menu -->
                                            <div class="col-md-8">
                                                <div class="app-logistics-fleet-sidebar col h-100 w-100" id="app-logistics-fleet-sidebar">
                                                    <div class="card-header border-0 pt-4 pb-2 d-flex justify-content-between">
                                                        <!-- <h5 class="mb-0 card-title">Fleet</h5> -->
                                                        <!-- Sidebar close button -->
                                                        <i class="ti ti-x ti-xs cursor-pointer close-sidebar d-md-none btn btn-label-secondary p-0" data-bs-toggle="sidebar" data-overlay data-target="#app-logistics-fleet-sidebar"></i>
                                                    </div>
                                                    <!-- Sidebar when screen < md -->
                                                    <div class="card-body p-2 pt-0 logistics-fleet-sidebar-body">
                                                        <!-- Menu Accordion -->
                                                        <div class="accordion" id="fleet" data-bs-toggle="sidebar" data-overlay data-target="#app-logistics-fleet-sidebar">
                                                            <!-- Fleet 1 -->
                                                            <div class="accordion-item border-0 active mb-0" id="fl-1">
                                                                <div class="accordion-header" id="fleetOne">
                                                                    <div role="button" class="accordion-button shadow-none align-items-center" data-bs-toggle="collapse" data-bs-target="#fleet1" aria-expanded="true" aria-controls="fleet1">
                                                                        <div class="d-flex align-items-center">
                                                                            <div class="avatar-wrapper">
                                                                                <div class="avatar me-2">
                                                                                    <span class="avatar-initial rounded-circle bg-label-secondary"><i class="ti ti-calendar-event text-body ti-sm"></i></span>
                                                                                </div>
                                                                            </div>
                                                                            <span class="d-flex flex-column">
                                                                                <span class="h6 mb-0">Sunday, October 8th</span>
                                                                                <span class="text-muted">15 Mins</span>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div id="fleet1" class="accordion-collapse collapse show" data-bs-parent="#fleet">
                                                                    <div class="accordion-body pt-3 pb-0">
                                                                        <select id="itinerary_source" name="itinerary_source" required class="form-select mb-3">
                                                                            <option value="">Search place</option>
                                                                            <option value="1">B.M. Birla Planetarium</option>
                                                                            <option value="2">Chennai Snake Park</option>
                                                                        </select>
                                                                        <div class="row">

                                                                            <div class="col-md-6 mb-2">
                                                                                <div class="form-check custom-option custom-option-basic">
                                                                                    <label class="form-check-label custom-option-content" for="customCheckTemp3">
                                                                                        <input class="form-check-input" type="checkbox" value="" id="customCheckTemp3" />
                                                                                        <span class="custom-option-header">
                                                                                            <span class="h6 mb-0">B.M. Birla Planetarium</span>
                                                                                            <!-- <span class="text-muted">20%</span> -->
                                                                                        </span>
                                                                                        <span class="custom-option-body">
                                                                                            <small class="option-text">Modern planetarium with a 360-degree theater...</small>
                                                                                        </span>
                                                                                        <span class="custom-option-header mt-2 mb-0">
                                                                                            <button type="button" class="btn btn-sm btn-label-primary waves-effect" data-bs-toggle="modal" data-bs-target="#modalCenter">
                                                                                                <span class="ti-xs ti ti-clock-hour-5 me-1"></span>Add Time
                                                                                            </button>
                                                                                            <span class="text-muted">₹ 20</span>
                                                                                        </span>
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6 mb-2">
                                                                                <div class="form-check custom-option custom-option-basic">
                                                                                    <label class="form-check-label custom-option-content" for="customCheckTemp3">
                                                                                        <input class="form-check-input" type="checkbox" value="" id="customCheckTemp3" />
                                                                                        <span class="custom-option-header">
                                                                                            <span class="h6 mb-0">Chennai Snake Park</span>
                                                                                            <!-- <span class="text-muted">20%</span> -->
                                                                                        </span>
                                                                                        <span class="custom-option-body">
                                                                                            <small class="option-text">Family-friendly park featuring a wide range of...</small>
                                                                                        </span>
                                                                                        <span class="custom-option-header mt-2 mb-0">
                                                                                            <button type="button" class="btn btn-sm btn-label-primary waves-effect">
                                                                                                <span class="ti-xs ti ti-clock-hour-5 me-1"></span>Add Time
                                                                                            </button>
                                                                                            <span class="text-muted">No Fare</span>
                                                                                        </span>
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6 mb-2">
                                                                                <div class="form-check custom-option custom-option-basic">
                                                                                    <label class="form-check-label custom-option-content" for="customCheckTemp3">
                                                                                        <input class="form-check-input" type="checkbox" value="" id="customCheckTemp3" checked />
                                                                                        <span class="custom-option-header">
                                                                                            <span class="h6 mb-0">Government Museum Chennai</span>
                                                                                            <!-- <span class="text-muted">20%</span> -->
                                                                                        </span>
                                                                                        <span class="custom-option-body">
                                                                                            <small class="option-text">Museum of human history and culture located...</small>
                                                                                        </span>
                                                                                        <span class="custom-option-header mt-2 mb-0">
                                                                                            <span class="text-muted">9:30 AM - 10:30 AM <a href="javascript:void(0);" class="text-muted" data-bs-toggle="modal" data-bs-target="#modalCenter"><i class="ti ti-pencil me-3 mt-0 mb-2"></i></a></span>
                                                                                            <span class="text-muted">₹ 10</span>
                                                                                        </span>
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <!-- <div class="d-flex justify-content-between align-items-center mb-2 mt-2">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="d-flex flex-column rounded-2 bg-label-secondary p-2">
                                                                        <h6 class="mb-1">Government Museum Chennai</h6>
                                                                        <p class="mb-0">Museum of human history and culture located in the Government Museum Complex...</p>
                                                                    </div>
                                                                </div>
                                                            <div>
                                                                    <a href="javascript:void(0);" class="text-muted"><i class="ti ti-trash"></i></a> -->
                                                                </div>
                                                            </div>
                                                            <!-- Fleet 2 -->
                                                            <div class="accordion-item border-0 mb-0" id="fl-2">
                                                                <div class="accordion-header" id="fleetTwo">
                                                                    <div role="button" class="accordion-button collapsed shadow-none align-items-center" data-bs-toggle="collapse" data-bs-target="#fleet2" aria-expanded="true" aria-controls="fleet2">

                                                                        <div class="d-flex align-items-center">
                                                                            <div class="avatar-wrapper">
                                                                                <div class="avatar me-2">
                                                                                    <span class="avatar-initial rounded-circle bg-label-secondary"><i class="ti ti-calendar-event text-body ti-sm"></i></span>
                                                                                </div>
                                                                            </div>
                                                                            <span class="d-flex flex-column">
                                                                                <span class="h6 mb-0">Monday, October 9th</span>
                                                                                <span class="text-muted">0 Mins</span>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div id="fleet2" class="accordion-collapse collapse" data-bs-parent="#fleet">
                                                                </div>
                                                            </div>
                                                            <!-- Fleet 3 -->
                                                            <div class="accordion-item border-0 mb-0" id="fl-3">
                                                                <div class="accordion-header" id="fleetThree">
                                                                    <div role="button" class="accordion-button collapsed shadow-none align-items-center" data-bs-toggle="collapse" data-bs-target="#fleet3" aria-expanded="true" aria-controls="fleet3">

                                                                        <div class="d-flex align-items-center">
                                                                            <div class="avatar-wrapper">
                                                                                <div class="avatar me-2">
                                                                                    <span class="avatar-initial rounded-circle bg-label-secondary"><i class="ti ti-calendar-event text-body ti-sm"></i></span>
                                                                                </div>
                                                                            </div>
                                                                            <span class="d-flex flex-column">
                                                                                <span class="h6 mb-0">Tuesday, October 10th</span>
                                                                                <span class="text-muted">0 Mins</span>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div id="fleet3" class="accordion-collapse collapse" data-bs-parent="#fleet">
                                                                </div>
                                                            </div>
                                                            <!-- Fleet 4 -->
                                                            <div class="accordion-item border-0 mb-4" id="fl-4">
                                                                <div class="accordion-header" id="fleetFour">
                                                                    <div role="button" class="accordion-button collapsed shadow-none align-items-center" data-bs-toggle="collapse" data-bs-target="#fleet4" aria-expanded="true" aria-controls="fleet4">

                                                                        <div class="d-flex align-items-center">
                                                                            <div class="avatar-wrapper">
                                                                                <div class="avatar me-2">
                                                                                    <span class="avatar-initial rounded-circle bg-label-secondary"><i class="ti ti-calendar-event text-body ti-sm"></i></span>
                                                                                </div>
                                                                            </div>
                                                                            <span class="d-flex flex-column">
                                                                                <span class="h6 mb-0">Wednesay, October 11th</span>
                                                                                <span class="text-muted">0 Mins</span>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div id="fleet4" class="accordion-collapse collapse" data-bs-parent="#fleet">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <!-- Mapbox Map container -->
                                                <div class="col h-100 map-container">
                                                    <!-- Map -->
                                                    <div id="map" class="h-100 w-100"></div>
                                                </div>
                                            </div>

                                            <!-- Overlay Hidden -->
                                            <div class="app-overlay d-none"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal -->
                            <div class="modal fade" id="modalCenter" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="modalCenterTitle">B.M. Birla Planetarium</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row g-2">
                                                <div class="col-12 mb-0">
                                                    <label for="emailWithTitle" class="form-label text-black">Time Range</label>
                                                </div>
                                                <div class="col mb-0">
                                                    <label for="emailWithTitle" class="form-label text-black">From</label>
                                                    <input type="text" class="form-control" placeholder="HH:MM" id="flatpickr_time_from" />
                                                </div>
                                                <div class="col mb-0">
                                                    <label for="emailWithTitle" class="form-label text-black">To</label>
                                                    <input type="text" class="form-control" placeholder="HH:MM" id="flatpickr_time_to" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-primary">Save changes</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <!-- / Content -->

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
    <script src="../assets/vendor/libs/mapbox-gl/mapbox-gl.js"></script>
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
    <script src="../assets/vendor/libs/flatpickr/flatpickr.js"></script>

    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../assets/js/app-logistics-fleet.js"></script>
    <script src="../assets/js/app-chat.js"></script>
    <script src="../assets/js/forms-tagify.js"></script>

    <script>
        $(document).ready(function() {
            $(".form-select").selectize();

            flatpickr('#flatpickr_arriving_time', {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
            });

            flatpickr('#flatpickr_time_from', {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
            });
            flatpickr('#flatpickr_time_to', {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
            });
            flatpickr('#itinerary_from_date', {
                dateFormat: 'd-m-Y',
            });
            flatpickr('#itinerary_to_date', {
                dateFormat: 'd-m-Y',
            });
        });
    </script>
</body>

</html>

<!-- beautify ignore:end -->
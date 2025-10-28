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
    <style>
        .image-container {
            position: relative;
            display: inline-block;
            margin: 5px;
        }

        .activity-upload-image {
            max-width: 100%;
            max-height: 100px;
            border-radius: 5px;
        }

        .close-button {
            position: absolute;
            top: -10px;
            right: -7px;
            background: #ffecfc;
            border: 1px solid #80808061;
            cursor: pointer;
            font-size: 11px;
            border-radius: 22px;
            font-weight: bold;
            padding: 0px 4px;
            color: #d700b3;
        }
    </style>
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
                    <div class="row">
                        <div class="col-12">
                            <div id="wizard-validation" class="bs-stepper mt-2">
                                <div class="bs-stepper-header border-0 justify-content-start py-2">
                                    <div class="step" data-target="#account-details-validation">
                                        <a type="button" href="activity_basicinfo.php" class="step-trigger">
                                            <span class="bs-stepper-circle  active-stepper">1</span>
                                            <span class="bs-stepper-label mt-3 ">
                                                <h5 class="bs-stepper-title">Activity Basic Details</h5>
                                                <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                            </span>
                                        </a>
                                    </div>
                                    <div class="line">
                                        <i class="ti ti-chevron-right"></i>
                                    </div>
                                    <div class="step" data-target="#account-details-validation">
                                        <a type="button" href="activity_pricebook.php" class="step-trigger">
                                            <span class="bs-stepper-circle  disble-stepper-title">2</span>
                                            <span class="bs-stepper-label mt-3 ">
                                                <h5 class="bs-stepper-title disble-stepper-title">Price Book</h5>

                                                <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                            </span>
                                        </a>
                                    </div>
                                    <div class="line">
                                        <i class="ti ti-chevron-right"></i>
                                    </div>
                                    <div class="step" data-target="#account-details-validation">
                                        <a type="button" href="activity_pricebook.php" class="step-trigger">
                                            <span class="bs-stepper-circle  disble-stepper-title">3</span>
                                            <span class="bs-stepper-label mt-3 ">
                                                <h5 class="bs-stepper-title disble-stepper-title">FeedBack & Review</h5>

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
                                            <label class="form-label" for="modalAddCard">Activity Title<span class=" text-danger"> *</span></label>
                                            <div class="form-group">
                                                <input type="text" name="activity_name" id="activity_name" class="form-control" placeholder="Enter Activity Title" />
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="hotspot_place">Hotspot Places<span class=" text-danger"> *</span></label>
                                            <div class="form-group">
                                                <select id="hotspot_place" class="form-control form-select">
                                                    <option value="">Choose the Hotspot Place</option>
                                                    <option value="1">chennai</option>
                                                    <option value="2">podicherry</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="allowed_person_count">Max Allowed Person Count<span class=" text-danger"> *</span></label>
                                            <div class="form-group">
                                                <input type="text" name="allowed_person_count" id="allowed_person_count" class="form-control" placeholder="Eg:10" data-parsley-type="number" />
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label" for="children_far">Children Far<span class=" text-danger"> *</span></label>
                                            <div class="form-group">
                                                <input type="text" name="children_far" id="children_far" class="form-control" placeholder="Eg:1" />
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="adult_far">Adult Far<span class=" text-danger"> *</span></label>
                                            <div class="form-group">
                                                <input type="text" name="adult_far" id="adult_far" class="form-control" placeholder="Eg:2" />
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="infant_far">Infant Far<span class=" text-danger"> *</span></label>
                                            <div class="form-group">
                                                <input type="text" name="infant_far" id="infant_far" class="form-control" placeholder="Eg:3" />
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="duration_activity">Duration<span class=" text-danger"> *</span></label>
                                            <div class="form-group">
                                                <input type="text" name="duration_activity" id="duration_activity" class="form-control" placeholder="HH:MM" />
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="activity_image_upload">Upload Images<span class=" text-danger"> *</span></label>
                                            <div class="form-group">
                                                <input type="file" name="activity_image_upload[]" id="activity_image_upload" class="form-control" multiple accept="image/*" onchange="displayImages(this)" />
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div id="image-preview-container" class="mb-2"></div>
                                        </div>
                                        <div class="col-md-6 mt-0">
                                            <label class="form-label" for="vendor_alternative_mobile">Description<span class=" text-danger"> *</span></label>
                                            <div class="form-group">
                                                <textarea id="vendor_alternative_mobile" name="vendor_alternative_mobile" class="form-control" rows="3" placeholder="Enter the Description" required=""></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="divider">
                                        <div class="divider-text">
                                            <div class="badge rounded bg-label-primary p-1"><i class="ti ti-clock ti-sm"></i></div>
                                        </div>
                                    </div>
                                    <div class="row g-3 mt-2" id="timeFieldsContainer">
                                        <h5 class="text-primary m-0">Default Available Time</h5>
                                        <!-- Existing time input fields -->
                                        <div class="col-md-3">
                                            <label class="form-label" for="activity_start_time">Start Time<span class="text-danger">*</span></label>
                                            <div class="form-group">
                                                <input type="text" name="activity_start_time" id="activity_start_time" class="form-control timepicker" placeholder="Select Start Time" />
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label" for="activity_end_time">End Time<span class="text-danger">*</span></label>
                                            <div class="form-group">
                                                <input type="text" name="activity_end_time" class="form-control timepicker" placeholder="Select End Time" />
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <button class="btn btn-label-primary mt-4" id="addDefaultTime">+Add Default Time</button>
                                        </div>
                                    </div>
                                    <div class="row g-3 mt-2" id="specialDayFieldsContainer">
                                        <h5 class="text-primary mb-0">Special Available Time</h5>
                                        <div class="col-md-12 d-flex justify-content-between">
                                            <div>
                                                <label class="form-label" for="vendor_state">Special Day ?</label>
                                                <div class="form-group">
                                                    <input class="form-check-input" type="checkbox" value="" id="customCheckTemp3" onchange="toggleTimeInputs()">
                                                </div>
                                            </div>
                                            <div id="addDaysButtonContainer">
                                                <button class="btn btn-label-primary" onclick="showAdditionalFields()">+ Add Days</button>
                                            </div>
                                        </div>
                                        <div class="col-md-3 position-relative" id="specialday_date" style="display: none;">
                                            <label class="form-label" for="specialday_date_input">Date<span class=" text-danger"> *</span></label>
                                            <div class="form-group">
                                                <input type="text" name="specialday_date_input" id="specialday_date_input" class="form-control" placeholder="Enter Start Time" />
                                                <!-- ... -->
                                            </div>
                                        </div>
                                        <div class="col-md-3 position-relative" id="startInputWrapper" style="display: none;">
                                            <label class="form-label" for="Specialday_start_time">Start Time<span class=" text-danger"> *</span></label>
                                            <div class="form-group">
                                                <input type="text" name="Specialday_start_time" id="Specialday_start_time" class="form-control" placeholder="Enter Start Time" />
                                                <!-- ... -->
                                            </div>
                                        </div>
                                        <div class="col-md-3 position-relative" id="endInputWrapper" style="display: none;">
                                            <label class="form-label" for="Specialday_end_time">End Time<span class=" text-danger"> *</span></label>
                                            <div class="form-group">
                                                <input type="text" name="Specialday_end_time" id="Specialday_end_time" class="form-control" placeholder="Enter End Time" />
                                                <!-- ... -->
                                            </div>
                                        </div>
                                        <div class="col-md-3" id="addspecialday" style="display: none;">
                                            <button class="btn btn-label-primary mt-4" id="addSpecialDay">+Add Specialday Time</button>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-4">
                                        <a href="#" type="button" class="btn btn-label-github waves-effect ps-3"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-narrow-left me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 12l14 0"></path>
                                                <path d="M5 12l4 4"></path>
                                                <path d="M5 12l4 -4"></path>
                                            </svg>Back</a>
                                        <a href="#" type="button" class="btn btn-primary waves-effect waves-light pe-3">Save &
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
    <script src="assets/js/easy-autocomplete.min.js"></script>
    <!-- Vendors JS -->
    <script src="assets/vendor/libs/jquery-repeater/jquery-repeater.js"></script>
    <script src="assets/js/selectize/selectize.min.js"></script>
    <script src="assets/js/jquery.easy-autocomplete.min.js"></script>
    <script src="assets/vendor/libs/bootstarp-timepicker/bootstrap-timepicker.min.js"></script>



    <script>
        //Initialize Flatpickr
        flatpickr('#activity_start_time', {
            enableTime: true,
            noCalendar: true,
            dateFormat: "h:i K",
            time_24hr: true
        });
        flatpickr('#Specialday_end_time', {
            enableTime: true,
            noCalendar: true,
            dateFormat: "H:i",
            time_24hr: true
        });

        function displayImages(input) {
            var previewContainer = document.getElementById('image-preview-container');
            var files = input.files;

            for (var i = 0; i < files.length; i++) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    var imageContainer = document.createElement('div');
                    imageContainer.classList.add('image-container');

                    var image = document.createElement('img');
                    image.src = e.target.result;
                    image.classList.add('activity-upload-image');

                    var closeButton = document.createElement('button');
                    closeButton.innerHTML = 'X';
                    closeButton.classList.add('close-button');
                    closeButton.onclick = function() {
                        // Remove the image container when the close button is clicked
                        previewContainer.removeChild(imageContainer);
                    };

                    imageContainer.appendChild(image);
                    imageContainer.appendChild(closeButton);
                    previewContainer.appendChild(imageContainer);
                };

                reader.readAsDataURL(files[i]);
            }
        }

        function toggleTimeInputs() {
            var checkbox = document.getElementById('customCheckTemp3');
            var specialday_date = document.getElementById('specialday_date');
            var startInputWrapper = document.getElementById('startInputWrapper');
            var endInputWrapper = document.getElementById('endInputWrapper');
            var addspecialday = document.getElementById('addspecialday');
            var addDaysButtonContainer = document.getElementById('addDaysButtonContainer');


            // If the checkbox is checked, show the checkbox-controlled fields; otherwise, hide them
            if (checkbox.checked) {
                specialday_date.style.display = 'block';
                startInputWrapper.style.display = 'block';
                endInputWrapper.style.display = 'block';
                addspecialday.style.display = 'block';
                addDaysButtonContainer.style.display = 'block';
            } else {
                specialday_date.style.display = 'none';
                startInputWrapper.style.display = 'none';
                endInputWrapper.style.display = 'none';
                addspecialday.style.display = 'none';
                addDaysButtonContainer.style.display = 'none';
            }
        }

        function showAdditionalFields() {
            var additionalFieldsContainer = document.getElementById('additionalFieldsContainer');

            // Add event listener to the "Add Days" button
            document.getElementById('addDaysButtonContainer').addEventListener('click', function() {
                var newFields =
                    '<div class="row g-2 specialday-fields-container">' +
                    '<div class="col-md-3 position-relative" id="specialday_date">' +
                    '<label class="form-label" for="specialday_date_input">Date<span class="text-danger">*</span></label>' +
                    '<div class="form-group">' +
                    '<input type="text" name="specialday_date_input" id="specialday_date_input" class="form-control" placeholder="Enter Start Time" />' +
                    '</div>' +
                    '</div>' +
                    '<div class="col-md-3 position-relative" id="startInputWrapper">' +
                    '<label class="form-label" for="Specialday_start_time">Start Time<span class="text-danger">*</span></label>' +
                    '<div class="form-group">' +
                    '<input type="text" name="Specialday_start_time" id="Specialday_start_time" class="form-control" placeholder="Enter Start Time" />' +
                    '</div>' +
                    '</div>' +
                    '<div class="col-md-3 position-relative" id="endInputWrapper">' +
                    '<label class="form-label" for="Specialday_end_time">End Time<span class="text-danger">*</span></label>' +
                    '<div class="form-group">' +
                    '<input type="text" name="Specialday_end_time" id="Specialday_end_time" class="form-control" placeholder="Enter End Time" />' +
                    '</div>' +
                    '</div>' +
                    '<div class="col-md-3" id="addspecialday">' +
                    '<button class="btn btn-label-primary mt-4" id="addSpecialDay">+Add Specialday Time</button>' +
                    '</div>' +
                    '<div class="col-md-3 mt-0">' +
                    '<button class="btn btn-label-danger mt-4 delete-specialday"><i class="ti ti-x ti-xs me-1"></i><span class="align-middle">Delete</span></button>' +
                    '</div>' +
                    '</div>';


                $("#specialDayFieldsContainer").append(newFields);

            });
        }




        $(document).ready(function() {


            // Add special day fields on button click
            $("#addSpecialDay").click(function() {
                var newFields =
                    '<div class="row g-2 specialday-fields-container">' +
                    '<div class="col-md-3 position-relative">' +
                    '<label class="form-label" for="Specialday_start_time">Start Time<span class="text-danger">*</span></label>' +
                    '<div class="form-group">' +
                    '<input type="text" name="Specialday_start_time" id="Specialday_start_time" class="form-control" placeholder="Enter Start Time" />' +
                    '</div>' +
                    '</div>' +
                    '<div class="col-md-3 position-relative">' +
                    '<label class="form-label" for="Specialday_end_time">End Time<span class="text-danger">*</span></label>' +
                    '<div class="form-group">' +
                    '<input type="text" name="Specialday_end_time" class="form-control" placeholder="Enter End Time" />' +
                    '</div>' +
                    '</div>' +
                    '<div class="col-md-6">' +
                    '<button class="btn btn-label-danger mt-4 delete-specialday"><i class="ti ti-x ti-xs me-1"></i><span class="align-middle">Delete</span></button>' +
                    '</div>' +
                    '</div>';

                $("#specialDayFieldsContainer").append(newFields);
            });

            // Delete special day fields on button click
            $("#specialDayFieldsContainer").on("click", ".delete-specialday", function() {
                $(this).closest('.specialday-fields-container').remove();
            });
        });

        $(document).ready(function() {
            // Add default time fields on button click
            $("#addDefaultTime").click(function() {
                var newFields = '<div class="row g-2 time-fields-container">' +
                    '<div class="col-md-3">' +
                    '<label class="form-label" for="activity_start_time">Start Time<span class="text-danger">*</span></label>' +
                    '<div class="form-group">' +
                    '<input type="text" name="activity_start_time" class="form-control timepicker" placeholder="Select Start Time" />' +
                    '</div>' +
                    '</div>' +
                    '<div class="col-md-3">' +
                    '<label class="form-label" for="activity_end_time">End Time<span class="text-danger">*</span></label>' +
                    '<div class="form-group">' +
                    '<input type="text" name="activity_end_time" class="form-control timepicker" placeholder="Select End Time" />' +
                    '</div>' +
                    '</div>' +
                    '<div class="col-md-6">' +
                    '<button class="btn btn-label-danger mt-4 delete-time"><i class="ti ti-x ti-xs me-1"></i><span class="align-middle">Delete</span></button>' +
                    '</div>' +
                    '</div>';

                $("#timeFieldsContainer").append(newFields);

                // Initialize Flatpickr for the new time fields
                $(".timepicker").flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i K",
                });
            });

            // Delete time fields on button click
            $("#timeFieldsContainer").on("click", ".delete-time", function() {
                $(this).closest('.time-fields-container').remove();
            });

            // Initialize Flatpickr for existing time fields
            $(".timepicker").flatpickr({
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i K",
            });
        });
    </script>


</body>

</html>
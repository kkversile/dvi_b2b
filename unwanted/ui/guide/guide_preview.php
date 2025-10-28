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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/css/bootstrap-timepicker.min.css">

    <!-- Helpers -->
    <script src="assets/vendor/js/helpers.js"></script>
    <style>
        .activity-upload-image {
            max-width: 100px;
            max-height: 100px;
            margin: 5px;
            border-radius: 5px;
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
                                                <span class="bs-stepper-circle disble-stepper-title">1</span>
                                                <span class="bs-stepper-label mt-3 ">
                                                    <h5 class="bs-stepper-title disble-stepper-title">Guide Basic Info</h5>
                                                    <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                                </span>
                                            </a>
                                        </div>
                                        <div class="line">
                                            <i class="ti ti-chevron-right"></i>
                                        </div>
                                        <div class="step" data-target="#account-details-validation">
                                            <a type="button" href="guide_pricebook.php" class="step-trigger">
                                                <span class="bs-stepper-circle disble-stepper-title">2</span>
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
                                                <span class="bs-stepper-circle disble-stepper-title">3</span>
                                                <span class=" bs-stepper-label mt-3 ">
                                                    <h5 class=" bs-stepper-title disble-stepper-title">FeedBack & Review</h5>

                                                    <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                                                </span>
                                            </a>
                                        </div>
                                        <div class="line">
                                            <i class="ti ti-chevron-right"></i>
                                        </div>
                                        <div class="step" data-target="#account-details-validation">
                                            <a type="button" href="guide_preview.php" class="step-trigger">
                                                <span class="bs-stepper-circle active-stepper">4</span>
                                                <span class="bs-stepper-label mt-3 ">
                                                    <h5 class="bs-stepper-title">Guide Preview</h5>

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
                                <div class="card mb-4 p-4">
                                    <div class="row">
                                        <h4 class="text-primary">Basic Info</h4>
                                        <div class="col-md-3">
                                            <label>Guide Name</label>
                                            <p class="text-light">Rajesh</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Date of Birth</label>
                                            <p class="text-light">12/12/1998</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Blood Group</label>
                                            <p class="text-light">AB+</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Gender</label>
                                            <p class="text-light">Male</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Primary Mobile Number</label>
                                            <p class="text-light">9632587412</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Alternative Mobile Number</label>
                                            <p class="text-light">9632587412</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Email ID</label>
                                            <p class="text-light">Rajesh@gmail.com</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Emergency Mobile Number </label>
                                            <p class="text-light">9985563214</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Aadhar Card Number</label>
                                            <p class="text-light">8996 23352 4747</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Language Preference</label>
                                            <p class="text-light">English,Spanish,French,Tamil</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Experience</label>
                                            <p class="text-light">5 Years</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Country</label>
                                            <p class="text-light">India</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>State</label>
                                            <p class="text-light">Tamil Nadu</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>City</label>
                                            <p class="text-light">Chennai</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>
                                                GST% </label>
                                            <p class="text-light">20%</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Guide Available Slots</label>
                                            <p class="text-light">Slot 1,Slot 2,Slot 3</p>
                                        </div>
                                    </div>
                                    <div class="divider">
                                        <div class="divider-text text-muted">
                                            <i class="ti ti-star"></i>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="text-primary">Bank Details</h4>

                                        <div class="col-md-3">
                                            <label>Bank Name</label>
                                            <p class="text-light">CUB</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Branch Name</label>
                                            <p class="text-light">Chennai</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>IFSC Code</label>
                                            <p class="text-light">CUB0020</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Account Number</label>
                                            <p class="text-light">5020023300002002</p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Confirm Account Number</label>
                                            <p class="text-light">5020023300002002</p>
                                        </div>
                                    </div>
                                    <div class="divider">
                                        <div class="divider-text text-muted">
                                            <i class="ti ti-star"></i>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="text-primary">Guide Prefered For</h4>
                                        <div class="col-md-3 mt-2">
                                            <input class="form-check-input me-1" type="checkbox" value="" id="disabledCheck2" disabled checked>
                                            <label>Hotspot Place</label>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Hotspot</label>
                                            <p class="text-light">Marina</p>
                                        </div>
                                    </div>
                                    <div class="divider">
                                        <div class="divider-text text-muted">
                                            <i class="ti ti-star"></i>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <h4 class="text-primary">Feedback &amp; Review</h4>
                                        <div class="card-datatable dataTable_select text-nowrap">
                                            <!-- <h5 class="text-primary">List of Reviews</h5> -->
                                            <div class="table-responsive">
                                                <table id="hotel_review_LIST" class="table table-flush-spacing border table-bordered">
                                                    <thead class="table-head">
                                                        <tr>
                                                            <th>S.no</th>
                                                            <th>Rating</th>
                                                            <th>Description</th>
                                                            <th>Created On</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td class="sorting_1">
                                                                <h2 class="text-primary d-flex align-items-center gap-1 mb-2"><i class="ti ti-star-filled"></i><i class="ti ti-star-filled"></i><i class="ti ti-star-filled"></i><i class="ti ti-star-filled"></i></h2>
                                                            </td>
                                                            <td>Good</td>
                                                            <td>09/12/2023 15:44:12</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="text-center mt-5">
                                            <a class="btn btn-primary float-end ms-2" href="guide.php" data-bs-dismiss=" modal">Confirm</a>
                                            <a class="btn btn-light float-start" href="javascript:;" data-bs-dismiss=" modal">Back</a>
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

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

    <!-- Bootstrap JS -->
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- Bootstrap-timepicker JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/js/bootstrap-timepicker.min.js"></script>

    <script>
        // $(document).ready(function() {
        //     // Assuming your input field has the ID 'datepicker'
        //     $('#activity_start_time').datepicker();
        // });
        $(document).ready(function() {
            // Assuming your input field has the ID 'timepicker'
            $('#activity_start_time').timepicker({
                showMeridian: true, // Hide AM/PM selector
                showSeconds: false // If you don't need seconds
            });
        });
        // Initialize Flatpickr
        flatpickr('#Specialday_start_time', {
            enableTime: true,
            noCalendar: true,
            dateFormat: "H:i",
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
            previewContainer.innerHTML = ''; // Clear previous previews

            var files = input.files;

            for (var i = 0; i < files.length; i++) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    var image = document.createElement('img');
                    image.src = e.target.result;
                    image.classList.add('activity-upload-image');
                    previewContainer.appendChild(image);
                };

                reader.readAsDataURL(files[i]);
            }
        }

        function toggleTimeInputs() {
            var checkbox = document.getElementById('customCheckTemp3');
            var startInputWrapper = document.getElementById('startInputWrapper');
            var endInputWrapper = document.getElementById('endInputWrapper');
            var addspecialday = document.getElementById('addspecialday');

            // If the checkbox is checked, show the time inputs; otherwise, hide them
            if (checkbox.checked) {
                startInputWrapper.style.display = 'block';
                endInputWrapper.style.display = 'block';
                addspecialday.style.display = 'block';
            } else {
                startInputWrapper.style.display = 'none';
                endInputWrapper.style.display = 'none';
                addspecialday.style.display = 'none';
            }
        }

        $(document).ready(function() {
            // Add default time fields on button click
            $("#addDefaultTime").click(function() {
                var newFields = '<div class="row g-2 time-fields-container">' +
                    '<div class="col-md-3">' +
                    '<label class="form-label" for="activity_start_time">Start Time<span class="text-danger">*</span></label>' +
                    '<div class="form-group">' +
                    '<input type="text" name="activity_start_time" class="form-control" placeholder="Enter Start Time" />' +
                    '</div>' +
                    '</div>' +
                    '<div class="col-md-3">' +
                    '<label class="form-label" for="activity_end_time">End Time<span class="text-danger">*</span></label>' +
                    '<div class="form-group">' +
                    '<input type="text" name="activity_end_time" class="form-control" placeholder="Enter End Time" />' +
                    '</div>' +
                    '</div>' +
                    '<div class="col-md-6">' +
                    '<button class="btn btn-label-danger delete-time"><i class="ti ti-x ti-xs me-1"></i><span class="align-middle">Delete</span></button>' +
                    '</div>' +
                    '</div>';

                $("#timeFieldsContainer").append(newFields);
            });

            // Delete time fields on button click
            $("#timeFieldsContainer").on("click", ".delete-time", function() {
                $(this).closest('.time-fields-container').remove();
            });
        });


        $(document).ready(function() {
            // Add special day fields on button click
            $("#addSpecialDay").click(function() {
                var newFields = '<div class="row g-2 specialday-fields-container">' +
                    '<div class="col-md-3 position-relative" id="startInputWrapper">' +
                    '<label class="form-label" for="Specialday_start_time">Start Time<span class="text-danger">*</span></label>' +
                    '<div class="form-group">' +
                    '<input type="text" name="Specialday_start_time" class="form-control" placeholder="Enter Start Time" />' +
                    '</div>' +
                    '</div>' +
                    '<div class="col-md-3 position-relative" id="endInputWrapper">' +
                    '<label class="form-label" for="Specialday_end_time">End Time<span class="text-danger">*</span></label>' +
                    '<div class="form-group">' +
                    '<input type="text" name="Specialday_end_time" class="form-control" placeholder="Enter End Time" />' +
                    '</div>' +
                    '</div>' +
                    '<div class="col-md-6">' +
                    '<button class="btn btn-label-danger delete-specialday"><i class="ti ti-x ti-xs me-1"></i><span class="align-middle">Delete</span></button>' +
                    '</div>' +
                    '</div>';

                $("#specialDayFieldsContainer").append(newFields);
            });

            // Delete special day fields on button click
            $("#specialDayFieldsContainer").on("click", ".delete-specialday", function() {
                $(this).closest('.specialday-fields-container').remove();
            });
        });
    </script>


</body>

</html>
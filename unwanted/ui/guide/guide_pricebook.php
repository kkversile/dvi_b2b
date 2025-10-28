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
    <link rel="stylesheet" href="assets/vendor/libs/fullcalendar/fullcalendar.css" />
    <link rel="stylesheet" href="assets/vendor/libs/flatpickr/flatpickr.css" />
    <link rel="stylesheet" href="assets/vendor/libs/select2/select2.css" />
    <link rel="stylesheet" href="assets/vendor/libs/quill/editor.css" />
    <link rel="stylesheet" href="assets/vendor/libs/%40form-validation/umd/styles/index.min.css" />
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
    <link rel="stylesheet" href="assets/css/bootstrap-datepicker3.css" />

    <!-- Page CSS -->

    <link rel="stylesheet" href="assets/vendor/css/pages/app-calendar.css" />

    <!-- Helpers -->
    <script src="assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <script src="assets/vendor/js/template-customizer.js"></script>
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="assets/js/config.js"></script>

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
                                                <span class="bs-stepper-circle  active-stepper">2</span>
                                                <span class="bs-stepper-label mt-3 ">
                                                    <h5 class="bs-stepper-title">Pricebook</h5>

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
                            <div class="col-12">
                                <div class="card app-calendar-wrapper p-4">
                                    <div class="row g-3">

                                        <div class="col-md-3">
                                            <label class="form-label " for="year">Year<span class=" text-danger"> *</span></label>
                                            <input type="text" class="form-control" placeholder="Choose year" name="year" id="year" required autocomplete="off" />
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label " for="month">Month<span class=" text-danger"> *</span></label>
                                            <select id="month" name="month" required class="form-select form-control">
                                                <?= getMONTHS_LIST($month_id, 'select'); ?>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label" for="pax_count">Pax Count<span class=" text-danger"> *</span></label>
                                            <div class="form-group">
                                                <select id="pax_count" class="form-control form-select">
                                                    <option value="">Choose the Pax Count</option>
                                                    <option value="1">1-5 pax</option>
                                                    <option value="2">6-14 pax</option>
                                                    <option value="2">15-40 pax</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label" for="activity_title">Slot Type<span class=" text-danger"> *</span></label>
                                            <div class="form-group">
                                                <select id="activity_title" class="form-control form-select">
                                                    <option value="">Choose the Slot Type</option>
                                                    <option value="1">Slot 1: 8 AM to 1 PM</option>
                                                    <option value="2">Slot 2: 1 PM to 6 PM</option>
                                                    <option value="2">Slot 3: 6 PM to 9 PM</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label" for="price">Price ₹</label>
                                            <input type="text" id="price" name="price" required class="form-control" placeholder="Enter Price">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="selectstartdate" class="form-label">Start Date</label>
                                            <input type="text" class="form-control" placeholder="DD/MM/YYYY" id="selectstartdate" name="selectstartdate" />
                                        </div>
                                        <div class="col-md-3">
                                            <label for="selectenddate" class="form-label">End Date</label>
                                            <input type="text" class="form-control" placeholder="DD/MM/YYYY" id="selectenddate" name="selectenddate" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="card app-calendar-wrapper">
                                    <div class="row g-0">
                                        <!-- Calendar Sidebar -->
                                        <div class="col app-calendar-sidebar" id="app-calendar-sidebar">
                                            <div class="p-3">
                                                <!-- Filter -->
                                                <div class="mb-3 ms-3">
                                                    <small class="text-small text-muted text-uppercase align-middle">Filter</small>
                                                </div>

                                                <div class="form-check mb-2 ms-3">
                                                    <input class="form-check-input select-all" type="checkbox" id="selectAll" data-value="all" checked>
                                                    <label class="form-check-label" for="selectAll">View All</label>
                                                </div>

                                                <div class="app-calendar-events-filter ms-3">
                                                    <div class="form-check form-check-danger mb-2">
                                                        <input class="form-check-input input-filter" type="checkbox" id="select-personal" data-value="personal" checked>
                                                        <label class="form-check-label" for="select-personal">Personal</label>
                                                    </div>
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input input-filter" type="checkbox" id="select-business" data-value="business" checked>
                                                        <label class="form-check-label" for="select-business">Business</label>
                                                    </div>
                                                    <div class="form-check form-check-warning mb-2">
                                                        <input class="form-check-input input-filter" type="checkbox" id="select-family" data-value="family" checked>
                                                        <label class="form-check-label" for="select-family">Family</label>
                                                    </div>
                                                    <div class="form-check form-check-success mb-2">
                                                        <input class="form-check-input input-filter" type="checkbox" id="select-holiday" data-value="holiday" checked>
                                                        <label class="form-check-label" for="select-holiday">Holiday</label>
                                                    </div>
                                                    <div class="form-check form-check-info">
                                                        <input class="form-check-input input-filter" type="checkbox" id="select-etc" data-value="etc" checked>
                                                        <label class="form-check-label" for="select-etc">ETC</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /Calendar Sidebar -->

                                        <!-- Calendar & Modal -->
                                        <div class="col app-calendar-content">
                                            <div class="card shadow-none border-0">
                                                <div class="card-body pb-0">
                                                    <!-- FullCalendar -->
                                                    <div id="calendar"></div>
                                                </div>
                                            </div>
                                            <div class="app-overlay"></div>
                                        </div>
                                        <!-- /Calendar & Modal -->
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
    <div class="modal fade navbar-expand-lg offcanvas " id="addEventSidebar" tabindex="-1" aria-labelledby="addEventSidebarLabel">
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
    <script src="assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="assets/vendor/libs/hammer/hammer.js"></script>
    <script src="assets/vendor/libs/i18n/i18n.js"></script>
    <script src="assets/vendor/libs/typeahead-js/typeahead.js"></script>
    <script src="assets/vendor/js/menu.js"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="assets/vendor/libs/fullcalendar/fullcalendar.js"></script>
    <script src="assets/vendor/libs/%40form-validation/umd/bundle/popular.min.js"></script>
    <script src="assets/vendor/libs/%40form-validation/umd/plugin-bootstrap5/index.min.js"></script>
    <script src="assets/vendor/libs/%40form-validation/umd/plugin-auto-focus/index.min.js"></script>
    <script src="assets/vendor/libs/select2/select2.js"></script>
    <script src="assets/vendor/libs/flatpickr/flatpickr.js"></script>
    <script src="assets/vendor/libs/moment/moment.js"></script>
    <script src="assets/vendor/libs/jquery-sticky/jquery-sticky.js"></script>
    <script src="assets/vendor/libs/fullcalendar/fullcalendar.js"></script>
    <script src="assets/js/bootstrap-datepicker.js"></script>
    <script src="assets/js/bootstrap-datepicker.min.js"></script>

    <!-- Main JS -->
    <script src="assets/js/main.js"></script>


    <!-- Page JS -->
    <script src="assets/js/app-calendar-events.js"></script>
    <script src="assets/js/app-calendar.js"></script>
    <script>
        flatpickr('#selectstartdate', {
            dateFormat: 'd/m/Y',
        });

        flatpickr('#selectenddate', {
            dateFormat: 'd/m/Y',
        });
    </script>

</body>

</html>
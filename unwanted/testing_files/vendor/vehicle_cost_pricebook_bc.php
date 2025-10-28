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
// admin_reguser_protect();
?>
<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact " dir="ltr" data-theme="theme-default" data-assets-path="assets/" data-template="vertical-menu-template">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title><?php include adminpublicpath('__pagetitle.php'); ?> - <?= $_SITETITLE; ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/favicon/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/img/favicon/favicon-16x16.png">
    <link rel="manifest" href="assets/img/favicon/site.webmanifest">

    <!-- Fonts -->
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
    <link rel="stylesheet" href="assets/css/_css_jquery.dataTables.min.css" />
    <link rel="stylesheet" href="assets/css/_1.13.6_css_jquery.dataTables.min.css" />
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" type="text/css" href="assets/css/parsley_validation.css">
    <link rel="stylesheet" type="text/css" href="assets/js/selectize/selectize.bootstrap5.css">
    <link rel="stylesheet" href="assets/vendor/libs/bs-stepper/bs-stepper.css" />
    <link rel="stylesheet" href="assets/css/easy-autocomplete.css" />
    <link rel="stylesheet" href="assets/vendor/libs/toastr/toastr.css" />
    <link rel="stylesheet" href="assets/vendor/libs/dropzone/dropzone.css">
    <link rel="stylesheet" href="assets/vendor/libs/fullcalendar/fullcalendar.css" />
    <link rel="stylesheet" href="assets/vendor/css/pages/app-calendar.css" />
    <link rel="stylesheet" href="assets/css/bootstrap-datepicker3.css" />
    <!-- Helpers -->
    <script src="assets/vendor/js/helpers.js"></script>
    <script src="assets/js/config.js"></script>
    <style>
        /* Hide the "All Day" text in Calendar list view */
        .fc-list-event-time {
            display: none;
        }

        .fc-timegrid-axis-cushion,
        .fc-timegrid-slot {
            display: none;
        }

        .light-style .fc .fc-day-today {
            background-color: #fff !important;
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
                        <div class=" d-flex justify-content-between align-items-center">
                            <h4><?php include adminpublicpath('__pagetitle.php'); ?></h4>
                            <?php include adminpublicpath('__breadcrumb.php'); ?>
                        </div>
                        <!-- <span id="showHOTELLIST"></span>
                        <span id="showHOTELFORMSTEP1"></span>
                        <span id="showHOTELFORMSTEP2"></span>
                        <span id="showHOTELFORMSTEP3"></span>
                        <span id="showHOTELFORMSTEP5"></span> -->
                        <?php if (($_GET['route'] == 'add' || $_GET['route'] == 'edit' || $_GET['route'] == 'preview') && ($_GET['formtype'] == 'hotel_pricebook' || $_GET['formtype'] == 'preview')) :
                            $hotel_ID = $_GET['id'];

                            if ($hotel_ID != '' && $hotel_ID != 0 && $_GET['route'] == 'edit') :
                                $basic_info_url = 'hotel.php?route=edit&formtype=basic_info&id=' . $hotel_ID;
                                $room_details_url = 'hotel.php?route=edit&formtype=room_details&id=' . $hotel_ID;
                                $room_amenities_url = 'hotel.php?route=edit&formtype=room_amenities&id=' . $hotel_ID;
                                $hotel_pricebook_url = 'hotel.php?route=edit&formtype=hotel_pricebook&id=' . $hotel_ID;
                                $preview_url = 'hotel.php?route=edit&formtype=hotel_preview&id=' . $hotel_ID;
                            else :
                                $basic_info_url = 'hotel.php?route=add&formtype=basic_info&id=' . $hotel_ID;
                                $room_details_url = 'hotel.php?route=add&formtype=room_details&id=' . $hotel_ID;
                                $room_amenities_url = 'hotel.php?route=add&formtype=room_amenities&id=' . $hotel_ID;
                                $hotel_pricebook_url = 'hotel.php?route=add&formtype=hotel_pricebook&id=' . $hotel_ID;
                                $preview_url = 'hotel.php?route=add&formtype=hotel_preview&id=' . $hotel_ID;
                            endif;
                            if ($_GET['request'] == '' && $_GET['route'] != 'preview' && $_GET['formtype'] != 'preview') :
                        ?>
                                <!-- <div class="row mb-3">
                                    <div class="col-12">
                                        <div id="wizard-validation" class="bs-stepper mt-2">
                                            <div class="bs-stepper-header border-0 justify-content-start py-2">
                                                <div class="step" data-target="#account-details-validation">
                                                    <a href="<?= $basic_info_url ?>" class="step-trigger">
                                                        <span class="bs-stepper-circle disble-stepper-num">1</span>
                                                        <span class="bs-stepper-label mt-3 ">
                                                            <h5 class="bs-stepper-title disble-stepper-title">Hotel Basic Info</h5>
                                                        </span>
                                                    </a>
                                                </div>
                                                <div class="line">
                                                    <i class="ti ti-chevron-right"></i>
                                                </div>
                                                <div class="step" data-target="#personal-info-validation">
                                                    <a href="<?= $room_details_url ?>" class="step-trigger">
                                                        <span class="bs-stepper-circle">2</span>
                                                        <span class="bs-stepper-label mt-3">
                                                            <h5 class="bs-stepper-title disble-stepper-title">Rooms</h5>
                                                        </span>
                                                    </a>
                                                </div>
                                                <div class="line">
                                                    <i class="ti ti-chevron-right"></i>
                                                </div>
                                                <div class="step" data-target="#social-links-validation">
                                                    <a href="<?= $room_amenities_url ?>" class="step-trigger">
                                                        <span class="bs-stepper-circle">3</span>
                                                        <span class="bs-stepper-label mt-3">
                                                            <h5 class="bs-stepper-title disble-stepper-title">Amenities</h5>
                                                        </span>
                                                    </a>
                                                </div>
                                                <div class="line">
                                                    <i class="ti ti-chevron-right"></i>
                                                </div>
                                                <div class="step" data-target="#price-book">
                                                    <a href="<?= $hotel_pricebook_url ?>" class="step-trigger">
                                                        <span class="bs-stepper-circle active-stepper">4</span>
                                                        <span class="bs-stepper-label mt-3">
                                                            <h5 class="bs-stepper-title">Price Book</h5>
                                                        </span>
                                                    </a>
                                                </div>
                                                <div class="line">
                                                    <i class="ti ti-chevron-right"></i>
                                                </div>
                                                <div class="step">
                                                    <a href="<?= $preview_url ?>" class="step-trigger">
                                                        <span class="bs-stepper-circle disble-stepper-num">5</span>
                                                        <span class="bs-stepper-label mt-3">
                                                            <h5 class="bs-stepper-title disble-stepper-title">Hotel Preview</h5>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
                            <?php else :
                                $hotel_pricebook_url = 'hotel.php?route=preview&formtype=preview&request=pricebook&id=' . $hotel_ID;
                            ?>
                                <div class="card mb-3 col-xl-12 col-lg-12 col-md-12 order-0 order-md-1 px-1" id="show_preview_pricebook_tab">
                                    <ul class="nav p-2 nav-pills card-header-pills " role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <a href="javascript:;" onclick="show_HOTEL_PREVIEW('basic_info','<?= $hotel_ID; ?>')" class=" nav-link <?= $active_basic_info_tab; ?> shadow-none hotel_overall_preview_tap">Basic Info</a>
                                        </li>
                                        <li class="nav-item mx-2" role="presentation">
                                            <a href="javascript:;" onclick="show_HOTEL_PREVIEW('room_details','<?= $hotel_ID; ?>')" class="nav-link <?= $active_room_details_tab; ?> shadow-none hotel_overall_preview_tap">Rooms Details</a>
                                        </li>
                                        <li class="nav-item mx-2" role="presentation">
                                            <a href="javascript:;" onclick="show_HOTEL_PREVIEW('room_amenities','<?= $hotel_ID; ?>')" class="nav-link <?= $active_room_amenities_tab; ?> shadow-none hotel_overall_preview_tap">Amenities</a>
                                        </li>
                                        <li class="nav-item mx-2" role="presentation">
                                            <a href="<?= $hotel_pricebook_url; ?>" class="nav-link active shadow-none hotel_overall_preview_tap">Price Book</a>
                                        </li>
                                    </ul>
                                </div>
                            <?php endif; ?>
                            <?php if (($_GET['route'] == 'preview' && $_GET['formtype'] == 'preview') || ($_GET['formtype'] == 'hotel_pricebook')) :

                            ?>
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="card ">
                                            <div class="card-body">
                                                <form id="ajax_vehicle_type_details_form" class="row" action="" method="post" data-parsley-validate>
                                                    <div class="text-center">
                                                        <h4 class="mb-2" id="VEHICLETYPEFORMLabel"></h4>
                                                    </div>
                                                    <span id="response_modal"></span>
                                                    <div class="col-3">
                                                        <label class="form-label " for="modalAddCard">Vehicle Type <span class=" text-danger"> *</span></label>
                                                        <select id="vehicle_type_id" name="vehicle_type_id" required class="form-select form-control">
                                                            <option value="">Select Any One </option>
                                                            <?= getVEHICLETYPE($vehicle_type_id, 'select'); ?>
                                                        </select>

                                                    </div>
                                                    <div class="col-3">
                                                        <label class="form-label " for="modalAddCardCvv">Year<span class=" text-danger"> *</span></label>
                                                        <input type="text" class="form-control" placeholder="Choose year" name="select_year" id="select_year" autocomplete="off" />
                                                    </div>

                                                    <div class="col-3">
                                                        <label class="form-label " for="modalAddCardCvv">Month<span class=" text-danger"> *</span></label>
                                                        <select id="month_id" name="month_id" required class="form-select form-control">
                                                            <?= getMONTHS_LIST($month_id, 'select'); ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-3">
                                                        <label class="form-label" for="modalAddCardCvv">Cost Type<span class="text-danger">*</span></label>
                                                        <select id="cost_type_id" name="cost_type_id" required class="form-select form-control">
                                                            <option value="">Select Any One</option>
                                                            <option value="1">Local</option>
                                                            <option value="2">Outstation</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-3" id="hour-dropdown" style="display: none;">
                                                        <label class="form-label" for="hour">Select Hours</label>
                                                        <select id="hour" name="hour" class="form-select form-control">
                                                            <option value="">Select</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-3" id="km-dropdown" style="display: none;">
                                                        <label class="form-label" for="km">Select KM Limit</label>
                                                        <select id="km" name="km" class="form-select form-control">
                                                            <option value="">Select</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-3" id="hour-limit-dropdown" style="display: none;">
                                                        <label class="form-label" for="hour_limit">Select Hour Limit</label>
                                                        <select id="hour_limit" name="hour_limit" class="form-select form-control">
                                                            <option value="">Select</option>
                                                        </select>
                                                    </div>


                                                    <!-- Vertically Centered Modal -->
                                                    <div class="col-lg-3 col-md-6">
                                                        <div class="mt-3">
                                                            <!-- Button trigger modal -->
                                                            <button type="button" class="btn btn-primary my-2" data-bs-toggle="modal" data-bs-target="#modalCenter">
                                                                Submit
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                                <!-- Modal -->
                                                <div class="modal fade" id="modalCenter" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="modalCenterTitle">Vehicle Cost</h5>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="row">
                                                                    <div class="col-12 mb-3">
                                                                        <label for="dobWithTitle" class="form-label">Select Date</label>
                                                                        <input type="date" id="dobWithTitle" class="form-control">
                                                                    </div>
                                                                    <div class="col-12 mb-2">
                                                                        <input type="checkbox" id="myCheck" onclick="repeatFor()">
                                                                        <label for="myCheck">Repeat For:</label>
                                                                    </div>

                                                                    <div class="col-12 mb-2" id="repeatFor1" style="display:none">
                                                                        <label for="dobWithTitle" class="form-label">Start Date</label>
                                                                        <input type="date" id="dobWithTitle" class="form-control">
                                                                    </div>
                                                                    <div class="col-12 mb-2" id="repeatFor2" style="display:none">
                                                                        <label for="dobWithTitle" class="form-label">End Date</label>
                                                                        <input type="date" id="dobWithTitle" class="form-control">
                                                                    </div>
                                                                    <div class="col-12 mb-2">
                                                                        <label class="form-label">Price ₹</label>
                                                                        <input type="text" id="price" class="form-control" placeholder="Enter Price">
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="modal-footer d-flex justify-content-between">
                                                                <button type="button" class="btn btn-label-github waves-effect" data-bs-dismiss="modal">Close</button>
                                                                <button type="button" class="btn btn-primary">Save</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" id="show_calendar_div">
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
                                                            <div class="form-check form-check-success mb-2">
                                                                <input class="form-check-input input-filter" type="checkbox" id="select-rooms" data-value="local" checked>
                                                                <label class="form-check-label" for="select-rooms">Local</label>
                                                            </div>
                                                            <div class="form-check form-check-warning mb-2">
                                                                <input class="form-check-input input-filter" type="checkbox" id="select-amenities" data-value="outstation" checked>
                                                                <label class="form-check-label" for="select-amenities">Outstation</label>
                                                            </div>
                                                            <!-- <div class="form-group mt-4" id="roomTypeFilterDiv">
                                                                <label class="form-label" for="roomTypeFilter">Choose Room Type</label>
                                                                <select id="roomTypeFilter" name="roomTypeFilter" class="form-control">
                                                                    <?= getHOTEL_ROOM_TYPE_DETAIL($hotel_ID, '', 'select'); ?>
                                                                </select>
                                                            </div> -->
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
                            <?php endif; ?>
                        <?php endif; ?>
                        <span id="showHOTELPREVIEW"></span>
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

    <div class="modal fade" id="showDELETEMODAL" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content receiving-delete-form-data">
            </div>
        </div>
    </div>

    <div class="modal-onboarding modal fade animate__animated" id="showSWIPERGALLERYMODAL" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true" style="z-index: 999999;">
        <div class="modal-dialog modal-md modal-dialog-center">
            <div class="modal-content receiving-swiper-room-form-data">
            </div>
        </div>
    </div>

    <div class="modal fade" id="showPRICEBOOKFORM" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-top">
            <div class="modal-content">
                <div class="modal-body show-pricebook-form-data">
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
    <script src="assets/vendor/js/menu.js"></script>

    <!-- endbuild -->
    <script src="assets/vendor/libs/flatpickr/flatpickr.js"></script>
    <script src="assets/vendor/libs/tagify/tagify.js"></script>

    <!-- Form Validation -->
    <script src="assets/js/code.jquery.com_jquery-3.7.0.js"></script>
    <!-- Vendors JS -->
    <script src="assets/js/_jquery.dataTables.min.js"></script>
    <script src="assets/js/_dataTables.buttons.min.js"></script>
    <script src="assets/js/_jszip_3.10.1_jszip.min.js"></script>
    <script src="assets/js/_pdfmake_0.1.53_pdfmake.min.js"></script>
    <script src="assets/js/_libs_pdfmake_0.1.53_vfs_fonts.js"></script>
    <script src="assets/js/_js_buttons.html5.min.js"></script>
    <script src="assets/js/selectize/selectize.min.js"></script>
    <script src="assets/js/jquery.easy-autocomplete.min.js"></script>
    <script src="assets/vendor/libs/toastr/toastr.js"></script>
    <script src="assets/js/footerscript.js"></script>
    <script src="assets/vendor/libs/dropzone/dropzone.js"></script>
    <script src="assets/vendor/libs/fullcalendar/fullcalendar.js"></script>
    <?php if (!($_GET['route'] == 'preview' && $_GET['formtype'] == 'preview' && $_GET['request'] == '')) : ?>
        <script src="assets/js/app-vehicle-cost-calendar.js?id=<?= $_GET['id']; ?>&roomTypeFilterValue=" + roomTypeFilterValue></script>
    <?php endif; ?>
    <script src="assets/vendor/libs/jquery-sticky/jquery-sticky.js"></script>
    <!-- Main JS -->
    <script src="assets/js/main.js"></script>
    <script src="assets/js/ui-modals.js"></script>
    <script src="assets/js/app-calendar-events.js"></script>
    <script src="assets/js/app-calendar.js"></script>
    <script src="assets/js/bootstrap-datepicker.min.js"></script>
    <script src="assets/js/bootstrap-datepicker.js"></script>
    <!-- <script>
        <?php if ($_GET['route'] == 'preview' && $_GET['formtype'] == 'preview' && $_GET['request'] == '') : ?>

            function filter_calendar(get_hotel_ID, roomtypeFilterValue) {
                console.log(roomtypeFilterValue);
                let date = new Date(),
                    nextDay = new Date(new Date().getTime() + 864e5),
                    nextMonth =
                    11 === date.getMonth() ?
                    new Date(date.getFullYear() + 1, 0, 1) :
                    new Date(date.getFullYear(), date.getMonth() + 1, 1),
                    prevMonth =
                    11 === date.getMonth() ?
                    new Date(date.getFullYear() - 1, 0, 1) :
                    new Date(date.getFullYear(), date.getMonth() - 1, 1);

                let events = []; // Initialize an empty array for events.

                // Function to fetch JSON data based on roomTypeFilter
                function fetchEventsData(roomTypeFilterValue) {
                    console.log(roomTypeFilterValue);
                    return fetch(
                            "engine/json/__JSON_vehicle_cost_calendar_pricebook_details.php?hid=" +
                            get_hotel_ID + "&roomTypeFilter=" + roomTypeFilterValue
                        )
                        .then((response) => response.json())
                        .catch((error) => {
                            console.error("Error loading events:", error);
                        });
                }

                // document.addEventListener("DOMContentLoaded", function() {
                const v = document.getElementById("calendar");

                const r = new Calendar(v, {
                    initialView: "dayGridMonth",
                    plugins: [dayGridPlugin, interactionPlugin, listPlugin, timegridPlugin],
                    editable: true,
                    dateClick: function(e) {
                        const clickedDate = e.date;
                        const year = clickedDate.getFullYear();
                        const month = String(clickedDate.getMonth() + 1).padStart(2, "0"); // Adding 1 because months are zero-based
                        const day = String(clickedDate.getDate()).padStart(2, "0");

                        const formattedDate = `${year}-${month}-${day}`;
                        // Show your modal popup here
                        showPRICEBOOK_MODAL(formattedDate);
                    },
                    headerToolbar: {
                        left: "prev,next",
                        center: "title",
                        right: "dayGridMonth,timeGridWeek,timeGridDay,listWeek", // Include the views you want
                    },
                    buttonText: {
                        month: "Month",
                        week: "Week",
                        day: "Day",
                        list: "List",
                    },
                    eventClassNames: function({
                        event: e
                    }) {
                        const classNames = [];

                        // Check if 'calendar' property exists in the extendedProps
                        if (e.extendedProps && e.extendedProps.calendar) {
                            const calendarColorMap = {
                                local: "fc-event-success",
                                Business: "fc-event-danger",
                                outstation: "fc-event-warning",
                                // Add more calendar-color mappings as needed
                            };

                            const calendarClassName = calendarColorMap[e.extendedProps.calendar];

                            if (calendarClassName) {
                                classNames.push(calendarClassName);
                            }
                        }

                        return classNames;
                    },
                });

                const checkboxes = document.querySelectorAll('.input-filter');
                const viewAllCheckbox = document.getElementById('selectAll'); // Assuming you have an "View All" checkbox

                // Function to handle the "View All" checkbox
                function handleViewAllCheckbox() {
                    const isChecked = viewAllCheckbox.checked;

                    if (isChecked) {
                        r.addEventSource(events);
                        // Iterate through the selected checkboxes and uncheck them
                        checkboxes.forEach(function(checkbox) {
                            checkbox.checked = true;
                        });
                        viewAllCheckbox.checked = true;
                    } else {
                        r.removeAllEvents();
                        // Iterate through the selected checkboxes and uncheck them
                        checkboxes.forEach(function(checkbox) {
                            checkbox.checked = false;
                        });
                    }
                }

                // Attach a click event listener to the "View All" checkbox
                viewAllCheckbox.addEventListener('click', handleViewAllCheckbox);

                // Function to handle the filtering based on checkboxes
                function filterEvents() {

                    const selectedFilters = Array.from(checkboxes)
                        .filter(checkbox => checkbox.checked && checkbox.id !== 'selectAll') // Exclude the "View All" checkbox
                        .map(checkbox => checkbox.getAttribute('data-value'));

                    if (selectedFilters != 'rooms,amenities') {
                        viewAllCheckbox.checked = false;
                    } else {
                        viewAllCheckbox.checked = true;
                    }

                    const filteredEvents = events.filter(event => {
                        if (selectedFilters.length === 0 || selectedFilters.includes('all')) {
                            // If "View All" is checked or no specific filters are selected, show all events
                            if (selectedFilters.length === 0) {
                                return false;
                            } else {
                                return true;
                            }
                        } else {
                            // Adjust this condition based on your data structure and how you want to filter
                            return selectedFilters.includes(event.extendedProps.calendar.toLowerCase());
                        }
                    });

                    r.removeAllEvents(); // Remove existing events from the calendar
                    r.addEventSource(filteredEvents); // Add filtered events to the calendar
                }

                // Attach a click event listener to each checkbox to trigger the filtering
                checkboxes.forEach(checkbox => {
                    checkbox.addEventListener('click', filterEvents);
                });
                // Initial filtering on page load (if needed)
                filterEvents();
                console.log($('#roomTypeFilter').val());
                // Fetch initial data and update events
                fetchEventsData($('#roomTypeFilter').val())
                    .then((data) => {
                        events = data;
                        r.addEventSource(events);
                        r.render();
                    });
                // );
            }

            $("#roomTypeFilter").change(function() {
                var roomTypeFilterValue; // Define the variable
                // Get a reference to the dropdown
                var roomTypeFilterValue = document.getElementById('roomTypeFilter').value;
                console.log("Selected roomTypeFilter value: " + roomTypeFilterValue);
                const get_hotel_ID = <?= $_GET['id']; ?>;
                filter_calendar(get_hotel_ID, roomTypeFilterValue);
            });
        <?php endif; ?>

        $(document).ready(function() {
            <?php if ($_GET['route'] == 'preview' && $_GET['formtype'] == 'preview' && $_GET['request'] == '') : ?>
                $("#select-rooms").change(function() {
                    // Toggle the visibility of the div containing the select element
                    if ((this.checked) || ($("#selectAll").is(":checked"))) {
                        $("#roomTypeFilterDiv").show();
                    } else if ($("#select-amenities").is(":checked")) {
                        $("#roomTypeFilterDiv").hide();
                    } else {
                        $("#roomTypeFilterDiv").show();
                    }
                });
            <?php endif; ?>

            <?php if ($_GET['route'] == '') : ?>
                // Your code specific to this condition
                show_HOTEL_LIST();
                console.log("Value of route parameter: <?php echo $_GET['route']; ?>");

            <?php elseif (($_GET['route'] == 'add' || $_GET['route'] == 'edit') && $_GET['formtype'] == 'basic_info') : ?>
                // Your code specific to this condition
                show_HOTEL_FORM_STEP1('<?= $_GET['route']; ?>', '<?= $_GET['id']; ?>');
            <?php elseif (($_GET['route'] == 'add' || $_GET['route'] == 'edit') && $_GET['formtype'] == 'room_details') : ?>
                // Your code specific to this condition
                show_HOTEL_FORM_STEP2('<?= $_GET['route']; ?>', '<?= $_GET['id']; ?>');
            <?php elseif (($_GET['route'] == 'add' || $_GET['route'] == 'edit') && $_GET['formtype'] == 'room_amenities') : ?>
                // Your code specific to this condition
                show_HOTEL_FORM_STEP3('<?= $_GET['route']; ?>', '<?= $_GET['id']; ?>');
            <?php elseif (($_GET['route'] == 'add' || $_GET['route'] == 'edit') && $_GET['formtype'] == 'hotel_preview') : ?>
                // Your code specific to this condition
                show_HOTEL_FORM_STEP5('<?= $_GET['route']; ?>', '<?= $_GET['id']; ?>');
            <?php elseif ($_GET['route'] == 'preview' && $_GET['formtype'] == 'preview' && $_GET['request'] == '') : ?>
                // Your code specific to this condition
                show_HOTEL_PREVIEW('basic_info', '<?= $_GET['id']; ?>');
                filter_calendar(<?= $_GET['id']; ?>, roomTypeFilterValue);
            <?php endif; ?>
        });

        function showPRICEBOOK_MODAL(DATE) {
            $('.show-pricebook-form-data').load('engine/ajax/__ajax_show_vehicle_pricebook_form.php?type=show_form&DT=' + DATE + '&ID=<?= $_GET['id']; ?>', function() {
                const container = document.getElementById("showPRICEBOOKFORM");
                const modal = new bootstrap.Modal(container);
                modal.show();
            });
        }

        function show_HOTEL_LIST() {
            $.ajax({
                type: 'post',
                url: 'engine/ajax/__ajax_hotel_list.php?type=show_form',
                success: function(response) {
                    $('#showHOTELLIST').html(response);
                }
            });
        }

        function show_HOTEL_FORM_STEP1(TYPE, ID) {
            $.ajax({
                type: 'post',
                url: 'engine/ajax/__ajax_add_hotel_form.php?type=basic_info',
                data: {
                    ID: ID,
                    TYPE: TYPE
                },
                success: function(response) {
                    $('#showHOTELLIST').html('');
                    $('#add_hotel').hide();
                    $('#showHOTELFORMSTEP1').html(response);
                }
            });
        }

        function show_HOTEL_FORM_STEP2(TYPE, ID) {
            $.ajax({
                type: 'post',
                url: 'engine/ajax/__ajax_add_hotel_form.php?type=room_details',
                data: {
                    ID: ID,
                    TYPE: TYPE
                },
                success: function(response) {
                    $('#showHOTELLIST').html('');
                    $('#add_hotel').hide();
                    $('#showHOTELFORMSTEP1').html('');
                    $('#showHOTELFORMSTEP2').html(response);
                }
            });
        }

        function show_HOTEL_FORM_STEP3(TYPE, ID) {
            $.ajax({
                type: 'post',
                url: 'engine/ajax/__ajax_add_hotel_form.php?type=room_amenities',
                data: {
                    ID: ID,
                    TYPE: TYPE
                },
                success: function(response) {
                    $('#showHOTELLIST').html('');
                    $('#add_hotel').hide();
                    $('#showHOTELFORMSTEP1').html('');
                    $('#showHOTELFORMSTEP2').html('');
                    $('#showHOTELFORMSTEP3').html(response);
                }
            });
        }

        function show_HOTEL_FORM_STEP5(TYPE, ID) {
            $.ajax({
                type: 'post',
                url: 'engine/ajax/__ajax_add_hotel_form.php?type=hotel_preview',
                data: {
                    ID: ID,
                    TYPE: TYPE
                },
                success: function(response) {
                    $('#showHOTELLIST').html('');
                    $('#add_hotel').hide();
                    $('#showHOTELFORMSTEP1').html('');
                    $('#showHOTELFORMSTEP2').html('');
                    $('#showHOTELFORMSTEP3').html('');
                    $('#showHOTELFORMSTEP5').html(response);
                }
            });
        }

        function show_HOTEL_PREVIEW(TYPE, ID) {
            $.ajax({
                type: 'post',
                url: 'engine/ajax/__ajax_hotel_overall_preview.php?type=hotel_preview',
                data: {
                    ID: ID,
                    TYPE: TYPE
                },
                success: function(response) {
                    $('#showHOTELLIST').html('');
                    $('#add_hotel').hide();
                    $('#showHOTELFORMSTEP1').html('');
                    $('#showHOTELFORMSTEP2').html('');
                    $('#showHOTELFORMSTEP3').html('');
                    if (TYPE) {
                        $('#show_calendar_div').hide();
                        $('#show_preview_pricebook_tab').hide();
                    } else {
                        $('#show_calendar_div').show();
                        $('#show_preview_pricebook_tab').show();
                    }
                    $('#showHOTELPREVIEW').html(response);
                }
            });
        }

        //SHOW DELETE POPUP
        function showHOTELDELETEMODAL(ID) {
            $('.receiving-delete-form-data').load('engine/ajax/__ajax_manage_hotel.php?type=hotel_delete&ID=' + ID, function() {
                const container = document.getElementById("showDELETEMODAL");
                const modal = new bootstrap.Modal(container);
                modal.show();
            });
        }

        //CONFIRM DELETE POPUP
        function confirmHOTELDELETE(ID) {
            $.ajax({
                type: "POST",
                url: "engine/ajax/__ajax_manage_hotel.php?type=confirm_hotel_delete",
                data: {
                    _ID: ID
                },
                dataType: 'json',
                success: function(response) {
                    if (response.result == true) {
                        $('#hotel_LIST').DataTable().ajax.reload();
                        $('#showDELETEMODAL').modal('hide');
                        TOAST_NOTIFICATION('success', 'Hotel Delete Successfully', 'Success !!!', '', '', '', '', '', '', '', '', '');
                    } else {
                        TOAST_NOTIFICATION('error', 'Unable to delete the hotel', 'Error !!!', '', '', '', '', '', '', '', '', '');
                    }
                }
            });
        }
    </script> -->
    <script>
        function filter_calendar(getVEHICLETYPE_ID, selectedMONTH, selectedYEAR) {

            // Retrieve PHP variables and pass them as arguments to your function
            var getVEHICLETYPE_ID = document.getElementById('vehicle_type').value;
            var selectedMONTH = document.getElementById('selected_month').value;
            var selectedYEAR = document.getElementById('selected_year').value;


            // Call your function with the PHP variables as arguments

            let date = new Date(),
                nextDay = new Date(new Date().getTime() + 864e5),
                nextMonth =
                11 === date.getMonth() ?
                new Date(date.getFullYear() + 1, 0, 1) :
                new Date(date.getFullYear(), date.getMonth() + 1, 1),
                prevMonth =
                11 === date.getMonth() ?
                new Date(date.getFullYear() - 1, 0, 1) :
                new Date(date.getFullYear(), date.getMonth() - 1, 1);

            let events = []; // Initialize an empty array for events.

            // Function to fetch JSON data based on roomTypeFilter
            function fetchEventsData() {
                console.log(getVEHICLETYPE_ID);
                console.log(selectedYEAR);
                alert(selectedMONTH);
                return fetch(
                        "engine/json/__JSON_vehicle_pricebook_details.php?vid=" +
                        getVEHICLETYPE_ID
                    )
                    .then((response) => response.json())
                    .catch((error) => {
                        console.error("Error loading events:", error);
                    });
            }

            // document.addEventListener("DOMContentLoaded", function() {
            const v = document.getElementById("calendar");

            const r = new Calendar(v, {
                initialView: "dayGridMonth",
                plugins: [dayGridPlugin, interactionPlugin, listPlugin, timegridPlugin],
                editable: true,
                dateClick: function(e) {
                    const clickedDate = e.date;
                    const year = clickedDate.getFullYear();
                    const month = String(clickedDate.getMonth() + 1).padStart(2, "0"); // Adding 1 because months are zero-based
                    const day = String(clickedDate.getDate()).padStart(2, "0");

                    const formattedDate = `${year}-${month}-${day}`;
                    // Show your modal popup here
                    showPRICEBOOK_MODAL(formattedDate);
                },
                headerToolbar: {
                    left: "prev,next",
                    center: "title",
                    right: "dayGridMonth,timeGridWeek,timeGridDay,listWeek", // Include the views you want
                },
                buttonText: {
                    month: "Month",
                    week: "Week",
                    day: "Day",
                    list: "List",
                },
                eventClassNames: function({
                    event: e
                }) {
                    const classNames = [];

                    // Check if 'calendar' property exists in the extendedProps
                    if (e.extendedProps && e.extendedProps.calendar) {
                        const calendarColorMap = {
                            local: "fc-event-success",
                            Business: "fc-event-danger",
                            Outstation: "fc-event-warning",
                            // Add more calendar-color mappings as needed
                        };

                        const calendarClassName = calendarColorMap[e.extendedProps.calendar];

                        if (calendarClassName) {
                            classNames.push(calendarClassName);
                        }
                    }

                    return classNames;
                },
            });

            const checkboxes = document.querySelectorAll('.input-filter');
            const viewAllCheckbox = document.getElementById('selectAll'); // Assuming you have an "View All" checkbox

            // Function to handle the "View All" checkbox
            function handleViewAllCheckbox() {
                const isChecked = viewAllCheckbox.checked;

                if (isChecked) {
                    r.addEventSource(events);
                    // Iterate through the selected checkboxes and uncheck them
                    checkboxes.forEach(function(checkbox) {
                        checkbox.checked = true;
                    });
                    viewAllCheckbox.checked = true;
                } else {
                    r.removeAllEvents();
                    // Iterate through the selected checkboxes and uncheck them
                    checkboxes.forEach(function(checkbox) {
                        checkbox.checked = false;
                    });
                }
            }

            // Attach a click event listener to the "View All" checkbox
            viewAllCheckbox.addEventListener('click', handleViewAllCheckbox);

            // Function to handle the filtering based on checkboxes
            function filterEvents() {

                const selectedFilters = Array.from(checkboxes)
                    .filter(checkbox => checkbox.checked && checkbox.id !== 'selectAll') // Exclude the "View All" checkbox
                    .map(checkbox => checkbox.getAttribute('data-value'));

                if (selectedFilters != 'rooms,amenities') {
                    viewAllCheckbox.checked = false;
                } else {
                    viewAllCheckbox.checked = true;
                }

                const filteredEvents = events.filter(event => {
                    if (selectedFilters.length === 0 || selectedFilters.includes('all')) {
                        // If "View All" is checked or no specific filters are selected, show all events
                        if (selectedFilters.length === 0) {
                            return false;
                        } else {
                            return true;
                        }
                    } else {
                        // Adjust this condition based on your data structure and how you want to filter
                        return selectedFilters.includes(event.extendedProps.calendar.toLowerCase());
                    }
                });

                r.removeAllEvents(); // Remove existing events from the calendar
                r.addEventSource(filteredEvents); // Add filtered events to the calendar
            }

            // Attach a click event listener to each checkbox to trigger the filtering
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('click', filterEvents);
            });
            // Initial filtering on page load (if needed)
            filterEvents();
            // Fetch initial data and update events
            fetchEventsData($('#selectedMONTH').val(), $('#selectedYEAR').val())
                .then((data) => {
                    events = data;
                    r.addEventSource(events);
                    r.render();
                });
            // );
        }
        $(document).ready(function() {
            $("select").selectize();
            $('#select_year').datepicker({
                autoclose: true,
                minViewMode: 2,
                format: 'yyyy'
            });
        });
        var costTypeSelect = document.getElementById('cost_type_id');
        var hourSelect = document.getElementById('hour');
        var kmSelect = document.getElementById('km');
        var hourLimitSelect = document.getElementById('hour_limit');

        var hourRanges = {
            1: ['4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14'],
            2: [],
        };

        var kmLimits = {
            2: ['100', '200', '300', '400', '500'],
        };

        var hourLimits = {
            2: ['2', '4', '6', '8', '10'],
        };

        function populateHourDropdown() {
            var selectedCostType = costTypeSelect.value;
            hourSelect.innerHTML = '<option value="">Select</option>';

            if (selectedCostType in hourRanges) {
                hourRanges[selectedCostType].forEach(function(hour) {
                    var option = document.createElement('option');
                    option.value = hour;
                    option.text = hour;
                    hourSelect.appendChild(option);
                });
            }
        }

        function populateKmDropdown() {
            var selectedCostType = costTypeSelect.value;
            kmSelect.innerHTML = '<option value="">Select</option>';

            if (selectedCostType in kmLimits) {
                kmLimits[selectedCostType].forEach(function(km) {
                    var option = document.createElement('option');
                    option.value = km;
                    option.text = km;
                    kmSelect.appendChild(option);
                });
            }
        }

        function populateHourLimitDropdown() {
            var selectedCostType = costTypeSelect.value;
            hourLimitSelect.innerHTML = '<option value="">Select</option>';

            if (selectedCostType in hourLimits) {
                hourLimits[selectedCostType].forEach(function(hourLimit) {
                    var option = document.createElement('option');
                    option.value = hourLimit;
                    option.text = hourLimit;
                    hourLimitSelect.appendChild(option);
                });
            }
        }

        costTypeSelect.addEventListener('change', function() {
            var selectedCostType = costTypeSelect.value;

            if (selectedCostType === '1') {
                document.getElementById('hour-dropdown').style.display = 'block';
                document.getElementById('km-dropdown').style.display = 'none';
                document.getElementById('hour-limit-dropdown').style.display = 'none';
                populateHourDropdown();
            } else if (selectedCostType === '2') {
                document.getElementById('hour-dropdown').style.display = 'none';
                document.getElementById('km-dropdown').style.display = 'block';
                document.getElementById('hour-limit-dropdown').style.display = 'block';
                populateKmDropdown();
                populateHourLimitDropdown();
            } else {
                document.getElementById('hour-dropdown').style.display = 'none';
                document.getElementById('km-dropdown').style.display = 'none';
                document.getElementById('hour-limit-dropdown').style.display = 'none';
            }
        });

        populateHourDropdown();

        function repeatFor() {
            var checkBox = document.getElementById("myCheck");
            var repeatFor1 = document.getElementById("repeatFor1");
            var repeatFor2 = document.getElementById("repeatFor2");

            if (checkBox.checked == true) {
                repeatFor1.style.display = "block";
                repeatFor2.style.display = "block";
            } else {
                repeatFor1.style.display = "none";
                repeatFor2.style.display = "none";
            }
        }
        //COST TYPE - LOCAL AND OUTSTATION - ENABLE THE Hours for LOcal and Enable the KmLIMIT and TimeLIMIT for OUTSTATION

        function showPRICEBOOK_MODAL(DATE) {
            $('.show-pricebook-form-data').load('engine/ajax/__ajax_show_vehicle_pricebook_form.php?type=show_form&DT=' + DATE + '&ID=<?= $_GET['vehicle_type']; ?>', function() {
                const container = document.getElementById("showPRICEBOOKFORM");
                const modal = new bootstrap.Modal(container);
                modal.show();
            });
        }
    </script>

</body>

</html>
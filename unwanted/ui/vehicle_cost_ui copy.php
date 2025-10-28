<?php
include_once('../jackus.php');
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact " dir="ltr" data-theme="theme-default" data-assets-path="../assets/" data-template="vertical-menu-template">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Vehicle Cost</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="../assets/img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="../assets/img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/img/favicon/favicon-16x16.png">
    <link rel="manifest" href="../assets/img/favicon/site.webmanifest">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&amp;ampdisplay=swap" rel="stylesheet">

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
    <link rel="stylesheet" href="../assets/vendor/libs/fullcalendar/fullcalendar.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/flatpickr/flatpickr.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/select2/select2.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/quill/editor.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/%40form-validation/umd/styles/index.min.css" />
    <!-- Row Group CSS -->
    <link rel="stylesheet" href="../assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css">
    <!-- Form Validation -->
    <link rel="stylesheet" href="../assets/css/_css_jquery.dataTables.min.css" />
    <link rel="stylesheet" href="../assets/css/_1.13.6_css_jquery.dataTables.min.css" />
    <link rel="stylesheet" href="../assets/css/style.css" />
    <link rel="stylesheet" type="text/css" href="../assets/css/parsley_validation.css">
    <link rel="stylesheet" type="text/css" href="../assets/js/selectize/selectize.bootstrap5.css">
    <link rel="stylesheet" href="../assets/vendor/libs/bs-stepper/bs-stepper.css" />
    <link rel="stylesheet" href="../assets/css/easy-autocomplete.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/toastr/toastr.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/dropzone/dropzone.css">
    <link rel="stylesheet" href="../assets/vendor/libs/fullcalendar/fullcalendar.css" />
    <link rel="stylesheet" href="../assets/vendor/css/pages/app-calendar.css" />
    <link rel="stylesheet" href="../assets/vendor/css/pages/app-calendar.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/fullcalendar/fullcalendar.css" />

</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar  ">
        <div class="layout-container">
            <!-- Menu -->
            <!-- Layout container -->
            <div class="layout-page">
                <?php include_once('../public/__sidebar.php'); ?>
                <!-- Navbar -->
                <?php include_once('../public/__topbar.php'); ?>
                <!-- / Navbar -->
                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class=" d-flex justify-content-between align-items-center">
                            <h4>Vehicle Cost</h4>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="dashboard.php">Vendor</a></li>
                                    <li class="breadcrumb-item" aria-current="page">vehicle Cost</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="d-flex justify-content-end p-1">
                            <span id="response_alert"></span>
                        </div>
                        <!-- Users List Table -->
                        <div class="row">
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
                                                <select id="multicol-country" class=" form-select " data-allow-clear="true">
                                                    <option value="">Select Vehicle</option>
                                                    <option value="vehicle1">Indica</option>
                                                    <option value="vehicle2">Audi</option>
                                                    <option value="vehicle3">Bence</option>
                                                    <option value="vehicle4">Duster</option>
                                                </select>

                                            </div>
                                            <div class="col-3">
                                                <label class="form-label " for="modalAddCardCvv">Year<span class=" text-danger"> *</span></label>
                                                <select id="multicol-country" class=" form-select " data-allow-clear="true">
                                                    <option value="">Select Year</option>
                                                    <option value="vehicle1">2019</option>
                                                    <option value="vehicle2">2020</option>
                                                    <option value="vehicle3">2021</option>
                                                    <option value="vehicle4">2022</option>
                                                    <option value="vehicle4">2023</option>
                                                </select>
                                            </div>

                                            <div class="col-3">
                                                <label class="form-label " for="modalAddCardCvv">Month<span class=" text-danger"> *</span></label>
                                                <select id="multicol-country" class=" form-select " data-allow-clear="true">
                                                    <option value="">Select Month</option>
                                                    <option value="vehicle1">Jan</option>
                                                    <option value="vehicle2">Feb</option>
                                                    <option value="vehicle3">Mar</option>
                                                    <option value="vehicle4">April</option>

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
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card p-4">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <div class="d-flex">
                                                        <!-- Column for "View All" checkbox -->
                                                        <div>
                                                            <div class="form-check form-check-success mb-2">
                                                                <input class="form-check-input select-all" type="checkbox" id="selectAll" data-value="all" checked>
                                                                <label class="form-check-label" for="selectAll">View All</label>
                                                            </div>
                                                        </div>
                                                        <!-- Column for Room Price checkbox -->
                                                        <div>
                                                            <div class="form-check form-check-primary mb-2 ms-3">
                                                                <input class="form-check-input input-filter" type="checkbox" id="select-rooms" data-value="rooms" checked>
                                                                <label class="form-check-label" for="select-rooms">Room Price</label>
                                                            </div>
                                                        </div>
                                                        <!-- Column for Amenities Price checkbox -->
                                                        <div>
                                                            <div class="form-check form-check-warning mb-2 ms-3">
                                                                <input class="form-check-input input-filter" type="checkbox" id="select-amenities" data-value="amenities" checked>
                                                                <label class="form-check-label" for="select-amenities">Amenities Price</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <button id="filterButton" class="btn btn-primary waves-effect waves-light" type="submit">Filter</button>
                                                </div>
                                            </div>

                                            <div class="input-fields mt-4">
                                                <form method="GET" action="">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-2">
                                                            <label class="form-label" for="choose_hotel">Hotel Name </label>
                                                            <select id="choose_hotel" name="choose_hotel" class="form-control">
                                                                <?= getHOTEL_DETAIL($_GET['choose_hotel'], '', 'select') ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3 mb-2">
                                                            <label class="form-label" for="choosen_state">State </label>
                                                            <select id="choosen_state" name="choosen_state" onchange="chooseSTATELIST()" class="form-control">
                                                                <?= getSTATELIST('', $_GET['choosen_state'], 'select_state') ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3 mb-2">
                                                            <label class="form-label" for="choosen_city">City </label>
                                                            <select id="choosen_city" name="choosen_city" class="form-control">
                                                                <option value="">Choose State First</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3 mb-2">
                                                            <label class="form-label" for="choosen_place">Place</label>
                                                            <select id="choosen_place" name="choosen_place" class="form-control">
                                                                <?= getHOTEL_PLACE($_GET['choosen_place'], 'select') ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3 mb-2 filter-button-container">
                                                            <button type="submit" class="btn btn-primary me-2">Apply Filters</button>
                                                            <a href="hotel_calendar_preview.php" class="btn btn-label-primary">Clear</a>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div>
                                                <div class="card-body pb-0">
                                                    <!-- FullCalendar -->
                                                    <div id="calendar"></div>
                                                </div>
                                            </div>
                                            <div class="app-overlay"></div>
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
    <!-- Add Hotel Category Modal -->
    <div class="modal fade" id="addVEHICLETYPEFORM" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-simple modal-enable-otp modal-dialog-centered">
            <div class="modal-content p-3 p-md-5">
                <div class="receiving-vehicle-type-form-data">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
        </div>
    </div>
    <!--Delte Hotel Category Modal -->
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
    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <script src="../assets/vendor/js/template-customizer.js"></script>
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="../assets/js/config.js"></script>
    <!-- build:js ../assets/vendor/js/core.js -->

    <script src="../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../assets/vendor/libs/i18n/i18n.js"></script>
    <script src="../assets/vendor/js/menu.js"></script>

    <!-- endbuild -->
    <script src="../assets/vendor/libs/flatpickr/flatpickr.js"></script>
    <script src="../assets/vendor/libs/tagify/tagify.js"></script>

    <!-- Form Validation -->
    <script src="../assets/js/code.jquery.com_jquery-3.7.0.js"></script>
    <!-- Vendors JS -->

    <script src="../assets/js/selectize/selectize.min.js"></script>
    <script src="../assets/js/jquery.easy-autocomplete.min.js"></script>
    <script src="../assets/vendor/libs/toastr/toastr.js"></script>
    <script src="../assets/js/footerscript.js"></script>
    <script src="../assets/vendor/libs/dropzone/dropzone.js"></script>
    <script src="../assets/vendor/libs/fullcalendar/fullcalendar.js"></script>
    <script src="../assets/vendor/libs/jquery-sticky/jquery-sticky.js"></script>
    <script src="../assets/vendor/libs/fullcalendar/fullcalendar.js"></script>
    <script src="../assets/vendor/libs/moment/moment.js"></script>
    <script src="../assets/vendor/libs/fullcalendar/fullcalendar.js"></script>
    <script src="../assets/vendor/libs/%40form-validation/umd/bundle/popular.min.js"></script>
    <script src="../assets/vendor/libs/%40form-validation/umd/plugin-bootstrap5/index.min.js"></script>
    <script src="../assets/vendor/libs/%40form-validation/umd/plugin-auto-focus/index.min.js"></script>
    <script src="../assets/vendor/libs/select2/select2.js"></script>
    <script src="../assets/vendor/libs/flatpickr/flatpickr.js"></script>
    <script src="../assets/vendor/libs/moment/moment.js"></script>

    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/ui-modals.js"></script>
    <script src="../assets/js/app-calendar-events.js"></script>
    <script src="../assets/js/app-calendar.js"></script>
    <script>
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
    </script>
</body>

</html>
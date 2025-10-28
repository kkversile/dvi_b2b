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
include_once('./jackus.php');
$current_page = 'hotel_gallery.php'; // Set the current page variable
?>
<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact " dir="ltr" data-theme="theme-default" data-assets-path="./assets/" data-template="vertical-menu-template">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Vendor</title>

    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&amp;ampdisplay=swap" rel="stylesheet">

    <link rel="icon" type="image/x-icon" href="./assets/img/favicon/favicon.ico" />

    <!-- Icons -->
    <link rel="stylesheet" href="./assets/vendor/fonts/fontawesome.css" />
    <link rel="stylesheet" href="./assets/vendor/fonts/tabler-icons.css" />
    <link rel="stylesheet" href="./assets/vendor/fonts/flag-icons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="./assets/vendor/css/rtl/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="./assets/vendor/css/rtl/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="./assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="./assets/vendor/libs/node-waves/node-waves.css" />
    <link rel="stylesheet" href="./assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="./assets/vendor/libs/typeahead-js/typeahead.css" />
    <link rel="stylesheet" href="./assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css">
    <link rel="stylesheet" href="./assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css">
    <link rel="stylesheet" href="./assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css">
    <link rel="stylesheet" href="./assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css">
    <link rel="stylesheet" href="./assets/vendor/libs/flatpickr/flatpickr.css" />
    <link rel="stylesheet" href="./assets/vendor/libs/tagify/tagify.css" />
    <link rel="stylesheet" href="././assets/vendor/libs/select2/select2.css" />

    <!-- Row Group CSS -->
    <link rel="stylesheet" href="./assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css">
    <!-- Form Validation -->
    <link rel="stylesheet" href="./assets/vendor/libs/%40form-validation/umd/styles/index.min.css" />
    <link rel="stylesheet" href="./assets/css/_css_jquery.dataTables.min.css" />
    <link rel="stylesheet" href="./assets/css/_1.13.6_css_jquery.dataTables.min.css" />
    <link rel="stylesheet" href="./assets/css/style.css" />
    <link rel="stylesheet" type="text/css" href="./assets/css/parsley_validation.css">
    <link rel="stylesheet" type="text/css" href="./assets/js/selectize/selectize.bootstrap5.css">
    <link rel="stylesheet" href="./assets/vendor/libs/bs-stepper/bs-stepper.css" />
    <link rel="stylesheet" href="./assets/css/style.css" />
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar  ">
        <div class="layout-container">

            <!-- Menu -->
            <?php include_once('./public/__sidebar.php'); ?>
            <!-- / Menu -->
            <?php include('public/__sidebar.php'); ?>
            <?php
            $select_Vendor_list = sqlQUERY_LABEL("SELECT `vendor_id`, `vendor_name`, `vendor_code`, `vendor_primary_mobile_number`, `vendor_alternative_mobile_number`, `vendor_email`, `vendor_gstin`, `vendor_gstin_address`, `vendor_pan_card`, `vendor_faxnumber`, `vendor_country_id`, `vendor_state_id`, `vendor_city_id`, `vendor_address`, `vendor_pincode`, `gst_country`, `gst_state`, `gst_city`, `createdon`, `updatedon`, `createdby`, `status`, `deleted` FROM `dvi_vendor_details` WHERE  `deleted` = '0'  and `vendor_id`= '3' ") or die("Unable to get CATEGORY:" . sqlERROR_LABEL());
            while ($row = sqlFETCHARRAY_LABEL($select_Vendor_list)) :
                $vendor_id = $row["vendor_id"];
                $vendor_name = $row["vendor_name"];
                $vendor_code = $row["vendor_code"];
                $vendor_primary_mobile_number = $row["vendor_primary_mobile_number"];
                $vendor_alternative_mobile_number = $row["vendor_alternative_mobile_number"];
                $vendor_email = $row["vendor_email"];
                $vendor_gstin = $row["vendor_gstin"];
                $vendor_gstin_address = $row["vendor_gstin_address"];
                $vendor_pan_card = $row["vendor_pan_card"];
                $vendor_faxnumber = $row["vendor_faxnumber"];
                $vendor_country_id = $row["vendor_country_id"];
                $vendor_state_id = $row["vendor_state_id"];
                $vendor_city_id = $row["vendor_city_id"];
                $vendor_address = $row["vendor_address"];
                $vendor_pincode = $row["vendor_pincode"];
                $gst_country = $row["gst_country"];
                $gst_state = $row["gst_state"];
                $gst_city = $row["gst_city"];
            endwhile;
            ?>

            <!-- Layout container -->
            <div class="layout-page">

                <!-- Navbar -->
                <?php include_once('./public/__topbar.php'); ?>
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
                                            <p class="text-light" class="vendor_name"><?= $vendor_name; ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Email Id</label>
                                            <p class="text-light" class="vendor_code"><?= $vendor_code; ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Primary Mobile</label>
                                            <p class="text-light" class="vendor_primary_mobile_number"><?= $vendor_primary_mobile_number; ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Alternative Mobile</label>
                                            <p class="text-light" class="vendor_alternative_mobile_number"><?= $vendor_alternative_mobile_number; ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Country</label>
                                            <p class="text-light" class="vendor_country_id"><?= $vendor_country_id; ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>State</label>
                                            <p class="text-light" class="vendor_state_id"><?= $vendor_state_id; ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>City</label>
                                            <p class="text-light" class="vendor_city_id"><?= $vendor_city_id ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Pincode</label>
                                            <p class="text-light" class="vendor_pincode"><?= $vendor_pincode ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Fax Number</label>
                                            <p class="text-light" class="vendor_faxnumber"><?= $vendor_faxnumber ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Address</label>
                                            <p class="text-light" class="vendor_address"><?= $vendor_address ?></p>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <h4 class="text-primary">GSTIN Details</h4>

                                        <div class="col-md-3">
                                            <label>GSTIN</label>
                                            <p class="text-light" class="vendor_gstin"><?= $vendor_gstin ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Pan Number</label>
                                            <p class="text-light" class="vendor_pan_card"><?= $vendor_pan_card ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Country</label>
                                            <p class="text-light" class="gst_country"><?= $gst_country ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>State</label>
                                            <p class="text-light" class="gst_state"><?= $gst_state ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>City</label>
                                            <p class="text-light" class="gst_city"><?= $gst_city ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Pincode</label>
                                            <p class="text-light" class="vendor_pincode"><?= $vendor_pincode ?></p>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Address</label>
                                            <p class="text-light" class="vendor_gstin_address"><?= $vendor_gstin_address ?></p>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <h4 class="text-primary">Branch Details</h4>
                                        <?php
                                        $select_Vendor_branch_list = sqlQUERY_LABEL("SELECT `vendor_branch_id`, `vendor_branch_code`, `vendor_id`, `vendor_branch_name`, `branch_primary_mobile_number`, `branch_alternative_mobile_number`, `branch_emailid`, `branch_country_id`, `branch_state_id`, `branch_city_id`, `branch_place`, `branch_primary_address`, `branch_pincode` FROM `dvi_vendor_branches` WHERE  `deleted` = '0'  and `vendor_id`= '13' ") or die("Unable to get CATEGORY:" . sqlERROR_LABEL());
                                        ?>
                                        <div class="p-3">
                                            <ul class="nav nav-pills  " id="pills-tab" role="tablist">
                                                <?php
                                                while ($row = sqlFETCHARRAY_LABEL($select_Vendor_branch_list)) :
                                                    $vendor_branch_id = $row["vendor_branch_id"];
                                                    $vendor_branch_name = $row["vendor_branch_name"];
                                                    $branch_primary_mobile_number = $row["branch_primary_mobile_number"];
                                                    $branch_alternative_mobile_number = $row["branch_alternative_mobile_number"];
                                                    $branch_emailid = $row["branch_emailid"];
                                                    $branch_country_id = $row["branch_country_id"];
                                                    $branch_state_id = $row["branch_state_id"];
                                                    $branch_city_id = $row["branch_city_id"];
                                                    $branch_place = $row["branch_place"];
                                                    $branch_primary_address = $row["branch_primary_address"];
                                                    $branch_pincode = $row["branch_pincode"];
                                                ?>
                                                    <li class="nav-item" role="presentation">
                                                        <button class="vendor-preview-tap nav-tabs nav-link active vendor-preview-tap-button" id="branch_<?= $vendor_branch_id; ?>" data-bs-toggle="pill" data-bs-target="#branch_<?= $vendor_branch_id; ?>" type="button" role="tab" aria-controls="branch_<?= $vendor_branch_id; ?>" aria-selected="true"><?= $vendor_branch_name ?></button>
                                                    </li>
                                                <?php endwhile; ?>
                                            </ul>
                                        </div>
                                        <?php
                                        $select_Vendor_branch_list_new = sqlQUERY_LABEL("SELECT `vendor_branch_id`, `vendor_branch_code`, `vendor_id`, `vendor_branch_name`, `branch_primary_mobile_number`, `branch_alternative_mobile_number`, `branch_emailid`, `branch_country_id`, `branch_state_id`, `branch_city_id`, `branch_place`, `branch_primary_address`, `branch_pincode` FROM `dvi_vendor_branches` WHERE  `deleted` = '0'  and `vendor_id`= '13' ") or die("Unable to get CATEGORY:" . sqlERROR_LABEL());

                                        while ($row_branch = sqlFETCHARRAY_LABEL($select_Vendor_branch_list_new)) :
                                            $vendor_branch_id = $row_branch["vendor_branch_id"];
                                            $vendor_branch_name = $row_branch["vendor_branch_name"];
                                            $branch_primary_mobile_number = $row_branch["branch_primary_mobile_number"];
                                            $branch_alternative_mobile_number = $row_branchrow_branch["branch_alternative_mobile_number"];
                                            $branch_emailid = $row_branch["branch_emailid"];
                                            $branch_country_id = $row_branch["branch_country_id"];
                                            $branch_state_id = $row_branch["branch_state_id"];
                                            $branch_city_id = $row_branch["branch_city_id"];
                                            $branch_place = $row_branch["branch_place"];
                                            $branch_primary_address = $row_branch["branch_primary_address"];
                                            $branch_pincode = $row_branch["branch_pincode"];
                                        ?>
                                            <div class="tab-content p-3" id="branch_<?= $vendor_branch_id; ?>">

                                                <div class="tab-pane fade show active" id="branch_<?= $vendor_branch_id; ?>" role="tabpanel" aria-labelledby="pills-home-tab">
                                                    <div class=" row ">
                                                        <div class="col-md-3">
                                                            <label>Branch Name</label>
                                                            <p class="text-light" class="vendor_branch_name"><?= $vendor_branch_name ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Email id</label>
                                                            <p class="text-light"><?= $vendor_gstin ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Primary Mobile</label>
                                                            <p class="text-light" name="branch_primary_mobile_number"><?= $branch_primary_mobile_number ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Alternative Mobile</label>
                                                            <p class="text-light" name="branch_alternative_mobile_number"><?= $branch_alternative_mobile_number ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Country</label>
                                                            <p class="text-light"><?= $branch_country_id ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>State</label>
                                                            <p class="text-light"><?= $branch_state_id ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>City</label>
                                                            <p class="text-light"><?= $branch_city_id ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Place</label>
                                                            <p class="text-light"><?= $branch_place ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Pincode</label>
                                                            <p class="text-light"><?= $branch_pincode ?></p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label>Address</label>
                                                            <p class="text-light"><?= $branch_primary_address ?></p>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        <?php endwhile; ?>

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

    <script src="./assets/vendor/libs/jquery/jquery.js"></script>
    <script src="./assets/vendor/libs/popper/popper.js"></script>
    <script src="./assets/vendor/js/bootstrap.js"></script>
    <script src="./assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="./assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="./assets/vendor/libs/hammer/hammer.js"></script>
    <script src="./assets/vendor/libs/i18n/i18n.js"></script>
    <script src="./assets/vendor/libs/typeahead-js/typeahead.js"></script>
    <script src="./assets/vendor/js/menu.js"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="./assets/vendor/libs/moment/moment.js"></script>
    <script src="./assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>
    <script src="./assets/vendor/libs/%40form-validation/umd/bundle/popular.min.js"></script>
    <script src="./assets/vendor/libs/%40form-validation/umd/plugin-bootstrap5/index.min.js"></script>
    <script src="./assets/vendor/libs/%40form-validation/umd/plugin-auto-focus/index.min.js"></script>
    <script src="./assets/vendor/libs/cleavejs/cleave.js"></script>
    <script src="./assets/vendor/libs/cleavejs/cleave-phone.js"></script>
    <script src="./assets/js/selectize/selectize.min.js"></script>
    <script src="./assets/vendor/libs/select2/select2.js"></script>
    <script src="./assets/vendor/libs/dropzone/dropzone.js"></script>
    <script src="./assets/js/forms-file-upload.js"></script>
    <!-- Main JS -->
    <script src="./assets/js/main.js"></script>
    <script>
        $(document).ready(function() {
            $(".form-select").selectize();
        });
    </script>

</body>

</html>

<!-- beautify ignore:end -->
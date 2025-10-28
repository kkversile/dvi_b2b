<?php

/*
* JACKUS - An In-house Framework for TDS Apps
*
* Author: Touchmark Descience Private Limited. 
* https://touchmarkdes.com
* Version 4.0.1
* Copyright (c) 2010-2023 Touchmark Descience Pvt Ltd
*
*/

include_once('../../jackus.php');

if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) : //CHECK AJAX REQUEST

    if ($_GET['type'] == 'show_form') :

        $ACTIVITY_ID = $_POST['ID'];

        if ($ACTIVITY_ID != '' && $ACTIVITY_ID != 0) :
            $select_activity_query = sqlQUERY_LABEL("SELECT `activity_id`, `activity_title`, `hotspot_id`, `max_allowed_person_count`, `activity_duration`, `activity_description`, `status` FROM `dvi_activity` WHERE `deleted` = '0' and `activity_id`= '$ACTIVITY_ID' ") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
            while ($fetch_activity_data = sqlFETCHARRAY_LABEL($select_activity_query)) :
                $activity_id = $fetch_activity_data['activity_id'];
                $activity_title = $fetch_activity_data['activity_title'];
                $hotspot_id = $fetch_activity_data['hotspot_id'];
                $hotspot_name = getHOTSPOTDETAILS($hotspot_id, 'label');
                $max_allowed_person_count = $fetch_activity_data['max_allowed_person_count'];

                $activity_duration = $fetch_activity_data['activity_duration'];
                $activity_description = $fetch_activity_data['activity_description'];
                $status = $fetch_activity_data['status'];
            endwhile;
            $btn_label = 'Update & Continue';
        else :
            $btn_label = 'Save & Continue';
        endif;

?>

        <!-- Content -->
        <div class="row">
            <div class="col-12">
                <div id="wizard-validation" class="bs-stepper mt-2">
                    <div class="bs-stepper-header border-0 justify-content-start py-2">
                        <div class="step" data-target="#account-details-validation">
                            <a type="button" href="javascript:void(0);" onclick="<?= ($ACTIVITY_ID != "") ? "show_ACTIVITY_BASIC_INFO(" . $ACTIVITY_ID . ");" : "" ?>" class="step-trigger">
                                <span class="bs-stepper-circle  active-stepper">1</span>
                                <span class="bs-stepper-label mt-3 ">
                                    <h5 class="bs-stepper-title">Activity Basic Details</h5>
                                </span>
                            </a>
                        </div>
                        <div class="line">
                            <i class="ti ti-chevron-right"></i>
                        </div>
                        <div class="step" data-target="#account-details-validation">
                            <a type="button" href="javascript:void(0);" onclick="<?= ($ACTIVITY_ID != "") ? "show_ACTIVITY_PRICE_BOOK(" . $ACTIVITY_ID . ");" : "" ?>" class="step-trigger">

                                <span class="bs-stepper-circle  disble-stepper-title">2</span>
                                <span class="bs-stepper-label mt-3 ">
                                    <h5 class="bs-stepper-title disble-stepper-title">Price Book</h5>
                                </span>
                            </a>
                        </div>
                        <div class="line">
                            <i class="ti ti-chevron-right"></i>
                        </div>
                        <div class="step" data-target="#account-details-validation">
                            <a type="button" href="javascript:void(0);" onclick="<?= ($ACTIVITY_ID != "") ? "show_ACTIVITY_FEEDBACK_AND_REVIEW(" . $ACTIVITY_ID . ");" : "" ?>" class="step-trigger">
                                <span class="bs-stepper-circle  disble-stepper-title">3</span>
                                <span class="bs-stepper-label mt-3 ">
                                    <h5 class="bs-stepper-title disble-stepper-title">FeedBack & Review</h5>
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
                    <form class="" id="form_activity_basic_info" method="post" enctype="multipart/form-data" data-parsley-validate>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label" for="modalAddCard">Activity Title<span class=" text-danger"> *</span></label>
                                <div class="form-group">
                                    <input type="text" name="activity_name" id="activity_name" class="form-control" placeholder="Enter Activity Title" value="<?= $activity_title ?>" required />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="hotspot_place">Hotspot Places<span class=" text-danger"> *</span></label>
                                <div class="form-group">
                                    <select id="hotspot_place" name="hotspot_place" class="form-control form-select" required>
                                        <?= getHOTSPOTDETAILS($hotspot_id, 'select'); ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="allowed_person_count">Max Allowed Person Count<span class=" text-danger"> *</span></label>
                                <div class="form-group">
                                    <input type="text" name="max_allowed_person_count" id="max_allowed_person_count" class="form-control" placeholder="" data-parsley-type="number" value="<?= $max_allowed_person_count  ?>" required />
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="duration_activity">Duration<span class=" text-danger"> *</span></label>
                                <div class="form-group">
                                    <input type="text" name="duration_activity" id="duration_activity" class="form-control" placeholder="HH:MM:SS" value="<?= $activity_duration; ?>" required />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="activity_image_upload">Upload Images<span class=" text-danger"> *</span></label>
                                <div class="form-group">
                                    <input type="file" name="activity_image_upload[]" id="activity_image_upload" class="form-control" multiple accept="image/*" onchange="displayImages(this)" <?= ($ACTIVITY_ID != '' && $ACTIVITY_ID != 0) ? "" : "required" ?> />
                                </div>
                            </div>
                            <div class="col-md-12 d-flex">
                                <div id="" class="mb-2 d-flex">

                                    <?php
                                    if ($ACTIVITY_ID != '' && $ACTIVITY_ID != 0) :
                                        $select_gallery_query = sqlQUERY_LABEL("SELECT `activity_image_gallery_details_id`, `activity_id`, `activity_image_gallery_name` FROM `dvi_activity_image_gallery_details` WHERE `deleted`='0' AND `status`='1' AND `activity_id`='$ACTIVITY_ID' ") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());

                                        while ($fetch_gallery_data = sqlFETCHARRAY_LABEL($select_gallery_query)) :
                                            $activity_image_gallery_details_id = $fetch_gallery_data['activity_image_gallery_details_id'];
                                            $activity_image_gallery_name = $fetch_gallery_data['activity_image_gallery_name'];
                                    ?><div style="position: relative;">
                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                <img src="<?= BASEPATH ?>uploads/activity_gallery/<?= $activity_image_gallery_name ?>" width="100" hight="250" />
                                                <span style="position: absolute; top: 5px; right: 5px; cursor: pointer; background-color: #ccc; padding: 3px;" onclick="showACTIVITYIMAGEDELETEMODAL('<?= $activity_image_gallery_details_id ?>')">
                                                    X
                                                </span>
                                            </div>
                                    <?php
                                        endwhile;

                                    endif; ?>

                                </div>
                                <div id="image-preview-container" class="mb-2">
                                </div>
                            </div>
                            <div class="col-md-6 mt-0">
                                <label class="form-label" for="activity_description">Description<span class=" text-danger"> *</span></label>
                                <div class="form-group">
                                    <textarea id="activity_description" name="activity_description" class="form-control" rows="3" placeholder="Enter the Description" required><?= $activity_description ?></textarea>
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

                            <?php
                            //DEFAULT TIME SLOTS
                            $select_default_timeslot_query = sqlQUERY_LABEL("SELECT `activity_time_slot_ID`, `activity_id`, `time_slot_type`, `special_date`, `start_time`, `end_time` FROM `dvi_activity_time_slot_details` WHERE `activity_id`='$ACTIVITY_ID' AND `deleted`='0' AND `time_slot_type`='1' ") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                            if (sqlNUMOFROW_LABEL($select_default_timeslot_query) > 0) :
                                while ($fetch_default_timeslot = sqlFETCHARRAY_LABEL($select_default_timeslot_query)) :
                                    $count++;
                                    $activity_time_slot_ID = $fetch_default_timeslot['activity_time_slot_ID'];
                                    $start_time = $fetch_default_timeslot['start_time'];
                                    $end_time = $fetch_default_timeslot['end_time'];
                            ?>
                                    <div class="row g-2 time-fields-container">
                                        <div class="col-md-3">
                                            <label class="form-label" for="default_activity_start_time">Start Time<span class="text-danger">*</span></label>
                                            <div class="form-group">
                                                <input type="text" name="default_activity_start_time[]" class="default_activity_start_time form-control timepicker" placeholder="Select Start Time" value="<?= $start_time ?>" required />
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label" for="activity_end_time">End Time<span class="text-danger">*</span></label>
                                            <div class="form-group">
                                                <input type="text" name="default_activity_end_time[]" class="default_activity_end_time form-control timepicker" placeholder="Select End Time" value="<?= $end_time ?>" required />
                                            </div>
                                        </div>
                                        <?php if ($count == 1) : ?>
                                            <div class="col-md-6">
                                                <button type="button" class="btn btn-label-primary mt-4" id="addDefaultTime">+Add Default Time</button>
                                            </div>
                                        <?php else : ?>
                                            <div class="col-md-3">'
                                                <button type="button" class="btn btn-label-danger mt-4 delete-time"><i class="ti ti-x ti-xs me-1"></i><span class="align-middle">Delete</span></button>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php
                                endwhile; ?>

                            <?php else : ?>

                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="form-label" for="default_activity_start_time">Start Time<span class="text-danger">*</span></label>
                                        <div class="form-group">
                                            <input type="text" name="default_activity_start_time[]" class="default_activity_start_time form-control timepicker" placeholder="Select Start Time" required />
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" for="activity_end_time">End Time<span class="text-danger">*</span></label>
                                        <div class="form-group">
                                            <input type="text" name="default_activity_end_time[]" class="default_activity_end_time form-control timepicker" placeholder="Select End Time" required />
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <button type="button" class="btn btn-label-primary mt-4 add_default_time_slots_btn">+Add Default Time</button>
                                    </div>
                                    <span class="defaulttimeslot-fields-container"></span>
                                </div>

                            <?php endif; ?>

                        </div>

                        <?php
                        //SPECIAL DATE TIME SLOTS
                        $select_default_timeslot_query = sqlQUERY_LABEL("SELECT `activity_time_slot_ID`, `activity_id`, `time_slot_type`, `special_date`, `start_time`, `end_time` FROM `dvi_activity_time_slot_details` WHERE `activity_id`='$ACTIVITY_ID' AND `deleted`='0' AND `time_slot_type`='2' ") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                        if (sqlNUMOFROW_LABEL($select_default_timeslot_query) > 0) :
                        ?>
                            <div class="row g-3 mt-2" id="specialDayFieldsContainer">
                                <h5 class="text-primary mb-0">Special Available Time</h5>
                                <div class="col-md-12 d-flex justify-content-between">
                                    <div>
                                        <label class="form-label" for="vendor_state">Special Day ?</label>
                                        <div class="form-group">
                                            <input class="form-check-input" type="checkbox" value="1" id="customCheckTemp3" name="special_day" onchange="toggleTimeInputs()" checked>
                                        </div>
                                    </div>
                                    <div id="addDaysButtonContainer">
                                        <button type="button" class="btn btn-label-primary" onclick="showAdditionalFields()">+ Add Days</button>
                                    </div>
                                </div>

                                <?php
                                while ($fetch_default_timeslot = sqlFETCHARRAY_LABEL($select_default_timeslot_query)) :
                                    $count1++;
                                    $activity_time_slot_ID = $fetch_default_timeslot['activity_time_slot_ID'];
                                    $start_time = $fetch_default_timeslot['start_time'];
                                    $end_time = $fetch_default_timeslot['end_time'];
                                    //$special_date = $fetch_default_timeslot['special_date'];
                                    $special_date = date('d-m-Y', strtotime($fetch_default_timeslot['special_date'])); ?>

                                    <div class="row g-2 specialday-fields-container" id="specialday_timeslot_div_<?= $count1 ?>">
                                        <div class="col-md-3 position-relative" id="specialday_date">
                                            <?php if ($prev_date != $special_date) : ?>
                                                <label class="form-label" for="specialday_date_input">Date<span class=" text-danger"> *</span></label>
                                                <div class="form-group">

                                                    <input type="text" name="specialday_date_input[]" class="specialday_date_input form-control" placeholder="Enter Date" value="<?= $special_date ?>" />
                                                </div>
                                            <?php else : ?>
                                                <input type="hidden" name="specialday_date_input[]" value="" />
                                            <?php endif; ?>
                                        </div>

                                        <div class="col-md-2 position-relative" id="startInputWrapper">
                                            <label class="form-label" for="Specialday_start_time">Start Time<span class=" text-danger"> *</span></label>
                                            <div class="form-group">
                                                <input type="text" name="specialday_start_time[]" class="specialday_start_time form-control" placeholder="Enter Start Time" value="<?= $start_time ?>" />
                                            </div>
                                        </div>
                                        <div class="col-md-2 position-relative" id="endInputWrapper">
                                            <label class="form-label" for="specialday_end_time">End Time<span class=" text-danger"> *</span></label>
                                            <div class="form-group">
                                                <input type="text" name="specialday_end_time[]" class="specialday_end_time form-control" placeholder="Enter End Time" value="<?= $end_time ?>" />
                                            </div>
                                        </div>
                                        <?php if ($prev_date != $special_date) : ?>
                                            <div class="col-md-5" id="addspecialday">
                                                <button type="button" class="btn btn-label-primary mt-4" id="addSpecialDay_timeslots" value="<?= $count1 ?>">+Add Time slots</button>
                                            </div>
                                        <?php else : ?>
                                            <div class="col-md-2">
                                                <button type="button" class="btn btn-label-danger mt-4 delete-specialday"><i class="ti ti-x ti-xs me-1"></i><span class="align-middle">Delete</span></button>
                                            </div>
                                            <div class="col-md-3">
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                <?php
                                    $prev_date = $special_date;
                                endwhile; ?>

                            </div>

                        <?php else : ?>

                            <div class="row g-3 mt-2">
                                <div class="row g-3 mb-2">
                                    <h5 class="text-primary mb-0">Special Day Available Time</h5>
                                    <div class="col-md-12 d-flex justify-content-between">
                                        <div>
                                            <label class="form-label" for="special_day_availability">Special Day?</label>
                                            <div class="form-group">
                                                <input class="form-check-input" type="checkbox" value="1" id="special_day_availability" name="special_day_availability">
                                            </div>
                                        </div>
                                        <div id="show_add_days" class="d-none">
                                            <button type="button" class="btn btn-label-primary add_days_btn">+ Add Days</button>
                                        </div>
                                    </div>
                                </div>
                                <span class="specialday-fields-container"></span>
                            </div>

                        <?php endif; ?>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="activitydetails.php" type="button" class="btn btn-label-github waves-effect ps-3"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-narrow-left me-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M5 12l14 0"></path>
                                    <path d="M5 12l4 4"></path>
                                    <path d="M5 12l4 -4"></path>
                                </svg>Back</a>
                            <button type="submit" class="btn btn-primary waves-effect waves-light pe-3"><?= $btn_label ?><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-narrow-right ms-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M5 12l14 0"></path>
                                    <path d="M15 16l4 -4"></path>
                                    <path d="M15 8l4 4"></path>
                                </svg></button>
                        </div>
                        <input type="hidden" name="hidden_activity_ID" value="<?= $ACTIVITY_ID ?>" />
                    </form>
                </div>
            </div>
        </div>
        <!-- / Content -->

        <div class="modal fade" id="showACTIVITYIMAGEDELETEMODAL" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content receiving-delete-form-activity-image">
                </div>
            </div>
        </div>

        <script src="assets/js/parsley.min.js"></script>
        <script src="assets/js/selectize/selectize.min.js"></script>
        <script>
            $(document).ready(function() {

                $("#hotspot_place").selectize();

                $('#special_day_availability').change(function() {
                    var isChecked = $(this).is(':checked');
                    // Check the result
                    if (isChecked) {
                        $('#show_add_days').removeClass('d-none');
                    } else {
                        $('#show_add_days').addClass('d-none');
                    }
                });

                // Handle click on "Add Days" button
                $('.add_days_btn').on('click', function() {
                    // Clone the template row
                    var newRow = `<div class="row mb-3">
                                        <div class="col-md-3 position-relative specialday-date">
                                            <label class="form-label" for="specialday_date_input">Date<span class="text-danger"> *</span></label>
                                            <div class="form-group">
                                                <input type="text" name="specialday_date_input[]" class="specialday_date_input form-control" placeholder="Enter Date" />
                                            </div>
                                        </div>
                                        <div class="col-md-2 position-relative specialday-start-time">
                                            <label class="form-label" for="specialday_start_time">Start Time<span class="text-danger"> *</span></label>
                                            <div class="form-group">
                                                <input type="text" name="specialday_start_time[]" class="specialday_start_time form-control" placeholder="Enter Start Time" />
                                            </div>
                                        </div>
                                        <div class="col-md-2 position-relative specialday-end-time">
                                            <label class="form-label" for="specialday_end_time">End Time<span class="text-danger"> *</span></label>
                                            <div class="form-group">
                                                <input type="text" name="specialday_end_time[]" class="specialday_end_time form-control" placeholder="Enter End Time" />
                                            </div>
                                        </div>
                                        <div class="col-md-3" id="show_add_specialday_time_slot">
                                            <button type="button" class="btn btn-label-primary mt-4 add_special_day_time_slots_btn"">+ Add Time slots</button>
                                        </div>
                                        <span class="show_add_more_slots"></span>
                                    </div>`;

                    // Append the cloned row to the container
                    $('.specialday-fields-container').append(newRow);
                });

                $(document).on('click', '.add_special_day_time_slots_btn', function() {
                    var timeslotset = `<div class="row mt-3">
                                        <div class="col-md-3 position-relative"></div>
                                        <div class="col-md-2 position-relative specialday-start-time">
                                            <label class="form-label" for="specialday_start_time">Start Time<span class="text-danger"> *</span></label>
                                            <div class="form-group">
                                                <input type="text" name="specialday_start_time[]" class="specialday_start_time form-control" placeholder="Enter Start Time" />
                                            </div>
                                        </div>
                                        <div class="col-md-2 position-relative specialday-end-time">
                                            <label class="form-label" for="specialday_end_time">End Time<span class="text-danger"> *</span></label>
                                            <div class="form-group">
                                                <input type="text" name="specialday_end_time[]" class="specialday_end_time form-control" placeholder="Enter End Time" />
                                            </div>
                                        </div>
                                        <div class="col-md-2 position-relative specialday-end-time">
                                            <label class="form-label" for="specialday_end_time">Remove</label>
                                            <div class="form-group">
                                                <button class="btn btn-md btn-danger remove_special_day_time_slot_btn">X</button>
                                            </div>
                                        </div>
                                    </div>`;

                    // Append the new row to the nearest .show_add_more_slots element
                    $(this).closest('.row').find('.show_add_more_slots').append(timeslotset);
                });

                // Handle click on "Remove" button
                $(document).on('click', '.remove_special_day_time_slot_btn', function() {
                    // Remove the parent row when the button is clicked
                    $(this).closest('.row').remove();
                });

                $(document).on('click', '.add_default_time_slots_btn', function() {
                    var timeslotset = `<div class="row mt-3">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label class="form-label" for="default_activity_start_time">Start Time<span class="text-danger">*</span></label>
                                            <div class="form-group">
                                                <input type="text" name="default_activity_start_time[]" class="default_activity_start_time form-control timepicker" placeholder="Select Start Time" required />
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label" for="activity_end_time">End Time<span class="text-danger">*</span></label>
                                            <div class="form-group">
                                                <input type="text" name="default_activity_end_time[]" class="default_activity_end_time form-control timepicker" placeholder="Select End Time" required />
                                            </div>
                                        </div>
                                        <div class="col-md-2 position-relative specialday-end-time">
                                            <label class="form-label" for="defaultday_remove_btn">Remove</label>
                                            <div class="form-group">
                                                <button class="btn btn-md btn-danger remove_default_time_slot_btn">X</button>
                                            </div>
                                        </div>
                                    </div>`;

                    // Append the new row to the nearest .show_add_more_slots element
                    $(this).closest('.row').find('.defaulttimeslot-fields-container').append(timeslotset);
                });

                // Handle click on "Remove" button
                $(document).on('click', '.remove_default_time_slot_btn', function() {
                    // Remove the parent row when the button is clicked
                    $(this).closest('.row').remove();
                });

                //AJAX FORM SUBMIT
                $("#form_activity_basic_info").submit(function(event) {
                    var form = $('#form_activity_basic_info')[0];
                    var data = new FormData(form);
                    // $(this).find("button[id='submit_itinerary_basic_info_btn']").prop('disabled', true);
                    $.ajax({
                        type: "post",
                        url: 'engine/ajax/__ajax_manage_activity.php?type=activity_basic_info',
                        data: data,
                        processData: false,
                        contentType: false,
                        cache: false,
                        timeout: 80000,
                        dataType: 'json',
                        encode: true,
                    }).done(function(response) {

                        if (!response.success) {
                            //NOT SUCCESS RESPONSE
                            if (response.errors.activity_image_required) {
                                TOAST_NOTIFICATION('error', 'Activity image is Required', 'Error !!!', '', '', '', '', '', '', '', '', '');
                            } else if (response.errors.activity_name_required) {
                                TOAST_NOTIFICATION('error', 'Activity Name is Required', 'Error !!!', '', '', '', '', '', '', '', '', '');
                            } else if (response.errors.hotspot_place_required) {
                                TOAST_NOTIFICATION('error', 'Hotspot is Required', 'Error !!!', '', '', '', '', '', '', '', '', '');
                            } else if (response.errors.max_allowed_person_count_required) {
                                TOAST_NOTIFICATION('error', 'Maximum Allowed Person count is Required', 'Error !!!', '', '', '', '', '', '', '', '', '');
                            } else if (response.errors.children_fare_required) {
                                TOAST_NOTIFICATION('error', 'Children fare is Required', 'Error !!!', '', '', '', '', '', '', '', '', '');
                            } else if (response.errors.adult_fare_required) {
                                TOAST_NOTIFICATION('error', 'Adult fare is Required', 'Error !!!', '', '', '', '', '', '', '', '', '');
                            } else if (response.errors.infant_fare_required) {
                                TOAST_NOTIFICATION('error', 'Infant fare is Required', 'Error !!!', '', '', '', '', '', '', '', '', '');
                            }
                        } else {
                            //SUCCESS RESPOSNE

                            if (response.i_result == true) {
                                //TOAST_NOTIFICATION('success', 'Activity Basic Details Created Successfully', 'Success !!!', '', '', '', '', '', '', '', '', '');
                                window.location.href = response.redirect_URL;
                            } else if (response.u_result == true) {
                                //RESULT SUCCESS
                                //TOAST_NOTIFICATION('success', 'Activity Basic Details Updated', 'Success !!!', '', '', '', '', '', '', '', '', '');
                                window.location.href = response.redirect_URL;
                            } else if (response.i_result == false) {
                                //RESULT FAILED
                                TOAST_NOTIFICATION('error', 'Unable to Add Activity  Basic Details', 'Error !!!', '', '', '', '', '', '', '', '', '');
                            } else if (response.u_result == false) {
                                //RESULT FAILED
                                TOAST_NOTIFICATION('error', 'Unable to Update Activity  Basic Details', 'Error !!!', '', '', '', '', '', '', '', '', '');
                            }

                        }
                        if (response == "OK") {
                            return true;
                        } else {
                            return false;
                        }
                    });
                    event.preventDefault();
                });


            });

            //SHOW DELETE IMAGE POPUP
            function showACTIVITYIMAGEDELETEMODAL(ID) {
                $('.receiving-delete-form-activity-image').load('engine/ajax/__ajax_manage_activity.php?type=activity_image_delete&ID=' + ID, function() {
                    const container = document.getElementById("showACTIVITYIMAGEDELETEMODAL");
                    const modal = new bootstrap.Modal(container);
                    modal.show();
                });
            }

            //CONFIRM DELETE POPUP
            function confirmACTIVITYIMAGEDELETE(ID) {
                $.ajax({
                    type: "POST",
                    url: "engine/ajax/__ajax_manage_activity.php?type=confirm_activity_image_delete",
                    data: {
                        _ID: ID
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.result == true) {

                            $('#showACTIVITYIMAGEDELETEMODAL').modal('hide');
                            TOAST_NOTIFICATION('success', 'Deleted Successfully', 'Success !!!', '', '', '', '', '', '', '', '', '');
                        } else {
                            TOAST_NOTIFICATION('error', 'Unable to delete the Rating', 'Error !!!', '', '', '', '', '', '', '', '', '');
                        }
                    }
                });
            }

            function show_ACTIVITY_BASIC_INFO(ACTIVITY_ID = "") {
                $.ajax({
                    type: 'post',
                    url: 'engine/ajax/__ajax_activity_basicinfo.php?type=show_form',
                    data: {
                        ID: ACTIVITY_ID,
                        //TYPE: TYPE
                    },
                    success: function(response) {
                        $('#showACTIVITYLIST').html('');
                        $('#showACTIVITYBASICINFO').html(response);
                        $('#showACTIVITYPRICEBOOK').html('');

                    }
                });
            }

            function show_ACTIVITY_PRICE_BOOK(ACTIVITY_ID = "") {
                $.ajax({
                    type: 'post',
                    url: 'engine/ajax/__ajax_activity_price_book.php?type=show_form',
                    data: {
                        ID: ACTIVITY_ID,
                        //TYPE: TYPE
                    },
                    success: function(response) {
                        $('#showACTIVITYLIST').html('');
                        $('#showACTIVITYBASICINFO').html('');
                        $('#showACTIVITYPRICEBOOK').html(response);
                    }
                });
            }

            function show_ACTIVITY_FEEDBACK_AND_REVIEW(ACTIVITY_ID = "") {

                $.ajax({
                    type: 'post',
                    url: 'engine/ajax/__ajax_activity_feedbackandreview.php?type=show_form',
                    data: {
                        ID: ACTIVITY_ID,
                        //TYPE: TYPE
                    },
                    success: function(response) {
                        $('#showACTIVITYLIST').html('');
                        $('#showACTIVITYBASICINFO').html('');
                        $('#showACTIVITYPRICEBOOK').html('');
                        $('#showACTIVITYFEEDBACKANDREVIEW').html(response);
                    }
                });
            }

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
        </script>
<?php
    endif;
endif;
?>
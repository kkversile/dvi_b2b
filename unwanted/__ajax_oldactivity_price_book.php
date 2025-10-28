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
    $TYPE = $_POST['TYPE'];
    $HOTSPOT_ID = getACTIVITYDETAILS($ACTIVITY_ID, 'get_activity_hotspot_id');

    if ($ACTIVITY_ID) :
      $activity_basic_info_url = 'activitydetails.php?route=' . $TYPE . '&formtype=activity_basic_info&id=' . $ACTIVITY_ID;
      $activity_pricebook_url = 'activitydetails.php?route=' . $TYPE . '&formtype=activity_price_book&id=' . $ACTIVITY_ID;
      $activity_feedback_review_url = 'activitydetails.php?route=' . $TYPE . '&formtype=activity_feedback_review&id=' . $ACTIVITY_ID;
      $activity_preview_url = 'activitydetails.php?route=' . $TYPE . '&formtype=preview&id=' . $ACTIVITY_ID;
    else :
      $activity_basic_info_url = 'javascript:void:;';
      $activity_pricebook_url = 'javascript:void:;';
      $activity_feedback_review_url = 'javascript:void:;';
      $activity_preview_url = 'javascript:void:;';
    endif;
?>
    <!-- Content -->
    <div class="row">
      <div class="col-12">
        <div id="wizard-validation" class="bs-stepper mt-2">
          <div class="bs-stepper-header border-0 justify-content-center py-2">
            <div class="step" data-target="#account-details-validation">
              <a href="<?= $activity_basic_info_url; ?>" class="step-trigger">
                <span class="bs-stepper-circle disble-stepper-title">1</span>
                <span class="bs-stepper-label mt-3 ">
                  <h5 class="bs-stepper-title disble-stepper-title">Activity Basic Details</h5>
                </span>
              </a>
            </div>
            <div class="line">
              <i class="ti ti-chevron-right"></i>
            </div>
            <div class="step" data-target="#account-details-validation">
              <a href="<?= $activity_pricebook_url; ?>" class="step-trigger">
                <span class="bs-stepper-circle active-stepper">2</span>
                <span class="bs-stepper-label mt-3 ">
                  <h5 class="bs-stepper-title">Old Price Book</h5>
                  <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                </span>
              </a>
            </div>
            <div class="line">
              <i class="ti ti-chevron-right"></i>
            </div>
            <div class="step" data-target="#account-details-validation">
              <a href="<?= $activity_feedback_review_url; ?>" class="step-trigger">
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
              <a href="<?= $activity_preview_url; ?>" class="step-trigger">
                <span class="bs-stepper-circle  disble-stepper-title">4</span>
                <span class="bs-stepper-label mt-3 ">
                  <h5 class="bs-stepper-title disble-stepper-title">Preview</h5>

                  <!-- <span class="bs-stepper-subtitle">Setup Account Details</span> -->
                </span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- <form class="" id="form_activity_pricebook" method="post" data-parsley-validate>
        <div class="row mt-3">
          <div class="col-12">
            <div class="card app-calendar-wrapper p-4">
              <div class="row g-3">
                <div class="col-md-2">
                  <label class="form-label" for="price_type">Price For<span class=" text-danger"> *</span></label>
                  <div class="form-group">
                    <select id="price_type" name="price_type" class="form-control form-select" required>
                      <?= getPRICETYPE('', 'select'); ?>
                    </select>
                  </div>
                </div>
                <div class="col-md-2">
                  <label class="form-label " for="year">Year<span class=" text-danger"> *</span></label>
                  <div class="form-group">
                    <input type="text" class="form-control" placeholder="Choose year" name="year" id="year" required autocomplete="off" />
                  </div>
                </div>
                <div class="col-md-2">
                  <label class="form-label " for="month">Month<span class=" text-danger"> *</span></label>
                  <select id="month" name="month" required class="form-select form-control">
                    <?= getMONTHS_LIST($month_id, 'select'); ?>
                  </select>
                </div>
                <div class="col-md-2">
                  <label class="form-label" for="price">Price ₹</label>
                  <input type="text" id="price" name="price" required class="form-control" placeholder="Enter Price" autocomplete="off">
                </div>
                <div class="col-md-2">
                  <label for="selectstartdate" class="form-label">Start Date</label>
                  <input type="text" class="form-control show_datepicker" placeholder="DD/MM/YYYY" id="selectstartdate" name="selectstartdate" required />
                </div>
                <div class="col-md-2">
                  <label for="selectenddate" class="form-label">End Date</label>
                  <input type="text" class="form-control show_datepicker" placeholder="DD/MM/YYYY" id="selectenddate" name="selectenddate" required />
                </div>
                <div class="d-flex justify-content-between">
                  <div>
                    <?php if ($ACTIVITY_ID != '' && $ACTIVITY_ID != 0) : ?>
                      <a href="activitydetails.php?route=edit&formtype=activity_basic_info&id=<?= $ACTIVITY_ID; ?>" class="btn btn-secondary">Back
                      </a>
                    <?php else : ?>
                      <a href="activitydetails.php?route=add&formtype=activity_basic_info" class="btn btn-secondary">Back
                      </a>
                    <?php endif; ?>
                  </div>

                  <div>
                    <div> <button type="submit" class="btn btn-primary waves-effect waves-light pe-3">Submit</button></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <input type="hidden" name="hidden_activity_ID" value="<?= $ACTIVITY_ID ?>" />
      </form> -->

    <form class="" id="form_activity_pricebook" method="post" data-parsley-validate>
      <input type="hidden" name="hidden_activity_ID" value="<?= $ACTIVITY_ID ?>">
      <input type="hidden" name="hotspot" value="<?= $HOTSPOT_ID ?>">

      <div class="row mt-3">
        <div class="col-12">
          <div class="card app-calendar-wrapper p-4">
            <div class="row g-3">

              <div class="col-3">
                <label class="form-label" for="nationality">Nationality<span class=" text-danger"> *</span></label>
                <div class="form-group">
                  <select id="price_type" name="nationality" class="form-control form-select" required onchange="toggleActivityPrice()">
                    <option value="0">Choose Nationality</option>
                    <option value="1">Indian</option>
                    <option value="2">Non-Indian</option>
                    <option value="3">Both</option>
                  </select>
                </div>
              </div>
              <div class="col-3">
                <label for="selectstartdate" class="form-label">Start Date</label>
                <input type="text" class="form-control show_datepicker" placeholder="DD/MM/YYYY" id="selectstartdate" name="selectstartdate" required />
              </div>
              <div class="col-3">
                <label for="selectenddate" class="form-label">End Date</label>
                <input type="text" class="form-control show_datepicker" placeholder="DD/MM/YYYY" id="selectenddate" name="selectenddate" required />
              </div>
              <div class="col-12" id="activity_price" style="display: none;">
                <h5 class="">Activity Cost Details</h5>
                <div class="row">
                  <div class="col-4" id="india_person" style="display: none;">
                    <table class="table table-bordered ">
                      <thead>
                        <tr>
                          <th>Person</th>
                          <th>Price (₹)</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>
                            <h6 class="mb-3 text-primary">Adult</h6>
                            <h6 class="mb-3 text-primary">Children</h6>
                            <h6 class="mb-2 text-primary">Infant</span></h6>
                          </td>
                          <td>
                            <input type="text" id="adult_cost" name="adult_cost" required="" class="form-control w-px-150 py-1 mb-1" placeholder="Enter Price" value="0">
                            <input type="text" id="child_cost" name="child_cost" required="" class="form-control w-px-150 py-1 mb-1" placeholder="Enter Price" value="0">
                            <input type="text" id="infant_cost" name="infant_cost" required="" class="form-control w-px-150 py-1 mb-1" placeholder="Enter Price" value="0">
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <div class="col-4" id="foreign_person" style="display: none;">
                    <table class="table table-bordered ">
                      <thead>
                        <tr>
                          <th>Person</th>
                          <th>Price (₹)</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>
                            <h6 class="mb-3 text-primary">Foreign Adult</h6>
                            <h6 class="mb-3 text-primary">Foreign Children</h6>
                            <h6 class="mb-2 text-primary">Foreign Infant</span></h6>
                          </td>
                          <td>
                            <input type="text" id="foreign_adult_cost" name="foreign_adult_cost" required="" class="form-control w-px-150 py-1 mb-1" placeholder="Enter Price" value="0">
                            <input type="text" id="foreign_child_cost" name="foreign_child_cost" required="" class="form-control w-px-150 py-1 mb-1" placeholder="Enter Price" value="0">
                            <input type="text" id="foreign_infant_cost" name="foreign_infant_cost" required="" class="form-control w-px-150 py-1 mb-1" placeholder="Enter Price" value="0">
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <div class="col-12 d-flex justify-content-end">
                <div>
                  <button type="submit" id="btn_frm_submit" class="btn btn-primary waves-effect waves-light pe-3 mt-4">Submit<?= $btn_label ?></button>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </form>
    <!-- / Content -->

    <link rel="stylesheet" href="assets/css/bootstrap-datepicker3.css" />
    <!-- Page JS -->
    <script src="assets/js/bootstrap-datepicker.js"></script>
    <script src="assets/js/bootstrap-datepicker.min.js"></script>
    <script src="assets/js/parsley.min.js"></script>
    <script src="assets/js/selectize/selectize.min.js"></script>
    <script>
      $(document).ready(function() {
        $('select').selectize();


        var startDatePicker = flatpickr("#selectstartdate", {
          dateFormat: "d-m-Y",
          onChange: function(selectedDates, dateStr, instance) {
            endDatePicker.set("minDate", dateStr);
          }
        });

        var endDatePicker = flatpickr("#selectenddate", {
          dateFormat: "d-m-Y"
        });

        //AJAX FORM SUBMIT
        $("#form_activity_pricebook").submit(function(event) {
          var form = $('#form_activity_pricebook')[0];
          var data = new FormData(form);
          $(this).find("button[id='btn_frm_submit']").prop('disabled', true);
          $.ajax({
            type: "post",
            url: 'engine/ajax/__ajax_manage_activity.php?type=activity_pricebook',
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
              if (response.errors.price_type_required) {
                TOAST_NOTIFICATION('error', 'Price For is Required', 'Error !!!', '', '', '', '', '', '', '', '', '');
              } else if (response.errors.year_required) {
                TOAST_NOTIFICATION('error', 'Year is Required', 'Error !!!', '', '', '', '', '', '', '', '', '');
              } else if (response.errors.month_required) {
                TOAST_NOTIFICATION('error', 'Month is Required', 'Error !!!', '', '', '', '', '', '', '', '', '');
              } else if (response.errors.selectstartdate_required) {
                TOAST_NOTIFICATION('error', 'Start date is Required', 'Error !!!', '', '', '', '', '', '', '', '', '');
              } else if (response.errors.selectenddate_required) {
                TOAST_NOTIFICATION('error', 'End Date is Required', 'Error !!!', '', '', '', '', '', '', '', '', '');
              }
            } else {
              //SUCCESS RESPOSNE

              if (response.i_result == true) {
                TOAST_NOTIFICATION('success', 'Activity Pricebook Created Successfully', 'Success !!!', '', '', '', '', '', '', '', '', '');
                // window.location.href = response.redirect_URL;
                setTimeout(function() {
                  location.reload();
                }, 1000);
                show_ACTIVITY_PRICE_BOOK(response.activity_id);

              } else if (response.u_result == true) {
                //RESULT SUCCESS
                TOAST_NOTIFICATION('success', 'Activity Pricebook Updated', 'Success !!!', '', '', '', '', '', '', '', '', '');
                setTimeout(function() {
                  location.reload();
                }, 1000);
                show_ACTIVITY_PRICE_BOOK(response.activity_id);
                // location.reload();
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

      function toggleActivityPrice() {
        var priceType = document.getElementById('price_type').value;
        var activityPrice = document.getElementById('activity_price');
        var indiaPerson = document.getElementById('india_person');
        var foreignPerson = document.getElementById('foreign_person');

        // Hide all sections
        activityPrice.style.display = 'none';
        indiaPerson.style.display = 'none';
        foreignPerson.style.display = 'none';

        // Show sections based on selected option
        if (priceType == '1') { // Indian
          indiaPerson.style.display = 'block';
        } else if (priceType == '2') { // Non-Indian
          foreignPerson.style.display = 'block';
        } else if (priceType == '3') { // Both
          indiaPerson.style.display = 'block';
          foreignPerson.style.display = 'block';
        }

        // Show activity price section if any option other than default is selected
        if (priceType != '') {
          activityPrice.style.display = 'block';
        }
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
            $('#showACTIVITYFEEDBACKANDREVIEW').html('');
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
            $('#showACTIVITYFEEDBACKANDREVIEW').html('');
            $('#showACTIVITYPRICEBOOK').html(response);
          }
        });
      }

      function getACTIVITY_DETAILS() {

        var activity_selectize = $("#activity")[0].selectize;
        var hotspot_id = $("#hotspot").val();
        $.ajax({
          url: 'engine/ajax/__ajax_get_hotspot_activities.php?type=activity_selectize',
          type: "POST",
          data: {
            hotspot_id: hotspot_id
          },
          success: function(response) {
            // Append the response to the dropdown.

            activity_selectize.clear();
            activity_selectize.clearOptions();
            activity_selectize.addOption(response);
            activity_selectize.setValue(response[0].value);
          }
        });
      }
    </script>
<?php
  endif;
endif;
?>
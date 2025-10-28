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
  if ($_GET['type'] == 'guide_pricebook') :

    $guide_ID = $_POST['ID'];
    $TYPE = $_POST['TYPE'];


    if ($guide_ID != '' && $guide_ID != 0) :
      $basic_info_url = 'guide.php?route=' . $TYPE . '&formtype=basic_info&id=' . $guide_ID;
      $guide_pricebook_url = 'guide.php?route=' . $TYPE . '&formtype=guide_pricebook&id=' . $guide_ID;
      $guide_feedback_url = 'guide.php?route=' . $TYPE . '&formtype=guide_feedback&id=' . $guide_ID;
      $preview_url = 'guide.php?route=' . $TYPE . '&formtype=guide_preview&id=' . $guide_ID;
    else :
      $basic_info_url = 'javascript:void:;';
      $guide_pricebook_url = 'javascript:void:;';
      $guide_feedback_url = 'javascript:void:;';
      $preview_url = 'javascript:void:;';
    endif;

?>
    <!-- Content -->

    <div class="row">
      <div class="col-12">
        <div id="wizard-validation" class="bs-stepper mt-2">
          <div class="bs-stepper-header border-0 justify-content-center py-2">
            <div class="step" data-target="#account-details-validation">
              <a type="button" href="<?= $basic_info_url; ?>" class="step-trigger">
                <span class="bs-stepper-circle disble-stepper-title">1</span>
                <span class="bs-stepper-label mt-3 ">
                  <h5 class="bs-stepper-title disble-stepper-title">Guide Basic Info</h5>
                </span>
              </a>
            </div>
            <div class="line">
              <i class="ti ti-chevron-right"></i>
            </div>
            <div class="step" data-target="#account-details-validation">
              <a type="button" href="<?= $guide_pricebook_url; ?>" class="step-trigger">
                <span class="bs-stepper-circle  active-stepper">2</span>
                <span class="bs-stepper-label mt-3 ">
                  <h5 class="bs-stepper-title">Old Pricebook</h5>
                </span>
              </a>
            </div>
            <div class="line">
              <i class="ti ti-chevron-right"></i>
            </div>
            <div class="step" data-target="#account-details-validation">
              <a type="button" href="<?= $guide_feedback_url; ?>" class="step-trigger">
                <span class="bs-stepper-circle  disble-stepper-title">3</span>
                <span class="bs-stepper-label mt-3 ">
                  <h5 class="bs-stepper-title disble-stepper-title">FeedBack & Review</h5>
                </span>
              </a>
            </div>
            <div class="line">
              <i class="ti ti-chevron-right"></i>
            </div>
            <div class="step" data-target="#account-details-validation">
              <a type="button" href="<?= $preview_url; ?>" class="step-trigger">
                <span class="bs-stepper-circle  disble-stepper-title">4</span>
                <span class="bs-stepper-label mt-3 ">
                  <h5 class="bs-stepper-title disble-stepper-title">Guide Preview</h5>
                </span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <form class="" id="form_guide_pricebook" method="post" data-parsley-validate>
      <input type="hidden" name="hidden_guide_ID" value="<?= $guide_ID ?>" />
      <div class="row mt-3">
        <div class="col-12">
          <div class="card app-calendar-wrapper p-4">
            <div class="row g-3">

              <div class="col-3">
                <label for="selectstartdate" class="form-label">Start Date</label>
                <input type="text" class="form-control show_datepicker" placeholder="DD/MM/YYYY" id="selectstartdate" name="selectstartdate" required />
              </div>
              <div class="col-3">
                <label for="selectenddate" class="form-label">End Date</label>
                <input type="text" class="form-control show_datepicker" placeholder="DD/MM/YYYY" id="selectenddate" name="selectenddate" required />
              </div>

              <div class="col-12" id="guideDetailsWrapper">
                <div class="mt-3" id="cost_type_local">
                  <h5 class="">Guide Cost Details</h5>
                  <div class="row">
                    <div class="col-8">
                      <table class="table table-bordered ">
                        <thead>
                          <tr>
                            <th>Pax Count</th>
                            <th>Slot Type</th>
                            <th>Price (₹)</th>
                          </tr>
                        </thead>
                        <tbody>

                          <tr>
                            <td>
                              <h6 class="m-0"><span class="text-primary">1-5</span> Pax </h6>
                              <input type="hidden" name="pax_type[]" value="1">
                            </td>
                            <td>
                              <h6 class="mb-3">Slot 1: <span class="text-primary">8 AM to 1 PM</span></h6>
                              <h6 class="mb-3">Slot 2: <span class="text-primary">1 AM to 6 PM</span></h6>
                              <h6 class="mb-2">Slot 3: <span class="text-primary">6 PM to 9 PM</span></h6>
                              <input type="hidden" name="pax_slot_type[]" value="1">
                              <input type="hidden" name="pax_slot_type[]" value="2">
                              <input type="hidden" name="pax_slot_type[]" value="3">
                            </td>
                            <td>
                              <input type="text" id="guide_price_pax_1-5" name="pax1_slot_price[]" required="" class="form-control w-px-150 py-1 mb-1" placeholder="Enter Price" value="0">
                              <input type="text" id="guide_price_pax_1-5" name="pax1_slot_price[]" required="" class="form-control w-px-150 py-1 mb-1" placeholder="Enter Price" value="0">
                              <input type="text" id="guide_price_pax_1-5" name="pax1_slot_price[]" required="" class="form-control w-px-150 py-1 mb-1" placeholder="Enter Price" value="0">
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <h6 class="m-0"><span class="text-primary">6-14</span> Pax</h6>
                              <input type="hidden" name="pax_type[]" value="2">
                            </td>
                            <td>
                              <h6 class="mb-3">Slot 1: <span class="text-primary">8 AM to 1 PM</span></h6>
                              <h6 class="mb-3">Slot 2: <span class="text-primary">1 AM to 6 PM</span></h6>
                              <h6 class="mb-2">Slot 3: <span class="text-primary">6 PM to 9 PM</span></h6>
                            </td>
                            <td>
                              <input type="text" id="guide_price_pax_1-5" name="pax2_slot_price[]" required="" class="form-control w-px-150 py-1 mb-1" placeholder="Enter Price" value="0">
                              <input type="text" id="guide_price_pax_1-5" name="pax2_slot_price[]" required="" class="form-control w-px-150 py-1 mb-1" placeholder="Enter Price" value="0">
                              <input type="text" id="guide_price_pax_1-5" name="pax2_slot_price[]" required="" class="form-control w-px-150 py-1 mb-1" placeholder="Enter Price" value="0">
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <h6 class="m-0"><span class="text-primary">15-40</span> Pax</h6>
                              <input type="hidden" name="pax_type[]" value="3">
                            </td>
                            <td>
                              <h6 class="mb-3">Slot 1: <span class="text-primary">8 AM to 1 PM</span></h6>
                              <h6 class="mb-3">Slot 2: <span class="text-primary">1 AM to 6 PM</span></h6>
                              <h6 class="mb-2">Slot 3: <span class="text-primary">6 PM to 9 PM</span></h6>
                            </td>
                            <td>
                              <input type="text" id="guide_price_pax_1-5" name="pax3_slot_price[]" required="" class="form-control w-px-150 py-1 mb-1" placeholder="Enter Price" value="0">
                              <input type="text" id="guide_price_pax_1-5" name="pax3_slot_price[]" required="" class="form-control w-px-150 py-1 mb-1" placeholder="Enter Price" value="0">
                              <input type="text" id="guide_price_pax_1-5" name="pax3_slot_price[]" required="" class="form-control w-px-150 py-1 mb-1" placeholder="Enter Price" value="0">
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-12 d-flex justify-content-between pt-1">
                <div>
                  <?php if ($guide_ID != '' && $guide_ID != 0) : ?>
                    <a href="guide.php?route=add&formtype=basic_info&id=<?= $guide_ID; ?>" class="btn btn-secondary">Back
                    </a>
                  <?php else : ?>
                    <a href="guide.php?route=add&formtype=basic_info" class="btn btn-secondary">Back
                    </a>
                  <?php endif; ?>
                </div>
                <div>
                  <button type="submit" id="btn_guide_submit" class="btn btn-primary btn-md">Submit</button>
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
    <script>
      $(document).ready(function() {
        $("select").selectize();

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
        $("#form_guide_pricebook").submit(function(event) {
          var form = $('#form_guide_pricebook')[0];
          var data = new FormData(form);
          $(this).find("button[id='btn_guide_submit']").prop('disabled', true);
          $.ajax({
            type: "post",
            url: 'engine/ajax/__ajax_manage_guide.php?type=guide_pricebook',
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
              if (response.errors.guide_required) {
                TOAST_NOTIFICATION('error', 'Guide is Required', 'Error !!!', '', '', '', '', '', '', '', '', '');
              } else if (response.errors.selectstartdate_required) {
                TOAST_NOTIFICATION('error', 'Start date is Required', 'Error !!!', '', '', '', '', '', '', '', '', '');
              } else if (response.errors.selectenddate_required) {
                TOAST_NOTIFICATION('error', 'End Date is Required', 'Error !!!', '', '', '', '', '', '', '', '', '');
              }
            } else {
              //SUCCESS RESPOSNE
              if (response.u_result == true) {
                //RESULT SUCCESS
                document.getElementById("form_guide_pricebook").reset();
                TOAST_NOTIFICATION('success', 'Guide Price Book Details Updated Successfully', 'Success !!!', '', '', '', '', '', '', '', '', '');
                // show_GUIDE_FORM_STEP2(response.guide_id);
                setTimeout(function() {
                  location.reload();
                }, 1000);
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

      function show_GUIDE_FORM_STEP2(TYPE, ID) {
        $.ajax({
          type: 'post',
          url: 'engine/ajax/__ajax_guide_price_book.php?type=guide_pricebook',
          data: {
            ID: ID,
            TYPE: TYPE
          },
          success: function(response) {
            $('#showGUIDELIST').html('');
            $('#showGUIDEFORMSTEP1').html('');
            $('#showGUIDEPRICEBOOK').html(response);
          }
        });
      }
    </script>
<?php
  endif;
endif;
?>
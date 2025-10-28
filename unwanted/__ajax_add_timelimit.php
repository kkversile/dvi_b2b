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

        $TIME_LIMIT_ID = $_GET['TIME_LIMIT_ID'];

        if ($TIME_LIMIT_ID != '' && $TIME_LIMIT_ID != 0) :
            $select_subject_details = sqlQUERY_LABEL("SELECT `time_limit_id`, `time_limit_for`,`start_time`,`end_time` FROM `dvi_time_limit` WHERE `deleted` = '0' AND `status` = '1' AND `time_limit_id` = '$TIME_LIMIT_ID'") or die("#1-UNABLE_TO_COLLECT_TIME_LIMIT_DETAILS:" . sqlERROR_LABEL());
            while ($fetch_data = sqlFETCHARRAY_LABEL($select_subject_details)) :
                $TIME_LIMIT_ID = $fetch_data['time_limit_id'];
                $timelimit_type_id = $fetch_data['time_limit_for'];
                $start_time = $fetch_data['start_time'];
                $end_time = $fetch_data['end_time'];
            endwhile;
            $btn_label = 'Update';
        else :
            $btn_label = 'Save';
        endif;
?>
        <form id="ajax_time_details_form" class="row g-3" action="" method="post" data-parsley-validate>
            <div class="text-center">
                <h4 class="mb-2" id="TIMELIMITFORMLabel"></h4>
            </div>
            <span id="response_modal"></span>
            <div class="col-12">
                <label class="driver-text-label w-100" for="timelimit_type_id">Time Limit for<span class=" text-danger"> *</span></label>
                <div class="form-group">
                    <select id="timelimit_type_id" name="timelimit_type_id" required class="form-select form-control">
                        <option value="0">Choose any one</option>
                        <?= getTIMELIMIT_TYPE($timelimit_type_id, 'select'); ?>
                    </select>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label w-100" for="modalAddCardCvv">Start Time<span class=" text-danger"> *</span></label>
                <div class="form-group">
                    <input type="text" id="start_time" name="start_time" required class="form-control" placeholder="Enter the Start time" value="<?= $start_time; ?>" required data-parsley-trigger="keyup" data-parsley-whitespace="trim" data-parsley-check_start_time data-parsley-check_start_time-message="Entered Start time already exists" autocomplete="off" />
                    <input type="hidden" name="old_start_time" id="old_start_time" value="<?= $start_time; ?>" />
                    <input type="hidden" name="hiddenTIME_LIMIT_ID" id="hiddenTIME_LIMIT_ID" value="<?= $TIME_LIMIT_ID; ?>" hidden />
                </div>
            </div>
            <div class="col-12">
                <label class="form-label w-100" for="modalAddCardCvv">End Time<span class=" text-danger"> *</span></label>
                <div class="form-group">
                    <input type="text" id="end_time" name="end_time" required class="form-control" placeholder="Enter the End Time" value="<?= $end_time; ?>" required data-parsley-trigger="keyup" data-parsley-whitespace="trim" data-parsley-check_end_time data-parsley-check_end_time-message="Entered end time already exists" autocomplete="off" />
                    <input type="hidden" name="old_end_time" id="old_end_time" value="<?= $end_time; ?>" />
                </div>
            </div>

            <div class="col-12 d-flex justify-content-between text-center pt-4">
                <button type="reset" class=" btn btn-label-github waves-effect" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                <button type="submit" class="btn btn-primary" id="time_limit_form_submit_btn"><?= $btn_label; ?></button>
            </div>
        </form>
        <!-- <div id="spinner"></div> -->
        <script src="assets/js/parsley.min.js"></script>
        <script>
            $('#start_time, #end_time').bind('keyup', function() {
                if (allFilled()) $('#time_limit_form_submit_btn').removeAttr('disabled');
            });


            function allFilled() {
                var filled = true;
                $('body .form_required').each(function() {
                    if ($(this).val() == '') filled = false;
                });
                return filled;
            }


            $(document).ready(function() {

                $('.modal').on('shown.bs.modal', function() {
                    $(this).find('[autofocus]').focus();
                });

                //AJAX FORM SUBMIT
                $("#ajax_time_details_form").submit(function(event) {
                    var form = $('#ajax_time_details_form')[0];
                    var data = new FormData(form);
                    var spinner = $("#spinner");
                    console.log(data);
                    $(this).find("button[type='submit']").prop('disabled', true);
                    // spinner.show();
                    $.ajax({
                        type: "post",
                        url: 'engine/ajax/__ajax_manage_timelimit.php?type=add',
                        data: data,
                        processData: false,
                        contentType: false,
                        cache: false,
                        timeout: 80000,
                        dataType: 'json',
                        encode: true,
                    }).done(function(response) {
                        //console.log(data);
                        if (!response.success) {
                            //NOT SUCCESS RESPONSE
                            if (response.result_success) {
                                TOAST_NOTIFICATION('error', 'Unable to submit', 'Error !!!', '', '', '', '', '', '', '', '', '');
                            }
                        } else {
                            //SUCCESS RESPOSNE
                            $('#time_limit_LIST').DataTable().ajax.reload();
                            $('#addTIMELIMITFORM').modal('hide');
                            TOAST_NOTIFICATION('success', 'submit Successfully', 'Success !!!', '', '', '', '', '', '', '', '', '');
                            $('#room_' + ROOM_ID).remove();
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
        </script>

        <script>
            flatpickr('#start_time', {
                enableTime: true,
                noCalendar: true,
                dateFormat: "h:i K", // Use "h:i K" for AM/PM format
                time_24hr: false,
                allowInput: true, //Enable Input
            });
            flatpickr('#end_time', {
                enableTime: true,
                noCalendar: true,
                dateFormat: "h:i K", // Use "h:i K" for AM/PM format
                time_24hr: false,
                allowInput: true, //Enable Input
            })
        </script>
<?php
    endif;
else :
    echo "Request Ignored !!!";
endif;
?>
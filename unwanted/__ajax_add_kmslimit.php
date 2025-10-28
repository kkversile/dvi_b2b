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

        $KMS_LIMIT_ID = $_GET['KMS_LIMIT_ID'];

        if ($KMS_LIMIT_ID != '' && $KMS_LIMIT_ID != 0) :
            $select_subject_details = sqlQUERY_LABEL("SELECT `kms_limit_id`,`kms_limit_title`,`kms_limit` FROM `dvi_kms_limit` WHERE `deleted` = '0' AND `status` = '1' AND `kms_limit_id` = '$KMS_LIMIT_ID'") or die("#1-UNABLE_TO_COLLECT_KMS_LIMIT_DETAILS:" . sqlERROR_LABEL());
            while ($fetch_data = sqlFETCHARRAY_LABEL($select_subject_details)) :
                $KMS_LIMIT_ID = $fetch_data['kms_limit_id'];
                $kms_limit_title = $fetch_data['kms_limit_title'];
                $kms_limit = $fetch_data['kms_limit'];
            endwhile;
            $btn_label = 'Update';
        else :
            $btn_label = 'Save';
        endif;
?>
        <form id="ajax_kms_details_form" class="row g-3" action="" method="post" data-parsley-validate>
            <div class="text-center">
                <h4 class="mb-2" id="KMSLIMITFORMLabel"></h4>
            </div>
            <span id="response_modal"></span>
            <div class="col-12">
                <label class="form-label w-100" for="modalAddCardCvv">Kilometer Limit Title<span class=" text-danger"> *</span></label>
                <div class="form-group">
                    <input type="text" id="kms_limit_title" name="kms_limit_title" required class="form-control" placeholder="Enter Kilometer Limit Title" value="<?= $kms_limit_title; ?>" required data-parsley-trigger="keyup" data-parsley-whitespace="trim" data-parsley-check_kms_limit_title data-parsley-check_kms_limit_title-message="Entered kms limit title Already Exists" autocomplete="off" />
                    <input type="hidden" name="old_kms_limit_title" id="old_kms_limit_title" value="<?= $kms_limit_title; ?>" />
                    <input type="hidden" name="hiddenKMS_LIMIT_ID" id="hiddenKMS_LIMIT_ID" value="<?= $KMS_LIMIT_ID; ?>" hidden />
                </div>
            </div>
            <div class="col-12">
                <label class="form-label w-100" for="modalAddCardCvv">Kilometer Title<span class=" text-danger"> *</span></label>
                <div class="form-group">
                    <input type="text" id="kms_limit" name="kms_limit" required class="form-control" placeholder="Enter Limit" value="<?= $kms_limit; ?>" required data-parsley-trigger="keyup" data-parsley-whitespace="trim" data-parsley-check_kms_limit data-parsley-check_kms_limit-message="Entered kms limit Already Exists" autocomplete="off" />
                    <input type="hidden" name="old_kms_limit" id="old_kms_limit" value="<?= $kms_limit; ?>" />
                </div>
            </div>

            <div class="col-12 d-flex justify-content-between text-center pt-4">
                <button type="reset" class=" btn btn-label-github waves-effect" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                <button type="submit" class="btn btn-primary" id="kms_limit_form_submit_btn"><?= $btn_label; ?></button>
            </div>
        </form>
        <div id="spinner"></div>
        <script src="assets/js/parsley.min.js"></script>
        <script>
            $('#kms_limit_title, #kms_limit_title').bind('keyup', function() {
                if (allFilled()) $('#kms_limit_form_submit_btn').removeAttr('disabled');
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

                //CHECK DUPLICATE KMS LIMIT TITLE
                $('#kms_limit_title').parsley();
                var old_kms_limit_titleDETAIL = document.getElementById("old_kms_limit_title").value;
                var kms_limit_title = $('#kms_limit_title').val();
                window.ParsleyValidator.addValidator('check_kms_limit_title', {
                    validateString: function(value) {
                        return $.ajax({
                            url: 'engine/ajax/__ajax_check_kms_limit_title.php',
                            method: "POST",
                            data: {
                                kms_limit_title: value,
                                old_kms_limit_title: old_kms_limit_titleDETAIL
                            },
                            dataType: "json",
                            success: function(data) {
                                return true;
                            }
                        });
                    }
                });


                //AJAX FORM SUBMIT
                $("#ajax_kms_details_form").submit(function(event) {
                    var form = $('#ajax_kms_details_form')[0];
                    var data = new FormData(form);
                    var spinner = $("#spinner");
                    console.log(data);
                    $(this).find("button[type='submit']").prop('disabled', true);
                    // spinner.show();
                    $.ajax({
                        type: "post",
                        url: 'engine/ajax/__ajax_manage_kmslimit.php?type=add',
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
                            $('#kms_limit_LIST').DataTable().ajax.reload();
                            $('#addKMSLIMITFORM').modal('hide');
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
<?php
    endif;
else :
    echo "Request Ignored !!!";
endif;
?>
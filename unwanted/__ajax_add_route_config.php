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

        $route_configuration_id = $_GET['ROUTE_CONFIG_ID'];

        if ($route_configuration_id != '' && $route_configuration_id != 0) :

            $select_vehicle_list = sqlQUERY_LABEL("SELECT `route_configuration_id`, `route_config_title`, `route_perday_km`, `radius_distance` FROM `dvi_route_configuration` WHERE `deleted` = '0' AND `status` = '1' AND `route_configuration_id` = '$route_configuration_id'") or die("#1-UNABLE_TO_COLLECT_vehicle_type_DETAILS:" . sqlERROR_LABEL());
            while ($fetch_data = sqlFETCHARRAY_LABEL($select_vehicle_list)) :
                $route_configuration_id = $fetch_data['route_configuration_id'];
                $route_config_title = $fetch_data['route_config_title'];
                $route_perday_km = $fetch_data['route_perday_km'];
            endwhile;
            $btn_label = 'Update';
        else :
            $btn_label = 'Save';
        endif;
?>
        <!-- Plugins css Ends-->
        <form id="ajax_route_config_form" class="row g-3" action="" method="post" data-parsley-validate>
            <div class="text-center">
                <h4 class="mb-2" id="ROUTECONFIGFORMLabel"></h4>
            </div>
            <span id="response_modal"></span>
            <div class="col-12 mt-2">
                <label class="form-label w-100" for="modalAddCard">Route Config Title<span class=" text-danger"> *</span></label>
                <div class="form-group">
                    <input type="text" id="route_config_title" name="route_config_title" class="form-control" placeholder="Enter the Vehicle Type Title" value="<?= $route_config_title; ?>" required autocomplete="off" />
                    <input type="hidden" name="old_route_config_title" id="old_route_config_title" value="<?= $route_config_title; ?>" />
                    <input type="hidden" name="hiddenroute_configuration_id" id="hiddenroute_configuration_id" value="<?= $route_configuration_id; ?>" />
                </div>
            </div>
            <div class="col-12">
                <label class="form-label w-100" for="modalAddCardCvv">Per Day KM Limit<span class=" text-danger"> *</span></label>
                <div class="form-group">
                    <input type="text" id="route_perday_km" name="route_perday_km" required class="form-control" placeholder="Enter the Route Per Day KM" value="<?= $route_perday_km; ?>" data-parsley-trigger="keyup" data-parsley-whitespace="trim" data-parsley-check_route_perday_km data-parsley-check_route_perday_km-message="Entered Route Per Day KM Limit Already Exists" autocomplete="off" required />
                    <input type="hidden" name="old_route_perday_km" id="old_route_perday_km" value="<?= $route_perday_km; ?>" />
                </div>
            </div>
            <div class="col-12 d-flex justify-content-between text-center pt-4">
                <button type="reset" class="btn btn-label-github waves-effect" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                <button type="submit" class="btn btn-primary" id="vehicle_type_form_submit_btn"><?= $btn_label; ?></button>
            </div>
        </form>
        <div id="spinner"></div>
        <script src="assets/js/parsley.min.js"></script>

        <script>
            $('#route_config_title, #route_config_title').bind('keyup', function() {
                if (allFilled()) $('#vehicle_type_form_submit_btn').removeAttr('disabled');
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

                //CHECK DUPLICATE Route CONFIG KM LIMIT Value
                $('#route_config_title').parsley();
                var old_route_config_titleDETAIL = document.getElementById("old_route_config_title").value;
                var route_perday_km = $('#route_perday_km').val();
                window.ParsleyValidator.addValidator('check_route_perday_km', {
                    validateString: function(value) {
                        return $.ajax({
                            url: 'engine/ajax/ajax_check_route_perday_km.php',
                            method: "POST",
                            data: {
                                route_perday_km: value,
                                old_route_perday_km: old_route_perday_kmDETAIL
                            },
                            dataType: "json",
                            success: function(data) {
                                return true;
                            }
                        });
                    }
                });

                //AJAX FORM SUBMIT
                $("#ajax_route_config_form").submit(function(event) {
                    var form = $('#ajax_route_config_form')[0];
                    var data = new FormData(form);
                    var spinner = $("#spinner");
                    console.log(data);
                    $(this).find("button[type='submit']").prop('disabled', true);
                    // spinner.show();
                    $.ajax({
                        type: "post",
                        url: 'engine/ajax/__ajax_manage_route_config.php?type=add',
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
                            spinner.hide();
                            //NOT SUCCESS RESPONSE
                            if (response.errors.route_config_title) {
                                MODAL_ALERT(response.errors.route_config_title_required);
                                $('#route_config_title').focus();
                            } else if (response.errors.route_perday_km) {
                                MODAL_ALERT(response.errors.route_perday_km_required);
                                $('#route_perday_km').focus();
                            }
                        } else {
                            //SUCCESS RESPOSNE
                            spinner.hide();
                            if (response.i_result == true) {
                                //RESULT SUCCESS
                                $('#ajax_route_config_form')[0].reset();
                                $('#addROUTECONFIGFORM').modal('hide');
                                $('#route_config_LIST').DataTable().ajax.reload();
                                TOAST_NOTIFICATION('success', 'Created Successfully', 'Success !!!', '', '', '', '', '', '', '', '', '');
                            } else if (response.u_result == true) {
                                //RESULT FAILED
                                $('#ajax_route_config_form')[0].reset();
                                $('#addROUTECONFIGFORM').modal('hide');
                                $('#route_config_LIST').DataTable().ajax.reload();
                                TOAST_NOTIFICATION('success', 'Updated Successfully', 'Success !!!', '', '', '', '', '', '', '', '', '');
                            } else if (response.result == false) {
                                //RESULT FAILED
                                ERROR_ALERT(response.result_error);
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
        </script>
<?php
    endif;
else :
    echo "Request Ignored !!!";
endif;
?>
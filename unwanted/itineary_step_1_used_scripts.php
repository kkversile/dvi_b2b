<?php

/* function getVEHICLEPLANDETAILS() {
                $.ajax({
                    type: 'post',
                    url: 'engine/ajax/ajax_latest_itineary_vehicle_details.php?type=show_form',
                    data: {
                        _ID: '<?= $itinerary_plan_ID; ?>'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (!response.success) {
                            //NOT SUCCESS RESPONSE
                            if (response.errors.vehicle_type_shortage) {
                                TOAST_NOTIFICATION('error', response.errors.vehicle_type_shortage, 'Error !!!', '', '', '', '', '', '', '', '', '');
                            } else if (response.errors.vehicle_fc_expiry_date_reached) {
                                TOAST_NOTIFICATION('error', response.errors.vehicle_fc_expiry_date_reached, 'Error !!!', '', '', '', '', '', '', '', '', '');
                            } else if (response.errors.insurance_end_date_reached) {
                                TOAST_NOTIFICATION('error', response.errors.insurance_end_date_reached, 'Error !!!', '', '', '', '', '', '', '', '', '');
                            } else if (response.errors.vendor_vehicle_outstaion_kms_limit_not_found) {
                                TOAST_NOTIFICATION('error', response.errors.vendor_vehicle_outstaion_kms_limit_not_found, 'Error !!!', '', '', '', '', '', '', '', '', '');
                            } else if (response.errors.no_more_route_details_found) {
                                TOAST_NOTIFICATION('error', response.errors.no_more_route_details_found, 'Error !!!', '', '', '', '', '', '', '', '', '');
                            } else if (response.errors.no_more_vehicle_found_this_route) {
                                TOAST_NOTIFICATION('error', response.errors.no_more_vehicle_found_this_route, 'Error !!!', '', '', '', '', '', '', '', '', '');
                            } else if (response.errors.no_more_vehicle_records) {
                                TOAST_NOTIFICATION('error', response.errors.no_more_vehicle_records, 'Error !!!', '', '', '', '', '', '', '', '', '');
                            }
                        } else {
                            //SUCCESS RESPOSNE
                            return true;
                        }
                    }
                });
            }

            $(document).ready(function() {
                //AJAX FORM SUBMIT
                $("#form_itinerary_basicinfo").submit(async function(event) {
                    if (!event) {
                        event = window.event; // Fallback for older versions of Internet Explorer
                    }
                    var selected_itinerary_prefrence = $('input[name="itinerary_prefrence"]:checked').val();

                    if (selected_itinerary_prefrence != 1) {
                        // Prevent the default form submission behavior
                        event.preventDefault();
                        // Call the validateVehicleCount function
                        await validateVehicleCount();
                        await getVEHICLEPLANDETAILS();
                    }

                    var form = $('#form_itinerary_basicinfo')[0];
                    var data = new FormData(form);
                    // $(this).find("button[id='save_itineary_details']").prop('disabled', true);
                    $.ajax({
                        type: "post",
                        url: 'engine/ajax/ajax_latest_manage_itineary.php?type=itineary_basic_info',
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
                            // Check if response.errors exists
                            if (response.errors) {
                                if (response.errors.arrival_location_required) {
                                    TOAST_NOTIFICATION('warning', 'Arrival Location Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
                                } else if (response.errors.departure_location_required) {
                                    TOAST_NOTIFICATION('warning', 'Depature Location Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
                                } else if (response.errors.trip_start_date_and_time_required) {
                                    TOAST_NOTIFICATION('warning', 'Trip Start Date & Time Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
                                } else if (response.errors.trip_end_date_and_time_required) {
                                    TOAST_NOTIFICATION('warning', 'Trip End Date & Time Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
                                } else if (response.errors.expecting_budget_required) {
                                    TOAST_NOTIFICATION('warning', 'Budget Should be Required', 'Warning !!!', '', '', '', '', '', '', '', '', '');
                                }
                                $('#save_itineary_details').removeAttr('disabled');
                            } else {
                                // Handle the case where there are no errors
                                console.log('No errors in response');
                            }
                        } else {
                            //SUCCESS RESPOSNE
                            if (response.i_result == true) {
                                //RESULT SUCCESS
                                TOAST_NOTIFICATION('success', 'Itinerary Basic Details Added', 'Success !!!', '', '', '', '', '', '', '', '', '');
                                location.assign(response.redirect_URL);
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
            }); */

            /* $(document).ready(function() {
                 // AJAX FORM SUBMIT
                 $("#form_itinerary_basicinfo").submit(async function(event) {
                     event.preventDefault();
                     var selected_itinerary_prefrence = $('input[name="itinerary_prefrence"]:checked').val();
                     $('#show_itineary_loader').removeClass('d-none');
                     $('#show_itineary_loader').addClass('d-block');
                     if (selected_itinerary_prefrence != 1) {
                         try {
                             await validateVehicleCount();
                             await submitForm();
                         } catch (error) {
                             console.error(error);
                             // Handle errors here
                             $('#show_itineary_loader').addClass('d-none');
                             $('#show_itineary_loader').removeClass('d-block');
                         }
                     } else {
                         submitForm();
                     }
                 });
             });*/

            /* function getVEHICLEPLANDETAILS(redirect_URL, itinerary_plan_ID) {
                return new Promise(function(resolve, reject) {
                    $('#show_itineary_loader').addClass('d-block');
                    $('#show_itineary_loader').removeClass('d-none');
                    $.ajax({
                        type: 'post',
                        url: 'engine/ajax/ajax_latest_itineary_manage_vehicle_details.php?type=add_vehicle_plan',
                        data: {
                            _ID: itinerary_plan_ID
                        },
                        dataType: 'json',
                        success: function(response) {
                            $('#show_itineary_loader').addClass('d-none');
                            $('#show_itineary_loader').removeClass('d-block');
                            if (!response.success) {
                                // Handle errors here
                                var errorMessage = "";
                                $.each(response.errors, function(key, value) {
                                    errorMessage = value;
                                    TOAST_NOTIFICATION('error', errorMessage, 'Error !!!', '', '', '',
                                        '', '', '', '', '', '');
                                });
                            } else {
                                // Handle success here
                                resolve();
                                //RESULT SUCCESS
                                TOAST_NOTIFICATION('success', 'Itinerary Basic Details Added', 'Success !!!',
                                    '', '', '', '', '', '', '', '', '');
                                location.assign(redirect_URL);
                            }
                        },
                        error: function(xhr, status, error) {
                            // Handle AJAX error here
                            reject(error);
                        }
                    });
                });
            }

            function submitForm(OPTIMIZE_ROUTE) {
                var form = $('#form_itinerary_basicinfo')[0];
                var data = new FormData(form);
                var selected_itinerary_prefrence = $('input[name="itinerary_prefrence"]:checked').val();
                $('#show_itineary_loader').addClass('d-block');
                $('#show_itineary_loader').removeClass('d-none');
                if (OPTIMIZE_ROUTE == '1') {
                    var _url = 'engine/ajax/ajax_latest_manage_itineary.php?type=itineary_basic_info_with_optimized_route';
                } else {
                    var _url = 'engine/ajax/ajax_latest_manage_itineary.php?type=itineary_basic_info';
                }
                $.ajax({
                    type: "post",
                    url: _url,
                    data: data,
                    processData: false,
                    contentType: false,
                    cache: false,
                    timeout: 80000,
                    dataType: 'json',
                    encode: true,
                    success: function(response) {
                        // Handle success response
                        if (!response.success) {
                            // Handle error response
                            // Check if response.errors exists
                            if (response.errors) {
                                $('#show_itineary_loader').addClass('d-none');
                                $('#show_itineary_loader').removeClass('d-block');
                                // Handle specific errors
                                if (response.errors.arrival_location_required) {
                                    TOAST_NOTIFICATION('warning', 'Arrival Location Required', 'Warning !!!', '', '',
                                        '', '', '', '', '', '', '');
                                } else if (response.errors.departure_location_required) {
                                    TOAST_NOTIFICATION('warning', 'Depature Location Required', 'Warning !!!', '', '',
                                        '', '', '', '', '', '', '');
                                } else if (response.errors.trip_start_date_and_time_required) {
                                    TOAST_NOTIFICATION('warning', 'Trip Start Date & Time Required', 'Warning !!!', '',
                                        '', '', '', '', '', '', '', '');
                                } else if (response.errors.trip_end_date_and_time_required) {
                                    TOAST_NOTIFICATION('warning', 'Trip End Date & Time Required', 'Warning !!!', '',
                                        '', '', '', '', '', '', '', '');
                                } else if (response.errors.expecting_budget_required) {
                                    TOAST_NOTIFICATION('warning', 'Budget Should be Required', 'Warning !!!', '', '',
                                        '', '', '', '', '', '', '');
                                }
                                $('#save_itineary_details').removeAttr('disabled');
                            } else {
                                // Handle other errors
                            }
                        } else {
                            // Handle success response
                            if (response.i_result == true) {
                                // Call getVEHICLEPLANDETAILS after successful form submission
                                if (selected_itinerary_prefrence != 1) {
                                    setTimeout(function() {
                                        getVEHICLEPLANDETAILS(response.redirect_URL, response
                                            .itinerary_plan_ID);
                                    }, 10 * 1000); // 30 seconds in milliseconds
                                } else {
                                    //RESULT SUCCESS
                                    TOAST_NOTIFICATION('success', 'Itinerary Basic Details Added', 'Success !!!', '',
                                        '', '', '', '', '', '', '', '');
                                    location.assign(response.redirect_URL);
                                }
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        // Handle AJAX error
                        console.error(error);
                    }
                });
            }

            $(document).ready(function() {
                // AJAX FORM SUBMIT
                $("#form_itinerary_basicinfo").submit(async function(event) {
                    event.preventDefault();
                    var selected_itinerary_prefrence = $('input[name="itinerary_prefrence"]:checked').val();

                    <?php if ($itinerary_plan_ID == "") : ?>
                        if (selected_itinerary_prefrence != 1) {
                            try {
                                const isVehicleCountValid = await validateVehicleCount();
                                if (isVehicleCountValid) {
                                    await show_OPTIMIZE_ITINEARY_ROUTE_LOCATION_MODAL(selected_itinerary_prefrence);
                                } else {
                                    console.error("Vehicle count validation failed.");
                                    // Optionally, handle the UI update to notify the user
                                }
                            } catch (error) {
                                console.error(error);
                                // Handle errors here
                            }
                        } else {
                            await show_OPTIMIZE_ITINEARY_ROUTE_LOCATION_MODAL(selected_itinerary_prefrence);
                        }
                    <?php else : ?>
                        if (selected_itinerary_prefrence != 1) {
                            $('#show_itineary_loader').removeClass('d-none');
                            $('#show_itineary_loader').addClass('d-block');
                            try {
                                validateVehicleCount();
                                submitForm('0');
                            } catch (error) {
                                console.error(error);
                                // Handle errors here
                                $('#show_itineary_loader').addClass('d-none');
                                $('#show_itineary_loader').removeClass('d-block');
                            }
                        } else {
                            $('#show_itineary_loader').removeClass('d-none');
                            $('#show_itineary_loader').addClass('d-block');
                            try {
                                validateVehicleCount();
                                submitForm('0');
                            } catch (error) {
                                console.error(error);
                                // Handle errors here
                                $('#show_itineary_loader').addClass('d-none');
                                $('#show_itineary_loader').removeClass('d-block');
                            }
                        }
                    <?php endif; ?>
                });
            });

            function show_OPTIMIZE_ITINEARY_ROUTE_LOCATION_MODAL(selected_itinerary_prefrence) {
                $('.receiving-route-optimizing-modal-info-form-data').load(
                    'engine/ajax/ajax_latest_manage_itineary.php?type=optimize_itineary_route&selected_itinerary_prefrence=' +
                    selected_itinerary_prefrence + '',
                    function() {
                        const container = document.getElementById("OPTIMIZEMODALINFODATA");
                        const modal = new bootstrap.Modal(container);
                        modal.show();
                    });
            }

            function confirmOPTIMIZEITINEARYROUTE(selected_itinerary_prefrence, OPTIMIZE_ROUTE) {
                $('#close_optimize_modal').click();
                if (selected_itinerary_prefrence != 1) {
                    $('#show_itineary_loader').removeClass('d-none');
                    $('#show_itineary_loader').addClass('d-block');
                    try {
                        // validateVehicleCount();
                        submitForm(OPTIMIZE_ROUTE);
                    } catch (error) {
                        console.error(error);
                        // Handle errors here
                        $('#show_itineary_loader').addClass('d-none');
                        $('#show_itineary_loader').removeClass('d-block');
                    }
                } else {
                    $('#show_itineary_loader').removeClass('d-none');
                    $('#show_itineary_loader').addClass('d-block');
                    submitForm(OPTIMIZE_ROUTE);
                }
            } */
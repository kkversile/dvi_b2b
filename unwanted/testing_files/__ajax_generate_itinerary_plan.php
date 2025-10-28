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

include_once('../jackus.php');

// if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && ($_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest')) : //CHECK AJAX REQUEST

if ($_GET['type'] == 'show_form') :

    /*  $itinerary_plan_ID = $_POST['ID'];
    $TYPE = $_POST['TYPE'];

    if ($itinerary_plan_ID != '' && $itinerary_plan_ID != 0) :
        $select_hotel_list_query = sqlQUERY_LABEL("SELECT `itinerary_plan_ID`, `arrival_location`, `departure_location`, `trip_start_date_and_time`, `trip_end_date_and_time`, `expecting_budget`, `no_of_routes`, `no_of_days`, `no_of_nights`, `arrival_latitude`, `arrival_longitude`, `departure_latitude`, `departure_longitude`, `total_adult`, `total_children`, `total_infants` FROM `dvi_itinerary_plan_details` WHERE `deleted` = '0' and `itinerary_plan_ID` = '$itinerary_plan_ID'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
        $total_hotel_list_num_rows_count = sqlNUMOFROW_LABEL($select_hotel_list_query);
        while ($fetch_list_data = sqlFETCHARRAY_LABEL($select_hotel_list_query)) :
            $arrival_location = $fetch_list_data['arrival_location'];
            $departure_location = $fetch_list_data['departure_location'];
            $trip_start_date_and_time = $fetch_list_data['trip_start_date_and_time'];
            $trip_end_date_and_time = $fetch_list_data['trip_end_date_and_time'];
            $expecting_budget = $fetch_list_data['expecting_budget'];
            $no_of_routes = $fetch_list_data['no_of_routes'];
            $no_of_days = $fetch_list_data["no_of_days"];
            $no_of_nights = $fetch_list_data['no_of_nights'];
            $arrival_latitude = $fetch_list_data["arrival_latitude"];
            $arrival_longitude = $fetch_list_data["arrival_longitude"];
            $departure_latitude = $fetch_list_data["departure_latitude"];
            $departure_longitude = $fetch_list_data["departure_longitude"];
            $total_adult = $fetch_list_data["total_adult"];
            $total_children = $fetch_list_data["total_children"];
            $total_infants = $fetch_list_data["total_infants"];
        endwhile;
    endif; */
?>
    <div id="se-pre-con"></div>
    <div class="row mt-2">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-header">Tour Itinerary Plan</b></h5>
                <a href="newitinerary.php?route=add&formtype=basic_info" type="button" class="btn btn-label-github waves-effect ps-3"><i class="tf-icons ti ti-arrow-left ti-xs me-1"></i> Back to Route List</a>
            </div>
        </div>
        <div class="itinerary_plan_header d-flex flex-column justify-content-between rounded my-2 p-4">
            <div>
                <h5 class="text-capitalize"> Itinerary for <b><?= date('F d, Y', strtotime($trip_start_date_and_time)); ?></b> to <b><?= date('F d, Y', strtotime($trip_end_date_and_time)); ?></b> (<b><?= $no_of_days; ?></b> Days, <b><?= $no_of_nights; ?></b> Nights)</h5>
                <h3 class="text-capitalize"><?= $arrival_location; ?> <i class="tf-icons ti ti-arrow-big-right-lines-filled ti-xl mx-1"></i> <?= $departure_location; ?></h3>
                <div class="d-flex justify-content-between">
                    <div>
                        <span class="mb-0 me-4"><strong>Adults</strong><span class="badge badge-center bg-primary bg-glow rounded-pill mx-2"><?= $total_adult; ?></span></span>
                        <span class="mb-0 me-4"><strong>Children</strong><span class="badge badge-center bg-primary bg-glow rounded-pill mx-2"><?= $total_children; ?></span></span>
                        <span class="mb-0 me-4"><strong>Infants</strong><span class="badge badge-center bg-primary bg-glow rounded-pill mx-2"><?= $total_infants; ?></span></span>
                    </div>
                    <h5 class="mb-0"><strong>Budget</strong></span><span class="badge bg-primary bg-glow ms-2"><?= $global_currency_format . ' ' . number_format($expecting_budget, 0); ?></span></h5>
                </div>
            </div>
            <div>
            </div>
        </div>

        <div class="nav-align-top my-2 p-0">
            <ul class="nav nav-pills" role="tablist">
                <?php for ($nav_route_count = 1; $nav_route_count <= $no_of_routes; $nav_route_count++) : ?>
                    <li class="nav-item" role="presentation">
                        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-itinerary<?= $nav_route_count; ?>" aria-controls="navs-top-itinerary<?= $nav_route_count; ?>" aria-selected="true">Route Itinerary <?= $nav_route_count; ?></button>
                    </li>
                <?php endfor; ?>
            </ul>
            <div class="tab-content p-0 mt-3">
                <?php for ($tab_content_route_count = 1; $tab_content_route_count <= $no_of_routes; $tab_content_route_count++) : ?>
                    <div class="tab-pane fade active show" id="navs-top-itinerary<?= $tab_content_route_count; ?>" role="tabpanel">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="itinerary-header-sticky-element card-header sticky-element bg-label-primary">
                                        <div class=" d-flex justify-content-sm-between align-items-sm-center flex-column flex-sm-row">
                                            <h5 class="card-title mb-sm-0 me-2">Route Itinerary <?= $tab_content_route_count; ?></h5>
                                            <h4 class="card-title mb-sm-0 me-2">Overall Trip Cost <b class="text-primary"><?= $global_currency_format . ' ' . number_format($expecting_budget, 0); ?></b></h4>
                                            <div class="action-btns">
                                                <button class="btn btn-label-github me-3" id="scrollToTopButton">
                                                    <span class="align-middle"> Back To Top</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body mt-3">
                                        <!-- Menu Accordion -->
                                        <div class="accordion" data-bs-toggle="sidebar" data-overlay data-target="#app-logistics-fleet-sidebar" style="--bs-accordion-bg: #f8f7fa;">

                                            <?php
                                            $select_itinerary_route_details = sqlQUERY_LABEL("SELECT `itinerary_route_ID`, `itinerary_plan_ID`, `location_name`, `itinerary_route_date`, `location_latitude`, `location_longtitude`, `no_of_days`, `no_of_km`, `location_via_route`, `via_route_latitude`, `via_route_longtitude` FROM `dvi_itinerary_route_details` WHERE `deleted` = '0' and `status` = '1' and `itinerary_plan_ID` = '$itinerary_plan_ID'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
                                            $total_itinerary_route_count = sqlNUMOFROW_LABEL($select_itinerary_route_details);
                                            if ($total_itinerary_route_count > 0) :
                                                while ($fetch_itinerary_route_data = sqlFETCHARRAY_LABEL($select_itinerary_route_details)) :
                                                    $itinerary_route_counter++;
                                                    $itinerary_route_ID = $fetch_itinerary_route_data['itinerary_route_ID'];
                                                    $itinerary_plan_ID = $fetch_itinerary_route_data['itinerary_plan_ID'];
                                                    $location_name = $fetch_itinerary_route_data['location_name'];
                                                    $itinerary_route_date = $fetch_itinerary_route_data['itinerary_route_date'];
                                                    $location_latitude = $fetch_itinerary_route_data['location_latitude'];
                                                    $location_longtitude = $fetch_itinerary_route_data['location_longtitude'];
                                                    $no_of_days = $fetch_itinerary_route_data['no_of_days'];
                                                    $no_of_km = $fetch_itinerary_route_data['no_of_km'];
                                                    $location_via_route = $fetch_itinerary_route_data['location_via_route'];
                                                    $via_route_latitude = $fetch_itinerary_route_data['via_route_latitude'];
                                                    $via_route_longtitude = $fetch_itinerary_route_data['via_route_longtitude'];

                                                    if ($itinerary_route_counter == 1) :
                                                        $show_first_accordion = 'show';
                                                        $show_active_accordion = 'active';
                                                    else :
                                                        $show_first_accordion = '';
                                                        $show_active_accordion = '';
                                                    endif;
                                            ?>
                                                    <!-- Day 1 -->
                                                    <div class="accordion-item border-0 <?= $show_active_accordion; ?> bg-white rounded-3 mb-3">
                                                        <div class="accordion-header itinerary-sticky-title p-0 mb-3">
                                                            <div role="button" class="accordion-button shadow-none align-items-center bg-transparent itinerary_daywise_accordion_button_tab p-0" data-bs-toggle="collapse" data-bs-target="#day_<?= $no_of_days_count; ?>" aria-expanded="true">
                                                                <div class="d-flex justify-content-between align-items-center w-100 itinerary_daywise_list_tab bg-white">
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="avatar-wrapper">
                                                                            <div class="avatar me-2">
                                                                                <span class="avatar-initial rounded-circle bg-label-secondary"><i class="ti ti-calendar-event text-body ti-sm"></i></span>
                                                                            </div>
                                                                        </div>
                                                                        <span class="d-flex">
                                                                            <h6 class="mb-0"><?= date('F d, Y (l)', strtotime($itinerary_route_date)); ?> | <?= $location_name; ?></h6>
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div id="day_<?= $no_of_days_count; ?>" class="accordion-collapse collapse <?= $show_first_accordion; ?>">
                                                            <div class="accordion-body pt-1 pb-0">
                                                                <div>
                                                                    <div class="d-flex justify-content-between align-items-center default_itineray_header_<?= $itinerary_route_counter; ?>" id="default_itineray_header">
                                                                        <h5 class="text-uppercase mb-0">Itinerary</h5>
                                                                        <button type="button" class="btn btn-outline-dribbble waves-effect btn-sm" onclick="show_add_HOTSPOTS(<?= $itinerary_route_counter; ?>)"> <i class="tf-icons ti ti-edit ti-xs me-1"></i> Customize </button>
                                                                    </div>
                                                                    <input type="hidden" name="hidden_location_name" id="hidden_location_name" value="<?= $location_name; ?>" hidden>
                                                                    <input type="hidden" name="hidden_itinerary_route_date" id="hidden_itinerary_route_date" value="<?= $itinerary_route_date; ?>" hidden>
                                                                    <span class="show_add_hotsopt_form_<?= $itinerary_route_counter; ?>" id="show_add_hotsopt_form"></span>
                                                                    <span id="show_available_hotspot_list"></span>
                                                                    <span class="show_added_hotspot_response_<?= $itinerary_route_counter; ?>" id="show_added_hotspot_response"></span>
                                                                    <span id="show_loader_response"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                            <?php endwhile;
                                            endif; ?>

                                            <div class=" card border border-primary">
                                                <div class="d-flex align-items-center justify-content-between  px-3 py-2 pt-3">
                                                    <h5 class="card-header p-0">Hotel List</h5>
                                                    <button type="button" class="btn btn-outline-dribbble waves-effect btn-sm" id="customize_hotel_btn" onclick="edit_itinerary_hotel_customize()"> <i class="tf-icons ti ti-edit ti-xs me-1"></i> Customize Hotel </button>
                                                    <button type="button" class="btn btn-outline-dribbble waves-effect btn-sm d-none" id="customize_back_hotel_btn" onclick="back_itinerary_hotel_customize()"> <i class="tf-icons ti ti-arrow-left ti-xs me-1"></i> Back To Hotel List </button>
                                                </div>

                                                <div class="d-flex justify-content-between">
                                                    <div class="d-flex p-3">
                                                        <span class="mb-0 me-4"><strong>Total Rooms</strong><span class="badge badge-center bg-primary bg-glow mx-2">1</span></span>
                                                        <span class="mb-0 me-4"><strong>Total Extra Bed</strong><span class="badge badge-center bg-primary bg-glow mx-2">1</span></span>
                                                        <span class="mb-0 me-4"><strong>Child No Bed</strong><span class="badge badge-center bg-primary bg-glow mx-2">1</span></span>
                                                    </div>

                                                    <div class="mb-0 me-3 p-3 pe-0"><strong>Total Amount For Hotel</strong><span class="badge bg-primary bg-glow ms-2">₹28,900</span></div>
                                                </div>

                                                <div id="hotel_preview_table_div">
                                                    <div class="table-responsive text-nowrap">
                                                        <table class="table table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th>Dates</th>
                                                                    <th>Location</th>
                                                                    <th>Hotel Name</th>
                                                                    <th>Room</th>
                                                                    <th>Meal</th>
                                                                    <th>Cost</th>
                                                                    <th></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="table-border-bottom-0">
                                                                <tr>
                                                                    <td>
                                                                        October 14, 2023
                                                                        <br />
                                                                        October 15, 2023
                                                                        <br />
                                                                        (2N)
                                                                    </td>
                                                                    <td>Chennai</td>
                                                                    <td id="hotel_name_edit"><span class="fw-medium">Zion by the Park</span></td>
                                                                    <td id="hotel_room_edit">Standard</td>
                                                                    <td id="hotel_meal_edit">Breakfast<br /> Lunch<br /> Dinner</td>
                                                                    <td>₹ 10,282</td>
                                                                    <td id="hotel_rowwise_submit">
                                                                        <button type="button" class="btn btn-icon btn-label-primary waves-effect" onclick="itinerary_hotel_edit_rowwise()">
                                                                            <span class="ti ti-edit"></span>
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>October 16, 2023
                                                                        <br />
                                                                        (1N)
                                                                    </td>
                                                                    <td>Pondicherry</td>
                                                                    <td><span class="fw-medium">Misty Ocean</span></td>
                                                                    <td>Premium</td>
                                                                    <td>Breakfast<br /> Lunch<br /> Dinner</td>
                                                                    <td>₹ 5,140</td>
                                                                    <td>
                                                                        <button type="button" class="btn btn-icon btn-label-primary waves-effect">
                                                                            <span class="ti ti-edit"></span>
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>October 17, 2023
                                                                        <br />
                                                                        (1N)
                                                                    </td>
                                                                    <td>Tanjore</td>
                                                                    <td><span class="fw-medium">Grand Ashoka</span></td>
                                                                    <td>Premium</td>
                                                                    <td>Breakfast<br /> Lunch<br /> Dinner</td>
                                                                    <td>₹ 5,140</td>
                                                                    <td>
                                                                        <button type="button" class="btn btn-icon btn-label-primary waves-effect">
                                                                            <span class="ti ti-edit"></span>
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>October 18, 2023
                                                                        <br />
                                                                        (1N)
                                                                    </td>
                                                                    <td>Trichy</td>
                                                                    <td><span class="fw-medium">Hotel Rockfort View</span></td>
                                                                    <td>Standard</td>
                                                                    <td>Breakfast<br /> Lunch<br /> Dinner</td>
                                                                    <td>₹ 5,140</td>
                                                                    <td>
                                                                        <button type="button" class="btn btn-icon btn-label-primary waves-effect">
                                                                            <span class="ti ti-edit"></span>
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>October 19, 2023
                                                                        <br />
                                                                        (1N)
                                                                    </td>
                                                                    <td>Madurai</td>
                                                                    <td><span class="fw-medium">Mmr Garden</span></td>
                                                                    <td>Executive</td>
                                                                    <td>Breakfast<br /> Lunch<br /> Dinner</td>
                                                                    <td>₹ 5,140</td>
                                                                    <td>
                                                                        <button type="button" class="btn btn-icon btn-label-primary waves-effect">
                                                                            <span class="ti ti-edit"></span>
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>October 20, 2023
                                                                        <br />
                                                                        (1N)
                                                                    </td>
                                                                    <td>Rameswaram</td>
                                                                    <td><span class="fw-medium">Star Palace</span></td>
                                                                    <td>Executive</td>
                                                                    <td>Breakfast<br /> Lunch<br /> Dinner</td>
                                                                    <td>₹ 5,140</td>
                                                                    <td>
                                                                        <button type="button" class="btn btn-icon btn-label-primary waves-effect">
                                                                            <span class="ti ti-edit"></span>
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>October 21, 2023
                                                                        <br />
                                                                        (1N)
                                                                    </td>
                                                                    <td>Kanyakumari</td>
                                                                    <td><span class="fw-medium">Gopi Niva Grand</span></td>
                                                                    <td>Superior</td>
                                                                    <td>Breakfast<br /> Lunch<br /> Dinner</td>
                                                                    <td>₹ 5,140</td>
                                                                    <td>
                                                                        <button type="button" class="btn btn-icon btn-label-primary waves-effect">
                                                                            <span class="ti ti-edit"></span>
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>October 22, 2023
                                                                        <br />
                                                                        (1N)
                                                                    </td>
                                                                    <td>Trivandrum</td>
                                                                    <td><span class="fw-medium">Biverah</span></td>
                                                                    <td>Executive</td>
                                                                    <td>Breakfast<br /> Lunch<br /> Dinner</td>
                                                                    <td>₹ 5,140</td>
                                                                    <td>
                                                                        <button type="button" class="btn btn-icon btn-label-primary waves-effect">
                                                                            <span class="ti ti-edit"></span>
                                                                        </button>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="d-none" id="hotel_customization_div">
                                                    <div class="mx-2 demo-inline-spacing">
                                                        <button type="button" class="btn rounded-pill btn-label-linkedin waves-effect"><i class="tf-icons ti ti-check ti-xs me-1"></i> 5 Star Hotel</button>
                                                        <button type="button" class="btn rounded-pill btn-label-pinterest waves-effect"> 4 Star Hotel </button>
                                                        <button type="button" class="btn rounded-pill btn-label-info waves-effect"> 3 Star Hotel </button>
                                                        <button type="button" class="btn rounded-pill btn-label-slack waves-effect"> 2 Star Hotel </button>
                                                        <button type="button" class="btn rounded-pill btn-label-github waves-effect"> 1 Star Hotel</button>
                                                    </div>

                                                    <div class="table-responsive text-nowrap mt-3">
                                                        <table class="table table-striped  table-sm">
                                                            <thead>
                                                                <tr>
                                                                    <th></th>
                                                                    <th>Dates</th>
                                                                    <th>Location</th>
                                                                    <th>Hotel Name</th>
                                                                    <th>Room</th>
                                                                    <th>Meal</th>
                                                                    <th>Cost</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="table-border-bottom-0">
                                                                <tr>
                                                                    <td>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input" checked>
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        Oct 14, 2023
                                                                        <br />
                                                                        Oct 15, 2023
                                                                        <br />
                                                                        (2N)
                                                                    </td>
                                                                    <td>Chennai</td>
                                                                    <td id="hotel_name_edit_customize">
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Zion by the Park <span>(5 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Lemon Tree <span>(4 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">The Residency Towers <span>(3 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Tower Park <span>(2 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium my-3">Zion Park <span>(1 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>
                                                                    </td>
                                                                    <td id="hotel_room_edit_customize">
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Standard</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Superior</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">King Room</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Standard</div>
                                                                        <div class="fw-medium py-3">Standard</div>
                                                                    </td>
                                                                    <td id="hotel_meal_edit_customize">Breakfast<br /> Lunch<br /> Dinner</td>
                                                                    <td>₹ 10,282</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input" checked>
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                    </td>
                                                                    <td>Oct 16, 2023
                                                                        <br />
                                                                        (1N)
                                                                    </td>
                                                                    <td>Pondicherry</td>
                                                                    <td>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Misty Ocean <span>(5 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Shenbaga <span>(4 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Le Pondy <span>(3 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Tower Park <span>(2 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium my-3">Zion Park <span>(1 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Premium</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Superior</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">King Room</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Standard</div>
                                                                        <div class="fw-medium py-3">Standard</div>
                                                                    </td>
                                                                    <td>Breakfast<br /> Lunch<br /> Dinner</td>
                                                                    <td>₹ 5,140</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input" checked>
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                    </td>
                                                                    <td>Oct 17, 2023
                                                                        <br />
                                                                        (1N)
                                                                    </td>
                                                                    <td>Tanjore</td>
                                                                    <td>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Grand Ashoka <span>(5 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Sangam <span>(4 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Courtyard By Marriott <span>(3 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Tower Park <span>(2 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium my-3">Zion Park <span>(1 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Premium</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Superior</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">King Room</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Standard</div>
                                                                        <div class="fw-medium py-3">Standard</div>
                                                                    </td>
                                                                    <td>Breakfast<br /> Lunch<br /> Dinner</td>
                                                                    <td>₹ 5,140</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input" checked>
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                    </td>
                                                                    <td>Oct 18, 2023
                                                                        <br />
                                                                        (1N)
                                                                    </td>
                                                                    <td>Trichy</td>
                                                                    <td>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Hotel Rockfort View <span>(5 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Courtyard By Marriott <span>(4 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Courtyard By Marriott <span>(3 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Tower Park <span>(2 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium my-3">Zion Park <span>(1 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Standard</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Superior</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">King Room</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Premium</div>
                                                                        <div class="fw-medium py-3">Standard</div>
                                                                    </td>
                                                                    <td>Breakfast<br /> Lunch<br /> Dinner</td>
                                                                    <td>₹ 5,140</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input" checked>
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                    </td>
                                                                    <td>Oct 19, 2023
                                                                        <br />
                                                                        (1N)
                                                                    </td>
                                                                    <td>Madurai</td>
                                                                    <td>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Hotel Rockfort View <span>(5 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Courtyard By Marriott <span>(4 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Courtyard By Marriott <span>(3 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Tower Park <span>(2 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium my-3">Zion Park <span>(1 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Executive</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Superior</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">King Room</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Premium</div>
                                                                        <div class="fw-medium py-3">Standard</div>
                                                                    </td>
                                                                    <td>Breakfast<br /> Lunch<br /> Dinner</td>
                                                                    <td>₹ 5,140</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input" checked>
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                    </td>
                                                                    <td>Oct 20, 2023
                                                                        <br />
                                                                        (1N)
                                                                    </td>
                                                                    <td>Rameswaram</td>
                                                                    <td>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Hotel Rockfort View <span>(5 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Courtyard By Marriott <span>(4 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Courtyard By Marriott <span>(3 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Tower Park <span>(2 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium my-3">Zion Park <span>(1 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Executive</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Superior</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">King Room</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Premium</div>
                                                                        <div class="fw-medium py-3">Standard</div>
                                                                    </td>
                                                                    <td>Breakfast<br /> Lunch<br /> Dinner</td>
                                                                    <td>₹ 5,140</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input" checked>
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                    </td>
                                                                    <td>Oct 21, 2023
                                                                        <br />
                                                                        (1N)
                                                                    </td>
                                                                    <td>Kanyakumari</td>
                                                                    <td>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Hotel Rockfort View <span>(5 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Courtyard By Marriott <span>(4 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Courtyard By Marriott <span>(3 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Tower Park <span>(2 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium my-3">Zion Park <span>(1 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Superior</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Executive</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">King Room</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Premium</div>
                                                                        <div class="fw-medium py-3">Standard</div>
                                                                    </td>
                                                                    <td>Breakfast<br /> Lunch<br /> Dinner</td>
                                                                    <td>₹ 5,140</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input" checked>
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                        <div class="fw-medium py-3">
                                                                            <input type="checkbox" class="dt-checkboxes form-check-input">
                                                                        </div>
                                                                    </td>
                                                                    <td>Oct 22, 2023
                                                                        <br />
                                                                        (1N)
                                                                    </td>
                                                                    <td>Trivandrum</td>
                                                                    <td>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Biverah <span>(5 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Courtyard By Marriott <span>(4 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Courtyard By Marriott <span>(3 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium py-3 border-bottom border-primary">Tower Park <span>(2 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>

                                                                        <div class="fw-medium my-3">Zion Park <span>(1 <i class="ti ti-star-filled ti-xs mb-1"></i> Hotel)</span></div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Executive</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Superior</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">King Room</div>
                                                                        <div class="fw-medium py-3 border-bottom border-primary">Premium</div>
                                                                        <div class="fw-medium py-3">Standard</div>
                                                                    </td>
                                                                    <td>Breakfast<br /> Lunch<br /> Dinner</td>
                                                                    <td>₹ 5,140</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="card border border-primary mt-4">
                                                <div class="d-flex align-items-center justify-content-between  px-3 py-2 pt-3">
                                                    <h5 class="card-header p-0">Vehicle List</h5>
                                                </div>
                                                <div class="d-flex justify-content-between">
                                                    <div class="d-flex p-3">
                                                        <span class="mb-0 me-4"><strong>Total Passengers</strong><span class="badge badge-center bg-primary bg-glow mx-2">6</span></span>
                                                        <span class="mb-0 me-4"><strong>Total vehicle</strong><span class="badge badge-center bg-primary bg-glow mx-2">1</span></span>
                                                    </div>
                                                    <div class="mb-0 me-3 p-3 pe-0"><strong>Total Amount For vehicle</strong><span class="badge bg-primary bg-glow ms-2">₹10,000</span></div>
                                                </div>
                                                <div id="vehicle_preview_table_div">
                                                    <div class="table-responsive text-nowrap">
                                                        <table class="table table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th>Travel Date</th>
                                                                    <th>Travel Places</th>
                                                                    <th>Distance (Kms)</th>
                                                                    <th>Sight-seeing distance (Kms)</th>
                                                                    <th>Total Distance (Kms)</th>
                                                                    <th>Time</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="table-border-bottom-0">
                                                                <tr>
                                                                    <td>
                                                                        October 14, 2023
                                                                    </td>
                                                                    <td>Chennai Local</td>
                                                                    <td>0</td>
                                                                    <td>30</td>
                                                                    <td>30</td>
                                                                    <td>2 hours 30 minutes</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>October 15, 2023
                                                                    </td>
                                                                    <td>Chennai to
                                                                        <br />
                                                                        Tanjore
                                                                    </td>
                                                                    <td>345</td>
                                                                    <td>25</td>
                                                                    <td>370</td>
                                                                    <td>8 hours 30 minutes</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>October 17, 2023
                                                                    </td>
                                                                    <td>Tanjore to
                                                                        <br />
                                                                        Trichy
                                                                    </td>
                                                                    <td>60</td>
                                                                    <td>10</td>
                                                                    <td>70</td>
                                                                    <td>5 hours 00 minutes</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>October 18, 2023
                                                                    </td>
                                                                    <td>Trichy to
                                                                        <br />
                                                                        Madurai
                                                                    </td>
                                                                    <td>132</td>
                                                                    <td>28</td>
                                                                    <td>160</td>
                                                                    <td>N/A</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>October 19, 2023
                                                                    </td>
                                                                    <td>Madurai to
                                                                        <br />
                                                                        Kanyakumari
                                                                    </td>
                                                                    <td>244</td>
                                                                    <td>46</td>
                                                                    <td>290</td>
                                                                    <td>N/A</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>October 20, 2023
                                                                    </td>
                                                                    <td>Kanyakumari to
                                                                        <br />
                                                                        Trivandrum
                                                                    </td>
                                                                    <td>95</td>
                                                                    <td>120</td>
                                                                    <td>215</td>
                                                                    <td>N/A</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-12">
                                                    <div class="card p-3">
                                                        <h5 class="card-header p-0 mb-2">Vehicle Details</h5>
                                                        <div class="order-calculations">
                                                            <div class="d-flex justify-content-between mb-2">
                                                                <span class="text-heading">Indigo * 2</span>
                                                                <h6 class="mb-0">₹2,760</h6>
                                                            </div>
                                                            <div class="d-flex justify-content-between mb-2">
                                                                <span class="text-heading fw-bold">Total Vehicle Cost</span>
                                                                <h6 class="mb-0 fw-bold">₹2,760</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="card p-3">
                                                        <h5 class="card-header p-0 mb-2">Overall Cost</h5>
                                                        <div class="order-calculations">
                                                            <div class="d-flex justify-content-between mb-2">
                                                                <span class="text-heading">Gross Total for The Package</span>
                                                                <h6 class="mb-0">₹1,37,304</h6>
                                                            </div>

                                                            <div class="d-flex justify-content-between mb-2">
                                                                <span class="text-heading">GST @ 5 % On The total Package </span>
                                                                <h6 class="mb-0">₹6,865</h6>
                                                            </div>

                                                            <div class="d-flex justify-content-between mb-2">
                                                                <span class="text-heading fw-bold">Nett Payable To Doview Holidays India Pvt ltd</span>
                                                                <h6 class="mb-0 fw-bold">₹1,44,169</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-between">
                                                <div class="demo-inline-spacing">
                                                    <button type="button" class="btn rounded-pill btn-google-plus waves-effect waves-light">
                                                        <i class="tf-icons ti ti-mail ti-xs me-1"></i> Share Via Email
                                                    </button>
                                                    <button type="button" class="btn rounded-pill btn-success waves-effect waves-light">
                                                        <i class="tf-icons ti ti-brand-whatsapp ti-xs me-1"></i> Share Via Whatsapp
                                                    </button>
                                                </div>
                                                <div class="demo-inline-spacing">
                                                    <button type="button" class="btn btn-primary waves-effect waves-light">
                                                        <span class="ti-xs ti ti-check me-1"></span>Confirm
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
    <script>
        function show_add_HOTSPOTS(itinerary_count) {
            var hidden_location_name = $('#hidden_location_name').val();
            var hidden_itinerary_route_date = $('#hidden_itinerary_route_date').val();

            $.ajax({
                type: 'post',
                url: 'engine/ajax/__ajax_add_new_hotspot_for_itinerary_plan.php?type=show_form',
                data: {
                    hidden_location_name: hidden_location_name,
                    hidden_itinerary_route_date: hidden_itinerary_route_date,
                    hidden_itinerary_count: itinerary_count,
                },
                success: function(response) {
                    $('#default_itineray_header.default_itineray_header_' + itinerary_count).addClass('d-none');
                    $('#show_added_hotspot_response.show_added_hotspot_response_' + itinerary_count).html('');
                    $('#show_add_hotsopt_form.show_add_hotsopt_form_' + itinerary_count).html(response);
                }
            });
        }

        function show_added_ITINERARY_DETAILS(itinerary_count) {
            $.ajax({
                type: 'post',
                url: 'engine/ajax/__ajax_show_added_hotspot_in_itinerary_plan.php?type=show_form',
                success: function(response) {
                    $('#default_itineray_header.default_itineray_header_' + itinerary_count).removeClass('d-none');
                    $('#show_add_hotsopt_form.show_add_hotsopt_form_' + itinerary_count).html('');
                    $('#show_added_hotspot_response.show_added_hotspot_response_' + itinerary_count).html(response);
                }
            });
        }
    </script>
<?php
endif;
/* else :
    echo "Request Ignored";
endif; */

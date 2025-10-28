<?php

include_once('../jackus.php');

$itinerary_plan_ID = 103;

/* function get_HOTEL_ROOM_ITINERARY_PLAN($itinerary_plan_ID)
{
    // Fetch itinerary plan details
    $itinerary_plan_query = sqlQUERY_LABEL("SELECT `expecting_budget`, `no_of_nights`, `preferred_room_count`, `total_extra_bed`, `total_child_with_bed`, `total_child_without_bed`, `total_adult`, `total_children`, `meal_plan_breakfast`, `meal_plan_lunch`, `meal_plan_dinner` FROM `dvi_itinerary_plan_details` WHERE  `deleted` = '0' AND `itinerary_plan_ID` = '$itinerary_plan_ID' ") or die("#1-UNABLE_TO_COLLECT_ITINERARY_PLAN_DETAILS:" . sqlERROR_LABEL());

    $itinerary_plan = sqlFETCHARRAY_LABEL($itinerary_plan_query);

    $expecting_budget = $itinerary_plan['expecting_budget'];
    $no_of_nights = $itinerary_plan['no_of_nights'];
    $preferred_room_count = $itinerary_plan['preferred_room_count'];
    $total_extra_bed = $itinerary_plan['total_extra_bed'];
    $total_child_with_bed = $itinerary_plan['total_child_with_bed'];
    $total_child_without_bed = $itinerary_plan['total_child_without_bed'];
    $total_adult = $itinerary_plan['total_adult'];
    $total_children = $itinerary_plan['total_children'];
    $meal_plan_breakfast = $itinerary_plan['meal_plan_breakfast'];
    $meal_plan_lunch = $itinerary_plan['meal_plan_lunch'];
    $meal_plan_dinner = $itinerary_plan['meal_plan_dinner'];
    $food_required_count = ($total_adult + $total_children);

    if ($preferred_room_count > 1) {
        $food_required_count = ($food_required_count / $preferred_room_count);
    } else {
        $food_required_count = $food_required_count;
    }

    $hotel_budget = ($expecting_budget * ITINERARY_BUDGET_HOTEL_PERCENTAGE / 100);

    // Fetch hotels and rooms based on criteria for all dates in the itinerary plan
    $select_hotel_room_query = sqlQUERY_LABEL("
        SELECT 
            ITINEARY_ROUTE_DETAILS.`itinerary_route_ID`, 
            ITINEARY_ROUTE_DETAILS.`location_id`, 
            ITINEARY_ROUTE_DETAILS.`next_visiting_location`, 
            ITINEARY_ROUTE_DETAILS.`itinerary_route_date`, 
            STORED_LOCATION.`destination_location_lattitude`, 
            STORED_LOCATION.`destination_location_longitude`,
            HOTEL.`hotel_id`, 
            HOTEL.`hotel_name`, 
            HOTEL.`hotel_category`, 
            HOTEL.`hotel_breafast_cost`, 
            HOTEL.`hotel_lunch_cost`, 
            HOTEL.`hotel_dinner_cost`, 
            HOTEL.`hotel_latitude`, 
            HOTEL.`hotel_longitude`,
            ROOMS.`room_id`,
            ROOMS.`room_type_id`,
            ROOMS.`gst_type`,
            ROOMS.`gst_percentage`,
            ROOMS.`extra_bed_charge`,
            ROOMS.`child_with_bed_charge`,
            ROOMS.`child_without_bed_charge`,
            ROOMS.`hotel_id`,
            MONTHNAME(ITINEARY_ROUTE_DETAILS.itinerary_route_date) as month,
            YEAR(ITINEARY_ROUTE_DETAILS.itinerary_route_date) as year,
            CASE 
                WHEN DAY(ITINEARY_ROUTE_DETAILS.itinerary_route_date) < 10 THEN CONCAT('day_', CAST(DAY(ITINEARY_ROUTE_DETAILS.itinerary_route_date) AS CHAR))
                ELSE CONCAT('day_', CAST(DAY(ITINEARY_ROUTE_DETAILS.itinerary_route_date) AS CHAR))
            END as formatted_day,
            (6371 * acos(cos(radians(STORED_LOCATION.`destination_location_lattitude`)) * cos(radians(HOTEL.`hotel_latitude`)) * cos(radians(HOTEL.`hotel_longitude`) - radians(STORED_LOCATION.`destination_location_longitude`)) + sin(radians(STORED_LOCATION.`destination_location_lattitude`)) * sin(radians(HOTEL.`hotel_latitude`)))) AS distance_in_km
        FROM 
            `dvi_itinerary_route_details` ITINEARY_ROUTE_DETAILS
        LEFT JOIN 
            `dvi_stored_locations` STORED_LOCATION 
        ON 
            STORED_LOCATION.`location_ID` = ITINEARY_ROUTE_DETAILS.`location_id` 
        LEFT JOIN 
            `dvi_hotel` HOTEL
        ON 
            1=1
        LEFT JOIN
            `dvi_hotel_rooms` ROOMS
        ON 
            ROOMS.`hotel_id` = HOTEL.`hotel_id`
        WHERE 
            ITINEARY_ROUTE_DETAILS.`deleted` = '0' 
            AND ITINEARY_ROUTE_DETAILS.`status` = '1' 
            AND ITINEARY_ROUTE_DETAILS.`itinerary_plan_ID` = '$itinerary_plan_ID'
            AND ITINEARY_ROUTE_DETAILS.`itinerary_route_date` NOT IN (SELECT MAX(`itinerary_route_date`) FROM `dvi_itinerary_route_details`)
            AND HOTEL.`hotel_latitude` IS NOT NULL
            AND HOTEL.`hotel_longitude` IS NOT NULL
            AND ROOMS.`room_id` IS NOT NULL
            AND ROOMS.`room_type_id` IS NOT NULL
            AND (6371 * acos(cos(radians(STORED_LOCATION.`destination_location_lattitude`)) * cos(radians(HOTEL.`hotel_latitude`)) * cos(radians(HOTEL.`hotel_longitude`) - radians(STORED_LOCATION.`destination_location_longitude`)) + sin(radians(STORED_LOCATION.`destination_location_lattitude`)) * sin(radians(HOTEL.`hotel_latitude`)))) <= 20
        ORDER BY 
            ITINEARY_ROUTE_DETAILS.`itinerary_route_date` ASC, distance_in_km ASC
    ") or die("#2-UNABLE_TO_COLLECT_HOTEL_ROOM_DETAILS:" . sqlERROR_LABEL());

    // Initialize arrays to store hotel rooms grouped by date for each budget group
    $hotel_room_dates = [];

    // Fetch all hotel rooms and group them by date
    while ($row = sqlFETCHARRAY_LABEL($select_hotel_room_query)) {
        $itinerary_route_date = $row['itinerary_route_date'];
        $hotel_id = $row['hotel_id'];

        if (!isset($hotel_room_dates[$itinerary_route_date])) {
            $hotel_room_dates[$itinerary_route_date] = [];
        }
        if (!isset($hotel_room_dates[$itinerary_route_date][$hotel_id])) {
            $hotel_room_dates[$itinerary_route_date][$hotel_id] = [];
        }
        $hotel_room_dates[$itinerary_route_date][$hotel_id][] = $row;
    }

    // Initialize arrays to store the final structured hotel room details for each budget group
    $structured_hotel_room_details = [
        'group1' => [],
        'group2' => [],
        'group3' => [],
        'group4' => [],
    ];

    // Define budget multipliers for each group
    $budget_multipliers = [
        'group1' => $hotel_budget,
        'group2' => $hotel_budget * 1.2,
        'group3' => $hotel_budget * 1.4,
        'group4' => $hotel_budget * 1.6,
    ];

    // Function to check if a room is already assigned in any group on the same date
    function isRoomAssigned($hotel_id, $room_id, $date, $structured_hotel_room_details)
    {
        foreach ($structured_hotel_room_details as $group => $dates) {
            if (isset($dates[$date])) {
                foreach ($dates[$date] as $room) {
                    if ($room['hotel_id'] == $hotel_id && $room['room_id'] == $room_id) {
                        return true;
                    }
                }
            }
        }
        return false;
    }

    // Process each date separately for each budget group
    foreach ($hotel_room_dates as $date => $hotels) {
        foreach ($structured_hotel_room_details as $group => &$group_dates) {
            $rooms_assigned = 0;
            $group_budget = $budget_multipliers[$group];
            $no_available_rooms = true; // Flag to track if no rooms are available

            foreach ($hotels as $hotel_id => $hotel_rooms) {
                // Get available room count for the current hotel
                $room_count = getAVILABLEROOMCOUNT($hotel_id);

                // Check if the preferred room count is greater than the available room count
                if ($preferred_room_count >= $room_count) {
                    // Skip this hotel if preferred room count exceeds available room count
                    continue;
                }

                // Sort the hotel rooms by price per night
                usort($hotel_rooms, function ($a, $b) {
                    $price_a = getROOM_PRICEBOOK_DETAILS($a['hotel_id'], $a['room_id'], $a['year'], $a['month'], $a['formatted_day'], 'room_rate_for_the_day');
                    $price_b = getROOM_PRICEBOOK_DETAILS($b['hotel_id'], $b['room_id'], $b['year'], $b['month'], $b['formatted_day'], 'room_rate_for_the_day');
                    return $price_a - $price_b; // Sort by price
                });

                // Assign rooms while keeping track of the total assigned rooms
                foreach ($hotel_rooms as $row) {
                    if ($rooms_assigned >= $preferred_room_count) {
                        break 2; // Break out of both foreach loops when preferred room count is met
                    }

                    // Check if the room is already assigned in any group on the same date
                    if (isRoomAssigned($hotel_id, $row['room_id'], $date, $structured_hotel_room_details)) {
                        continue;
                    }

                    // Extract data for each room
                    $itinerary_plan_id = $itinerary_plan_ID;
                    $itinerary_route_id = $row['itinerary_route_ID'];
                    $itinerary_route_date = $row['itinerary_route_date'];
                    $hotel_category = $row['hotel_category'];
                    $room_id = $row['room_id'];
                    $room_type_id = $row['room_type_id'];
                    $gst_type = $row['gst_type'];
                    $gst_percentage = $row['gst_percentage'];
                    $extra_bed_charge = $row['extra_bed_charge'];
                    $child_with_bed_charge = $row['child_with_bed_charge'];
                    $child_without_bed_charge = $row['child_without_bed_charge'];
                    $hotel_breafast_cost = $row['hotel_breafast_cost'];
                    $hotel_lunch_cost = $row['hotel_lunch_cost'];
                    $hotel_dinner_cost = $row['hotel_dinner_cost'];

                    // Calculate the total available rooms for the current hotel and room type
                    $total_available_room = getHOTELANDROOMTYPEWISE_AVAILABLE_COUNT($hotel_id, $room_id);

                    if ($rooms_assigned + $total_available_room <= $preferred_room_count) {
                        $room_qty_to_assign = $total_available_room;
                        $rooms_assigned += $total_available_room;
                    } else {
                        $room_qty_to_assign = $preferred_room_count - $rooms_assigned;
                        $rooms_assigned = $preferred_room_count;
                    }

                    $total_hotel_breakfast_cost = ($meal_plan_breakfast == 1) ? (($food_required_count * $hotel_breafast_cost) * $room_qty_to_assign) : 0;
                    $total_hotel_lunch_cost = ($meal_plan_lunch == 1) ? (($food_required_count * $hotel_lunch_cost) * $room_qty_to_assign) : 0;
                    $total_hotel_dinner_cost = ($meal_plan_dinner == 1) ? (($food_required_count * $hotel_dinner_cost) * $room_qty_to_assign) : 0;

                    // Calculate the total price for the hotel room
                    $total_price = getROOM_PRICEBOOK_DETAILS($hotel_id, $room_id, $row['year'], $row['month'], $row['formatted_day'], 'room_rate_for_the_day');

                    // Check if the total price is within the group budget
                    if ($total_price <= $group_budget || ($group !== 'group1' && $total_price == 0)) {
                        $group_dates[$date][] = [
                            'itinerary_plan_id' => $itinerary_plan_id,
                            'itinerary_route_id' => $itinerary_route_id,
                            'itinerary_plan_hotel_room_details_ID' => get_ASSIGNED_HOTEL_FOR_ITINEARY_PLAN_DETAILS($itinerary_plan_id, $itinerary_route_id, $hotel_id, $room_type_id, $room_id, 'get_assigned_hotel_itineary_room_id'),
                            'hotel_id' => $hotel_id,
                            'room_type_id' => $room_type_id,
                            'room_id' => $room_id,
                            'price_per_night' => $total_price,
                            'gst_type' => $gst_type,
                            'gst_percentage' => $gst_percentage,
                            'total_extra_bed' => $total_extra_bed,
                            'total_child_with_bed' => $total_child_with_bed,
                            'total_child_without_bed' => $total_child_without_bed,
                            'extra_bed_charge' => $extra_bed_charge,
                            'child_with_bed_charge' => $child_with_bed_charge,
                            'child_without_bed_charge' => $child_without_bed_charge,
                            'total_hotel_breakfast_cost' => $total_hotel_breakfast_cost,
                            'hotel_breafast_cost' => $hotel_breafast_cost,
                            'hotel_lunch_cost' => $hotel_lunch_cost,
                            'hotel_dinner_cost' => $hotel_dinner_cost,
                            'total_hotel_lunch_cost' => $total_hotel_lunch_cost,
                            'total_hotel_dinner_cost' => $total_hotel_dinner_cost,
                            'itinerary_route_date' => $itinerary_route_date,
                            'hotel_category' => $hotel_category,
                            'meal_plan_breakfast' => $meal_plan_breakfast,
                            'meal_plan_lunch' => $meal_plan_lunch,
                            'meal_plan_dinner' => $meal_plan_dinner,
                            'room_quantity' => $room_qty_to_assign, // Assign room quantity
                        ];
                        $no_available_rooms = false; // Rooms were assigned, so set flag to false
                    }
                }
            }

            // Ensure dates are added to each group, even if no rooms are assigned
            if (!isset($group_dates[$date])) {
                $group_dates[$date] = [];
            }

            // If no rooms were available, reassign an existing room for this date
            if ($no_available_rooms) {
                foreach ($structured_hotel_room_details as $existing_group => $existing_dates) {
                    if ($existing_group !== $group && isset($existing_dates[$date])) {
                        foreach ($existing_dates[$date] as $existing_room) {
                            $group_dates[$date][] = $existing_room;
                            break 2; // Assign one room and break out
                        }
                    }
                }
            }
        }
    }

    // Remove empty groups from the structured hotel room details
    foreach ($structured_hotel_room_details as $group => $dates) {
        if (empty($dates)) {
            unset($structured_hotel_room_details[$group]);
        } else {
            // Sort the hotel room dates array by date in ascending order for each group
            ksort($structured_hotel_room_details[$group]);
        }
    }

    // Skip the last route date if there are no hotels available for each group
    foreach ($structured_hotel_room_details as $group => $dates) {
        array_pop($structured_hotel_room_details[$group]);
    }

    return $structured_hotel_room_details;
} */

$result = get_HOTEL_ROOM_FOR_ITINERARY($itinerary_plan_ID);

echo "<pre>";
print_r($result);
echo "</pre>";

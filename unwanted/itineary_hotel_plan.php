<?php

include_once('../jackus.php');

$itinerary_plan_ID = 1;

$select_itinerary_plan_details_query = sqlQUERY_LABEL("SELECT `expecting_budget`, `no_of_nights`, `total_adult`, `total_children`, `total_infants`, `preferred_room_count`, `total_extra_bed`,  `meal_plan_breakfast`,`meal_plan_lunch`,`meal_plan_dinner` FROM `dvi_itinerary_plan_details` WHERE `deleted` = '0' and `itinerary_plan_ID` = '$itinerary_plan_ID'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
while ($fetch_itineary_data = sqlFETCHARRAY_LABEL($select_itinerary_plan_details_query)) :
    $expecting_budget = $fetch_itineary_data['expecting_budget'];
    $no_of_nights = $fetch_itineary_data['no_of_nights'];
    $total_adult = $fetch_itineary_data['total_adult'];
    $total_children = $fetch_itineary_data['total_children'];
    $total_infants = $fetch_itineary_data['total_infants'];
    $preferred_room_count = $fetch_itineary_data["preferred_room_count"];
    $total_extra_bed = $fetch_itineary_data["total_extra_bed"];
    $total_child_no_bed = $fetch_itineary_data["total_child_no_bed"];
    $meal_plan_breakfast = $fetch_itineary_data["meal_plan_breakfast"];
    $meal_plan_lunch = $fetch_itineary_data["meal_plan_lunch"];
    $meal_plan_dinner = $fetch_itineary_data["meal_plan_dinner"];
endwhile;

$hotel_budget = ($expecting_budget * ITINERARY_BUDGET_HOTEL_PERCENTAGE) / 100;
$perday_budget = ($hotel_budget / $no_of_nights) / $preferred_room_count;
echo $perday_budget;

$select_itineary_route_details = sqlQUERY_LABEL("
    SELECT 
        ITINEARY_ROUTE_DETAILS.`location_id`, 
        ITINEARY_ROUTE_DETAILS.`itinerary_route_date`, 
        ITINEARY_ROUTE_DETAILS.`next_visiting_location`, 
        STORED_LOCATION.`destination_location_lattitude`, 
        STORED_LOCATION.`destination_location_longitude`,
        HOTEL.`hotel_id`, 
        HOTEL.`hotel_name`, 
        HOTEL.`hotel_latitude`, 
        HOTEL.`hotel_longitude`,
        ROOMS.`room_id`,
        ROOMS.`room_type_id`,
        ROOMS.`room_title`,
        ROOMS.`extra_bed_charge`,
        ROOMS.`child_with_bed_charge`,
        ROOMS.`child_without_bed_charge`,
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
    GROUP BY 
        ITINEARY_ROUTE_DETAILS.`itinerary_route_date`,
        HOTEL.`hotel_id`
    HAVING 
        distance_in_km <= 50
    ORDER BY 
        ITINEARY_ROUTE_DETAILS.`itinerary_route_date` ASC,
        distance_in_km ASC
") or die("#1-UNABLE_TO_COLLECT_ITINEARY_TRAVELLER_DETAILS_LIST:" . sqlERROR_LABEL());

echo "<table border='1'>
<tr>
<th>Location ID</th>
<th>Itinerary Route Date</th>
<th>Next Visiting Location</th>
<th>Destination Latitude</th>
<th>Destination Longitude</th>
<th>Hotel ID</th>
<th>Hotel Name</th>
<th>Hotel Latitude</th>
<th>Hotel Longitude</th>
</tr>";

while ($row = sqlFETCHARRAY_LABEL($select_itineary_route_details)) :
    // Display hotel details in one row
    echo "<tr>";
    echo "<td>" . $row['location_id'] . "</td>";
    echo "<td>" . $row['itinerary_route_date'] . "</td>";
    echo "<td>" . $row['next_visiting_location'] . "</td>";
    echo "<td>" . $row['destination_location_lattitude'] . "</td>";
    echo "<td>" . $row['destination_location_longitude'] . "</td>";
    echo "<td>" . $row['hotel_id'] . "</td>";
    echo "<td>" . $row['hotel_name'] . "</td>";
    echo "<td>" . $row['hotel_latitude'] . "</td>";
    echo "<td>" . $row['hotel_longitude'] . "</td>";
    echo "</tr>";

    // Query to fetch room details for the current hotel
    $hotel_id = $row['hotel_id'];
    $select_room_details = sqlQUERY_LABEL("
        SELECT 
            ROOMS.`room_id`,
            ROOMS.`room_type_id`,
            ROOMS.`room_title`,
            ROOMS.`extra_bed_charge`,
            ROOMS.`child_with_bed_charge`,
            ROOMS.`child_without_bed_charge`
        FROM 
            `dvi_hotel_rooms` ROOMS
        WHERE 
            ROOMS.`hotel_id` = '$hotel_id'
    ") or die("#2-UNABLE_TO_COLLECT_ROOM_DETAILS:" . sqlERROR_LABEL());

    echo "<tr>
<th>Room ID</th>
<th>Room Type ID</th>
<th>Room Title</th>
<th>Extra Bed Charge</th>
<th>Child with Bed Charge</th>
<th>Child without Bed Charge</th>
<th>Price per Night</th></tr>";

    // Display room details for the current hotel
    while ($room_row = sqlFETCHARRAY_LABEL($select_room_details)) {
        echo "<tr>";
        echo "<td>" . $room_row['room_id'] . "</td>";
        echo "<td>" . $room_row['room_type_id'] . "</td>";
        echo "<td>" . $room_row['room_title'] . "</td>";
        echo "<td>" . $room_row['extra_bed_charge'] . "</td>";
        echo "<td>" . $room_row['child_with_bed_charge'] . "</td>";
        echo "<td>" . $room_row['child_without_bed_charge'] . "</td>";
        echo "<td>" . getROOM_PRICEBOOK_DETAILS($hotel_id, $room_row['room_id'], $row['year'], $row['month'], $row['formatted_day'], 'room_rate_for_the_day') . "</td>";
        echo "</tr>";

        /* $month = $row['month'];
        $room_id = $room_row['room_id'];
        $formatted_day = $row['formatted_day'];
        $year = $row['year'];
        $pricebook_check_query = "SELECT `hotel_price_book_id` FROM `dvi_hotel_room_price_book` WHERE `hotel_id` = '$hotel_id' AND `month` = '$month' and `room_id` = '$room_id'";
        $pricebook_check_result = sqlQUERY_LABEL($pricebook_check_query);
        $pricebook_check_count = sqlNUMOFROW_LABEL($pricebook_check_result);

        if ($pricebook_check_count > 0) {
            // Price book entry exists, update the price
            $random_number = rand(1000, 9999);
            $update_price_query = "UPDATE `dvi_hotel_room_price_book` SET `$formatted_day` = '$random_number', `year` = '$year' WHERE `hotel_id` = '$hotel_id' AND `month` = '$month' and `room_id` = '$room_id'";
            $update_result = sqlQUERY_LABEL($update_price_query);
            if (!$update_result) {
                echo "Error updating price: " . sqlERROR_LABEL();
            }
        } else {
            // Price book entry doesn't exist, insert a new entry
            $random_number = rand(1000, 9999);
            $insert_price_query = "INSERT INTO `dvi_hotel_room_price_book` (`hotel_id`, `month`, `year`, `room_id`, `$formatted_day`)  VALUES ('$hotel_id', '$month', '$room_id', '$random_number')";
            $insert_result = sqlQUERY_LABEL($insert_price_query);
            if (!$insert_result) {
                echo "Error inserting price: " . sqlERROR_LABEL();
            }
        } */
    }

endwhile;
echo "</table>";

/* ini_set('display_errors', 1);
ini_set('log_errors', 1); */

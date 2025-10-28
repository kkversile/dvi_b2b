<?php

include_once('../jackus.php');
ini_set('display_errors', 1);
ini_set('log_errors', 1);

$query = "SELECT
    main.*,
    rr.room_ID,
    rr.room_type_id,
    rr.preferred_for,
    rr.room_title,
    rr.room_ref_code,
    rr.air_conditioner_availability,
    rr.total_max_adults,
    rr.total_max_childrens,
    rr.check_in_time,
    rr.check_out_time,
    rr.gst_type,
    rr.gst_percentage,
    rr.breakfast_included,
    rr.lunch_included,
    rr.dinner_included
FROM (
    SELECT
        r.itinerary_route_ID,
        r.location_name AS route_location_name,
        r.location_latitude AS route_latitude,
        r.location_longtitude AS route_longitude,
        h.hotel_id,
        h.hotel_name,
        h.hotel_category,
        h.hotel_latitude,
        h.hotel_longitude,
        ROUND(6371 * ACOS(COS(RADIANS(r.location_latitude)) * COS(RADIANS(h.hotel_latitude)) * COS(RADIANS(h.hotel_longitude) - RADIANS(r.location_longtitude)) + SIN(RADIANS(r.location_latitude)) * SIN(RADIANS(h.hotel_latitude))), 2) AS distance_in_km,
        ROW_NUMBER() OVER (PARTITION BY r.itinerary_route_ID ORDER BY ROUND(6371 * ACOS(COS(RADIANS(r.location_latitude)) * COS(RADIANS(h.hotel_latitude)) * COS(RADIANS(h.hotel_longitude) - RADIANS(r.location_longtitude)) + SIN(RADIANS(r.location_latitude)) * SIN(RADIANS(h.hotel_latitude))), 2)) AS hotel_row_number
    FROM
        dvi_itinerary_route_details r
        JOIN
        dvi_hotel h
        ON
        h.status = 1
        AND h.hotel_latitude IS NOT NULL AND h.hotel_longitude IS NOT NULL
        AND TRIM(h.hotel_latitude) <> '' AND TRIM(h.hotel_longitude) <> ''
    ORDER BY
        r.itinerary_route_ID, distance_in_km
    LIMIT
        3
) main
LEFT JOIN (
    SELECT
        ro.hotel_id,
        ro.room_ID,
        ro.room_type_id,
        ro.preferred_for,
        ro.room_title,
        ro.room_ref_code,
        ro.air_conditioner_availability,
        ro.total_max_adults,
        ro.total_max_childrens,
        ro.check_in_time,
        ro.check_out_time,
        ro.gst_type,
        ro.gst_percentage,
        ro.breakfast_included,
        ro.lunch_included,
        ro.dinner_included,
        ROW_NUMBER() OVER (PARTITION BY ro.hotel_id ORDER BY ro.room_type_id) AS room_row_number
    FROM
        dvi_hotel_rooms ro
    WHERE
        ro.status = 1 -- Assuming '1' indicates an active status
) rr
ON
    main.hotel_id = rr.hotel_id
WHERE
    main.hotel_row_number <= 3 AND rr.room_row_number <= 3";

$result = sqlQUERY_LABEL($query);

if ($result) {
    while ($row = sqlFETCHARRAY_LABEL($result)) {
        // Display details for each hotel
        echo "Itinerary Route ID: " . $row['itinerary_route_ID'] . "<br>";
        echo "Location Name: " . $row['route_location_name'] . "<br>";
        // ... Continue for other columns

        // Display room information for each hotel
        echo "Room ID: " . $row['room_ID'] . "<br>";
        echo "Room Type ID: " . $row['room_type_id'] . "<br>";
        // ... Continue for other room columns

        echo "<hr>";
    }
} else {
    echo "Error: " . sqlERROR_LABEL(); // Assuming sqlERROR_LABEL() returns the MySQL error message
}

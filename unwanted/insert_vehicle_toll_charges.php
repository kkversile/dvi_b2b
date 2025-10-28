<?php

set_time_limit(0);
include_once('../jackus.php');

// Loop through each Location ID
for ($location_id = 1; $location_id <= 158577; $location_id++) {
    // Loop through each vehicle type ID
    for ($vehicleTypeId = 1; $vehicleTypeId <= 20; $vehicleTypeId++) {
        // Check if a record already exists for the Location ID and vehicle type ID combination
        $existingRecord = sqlQUERY_LABEL("SELECT `vehicle_toll_charge_ID` FROM `dvi_vehicle_toll_charges` WHERE `location_id` = '$location_id' AND `vehicle_type_id` = '$vehicleTypeId'");

        // If no record exists, insert a new one; otherwise, skip
        if (sqlNUMOFROW_LABEL($existingRecord) == 0) {
            // Generate a random parking charge in the range of 500 to 2500
            $parkingCharge = rand(1500, 4000);

            // Insert new record
            $sql = "INSERT INTO `dvi_vehicle_toll_charges` 
                    (`location_id`, `vehicle_type_id`, `toll_charge`, `createdon`, `status`, `deleted`) 
                    SELECT '$location_id', '$vehicleTypeId', '$parkingCharge', NOW(), 1, 0
                    FROM DUAL
                    WHERE NOT EXISTS (
                        SELECT 1 FROM `dvi_vehicle_toll_charges` 
                        WHERE `location_id` = '$location_id' AND `vehicle_type_id` = '$vehicleTypeId'
                    )";

            if (sqlQUERY_LABEL($sql)) {
                echo "Record inserted successfully for Location ID: $location_id, Vehicle Type ID: $vehicleTypeId <br>";
            } else {
                echo "Error inserting record for Location ID: $location_id, Vehicle Type ID: $vehicleTypeId <br>";
            }
        } else {
            echo "Record already exists for Location ID: $location_id, Vehicle Type ID: $vehicleTypeId <br>";
        }
    }
}

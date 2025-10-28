<?php

set_time_limit(0);
include_once('../jackus.php');

// Loop through each hotspot ID
for ($hotspotId = 1; $hotspotId <= 279; $hotspotId++) {
    // Loop through each vehicle type ID
    for ($vehicleTypeId = 1; $vehicleTypeId <= 20; $vehicleTypeId++) {
        // Generate a random parking charge in the range of 500 to 2500
        $parkingCharge = rand(500, 2500);

        // Check if a record already exists for the hotspot ID and vehicle type ID combination
        $existingRecord = sqlQUERY_LABEL("SELECT * FROM `dvi_hotspot_vehicle_parking_charges` WHERE `hotspot_id` = '$hotspotId' AND `vehicle_type_id` = '$vehicleTypeId'");

        // If a record exists, update it; otherwise, insert a new record
        if (sqlNUMOFROW_LABEL($existingRecord) > 0) {
            // Update existing record
            $sql = "UPDATE `dvi_hotspot_vehicle_parking_charges` 
                    SET `parking_charge` = '$parkingCharge', `updatedon` = NOW(), `status` = 1 
                    WHERE `hotspot_id` = '$hotspotId' AND `vehicle_type_id` = '$vehicleTypeId'";

            if (sqlQUERY_LABEL($sql)) {
                echo "Record updated successfully for Hotspot ID: $hotspotId, Vehicle Type ID: $vehicleTypeId <br>";
            } else {
                echo "Error updating record for Hotspot ID: $hotspotId, Vehicle Type ID: $vehicleTypeId <br>";
            }
        } else {
            // Insert new record
            $sql = "INSERT INTO `dvi_hotspot_vehicle_parking_charges` 
                    (`hotspot_id`, `vehicle_type_id`, `parking_charge`, `createdon`, `status`, `deleted`) 
                    VALUES ('$hotspotId', '$vehicleTypeId', '$parkingCharge', NOW(), 1, 0)";

            if (sqlQUERY_LABEL($sql)) {
                echo "Record inserted successfully for Hotspot ID: $hotspotId, Vehicle Type ID: $vehicleTypeId <br>";
            } else {
                echo "Error inserting record for Hotspot ID: $hotspotId, Vehicle Type ID: $vehicleTypeId <br>";
            }
        }
    }
}

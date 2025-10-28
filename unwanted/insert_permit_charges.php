<?php

set_time_limit(0);
include_once('../jackus.php');

// Assuming you have an array of vendor IDs with corresponding vehicle type IDs
// Example: ['vendor_id' => 'vehicle_type_id']
$vendorVehicleTypeMapping = [
    3 => [7, 8], // Example: Vendor ID 3 corresponds to Vehicle Type ID 7
    4 => [9, 10], // Example: Vendor ID 4 corresponds to Vehicle Type ID 9
    5 => [11, 12], // Example: Vendor ID 5 corresponds to Vehicle Type IDs 11 and 12
    6 => [13, 14], // Example: Vendor ID 5 corresponds to Vehicle Type IDs 11 and 12
    7 => [15, 16, 17], // Example: Vendor ID 5 corresponds to Vehicle Type IDs 11 and 12
    8 => [18, 19] // Example: Vendor ID 5 corresponds to Vehicle Type IDs 11 and 12
];

// Loop through each state ID
for ($stateId = 1; $stateId <= 34; $stateId++) {
    // Loop through each vendor ID
    foreach ($vendorVehicleTypeMapping as $vendorId => $vehicleTypeIds) {
        // If the vehicle type IDs is an array, loop through each one
        if (is_array($vehicleTypeIds)) {
            foreach ($vehicleTypeIds as $vehicleTypeId) {
                // Generate 33 records for each state, vendor, and vehicle type combination
                for ($i = 1; $i <= 34; $i++) {
                    if ($i !== $stateId) {
                        // Generate a random permit cost (you can adjust the range as needed)
                        $permitCost = rand(1000, 5000); // Example range of permit cost

                        // Check if a record with the same source state, destination state, vendor ID, and vehicle type ID exists
                        $sqlCheckDuplicate = sqlQUERY_LABEL("SELECT permit_cost_id 
                                      FROM `dvi_permit_cost` 
                                      WHERE `source_state_id` = '$stateId' 
                                      AND `destination_state_id` = '$i'
                                      AND `vendor_id` = '$vendorId' 
                                      AND `vehicle_type_id` = '$vehicleTypeId'");

                        // Fetch the record if a duplicate exists
                        $existingRecord = sqlFETCHARRAY_LABEL($sqlCheckDuplicate);

                        // If a duplicate record exists, update it; otherwise, insert a new record
                        if ($existingRecord) {
                            $permitCostId = $existingRecord['permit_cost_id'];
                            // Construct the SQL query to update the existing record
                            $sqlUpdate = sqlQUERY_LABEL("UPDATE `dvi_permit_cost` 
                                      SET `permit_cost` = $permitCost, `updatedon` = NOW(), `status` = 1 
                                      WHERE `permit_cost_id` = $permitCostId");

                            if ($sqlUpdate) :
                                echo "VENDOR ID = $vendorId | VEHICLE TYPE ID = $vehicleTypeId | SOURCE STATE ID = $stateId | DESTINATION STATE ID = $i => Updated Successfully";
                                echo "<br>";
                            else :
                                echo "VENDOR ID = $vendorId | VEHICLE TYPE ID = $vehicleTypeId | SOURCE STATE ID = $stateId | DESTINATION STATE ID = $i => Unable to Update";
                                echo "<br>";
                            endif;
                        } else {
                            // Construct the SQL query to insert the new record
                            $sqlInsert = sqlQUERY_LABEL("INSERT INTO dvi_permit_cost 
                                      (vendor_id, vehicle_type_id, source_state_id, destination_state_id, permit_cost, createdon, status) 
                                      VALUES 
                                      ($vendorId, $vehicleTypeId, $stateId, $i, $permitCost, NOW(), 1)");

                            if ($sqlInsert) :
                                echo "VENDOR ID = $vendorId | VEHICLE TYPE ID = $vehicleTypeId | SOURCE STATE ID = $stateId | DESTINATION STATE ID = $i => Inserted Successfully";
                                echo "<br>";
                            else :
                                echo "VENDOR ID = $vendorId | VEHICLE TYPE ID = $vehicleTypeId | SOURCE STATE ID = $stateId | DESTINATION STATE ID = $i => Unable to Insert";
                                echo "<br>";
                            endif;
                        }
                    }
                }
            }
        } else {
            // If the vehicle type IDs is not an array, handle it as a single value
            $vehicleTypeId = $vehicleTypeIds;

            // Generate 33 records for each state, vendor, and vehicle type combination
            for ($i = 1; $i <= 34; $i++) {
                if ($i !== $stateId) {
                    // Generate a random permit cost (you can adjust the range as needed)
                    $permitCost = rand(1000, 5000); // Example range of permit cost

                    // Check if a record with the same source state, destination state, vendor ID, and vehicle type ID exists
                    $sqlCheckDuplicate = sqlQUERY_LABEL("SELECT permit_cost_id 
                                      FROM `dvi_permit_cost` 
                                      WHERE `source_state_id` = '$stateId' 
                                      AND `destination_state_id` = '$i'
                                      AND `vendor_id` = '$vendorId' 
                                      AND `vehicle_type_id` = '$vehicleTypeId'");

                    // Fetch the record if a duplicate exists
                    $existingRecord = sqlFETCHARRAY_LABEL($sqlCheckDuplicate);

                    // If a duplicate record exists, update it; otherwise, insert a new record
                    if ($existingRecord) {
                        $permitCostId = $existingRecord['permit_cost_id'];
                        // Construct the SQL query to update the existing record
                        $sqlUpdate = sqlQUERY_LABEL("UPDATE `dvi_permit_cost` 
                                      SET `permit_cost` = $permitCost, `updatedon` = NOW(), `status` = 1 
                                      WHERE `permit_cost_id` = $permitCostId");

                        if ($sqlUpdate) :
                            echo "VENDOR ID = $vendorId | VEHICLE TYPE ID = $vehicleTypeId | SOURCE STATE ID = $stateId | DESTINATION STATE ID = $i => Updated Successfully";
                            echo "<br>";
                        else :
                            echo "VENDOR ID = $vendorId | VEHICLE TYPE ID = $vehicleTypeId | SOURCE STATE ID = $stateId | DESTINATION STATE ID = $i => Unable to Update";
                            echo "<br>";
                        endif;
                    } else {
                        // Construct the SQL query to insert the new record
                        $sqlInsert = sqlQUERY_LABEL("INSERT INTO dvi_permit_cost 
                                      (vendor_id, vehicle_type_id, source_state_id, destination_state_id, permit_cost, createdon, status) 
                                      VALUES 
                                      ($vendorId, $vehicleTypeId, $stateId, $i, $permitCost, NOW(), 1)");

                        if ($sqlInsert) :
                            echo "VENDOR ID = $vendorId | VEHICLE TYPE ID = $vehicleTypeId | SOURCE STATE ID = $stateId | DESTINATION STATE ID = $i => Inserted Successfully";
                            echo "<br>";
                        else :
                            echo "VENDOR ID = $vendorId | VEHICLE TYPE ID = $vehicleTypeId | SOURCE STATE ID = $stateId | DESTINATION STATE ID = $i => Unable to Insert";
                            echo "<br>";
                        endif;
                    }
                }
            }
        }
    }
}

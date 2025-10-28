<?php

// Assuming you have a database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dvi_travels";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Sample array of cities
$cities = array("Chennai", "Puducherry", "Puducherry");

// Number of days and nights to be assigned
$totalDays = 2;
$totalNights = 2;

// Initialize arrays to track assigned days and nights
$assignedDays = array_fill(0, count($cities), 0);
$assignedNights = array_fill(0, count($cities), 0);

// Assign 1 day and 1 night for the first and last index
if($totalDays != 0){
	if($totalDays > 1){
		$assignedDays[0] = 1;
		$assignedDays[count($cities) - 1] = 1;
	} else {
		$assignedDays[0] = 1;
		$assignedDays[count($cities) - 1] = 0;
	}
	
	// Deduct from total days and nights
	if($totalDays >= 2){
		$totalDays -= 2;
	} else {
		$totalDays -= 1;
	}
}
if($totalNights != 0){
	if($totalNights > 1){
		$assignedNights[0] = 1;
	} else {
		$assignedNights[0] = 1;
	}

	// Deduct from total days and nights	
	if($totalNights >= 2){
		$totalNights -= 1;
	} else {
		$totalNights -= 1;
	}
}

// Assign 1 day for each from the second index to the last index before the first
for ($i = 1; (($i < count($cities) - 1) && $totalDays != 0); $i++) {
	if($totalDays != 0){
		$city = $cities[$i];
		$sql = "SELECT COUNT(*) as placeCount FROM `dvi_itinerary_trip_details` WHERE `itinerary_city`='$city' AND `save_type_id`='2' AND `status`='1' AND `deleted`='0'";
		$result = $conn->query($sql);

		if ($result->num_rows > 0) {
			$row = $result->fetch_assoc();
			$placeCount = $row['placeCount'];

			// Assign 1 day only if place count is greater than 0
			if ($placeCount > 0) {
				$assignedDays[$i] = min(1, $totalDays);

				// Deduct assigned days from the total
				$totalDays -= $assignedDays[$i];
			}
		}
	}
}

// Assign 1 night for each from the second index to the last index before the first
for ($i = 1; (($i < count($cities) - 1) && $totalNights != 0); $i++) {
	if($totalNights != 0){
		$city = $cities[$i];
		$sql = "SELECT COUNT(*) as placeCount FROM `dvi_itinerary_trip_details` WHERE `itinerary_city`='$city' AND `save_type_id`='2' AND `status`='1' AND `deleted`='0'";
		$result = $conn->query($sql);

		if ($result->num_rows > 0) {
			$row = $result->fetch_assoc();
			$placeCount = $row['placeCount'];

			// Assign 1 night only if place count is greater than 0
			if ($placeCount > 0) {
				$assignedNights[$i] = min(1, $totalNights);

				// Deduct assigned nights from the total
				$totalNights -= $assignedNights[$i];
			}
		}
	}
}

// Assign 1 day for each, in order from the first to the last index
for ($i = 0; ($i < count($cities) || $totalDays != 0); $i++) {
	if(($totalDays != 0) && $i == count($cities)){
		$i = 0;
	}
	if($totalDays != 0){
		if ($i < count($cities)) {
			$city = $cities[$i];
			$sql = "SELECT COUNT(*) as placeCount FROM `dvi_itinerary_trip_details` WHERE `itinerary_city`='$city' AND `save_type_id`='2' AND `status`='1' AND `deleted`='0'";
			$result = $conn->query($sql);

			if ($result->num_rows > 0) {
				$row = $result->fetch_assoc();
				$placeCount = $row['placeCount'];

				// Assign 1 day and 1 night only if place count is greater than 0
				if ($placeCount > 0) {
					$assignedDays[$i] = $assignedDays[$i] + min(1, $totalDays);

					// Deduct assigned days and nights from the total
					$totalDays--;
				}
			}
		}
	}
}

// Assign 1 night for each, in order from the first to the last index
for ($i = 0; ($i < count($cities) || ($totalNights != 0)); $i++) {
	if(($totalNights != 0) && $i == count($cities)){
		$i = 0;
	}
	if($totalNights != 0){
		if ($i < count($cities)) {
			$city = $cities[$i];
			$sql = "SELECT COUNT(*) as placeCount FROM `dvi_itinerary_trip_details` WHERE `itinerary_city`='$city' AND `save_type_id`='2' AND `status`='1' AND `deleted`='0'";
			$result = $conn->query($sql);

			if ($result->num_rows > 0) {
				$row = $result->fetch_assoc();
				$placeCount = $row['placeCount'];

				// Assign 1 day and 1 night only if place count is greater than 0
				if ($placeCount > 0) {
					$assignedNights[$i] = $assignedNights[$i] + min(1, $totalNights);

					// Deduct assigned days and nights from the total
					$totalNights--;
				}
			}
		}
	}
}
// Display the result
echo "Days: ";
print_r($assignedDays);
echo "<br>Nights: ";
print_r($assignedNights);

// Close the database connection
$conn->close();

?>

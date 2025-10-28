<?php
// Given duration string
$durationString = "0.78362246964247 hour 47.017348178548 mins";

// Extract hours and minutes from the duration string
preg_match('/(\d+)\.(\d+) hour/', $durationString, $hoursMatch);
preg_match('/(\d+)\.(\d+) mins/', $durationString, $minutesMatch);

// Initialize hours and minutes to 0
$hours = 0;
$minutes = 0;

// Update hours if matched
if (isset($hoursMatch[1])) {
    $hours = (int)$hoursMatch[1];
}

// Update minutes if matched
if (isset($minutesMatch[1])) {
    $minutes = (int)$minutesMatch[1];
}

// Format hours and minutes with leading zeros if necessary
$formattedHours = str_pad($hours, 2, '0', STR_PAD_LEFT);
$formattedMinutes = str_pad($minutes, 2, '0', STR_PAD_LEFT);

// Output the formatted duration
echo "Formatted Duration: $formattedHours:$formattedMinutes";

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
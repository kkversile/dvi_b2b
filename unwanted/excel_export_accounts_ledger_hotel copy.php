<?php
set_time_limit(0);
include_once('jackus.php');
admin_reguser_protect();

// Autoload dependencies
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

$date_TIME = date('Y_m_d_H_i_s');
$filename = "accounts_hotel_ledger_$date_TIME.xlsx";

while (ob_get_level()) ob_end_clean();
header_remove();

// Send headers to prompt download
header('Content-type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=$filename");
header("Pragma: no-cache");
header("Expires: 0");

// Create new Spreadsheet object
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$headerStyleA1B1 = [
    'font' => ['bold' => true],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'fff']], // Yellow fill color
    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
];
$headerStyleA1B2 = [
    'font' => ['bold' => true],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'd0ffdc']], // Yellow fill color
    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
];
$headerStyleA1B3 = [
    'font' => ['bold' => true],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'ffd0d0']], // Yellow fill color
    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
];
$tableheaderStyleA1B1 = [
    'font' => ['bold' => true],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'd9e3fc']], // Yellow fill color
    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
];
$tableStyleA1G1 = [
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'fff']], // Yellow fill color
    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
];

// Get vehicle type from query string
$quote_id = $_GET['quote_id'];
$from_date = $_GET['from_date'];
$to_date = $_GET['to_date'];
$hotel_id = $_GET['hotel_id'];

$formatted_from_date = dateformat_database($from_date);
$formatted_to_date = dateformat_database($to_date);

$accounts_itinerary_details_ID = getACCOUNTSfilter_MANAGER_DETAILS('', $quote_id, 'itinerary_quote_ID_accounts');

$accounts_itinerary_details_ID_hotel = getACCOUNTSfilter_MANAGER_DETAILS('', $hotel_id, 'hotel_id_accounts');


// Check if the function returned an array and not empty
if (is_array($accounts_itinerary_details_ID_hotel) && !empty($accounts_itinerary_details_ID_hotel)) {
    $accounts_ids = implode(',', $accounts_itinerary_details_ID_hotel);
    $filterbyaccountshotel = "AND `accounts_itinerary_hotel_details_ID` IN ($accounts_ids)";
    $filterbyaccountshotel_join = "AND hotel_details.`accounts_itinerary_hotel_details_ID` IN ($accounts_ids)";
} elseif(!empty($hotel_id)) {
    $filterbyaccountshotel = "AND `accounts_itinerary_hotel_details_ID` IN (0)";
    $filterbyaccountshotel_join = "AND hotel_details.`accounts_itinerary_hotel_details_ID` IN (0)";
}

$filterbyaccounts_date = !empty($from_date) && !empty($to_date) ?
"AND DATE(`transaction_date`) BETWEEN '$formatted_from_date' AND '$formatted_to_date'" : '';

 $filterbyaccountsquoteid = !empty($quote_id) ? "AND `accounts_itinerary_details_ID` = '$accounts_itinerary_details_ID'" : '';
 $filterbyaccountsquoteid_hotel = !empty($quote_id) ? "AND hotel_details.`accounts_itinerary_details_ID` = '$accounts_itinerary_details_ID'" : '';

 $select_accountsmanagersummary_query = sqlQUERY_LABEL("SELECT 
 hotel_details.`total_purchase_cost`,
 hotel_details.`total_balance`,
 transaction_history.`transaction_amount`
FROM 
 `dvi_accounts_itinerary_hotel_details` AS hotel_details
LEFT JOIN 
 `dvi_accounts_itinerary_hotel_transaction_history` AS transaction_history
ON 
 hotel_details.`accounts_itinerary_hotel_details_ID` = transaction_history.`accounts_itinerary_hotel_details_ID`
WHERE 
 hotel_details.`deleted` = '0'
 AND transaction_history.`deleted` = '0' {$filterbyaccounts_date} {$filterbyaccountsquoteid_hotel} {$filterbyaccountshotel_join}") or die("#1-UNABLE_TO_COLLECT_COURSE_LIST:" . sqlERROR_LABEL());
 while ($fetch_guide_data = sqlFETCHARRAY_LABEL($select_accountsmanagersummary_query)) :
     $total_purchase_cost += $fetch_guide_data['total_purchase_cost'];
     $paid_amount += $fetch_guide_data['transaction_amount'];
     $total_balance += $fetch_guide_data['total_balance'];
 endwhile;
 
// Populate itinerary data
$row = 1;
// Headers
$headers = ['Total Purchase in (₹)'];
$col = 'A';
foreach ($headers as $header) {
    $sheet->setCellValue($col . $row, $header);
    $sheet->getStyle($col . $row)->applyFromArray($headerStyleA1B1);;
    $col++;
}
$headers = ['Total Paid in (₹)'];
$col = 'B';
foreach ($headers as $header) {
    $sheet->setCellValue($col . $row, $header);
    $sheet->getStyle($col . $row)->applyFromArray($headerStyleA1B1);;
    $col++;
}
$headers = ['Total Balance in (₹)'];
$col = 'C';
foreach ($headers as $header) {
    $sheet->setCellValue($col . $row, $header);
    $sheet->getStyle($col . $row)->applyFromArray($headerStyleA1B1);;
    $col++;
}

$row++;

// Apply the value first
$sheet->setCellValue('A' . $row, $total_purchase_cost);
$sheet->setCellValue('B' . $row, $paid_amount);
$sheet->setCellValue('C' . $row, $total_balance);

$sheet->getStyle('A' . $row)->applyFromArray($headerStyleA1B1)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
$sheet->getStyle('B' . $row)->applyFromArray($headerStyleA1B2)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
$sheet->getStyle('C' . $row)->applyFromArray($headerStyleA1B3)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);


$rowIndex = 4; // Start row for headers
$tableStartRow = $rowIndex;

$headers_hotel = ['S.NO', 'Quote ID', 'Date & Time', 'Hotel', 'Room Count', 'Room Type',  'Purchase in (₹)', 'Paid in (₹)', 'Balance in (₹)', 'Transaction Done By', 'Mode of Pay', 'UTR No', 'Route Date', 'Guest', 'Agent', 'Arrival', 'Departure', 'Start Date', 'End Date'];
$col = 'A';
foreach ($headers_hotel as $header) {
    $sheet->setCellValue($col . $tableStartRow, $header);
    $sheet->getStyle($col . $tableStartRow)->applyFromArray($tableheaderStyleA1B1);
    $col++;
}

// SQL query to fetch hotspot data
$sql_hotel = "  SELECT 
                           hotel_details.`accounts_itinerary_hotel_details_ID`,
                           hotel_details.`accounts_itinerary_details_ID`,
                           hotel_details.`itinerary_plan_hotel_details_ID`,
                           hotel_details.`itinerary_plan_ID`,
                           hotel_details.`itinerary_route_id`,
                           hotel_details.`itinerary_route_date`,
                           hotel_details.`hotel_id`,
                           hotel_details.`room_id`,
                           hotel_details.`room_type_id`,
                           hotel_details.`total_purchase_cost`,
                           hotel_details.`total_balance`,
                           transaction_history.`accounts_itinerary_hotel_transaction_history_ID`,
                           transaction_history.`transaction_amount`,
                           transaction_history.`transaction_date`,
                           transaction_history.`transaction_done_by`,
                           transaction_history.`mode_of_pay`,
                           transaction_history.`transaction_utr_no`,
                           transaction_history.`transaction_attachment`
                       FROM 
                           `dvi_accounts_itinerary_hotel_details` AS hotel_details
                       LEFT JOIN 
                           `dvi_accounts_itinerary_hotel_transaction_history` AS transaction_history
                       ON 
                           hotel_details.`accounts_itinerary_hotel_details_ID` = transaction_history.`accounts_itinerary_hotel_details_ID`
                       WHERE 
                           hotel_details.`deleted` = '0'
                           AND transaction_history.`deleted` = '0'
                           {$filterbyaccountsquoteid_hotel}
                           {$filterbyaccountshotel_join}
                           {$filterbyaccounts_date}";

$select_hotel_data = sqlQUERY_LABEL($sql_hotel) or die(json_encode(['error' => "SQL Error: " . sqlERROR_LABEL()]));

// Populate Hotspot Table
$rowIndex = $tableStartRow + 1; // Data starts below the header
$counter = 0;
while ($row = sqlFETCHARRAY_LABEL($select_hotel_data)) {
    $counter++;
    $col = 'A';
    $itinerary_plan_ID = $row['itinerary_plan_ID'];
    $itinerary_route_id = $row['itinerary_route_id'];
    $transaction_amount = $row['transaction_amount'];
    $transaction_date = date('d-m-Y h:i A', strtotime($row['transaction_date']));
    $transaction_done_by = $row['transaction_done_by'];
    $mode_of_pay = $row['mode_of_pay'];
    $transaction_utr_no = $row['transaction_utr_no'];
    $transaction_attachment = $row['transaction_attachment'];
    $hotel_id = $row['hotel_id'];
    $hotel_name = getHOTEL_DETAIL($hotel_id, '', 'label');
    $preferred_room_count = get_ITINEARY_CONFIRMED_PLAN_DETAILS($itinerary_plan_ID, 'preferred_room_count');
    $room_type_id = $row['room_type_id'];
    $total_purchase_cost = $row['total_purchase_cost'];
    $total_balance = $row['total_balance'];
    $room_type_name  = getROOMTYPE_DETAILS($room_type_id, 'room_type_title');
    $customer_name = get_CONFIRMED_ITINEARY_CUSTOMER_DETAILS($itinerary_plan_ID, 'primary_customer_name');
    $agent_id = getACCOUNTSfilter_MANAGER_DETAILS('', $itinerary_plan_ID, 'agent_ID');
    $agent_name_format = getAGENT_details($agent_id, '', 'agent_name');
    $arrival_location =  get_ITINEARY_CONFIRMED_PLAN_DETAILS($itinerary_plan_ID, 'arrival_location');
    $departure_location =  get_ITINEARY_CONFIRMED_PLAN_DETAILS($itinerary_plan_ID, 'departure_location');
    $trip_start_date_and_time =  date('d-m-Y', strtotime(get_ITINEARY_CONFIRMED_PLAN_DETAILS($itinerary_plan_ID, 'trip_start_date_and_time')));
    $trip_end_date_and_time =  date('d-m-Y', strtotime(get_ITINEARY_CONFIRMED_PLAN_DETAILS($itinerary_plan_ID, 'trip_end_date_and_time')));
    $itinerary_quote_ID = getACCOUNTSfilter_MANAGER_DETAILS('', $itinerary_plan_ID, 'itinerary_quote_ID');
    $itinerary_route_date = date('d-m-Y', strtotime($row['itinerary_route_date']));
    $mode_of_pay_label = '';

    if ($mode_of_pay ==  1) {
        $mode_of_pay_label = "Cash";
    } elseif ($mode_of_pay == 2) {
        $mode_of_pay_label = "UPI";
    } elseif ($mode_of_pay == 3) {
        $mode_of_pay_label = "Net Banking";
    }

    $col = 'A';
    $sheet->setCellValue($col++ . $rowIndex, $counter);
    $sheet->setCellValue($col++ . $rowIndex, $itinerary_quote_ID);
    $sheet->setCellValue($col++ . $rowIndex, date('d-m-Y h:i A', strtotime($row['transaction_date'])));
    $sheet->setCellValue($col++ . $rowIndex, $hotel_name);
    $sheet->setCellValue($col++ . $rowIndex, $preferred_room_count);
    $sheet->setCellValue($col++ . $rowIndex, $room_type_name);
    $sheet->setCellValue($col++ . $rowIndex, $row['total_purchase_cost']);
    $sheet->setCellValue($col++ . $rowIndex, $row['transaction_amount']);
    $sheet->setCellValue($col++ . $rowIndex, $row['total_balance']);
    $sheet->setCellValue($col++ . $rowIndex, $row['transaction_done_by']);
    $sheet->setCellValue($col++ . $rowIndex, $mode_of_pay_label); // Correctly map to mode of payment
    $sheet->setCellValue($col++ . $rowIndex, $row['transaction_utr_no']);
    $sheet->setCellValue($col++ . $rowIndex, $itinerary_route_date);
    $sheet->setCellValue($col++ . $rowIndex, $customer_name);
    $sheet->setCellValue($col++ . $rowIndex, $agent_name_format);
    $sheet->setCellValue($col++ . $rowIndex, $arrival_location);
    $sheet->setCellValue($col++ . $rowIndex, $departure_location);
    $sheet->setCellValue($col++ . $rowIndex, $trip_start_date_and_time);
    $sheet->setCellValue($col++ . $rowIndex, $trip_end_date_and_time);
    // Apply the style to all columns in this row
    $sheet->getStyle('A' . $rowIndex . ':S' . $rowIndex)->applyFromArray($tableStyleA1G1);
    $sheet->getStyle('G' . $rowIndex)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
    $sheet->getStyle('H' . $rowIndex)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
    $sheet->getStyle('I' . $rowIndex)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
    $rowIndex++;
}


// Write and output .xlsx file
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit();

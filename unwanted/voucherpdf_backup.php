<?php
if (isset($_GET['all']) && $_GET['all'] == 'true') {
    // Download voucher for all hotels
    $itinerary_plan_ID = $_GET['itinerary_plan_ID'];
    $confirmed_itinerary_plan_ID = $_GET['confirmid'];
    $filter_by_itinerary = "and `itinerary_plan_ID` = '$itinerary_plan_ID'";
    $filter_by_confirmed_itinerary = "and `confirmed_itinerary_plan_ID` = '$confirmed_itinerary_plan_ID'";
    $filter_by_selected_hotels = '';
} elseif (isset($_GET['selectedHotels'])) {
    // Convert the array into a string that can be used in the SQL query
    $selectedHotelsArray = explode(',', $_GET['selectedHotels']);
    $selectedHotelsList = implode("','", $selectedHotelsArray);
    $filter_by_selected_hotels = "and `itinerary_plan_hotel_details_ID` IN ('$selectedHotelsList')";

    $itinerary_plan_ID = $_GET['itinerary_plan_ID'];
    $confirmed_itinerary_plan_ID = $_GET['confirmid'];
    $filter_by_itinerary = "and `itinerary_plan_ID` = '$itinerary_plan_ID'";
    $filter_by_confirmed_itinerary = "and `confirmed_itinerary_plan_ID` = '$confirmed_itinerary_plan_ID'";
} else {
    $filter_by_selected_hotels = '';
    $itinerary_plan_ID = $_GET['itinerary_plan_ID'];
    $confirmed_itinerary_plan_ID = $_GET['confirmid'];
    $filter_by_itinerary = "and `itinerary_plan_ID` = '$itinerary_plan_ID'";
    $filter_by_confirmed_itinerary = "and `confirmed_itinerary_plan_ID` = '$confirmed_itinerary_plan_ID'";
}



include_once('jackus.php');
require_once('tcpdf/examples/tcpdf_include.php');

class TCPDFCustom extends TCPDF
{
    public function Header()
    {
        // Path to the background image
        $backgroundImage = '' . BASEPATH . 'assets/img/pattern.jpg';

        $get_quote_ID = get_ITINEARY_CONFIRMED_PLAN_DETAILS($_GET['itinerary_plan_ID'], 'itinerary_quote_ID');
        // Set the background image
        $this->Image($backgroundImage, 0, 0, 210, 20, '', '', '', false, 300, '', false, false, 0);

        // Set font for "Vehicle Voucher" text
        $this->SetFont('helvetica', 'B', 16);
        $this->SetTextColor(255, 255, 255);
        $this->MultiCell(60, 3, "Vehicle Voucher", 0, 'L', false, 1, 10, 6);

        // Set font for Quote ID
        $this->SetFont('helvetica', 'B', 7);
        $this->SetTextColor(255, 255, 255); // Set text color to white for visibility
        $this->MultiCell(80, 3, 'QUOTE ID', 0, 'R', false, 1, 120, 4);

        // Set font for company name and position it
        $this->SetFont('helvetica', 'B', 14);
        $this->SetTextColor(255, 255, 255); // Set text color to white for visibility
        $this->MultiCell(80, 3, $get_quote_ID, 0, 'R', false, 1, 120, 8);

        // Add company details
        $company_name = getGLOBALSETTING('company_name');
        $company_contact_no = getGLOBALSETTING('company_contact_no');
        $company_email_id = getGLOBALSETTING('company_email_id');
        $company_address = getGLOBALSETTING('company_address');
        $company_pincode = getGLOBALSETTING('company_pincode');

        $this->SetY(20); // Adjust Y position to avoid overlap

        $table_company_details = '<table cellspacing="0" cellpadding="8" border="0">
            <tr>
                <td width="70%">
                    <img src="' . BASEPATH . 'assets/img/logo-preview.png" width="100px"/>
                </td>
                <td width="30%">
                    <table cellspacing="0" cellpadding="0" border="0">
                        <tr>
                            <td width="100%" style="text-align:right;">
                                <br/><span style="font-weight:bold;font-size:12px;color:#232323;">' . $company_name . '</span>
                                <br/>
                                <span style="font-weight:bold;font-size:12px;color:#A0A0A0;">' . $company_contact_no . '</span>
                                <br/>
                                <span style="font-weight:bold;font-size:12px;color:#A0A0A0;">' . $company_email_id . '</span>
                                <br/>
                                <span style="font-weight:bold;font-size:12px;color:#A0A0A0;">' . $company_address . ' - ' . $company_pincode . '</span>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            </table>';

        $this->writeHTML($table_company_details, true, false, false, false, '');
    }

    public function Footer()
    {
        // Path to the background image for the footer
        $backgroundImage = '' . BASEPATH . 'assets/img/pattern.jpg';

        // Path to the website icon image
        $websiteIcon = '' . BASEPATH . 'assets/img/global.png'; // Replace with the correct path to your icon

        // Path to the email icon image
        $emailIcon = '' . BASEPATH . 'assets/img/message.png'; // Replace with the correct path to your email icon

        // Set position for the footer
        $this->SetY(-20);

        // Draw the background image
        $this->Image($backgroundImage, 0, $this->GetY(), 210, 20, '', '', '', false, 300, '', false, false, 0);

        // Set position for website icon and text
        $this->SetXY(10, -12.2);
        // Display website icon
        $this->Image($websiteIcon, 10, $this->GetY(), 5, 5, '', '', '', false, 300, '', false, false, 0);
        // Set font for website text
        $this->SetFont('helvetica', 'N', 12);
        $this->SetTextColor(255, 255, 255); // Set text color if needed
        $this->SetXY(17, -15); // Position text next to the icon
        $this->Cell(0, 10, 'http://www.dvi.co.in/', 0, 0, 'L', 0, '', 0, false, 'T', 'M');

        // Set font for page number
        $this->SetFont('helvetica', 'I', 8);
        $this->SetTextColor(255, 255, 255);
        $this->SetXY(12, -15); // Center page number
        $this->Cell(0, 10, 'Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');

        // Set position for email icon and text
        $this->SetXY(-50, -11.9); // Adjust X to position on the right
        // Display email icon
        $this->Image($emailIcon, 173, $this->GetY(), 5, 5, '', '', '', false, 300, '', false, false, 0); // Adjust the position as needed
        // Display email text
        $this->SetFont('helvetica', 'N', 12);
        $this->SetXY(170, -15); // Position text next to the icon, adjust X coordinate
        $this->Cell(0, 10, getGLOBALSETTING('company_email_id'), 0, 0, 'R', 0, '', 0, false, 'T', 'M');
    }

    public function drawPageBorders()
    {
        $topBorderY = 32;
        $bottomBorderY = $this->getPageHeight() - 15;
        $this->Line(5, $topBorderY, $this->getPageWidth() - 5, $topBorderY);
        $this->Line(5, $bottomBorderY, $this->getPageWidth() - 5, $bottomBorderY);
        $this->Line(5, $topBorderY, 5, $bottomBorderY);
        $this->Line($this->getPageWidth() - 5, $topBorderY, $this->getPageWidth() - 5, $bottomBorderY);
    }
}

// Create new PDF document
$pdf = new TCPDFCustom(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Your Name');
$pdf->SetTitle('ITINERARY HOTEL VOUCHER');
$pdf->SetSubject('Sample TCF PDF');
$pdf->SetKeywords('TCPDF, PDF, sample, TCF');

// Set default header and footer fonts
$pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// Set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, 60, PDF_MARGIN_RIGHT); // Adjust top margin to avoid overlap with header
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// Add a new page
$pdf->AddPage();



$select_voucher_plan_details = sqlQUERY_LABEL("SELECT `location_id`, `itinerary_quote_ID`, `total_adult`, `total_children`, `total_infants`, `meal_plan_breakfast`, `meal_plan_lunch`, `meal_plan_dinner`, `preferred_room_count`, `total_extra_bed`, `total_child_with_bed`, `total_child_without_bed`, `food_type`, `special_instructions` FROM `dvi_confirmed_itinerary_plan_details` WHERE  `deleted` = '0' and `itinerary_plan_ID` = '$itinerary_plan_ID'") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
$total_itinerary_plan_details_count = sqlNUMOFROW_LABEL($select_voucher_plan_details);
if ($total_itinerary_plan_details_count > 0) :
    while ($fetch_itinerary_plan_data = sqlFETCHARRAY_LABEL($select_voucher_plan_details)) :
        $itinerary_quote_ID = get_ITINEARY_CONFIRMED_PLAN_DETAILS($itinerary_plan_ID, 'itinerary_quote_ID');
        $preferred_room_count = $fetch_itinerary_plan_data['preferred_room_count'];
        $total_extra_bed = $fetch_itinerary_plan_data['total_extra_bed'];
        $total_child_with_bed = $fetch_itinerary_plan_data['total_child_with_bed'];
        $total_child_without_bed = $fetch_itinerary_plan_data['total_child_without_bed'];
        $total_adult = $fetch_itinerary_plan_data['total_adult'];
        $total_children = $fetch_itinerary_plan_data['total_children'];
        $total_infants = $fetch_itinerary_plan_data['total_infants'];
        $meal_plan_breakfast = $fetch_itinerary_plan_data['meal_plan_breakfast'];
        $meal_plan_lunch = $fetch_itinerary_plan_data['meal_plan_lunch'];
        $meal_plan_dinner = $fetch_itinerary_plan_data['meal_plan_dinner'];
        $food_type = $fetch_itinerary_plan_data['food_type'];
        $special_instructions = $fetch_itinerary_plan_data['special_instructions'];

        if ($meal_plan_breakfast == '1') :
            $meal_breakfast = 'Breakfast, ';
        endif;
        if ($meal_plan_lunch == '1') :
            $meal_lunch = 'Lunch, ';
        endif;
        if ($meal_plan_dinner == '1') :
            $meal_dinner = 'Dinner';
        endif;
        if ($meal_plan_breakfast == '0' &&  $meal_plan_lunch == '0' && $meal_plan_dinner == '0') :
            $meal_plan = 'EP';
        endif;

        if ($food_type == 1) :
            $food_type_format = 'Vegetarian';
        elseif ($food_type == 2) :
            $food_type_format = 'Non-Vegetarian';
        else :
            $food_type_format = 'Non-Vegetarian';
        endif;
    endwhile;
endif;

$hotelDetailsCount = 0;  // Counter to track the number of hotel details processed


// Query to get the records from the database
$select_voucher_plan_details = sqlQUERY_LABEL("SELECT `itinerary_plan_hotel_details_ID`, `itinerary_route_date`, `hotel_id`, `hotel_confirmed_by`, `hotel_confirmed_email_id`, `hotel_confirmed_mobile_no`, `hotel_booking_status` FROM `dvi_confirmed_itinerary_plan_hotel_voucher_details` WHERE `deleted` = '0' {$filter_by_itinerary} {$filter_by_selected_hotels} ORDER BY `cnf_itinerary_plan_hotel_voucher_details_ID` ASC") or die("#1-UNABLE_TO_COLLECT_HOTEL_LIST:" . sqlERROR_LABEL());
$total_itinerary_plan_details_count = sqlNUMOFROW_LABEL($select_voucher_plan_details);
if ($total_itinerary_plan_details_count > 0) :
    while ($fetch_itinerary_plan_data = sqlFETCHARRAY_LABEL($select_voucher_plan_details)) :
        $itinerary_plan_hotel_details_ID = $fetch_itinerary_plan_data['itinerary_plan_hotel_details_ID'];
        $itinerary_route_date =  date('d M Y', strtotime($fetch_itinerary_plan_data['itinerary_route_date']));
        $hotel_id = $fetch_itinerary_plan_data['hotel_id'];
        $hotel_confirmed_by = $fetch_itinerary_plan_data['hotel_confirmed_by'];
        $hotel_confirmed_email_id = $fetch_itinerary_plan_data['hotel_confirmed_email_id'];
        $hotel_confirmed_mobile_no = $fetch_itinerary_plan_data['hotel_confirmed_mobile_no'];
        $get_hotel_booking_status = $fetch_itinerary_plan_data['hotel_booking_status'];
        $hotel_location = getHOTELDETAILS($hotel_id, 'hotel_place');

        $roomDetails = getRoomDetails($itinerary_plan_ID, $fetch_itinerary_plan_data['itinerary_route_date']);
        $formatRoomDetails = formatRoomDetails_withoutdate($roomDetails);

        $preferred_room_count = get_ITINEARY_CONFIRMED_PLAN_DETAILS($itinerary_plan_ID, 'preferred_room_count');
        $occupancyDetails = getOccupancyDetails($itinerary_plan_ID, $fetch_itinerary_plan_data['itinerary_route_date']);
        $formattedoccupancyDetails = formatOccupancyDetails($occupancyDetails);

        // Determine booking status
        if ($get_hotel_booking_status == 1) :
            $hotel_booking_status = "Awaiting";
            $booking_status_color = "color:#ff9f43;";
        elseif ($get_hotel_booking_status == 2) :
            $hotel_booking_status = "Waitinglist";
            $booking_status_color = "color:#ea5455 ;";
        elseif ($get_hotel_booking_status == 3) :
            $hotel_booking_status = "Block";
            $booking_status_color = "color:gray;";
        elseif ($get_hotel_booking_status == 4) :
            $hotel_booking_status = "Confirmed";
            $booking_status_color = "color:green;";
        else :
            $hotel_booking_status = "N/A";
            $booking_status_color = "color:black;";
        endif;

        $company_name = getGLOBALSETTING('company_name');
        $company_contact_no = getGLOBALSETTING('company_contact_no');
        $company_email_id = getGLOBALSETTING('company_email_id');
        $company_address = getGLOBALSETTING('company_address');
        $company_pincode = getGLOBALSETTING('company_pincode');


        // Hotel Details
        $select_hotel_details = sqlQUERY_LABEL("SELECT `hotel_id`, `room_type_id`, `room_id` FROM `dvi_confirmed_itinerary_plan_hotel_room_details` WHERE `deleted` = '0' {$filter_by_itinerary} and `itinerary_plan_hotel_details_ID` = '$itinerary_plan_hotel_details_ID' ") or die("#1-UNABLE_TO_COLLECT_HOTEL_DETAILS:" . sqlERROR_LABEL());
        if (sqlNUMOFROW_LABEL($select_hotel_details) > 0) :
            while ($fetch_hotel_data = sqlFETCHARRAY_LABEL($select_hotel_details)) :
                $hotel_id = $fetch_hotel_data['hotel_id'];
                $hotel_category = getHOTELDETAILS($hotel_id, 'hotel_category');
                $hotel_name = getHOTEL_DETAIL($hotel_id, '', 'label');
                $hotel_address = getHOTEL_DETAIL($hotel_id, '', 'hotel_address');
                $room_type = getROOMTYPE_DETAILS($fetch_hotel_data['room_id'], 'room_type_title');
                $check_in_time = getROOM_DETAILS($fetch_hotel_data['room_id'], 'check_in_time');
                $check_out_time = getROOM_DETAILS($fetch_hotel_data['room_id'], 'check_out_time');

                $stars = '';
                for ($i = 0; $i < $hotel_category; $i++) {
                    $stars .= '<span> <img src="' . BASEPATH . 'assets/img/rating.png" width="11px" height="11px"/></span>';
                }
            endwhile;
        endif;



        $table_hotel_details .= '<table cellspacing="0" cellpadding="0" border="0" width="100%">
        <tr>
            <td width="60%">
                <table cellspacing="0" cellpadding="8" border="0">
                    <tr>
                        <td width="100%" height="111px" style="border:4px solid #d3d3d3;">
                            <br/>
                            <span style="font-weight:regular; font-size:12px; color:#8e8a8a;">Booking ID : </span><span style="font-weight:bold; font-size:12px; color:#232323;">' . $itinerary_quote_ID . '</span>
                            <br/>
                            <div style="font-weight:bold; font-size:16px; color:#232323">' . $hotel_name . '</div>' . $stars . '<br/>
                            <span style="font-weight:regular; font-size:12px; color:#808080;">' . $hotel_address . '</span>
                        </td>
                    </tr>
                    <tr>';
        if ($logged_user_level == 1) :
            $table_hotel_details .= '<td width="25%" style="border:4px solid #d3d3d3;">
                            <br/>
                            <span style="font-weight:regular; font-size:12px; color:#8e8a8a;">Check-In Date:</span><br/>
                            <span style="font-weight:semi-bold; font-size:12px; color:#232323;">' . dateformat_datepicker($itinerary_route_date) . ' ' . date('h:i A', strtotime($check_in_time)) . '</span>
                        </td>
                        <td width="26%" style="border:4px solid #d3d3d3;">
                            <br/>
                            <span style="font-weight:regular; font-size:12px; color:#8e8a8a;">Check-Out Date:</span><br/>
                            <span style="font-weight:semi-bold; font-size:12px; color:#232323;">' . dateformat_datepicker(date('Y-m-d', strtotime($itinerary_route_date . ' +1 day'))) . ' ' . date('h:i A', strtotime($check_out_time)) . '</span>
                        </td>';
        elseif ($logged_agent_id != '' &&  $logged_agent_id != '0'):
            $table_hotel_details .= '<td width="51%" style="border:4px solid #d3d3d3;">
                    <br/>
                    <span style="font-weight:regular; font-size:12px; color:#8e8a8a;">Check-In Date:</span><br/>
                    <span style="font-weight:semi-bold; font-size:12px; color:#232323;">' . dateformat_datepicker($itinerary_route_date) . ' ' . date('h:i A', strtotime($check_in_time)) . '</span>
                </td>';
        endif;

        $table_hotel_details .= '<td rowspan="3" width="49%" style="border:4px solid #d3d3d3;">
                            <br/>
                            <span style="font-weight:regular; font-size:12px; color:#8e8a8a;">Booking Details:</span>
                            <br/>
                              <span style="font-weight:semi-bold; font-size:12px; color:#232323;">' . $itinerary_route_date . '</span>
                            <br/>
                            <span style="font-weight:semi-bold; font-size:12px; color:#232323;">' . $preferred_room_count . ' Rooms | ' . $formattedoccupancyDetails . '</span><br/>
                            <span style="font-weight:semi-bold; font-size:12px; color:#232323;">' . $room_type . '</span>
                            <br/>
                            <span style="color:#232323;font-weight:regular; font-size:12px;">Extra bed - </span><span style="font-weight:semi-bold; font-size:12px; color:#232323;">' . $total_extra_bed . '</span> <br/><span style="color:#232323;font-weight:regular; font-size:12px;">Child With bed - </span><span style="font-weight:semi-bold; font-size:12px; color:#232323;">' . $total_child_with_bed . '</span><br/><span style="color:#232323;font-weight:regular; font-size:12px;">Child Without bed - </span><span style="font-weight:semi-bold; font-size:12px; color:#232323;">' . $total_child_without_bed . '</span>
                            <br/>
                            <span style="color:#8e8a8a;font-weight:regular; font-size:12px;">Meal plan</span><br/><span style="font-weight:semi-bold; font-size:12px; color:#232323;">' . $meal_plan . '' . $meal_breakfast . '' . $meal_lunch . '' . $meal_dinner . '</span><br/><span style="font-weight:semi-bold; font-size:12px; color:#232323;">' . $food_type_format . '</span>
                        </td>
                    </tr>';
        if ($logged_agent_id != '' &&  $logged_agent_id != '0'):
            $table_hotel_details .= '<tr><td width="51%" style="border:4px solid #d3d3d3;">
                    <br/>
                    <span style="font-weight:regular; font-size:12px; color:#8e8a8a;">Check-Out Date:</span><br/>
                    <span style="font-weight:semi-bold; font-size:12px; color:#232323;">' . dateformat_datepicker(date('Y-m-d', strtotime($itinerary_route_date . ' +1 day'))) . ' ' . date('h:i A', strtotime($check_out_time)) . '</span>
                </td></tr>';
        endif;
        if ($logged_user_level == 1) :
            $table_hotel_details .= '<tr>
                        <td width="51%" align="left" style="font-size: 12px; border:4px solid #d3d3d3;"><span style="color:#8e8a8a;font-weight:regular;">Number of Guests</span><br/> Adults - ' . $total_adult . ' | Childrens - ' . $total_children . ' | Infants - ' . $total_infants . '.</td>
                    </tr>
                    <tr>
                        <td width="51%" align="left" style="font-size: 12px; border:4px solid #d3d3d3;"><span style="color:#8e8a8a;font-weight:regular;">Rate<br/></span>' . $formatRoomDetails . '</td>
                    </tr>';
        elseif ($logged_agent_id != '' &&  $logged_agent_id != '0'):
            $table_hotel_details .= '<tr>
                        <td width="51%" align="left" style="font-size: 12px; border:4px solid #d3d3d3;"><span style="color:#8e8a8a;font-weight:regular;">Number of Guests</span><br/>Adults - ' . $total_adult . ' <br/> Childrens - ' . $total_children . ' <br/> Infants - ' . $total_infants . '.</td>
                    </tr>';
        endif;
        $table_hotel_details .= '</table>
            </td>';

        $select_guest_details = sqlQUERY_LABEL("SELECT `customer_name`, `customer_age`, `primary_contact_no`, `altenative_contact_no`, `email_id` FROM `dvi_confirmed_itinerary_customer_details` WHERE `deleted` = '0' {$filter_by_itinerary} {$filter_by_confirmed_itinerary} and `primary_customer` = '1'") or die("#1-UNABLE_TO_COLLECT_GUEST_DETAILS:" . sqlERROR_LABEL());
        $total_guest_details_count = sqlNUMOFROW_LABEL($select_guest_details);

        if ($total_guest_details_count > 0) :
            while ($fetch_guest_data = sqlFETCHARRAY_LABEL($select_guest_details)) :
                $customer_name = $fetch_guest_data['customer_name'];
                $customer_age = $fetch_guest_data['customer_age'];
                $primary_contact_no = $fetch_guest_data['primary_contact_no'];
                $altenative_contact_no = $fetch_guest_data['altenative_contact_no'];
                $email_id = $fetch_guest_data['email_id'];

                $primary_contact_data = $primary_contact_no ?: '--';
                $altenative_contact_no_data = $altenative_contact_no ?: '--';
                $email_id_data = $email_id ?: '--';
            endwhile;
        endif;
        $table_hotel_details .= '<td width="40%" style="border:4px solid #d3d3d3;"><table cellspacing="0" cellpadding="18.3" border="0">
                    <br/>
                    <span style="font-size:12px;color:#8e8a8a;font-weight:regular;">Guest Details: </span><br/>
                    <span style="font-weight:bold;font-size:16px;color:#232323;">' . $customer_name . '</span>
                    <br/><span style="font-weight:semi-bold;font-size:12px;color:#232323;">' . $customer_age . '</span>
                    <br/><span style="font-weight:semi-bold;font-size:12px;color:#232323;">' . $primary_contact_data . '</span>
                    <br/><span style="font-weight:semi-bold;font-size:12px;color:#232323;">' . $email_id_data . '</span>
                    <br/><br/>
                    <span style="font-weight:bold;font-size:16px;' . $booking_status_color . '">' . $hotel_booking_status . '</span>
                    <br/><br/>
                    <hr style="color: #d3d3d3; height: 4px; width=500px;" />
                    <span style="font-size:12px;color:#8e8a8a;font-weight:regular;">Confirmed by Details:</span><br/>
                    <span style="font-weight:bold;font-size:16px;color:#232323;">' . $hotel_confirmed_by . '</span><br/>
                    <span style="font-weight:semi-bold;font-size:12px;color:#232323;">' . $hotel_confirmed_email_id . '<br/>' . $hotel_confirmed_mobile_no . '</span>
                </table>
           </td>

        </tr>
      </table>';

        $table_hotel_details .= '<table cellspacing="0" cellpadding="0" border="0">
                      <tr>
                          <td style="height:20px;">
                      
                          </td>
                      </tr>
                      </table>';

        $table_terms_condition_title = '<table cellspacing="0" cellpadding="0" border="0">
                      <tr>
                          <td>
                             <span style="font-weight:bold;font-size:16px;color:#232323;">Terms and Condition:</span>
                          </td>
                      </tr>
                      </table>';

        // Initialize the table for terms and conditions content
        $table_terms_condition = '<table cellspacing="0" cellpadding="0" border="0">
    <tr> 
        <td>
            <table cellspacing="0" cellpadding="10" border="1">
                <tr>
                    <td>
                        <span style="font-size: 10pt; line-height: 1.3;">
                            ' . geTERMSANDCONDITION('get_hotel_voucher_terms_n_condtions') . '
                        </span>
                    </td>   
                    </tr>
                </table>
        </td>
    </tr></table>';


        $hotelDetailsCount++;  // Increment the counter
        $table_terms_condition++;

        // Check if two hotel details have been processed
        if ($hotelDetailsCount % 1 == 0) {
            // Output the HTML content for two hotels
            $pdf->writeHTML($table_hotel_details, true, false, false, false, '');
            $pdf->writeHTML($table_terms_condition_title, true, false, false, false, '');
            $pdf->writeHTML($table_terms_condition, true, false, false, false, '');

            // Reset the table details string
            $table_hotel_details = '';

            // Add a page break after every two hotel details
            if ($hotelDetailsCount < $total_itinerary_plan_details_count) {
                $pdf->AddPage();
            }
        }


    endwhile;

    // If there's any remaining hotel details that didn't complete a full page, output them
    if (!empty($table_hotel_details)) {
        $pdf->writeHTML($table_hotel_details, true, false, false, false, '');
    }


    // Output combined PDF document
    $pdf->Output('itinerary-voucher-' . $itinerary_quote_ID . '.pdf', 'I');
endif;

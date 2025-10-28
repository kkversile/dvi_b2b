<?php

include_once('jackus.php');
require_once('tcpdf/examples/tcpdf_include.php');
require_once('phpqrcode/qrlib.php');

class TCPDFCustom extends TCPDF
{
    public function Header()
    {
        // QR code generation for PDF download link
        $pdfUrl = 'http://b2b.dvi.co.in/head/voucherpdf.php?itinerary_plan_ID=3045&confirmid=82&selectedHotels=8027'; // URL to the PDF file
        $qrCodePath = 'qr_code.png'; // Temporary file path to save QR code
        QRcode::png($pdfUrl, $qrCodePath, QR_ECLEVEL_L, 4); // Generate QR code with the PDF URL

        // Prepare the table for company details with dynamic QR code
        $table_company_details = '<table cellspacing="0" cellpadding="8" border="0">
        <tr>   
            <td width="70%">
                <img src="http://localhost/dvi_travels/head/assets/img/logo-preview.png" width="100px"/>
            </td>                        
            <td width="30%" align="right">
                <img src="' . $qrCodePath . '" width="100px"/>
            </td>
        </tr>
        </table>';

        // Write the HTML with the table and QR code
        $this->writeHTML($table_company_details, true, false, false, false, '');

        // Optionally, delete the temporary QR code file after it's used
        if (file_exists($qrCodePath)) {
            unlink($qrCodePath);
        }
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
$pdf->SetMargins(PDF_MARGIN_LEFT, 40, PDF_MARGIN_RIGHT); // Adjust top margin to avoid overlap with header
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
// $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// Add a new page
$pdf->AddPage();

$table_agent_details .= '
            <table cellspacing="0" cellpadding="0" border="0" width="100%">
                <tr>
                    <td width="100%">
                        <table cellspacing="0" cellpadding="0" cellmargin="0" border="1" width="100%">
                            <tr>
                                <td width="50%" style="vertical-align: top;">
                                    <table width="100%" cellspacing="0" cellpadding="0" border="0" style="display:inline-block; vertical-align: top;border-right: none !important;">
                                        <tr>
                                            <td width="100%" style="text-align:left;">
                                                <br/>
                                                <span style="font-weight:bold;font-size:12px;">DOVIEW HOLIDAYS INDIA PVT LTD.,</span>
                                                <br/><span style="font-weight:semi-bold;font-size:12px;color:#232323;">NO.51, VIJAYA NAGAR, DHEERAN NAGAR ( EXTENSION )</span>
                                                <br/>
                                                <span style="font-weight:semi-bold;font-size:12px;">NEAR SIDDHARTHA TRUST, TRICHY-620009</span>
                                                <br/>
                                                <span style="font-weight:semi-bold;font-size:12px;">GSTIN/UIN: 33AAECD6965A1ZW</span>
                                                <br/>
                                                <span style="font-weight:semi-bold;font-size:12px;">State Name : Tamil Nadu, Code : 33</span>
                                                <br/>
                                                <span style="font-weight:semi-bold;font-size:12px;">CIN: U63013TN2013PTC091639</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td width="100%" style="text-align:left;">
                                                <br/><span style="font-weight:bold;font-size:12px;color:#232323;">19th Floor, Building No-5, Epitome Building</span>
                                                <br/>
                                                <span style="font-weight:semi-bold;font-size:12px;">DLF Phase III, Gurgaon, Gurugram</span>
                                                <br/>
                                                <span style="font-weight:semi-bold;font-size:12px;">Haryana, 122002</span>
                                                <br/>
                                                <span style="font-weight:semi-bold;font-size:12px;">GSTIN/UIN : 06AADCM5146R1ZZ</span>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                                <td width="50%" style="vertical-align: top;">
                                 <table width="100%" cellspacing="0" cellpadding="0" border="1" style="display: inline-block; vertical-align: top">
                                            <tr style="border-bottom: 1px solid #000">
                                                <td width="50%" style="border-bottom: 1px solid #000; border-right: 1px solid #000" >
                                                <table cellspacing="0" cellpadding="0">
                                                    <tr>
                                                    <td>
                                                        <br />
                                                        <span style="font-weight: regular; font-size: 11px"
                                                        >Invoice No.</span
                                                        ><br />
                                                        <span style="font-weight: bold; font-size: 12px; color: #232323"
                                                        >DVI-24-25-1461</span
                                                        >
                                                    </td>
                                                    </tr>
                                                </table>
                                                </td>
                                                <td width="50%" style="border-bottom: 1px solid #000">
                                                <table cellspacing="0" cellpadding="0">
                                                    <tr>
                                                    <td>
                                                        <br />
                                                        <span style="font-weight: regular; font-size: 11px">Dated</span
                                                        ><br />
                                                        <span style="font-weight: bold; font-size: 12px; color: #232323"
                                                        >1-Aug-24</span
                                                        >
                                                    </td>
                                                    </tr>
                                                </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                width="50%"
                                                style="border-bottom: 1px solid #000; border-right: 1px solid #000"
                                                >
                                                <table cellspacing="0" cellpadding="0">
                                                    <tr>
                                                    <td>
                                                        <br />
                                                        <span style="font-weight: regular; font-size: 11px"
                                                        >Delivery Note</span
                                                        ><br />
                                                        <span
                                                        style="font-weight: bold; font-size: 12px; color: #232323"
                                                        ></span>
                                                    </td>
                                                    </tr>
                                                </table>
                                                </td>
                                                <td width="50%" style="border-bottom: 1px solid #000">
                                                <table cellspacing="0" cellpadding="0">
                                                    <tr>
                                                    <td>
                                                        <br />
                                                        <span style="font-weight: regular; font-size: 11px"
                                                        >Dispatch Doc No.</span
                                                        ><br />
                                                        <span style="font-weight: bold; font-size: 12px; color: #232323"
                                                        >NL2111394620484</span
                                                        >
                                                    </td>
                                                    </tr>
                                                </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td
                                                width="50%"
                                                style="border-bottom: 1px solid #000; border-right: 1px solid #000"
                                                >
                                                <table cellspacing="0" cellpadding="0">
                                                    <tr>
                                                    <td>
                                                        <br />
                                                        <span style="font-weight: regular; font-size: 11px"
                                                        >Delivery Note Date</span
                                                        ><br />
                                                        <span
                                                        style="font-weight: bold; font-size: 12px; color: #232323"
                                                        ></span>
                                                    </td>
                                                    </tr>
                                                </table>
                                                </td>
                                                <td width="50%" style="border-bottom: 1px solid #000">
                                                <table cellspacing="0" cellpadding="0">
                                                    <tr>
                                                    <td>
                                                        <br />
                                                        <span style="font-weight: regular; font-size: 11px"
                                                        >Dispatched through</span
                                                        ><br />
                                                        <span
                                                        style="font-weight: bold; font-size: 12px; color: #232323"
                                                        ></span>
                                                    </td>
                                                    </tr>
                                                </table>
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid #000">
                                                <td width="50%" style="border-bottom: 1px solid #000; border-right: 1px solid #000" >
                                                <table cellspacing="0" cellpadding="0">
                                                    <tr>
                                                    <td>
                                                        <br />
                                                        <span style="font-weight: regular; font-size: 11px"
                                                        >Guest Name</span
                                                        ><br />
                                                        <span style="font-weight: bold; font-size: 12px; color: #232323"
                                                        >Raja Rajan</span
                                                        >
                                                    </td>
                                                    </tr>
                                                </table>
                                                </td>
                                                <td width="50%" style="border-bottom: 1px solid #000">
                                                <table cellspacing="0" cellpadding="0">
                                                    <tr>
                                                    <td>
                                                        <br />
                                                        <span style="font-weight: regular; font-size: 11px">Contact Number</span
                                                        ><br />
                                                        <span style="font-weight: bold; font-size: 12px; color: #232323"
                                                        >+919000000000</span
                                                        >
                                                    </td>
                                                    </tr>
                                                </table>
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid #000">
                                                <td width="50%" style="border-bottom: 1px solid #000; border-right: 1px solid #000" >
                                                <table cellspacing="0" cellpadding="0">
                                                    <tr>
                                                    <td>
                                                        <br />
                                                        <span style="font-weight: regular; font-size: 11px"
                                                        >Arrival</span
                                                        ><br />
                                                        <span style="font-weight: bold; font-size: 12px; color: #232323"
                                                        >Cochin, Kerala, India<br>
                                                        Oct 15, 2024 08:00 AM</span
                                                        >
                                                    </td>
                                                    </tr>
                                                </table>
                                                </td>
                                                <td width="50%" style="border-bottom: 1px solid #000">
                                                <table cellspacing="0" cellpadding="0">
                                                    <tr>
                                                    <td>
                                                        <br />
                                                        <span style="font-weight: regular; font-size: 11px"
                                                        >Departure</span
                                                        ><br />
                                                        <span style="font-weight: bold; font-size: 12px; color: #232323"
                                                        >Trivandrum, Kerala, India<br>
                                                        Oct 19, 2024 11:00 AM</span>
                                                    </td>
                                                    </tr>
                                                </table>
                                                </td>
                                            </tr>
                                        </table>
                                </td>
                            </tr>
                        </table>
                        <table cellspacing="0" cellpadding="10" border="1">
                            <tr>
                                <th style="font-weight: bold;font-size:13px;width: 6%">SI No.</th>
                                <th style="font-weight: bold;font-size:13px;width: 47%">Particulars</th>
                                <th style="font-weight: bold;font-size:13px;width: 13%">HSN/SAC</th>
                                <th style="font-weight: bold;font-size:13px;width: 13%">Rate</th>
                                <th style="font-weight: bold;font-size:13px;width: 8%">per</th>
                                <th style="font-weight: bold;font-size:13px;width: 13%">Amount</th>
                            </tr>
                            <tr>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">1</td>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">
                                    <b>IGST SALES @ 5% TRANSPORTATION SERVICES</b><br>
                                    NL2111394620484 SAMARJEET SINGH<br>
                                    08-09 AUG - MADURAI<br>
                                    09-10 AUG - RAMESHWARAM<br>
                                    10-11 AUG - KANYAKUMARI<br>
                                    SEDAN<br>
                                    <div align="right"><b>OUT PUT IGST @ 5%</b></div>
                                </td>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">998551</td>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">15,704.76</td>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">5%</td>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">16,490.00</td>
                            </tr>
                            <tr>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">2</td>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">
                                    <b>IGST SALES @ 5% TRANSPORTATION SERVICES</b><br>
                                    NL2111394620484 SAMARJEET SINGH<br>
                                    08-09 AUG - MADURAI<br>
                                    09-10 AUG - RAMESHWARAM<br>
                                    10-11 AUG - KANYAKUMARI<br>
                                    SEDAN<br>
                                    <div align="right"><b>OUT PUT IGST @ 5%</b></div>
                                </td>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">998551</td>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">15,704.76</td>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">5%</td>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">16,490.00</td>
                            </tr>
                            <tr>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">3</td>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">
                                    <b>IGST SALES @ 5% TRANSPORTATION SERVICES</b><br>
                                    NL2111394620484 SAMARJEET SINGH<br>
                                    08-09 AUG - MADURAI<br>
                                    09-10 AUG - RAMESHWARAM<br>
                                    10-11 AUG - KANYAKUMARI<br>
                                    SEDAN<br>
                                    <div align="right"><b>OUT PUT IGST @ 5%</b></div>
                                    <div>
                                        <div>&nbsp;</div>
                                        <div>&nbsp;</div>
                                        <div>&nbsp;</div>
                                        <div>&nbsp;</div>
                                    </div>
                                </td>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">998551</td>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">15,704.76</td>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">5%</td>
                                <td style="font-weight:semi-bold; font-size:12px; color:#232323;">16,490.00</td>
                            </tr>
                            <tr>
                                <td colspan="5" style="text-align: right;font-size:13px;"><strong>Total Amount</strong></td>
                                <td><span style="font-weight:semi-bold; font-size:12px; color:#232323;">88,490.00</span></td>
                            </tr>
                        </table>
                        <table cellspacing="0" cellpadding="5" border="1" width="100%">
                            <tr>
                                <td style="text-align: left; font-size: 12px;" colspan="2">
                                    <div>Amount Chargeable (in words) : <span><b>INR Eighty Eight Thousand Four Hundred Ninety Only</b></span></div>
                                    <div>Company\'s PAN : <span><b>AAECD6965A</b></span></div>                                    
                                </td>
                            </tr>
                            <tr>
                                <td style="font-size: 12px;width: 65%;">
                                    <div><span><b><u>Declaration</u></b></span> <br>
                                    <div style="margin-top: 5px;">The hotel bill charges are collected on behalf of the hotel hence the GST is payable by the hotel directly to the government.</div></div>
                                </td>
                                <td style="text-align: right; font-size: 12px;width: 35%;">
                                    for DOVIEW HOLIDAYS INDIA PVT LTD.,
                                    <br/><br/><br/>
                                    Authorized Signatory
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>';

            $pdf->writeHTML($table_agent_details, true, false, false, false, '');


// Output combined PDF document
$pdf->Output('itinerary-voucher-' . $itinerary_quote_ID . '.pdf', 'I');

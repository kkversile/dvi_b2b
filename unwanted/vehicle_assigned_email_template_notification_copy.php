<?php

include_once('jackus.php');
$title = 'Your vehicle assigned to a specific Itinerary!';
$sub_title = 'Dear [Uma],';
$site_title = getGLOBALSETTING('site_title');
$company_name = getGLOBALSETTING('company_name');
$company_email_id = getGLOBALSETTING('company_email_id');
$company_address = getGLOBALSETTING('company_address');
$company_contact_no = getGLOBALSETTING('company_contact_no');
$current_YEAR = date('Y');
$description = "We’re pleased to inform you that your vehicle has been <b> successfully assigned </b> to the itinerary for your upcoming trip. Our team has ensured that all arrangements are in place for a smooth and comfortable travel experience. Should you need any further assistance or have specific preferences, please feel free to reach out to us.";
$sub_description = "<b>Thank you for choosing us. We wish you a pleasant journey!</b>";
$site_logo = BASEPATH . 'assets/img/' . getGLOBALSETTING('company_logo');
$footer_content = " Copyright &copy; $current_YEAR | $company_name";

$message_template =
    '<!DOCTYPE html>
<html dir="ltr" xmlns="http://www.w3.org/1999/xhtml" xmlns:o="urn:schemas-microsoft-com:office:office" lang="en">

<head>
 <meta charset="UTF-8" />
 <meta content="width=device-width, initial-scale=1" name="viewport" />
 <title>Account Verified</title>
 <link href="https://fonts.googleapis.com/css2?family=Imprima&display=swap" rel="stylesheet" />
 <style type="text/css">
     body {
         font-family: "DM Sans", sans-serif;
     }

     #outlook a {
         padding: 0;
     }

     .es-button {
         mso-style-priority: 100 !important;
         text-decoration: none !important;
     }

     a[x-apple-data-detectors] {
         color: inherit !important;
         text-decoration: none !important;
         font-size: inherit !important;
         font-family: inherit !important;
         font-weight: inherit !important;
         line-height: inherit !important;
     }

     .es-desk-hidden {
         display: none;
         float: left;
         overflow: hidden;
         width: 0;
         max-height: 0;
         line-height: 0;
         mso-hide: all;
     }

     @media only screen and (max-width: 600px) {

         p,
         ul li,
         ol li,
         a {
             line-height: 150% !important;
         }

         h1,
         h2,
         h3,
         h1 a,
         h2 a,
         h3 a {
             line-height: 120%;
         }

         h1 {
             font-size: 30px !important;
             text-align: left;
         }

         h2 {
             font-size: 24px !important;
             text-align: left;
         }

         h3 {
             font-size: 20px !important;
             text-align: left;
         }

         .es-header-body h1 a,
         .es-content-body h1 a,
         .es-footer-body h1 a {
             font-size: 30px !important;
             text-align: left;
         }

         .es-header-body h2 a,
         .es-content-body h2 a,
         .es-footer-body h2 a {
             font-size: 24px !important;
             text-align: left;
         }

         .es-header-body h3 a,
         .es-content-body h3 a,
         .es-footer-body h3 a {
             font-size: 20px !important;
             text-align: left;
         }

         .es-menu td a {
             font-size: 14px !important;
         }

         .es-header-body p,
         .es-header-body ul li,
         .es-header-body ol li,
         .es-header-body a {
             font-size: 14px !important;
         }

         .es-content-body p,
         .es-content-body ul li,
         .es-content-body ol li,
         .es-content-body a {
             font-size: 14px !important;
         }

         .es-footer-body p,
         .es-footer-body ul li,
         .es-footer-body ol li,
         .es-footer-body a {
             font-size: 14px !important;
         }

         .es-infoblock p,
         .es-infoblock ul li,
         .es-infoblock ol li,
         .es-infoblock a {
             font-size: 12px !important;
         }

         *[class="gmail-fix"] {
             display: none !important;
         }

         .es-m-txt-c,
         .es-m-txt-c h1,
         .es-m-txt-c h2,
         .es-m-txt-c h3 {
             text-align: center !important;
         }

         .es-m-txt-r,
         .es-m-txt-r h1,
         .es-m-txt-r h2,
         .es-m-txt-r h3 {
             text-align: right !important;
         }

         .es-m-txt-l,
         .es-m-txt-l h1,
         .es-m-txt-l h2,
         .es-m-txt-l h3 {
             text-align: left !important;
         }

         .es-m-txt-r img,
         .es-m-txt-c img,
         .es-m-txt-l img {
             display: inline !important;
         }

         .es-button-border {
             display: block !important;
         }

         a.es-button,
         button.es-button {
             font-size: 18px !important;
             display: block !important;
             border-right-width: 0px !important;
             border-left-width: 0px !important;
             border-top-width: 15px !important;
             border-bottom-width: 15px !important;
         }

         .es-adaptive table,
         .es-left,
         .es-right {
             width: 100% !important;
         }

         .es-content table,
         .es-header table,
         .es-footer table,
         .es-content,
         .es-footer,
         .es-header {
             width: 100% !important;
             max-width: 600px !important;
         }

         .es-adapt-td {
             display: block !important;
             width: 100% !important;
         }

         .adapt-img {
             width: 100% !important;
             height: auto !important;
         }

         .es-m-p0 {
             padding: 0px !important;
         }

         .es-m-p0r {
             padding-right: 0px !important;
         }

         .es-m-p0l {
             padding-left: 0px !important;
         }

         .es-m-p0t {
             padding-top: 0px !important;
         }

         .es-m-p0b {
             padding-bottom: 0 !important;
         }

         .es-m-p20b {
             padding-bottom: 20px !important;
         }

         .es-mobile-hidden,
         .es-hidden {
             display: none !important;
         }

         tr.es-desk-hidden,
         td.es-desk-hidden,
         table.es-desk-hidden {
             width: auto !important;
             overflow: visible !important;
             float: none !important;
             max-height: inherit !important;
             line-height: inherit !important;
         }

         tr.es-desk-hidden {
             display: table-row !important;
         }

         table.es-desk-hidden {
             display: table !important;
         }

         td.es-desk-menu-hidden {
             display: table-cell !important;
         }

         .es-menu td {
             width: 1% !important;
         }

         table.es-table-not-adapt,
         .esd-block-html table {
             width: auto !important;
         }

         table.es-social {
             display: inline-block !important;
         }

         table.es-social td {
             display: inline-block !important;
         }

         .es-desk-hidden {
             display: table-row !important;
             width: auto !important;
             overflow: visible !important;
             max-height: inherit !important;
         }
     }

     @media screen and (max-width: 384px) {
         .mail-message-content {
             width: 414px !important;
         }
     }

     :root {
         --line-border-fill: #3498db;
         --line-border-empty: #e0e0e0;
     }

     .container {
         text-align: center;
     }

     .progress-container {
         display: flex;
         justify-content: space-between;
         position: relative;
         margin-bottom: 40px;
         max-width: 100%;
         width: 380px;
     }

     .progress-container::before {
         content: "";
         /* Mandatory with ::before */
         background-color: #e0e0e0;
         position: absolute;
         top: 70%;
         left: 0;
         transform: translateY(-50%);
         height: 2px;
         width: 100%;
         z-index: 1;
     }

     .progress {
         background-color: var(--line-border-fill);
         position: absolute;
         top: 50%;
         left: 0;
         transform: translateY(-50%);
         height: 4px;
         width: 0%;
         z-index: -1;
         transition: 0.4s ease;
     }

     .label {
         font-size: 12px;
         color: #999;
         margin-bottom: 5px;
     }

     .circle {
         position: relative;
         /* Ensure proper positioning of the label */
         background-color: #fff;
         color: #999;
         border-radius: 50%;
         height: 45px;
         /* Adjust size as needed */
         width: 45px;
         /* Adjust size as needed */
         display: flex;
         flex-direction: column;
         align-items: center;
         justify-content: center;
         border: 3px solid var(--line-border-empty);
         transition: 0.4s ease;
         z-index: 2;
         margin-top: 30px;
         /* Adjust margin between circles */
     }

     .circle img {
         max-width: calc(100% - 20px);
         /* Adjust the space around the image */
         max-height: calc(100% - 20px);
         /* Adjust the space around the image */
     }

     .circle .label {
         position: absolute;
         top: -28px;
         /* Adjust label position above the circle */
         white-space: nowrap;
     }

     .circle.active {
         border-color: var(--line-border-fill);
     }
 </style>
</head>

<body style="
                width: 100%;
                -webkit-text-size-adjust: 100%;
                -ms-text-size-adjust: 100%;
                padding: 0;
                margin: 0;
                ">
 <div dir="ltr" class="es-wrapper-color" lang="en" style="background-color: #ffffff">
     <table class="es-wrapper" width="100%" cellspacing="0" cellpadding="0" role="none" style="
                    mso-table-lspace: 0pt;
                    mso-table-rspace: 0pt;
                    border-collapse: collapse;
                    border-spacing: 0px;
                    padding: 0;
                    margin: 0;
                    width: 100%;
                    height: 100%;
                    background-repeat: repeat;
                    background-position: center top;
                    background-color: #ffffff;
                    ">
         <tr>
             <td align="top" style="padding: 0; margin: 0">
                 <table cellpadding="0" cellspacing="0" class="es-footer" align="center" role="none" style="
                            mso-table-lspace: 0pt;
                            mso-table-rspace: 0pt;
                            border-collapse: collapse;
                            border-spacing: 0px;
                            table-layout: fixed !important;
                            width: 100%;
                            background-color: transparent;
                            background-repeat: repeat;
                            background-position: center top;
                        ">
                     <tr>
                         <td align="center" style="padding: 0; margin: 0">
                             <table bgcolor="#bcb8b1" class="es-footer-body" align="center" cellpadding="0" cellspacing="0" role="none" style="
                                mso-table-lspace: 0pt;
                                mso-table-rspace: 0pt;
                                border-collapse: collapse;
                                border-spacing: 0px;
                                background-color: #ffffff;
                                width: 600px;
                                ">
                                 <tr>
                                     <td align="center" bgcolor="#ffffff" style="
                                    padding: 20px;
                                    border: 5px solid #f6f8fa;
                                    margin: 0;
                                    border-bottom:0px;
                                    background-color: #ffffff;
                                    ">
                                         <table cellpadding="0" cellspacing="0" width="100%" role="none" style="
                                        mso-table-lspace: 0pt;
                                        mso-table-rspace: 0pt;
                                        border-collapse: collapse;
                                        border-spacing: 0px;
                                    ">
                                             <tr>
                                                 <td align="center" align="top" style="padding: 0; margin: 0; width: 540px">
                                                     <table cellpadding="0" cellspacing="0" width="100%" role="presentation" style="
                                            mso-table-lspace: 0pt;
                                            mso-table-rspace: 0pt;
                                            border-collapse: collapse;
                                            border-spacing: 0px;
                                            ">
                                                         <tr>
                                                             <td align="center" style="
                                                padding: 0;
                                                margin: 0;
                                                font-size: 0px;
                                                ">
                                                                 <a target="_blank" href="#" style="
                                                    -webkit-text-size-adjust: none;
                                                    -ms-text-size-adjust: none;
                                                    mso-line-height-rule: exactly;
                                                    text-decoration: underline;
                                                    color: #2d3142;
                                                    font-size: 14px;
                                                "><img src="' . BASEPATH . 'assets/img/logo-preview.png" alt="Logo" style="
                                                    display: block;
                                                    border: 0;
                                                    outline: none;
                                                    text-decoration: none;
                                                    -ms-interpolation-mode: bicubic;
                                                    " height="100" title="Logo" /></a>
                                                             </td>
                                                         </tr>
                                                     </table>
                                                 </td>
                                             </tr>
                                         </table>
                                     </td>
                                 </tr>
                             </table>
                         </td>
                     </tr>
                 </table>

                 <table cellpadding="0" cellspacing="0" class="es-content" align="center" role="none" style="
                            mso-table-lspace: 0pt;
                            mso-table-rspace: 0pt;
                            border-collapse: collapse;
                            border-spacing: 0px;
                            table-layout: fixed !important;
                            width: 100%;
                        ">
                     <tr>
                         <td align="center" style="padding: 0; margin: 0">
                             <table bgcolor="#ffffff" class="es-content-body" align="center" cellpadding="0" cellspacing="0" style="
                                mso-table-lspace: 0pt;
                                mso-table-rspace: 0pt;
                                border-collapse: collapse;
                                border-spacing: 0px;
                                width: 600px;
                                " role="none">
                                 <tr>
                                     <td align="left" bgcolor="#ffffff" style="
                                    padding: 0;
                                    margin: 0;
                                    background-color: #ffffff;
                                    ">
                                         <table cellpadding="0" cellspacing="0" width="100%" role="none" style="
                                        mso-table-lspace: 0pt;
                                        mso-table-rspace: 0pt;
                                        border-collapse: collapse;
                                        border-spacing: 0px;
                                    ">
                                             <tr>
                                                 <td align="center" align="top" style="padding: 0; margin: 0; width: 560px">
                                                     <table cellpadding="0" cellspacing="0" width="100%" bgcolor="#fff" style="
                                            mso-table-lspace: 0pt;
                                            mso-table-rspace: 0pt;
                                            border-collapse: separate;
                                            border-spacing: 0px;
                                            background-color: #fff;
                                            border: 5px solid #f6f8fa;
                                            " role="presentation">
<tr>
<td align="left" class="es-m-txt-c" style="
padding: 20px;
margin: 0;
padding-top: 30px;
padding-bottom: 0px;
">
<h2 style="
  margin: 0;
  mso-line-height-rule: exactly;
  font-size: 18px;
  font-style: normal;
  font-weight: bold;
  color: #2d3142;
   padding-right: 20px;
                                                    padding-left: 20px;
">
  ' . $title . '
</h2>
<h3 style="
  margin: 0;
  mso-line-height-rule: exactly;
  font-size: 14px;
  font-style: normal;
  font-weight: bold;
  color: #2d3142;
   padding: 20px;
    padding-bottom: 10px;
">
  ' . $sub_title . '
</h3>
</td>
</tr>
                                                         <tr>
                                                             <td align="left" style="
                                                padding: 20px;
                                                margin: 0;
                                                padding-top: 0px;
                                                padding-bottom: 0px;
                                                ">
                                                                 <p style="
                                                    margin: 0;
                                                    -webkit-text-size-adjust: none;
                                                    -ms-text-size-adjust: none;
                                                    mso-line-height-rule: exactly;
                                                    line-height: 18px;
                                                    color: #2d3142;
                                                    font-size: 14px;
                                                    padding-right: 20px;
                                                    padding-left: 20px;
                                                ">' . $description . '</p>
                                                             </td>
                                                         </tr>
                                                         <tr>
                                                             <td align="left" style="
                                                padding: 20px;
                                                margin: 0;
                                                padding-top: 10px;
                                                  padding-bottom: 30px;
                                                ">
                                                                 <p style="
                                                    margin: 0;
                                                    -webkit-text-size-adjust: none;
                                                    -ms-text-size-adjust: none;
                                                    mso-line-height-rule: exactly;
                                                    line-height: 18px;
                                                    color: #2d3142;
                                                    font-size: 14px;
                                                    padding-right: 20px;
                                                    padding-left: 20px;
                                                ">' . $sub_description . '</p>
                                                             </td>
                                                         </tr>
                                                         <tr>
                                                             <td align="center" align="top" style="
                                                padding: 40px;
                                                margin: 0;
                                                width: 560px;
                                               padding-top:0px;
                                                ">
                                                                 <table cellpadding="0" cellspacing="0" width="100%" bgcolor="#ffffff" style="mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse; width:100%; background-color:#ffffff;" role="presentation">
<thead>
    <tr>
        <th align="left" align="top" style="border:1px solid #000000; font-size:14px; padding:0; border-right:0; width:300px; color:#001255; border-bottom:0;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:14px; color:#001255; text-align:left;">
                         Quote Id :
                    </td>
                </tr>
            </table>
        </th>
        <td align="left" align="top" style="border:1px solid #000000; font-size:15px; padding:0; width:300px; border-bottom:0;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:15px; text-align:left;">
                      <a href="' . BASEPATH . 'latestconfirmeditinerary.php?route=add&formtype=generate_itinerary&id=' . $itinerary_plan_ID . '">' . $itinerary_quote_ID . '</a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <th align="left" align="top" style="border:1px solid #000000; font-size:14px; padding:0; border-right:0; width:300px; color:#001255; border-bottom:0;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:14px; color:#001255; text-align:left;">
                        Guest Name :
                    </td>
                </tr>
            </table>
        </th>
        <td align="left" align="top" style="border:1px solid #000000; font-size:15px; padding:0; width:300px; border-bottom:0;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:15px; text-align:left;">
                       ' . $get_salutation . ' ' . $get_guest_name . '
                    </td>
                </tr>
            </table>
        </td>
    </tr>
     <tr>
        <th align="left" align="top" style="border:1px solid #000000; font-size:14px; padding:0; border-right:0; width:300px; color:#001255; border-bottom:0;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:14px; color:#001255; text-align:left;">
                        Guest Mobile No :
                    </td>
                </tr>
            </table>
        </th>
        <td align="left" align="top" style="border:1px solid #000000; font-size:15px; padding:0; width:300px; border-bottom:0;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:15px; text-align:left;">
                       ' . $get_guest_name_contact_no . '
                    </td>
                </tr>
            </table>
        </td>
    </tr>
     <tr>
        <th align="left" align="top" style="border:1px solid #000000; font-size:14px; padding:0; border-right:0; width:300px; color:#001255;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:14px; color:#001255; text-align:left;">
                        Arrival Date & Time:
                    </td>
                </tr>
            </table>
        </th>
        <td align="left" align="top" style="border:1px solid #000000; font-size:15px; padding:0; width:300px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:15px; text-align:left;">
                       ' . $trip_start_date_formatted . '
                    </td>
                </tr>
            </table>
        </td>
    </tr>
     <tr>
        <th align="left" align="top" style="border:1px solid #000000; font-size:14px; padding:0; border-right:0; width:300px; color:#001255;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:14px; color:#001255; text-align:left;">
                        Arrival at :
                    </td>
                </tr>
            </table>
        </th>
        <td align="left" align="top" style="border:1px solid #000000; font-size:15px; padding:0; width:300px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:15px; text-align:left;">
                      ' . $arrival_location . '
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <th align="left" align="top" style="border:1px solid #000000; font-size:14px; padding:0; border-right:0; width:300px; color:#001255;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:14px; color:#001255; text-align:left;">
                         Departure Date & Time :
                    </td>
                </tr>
            </table>
        </th>
        <td align="left" align="top" style="border:1px solid #000000; font-size:15px; padding:0; width:300px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:15px; text-align:left;">
                      ' . $trip_end_date_formatted . '
                    </td>
                </tr>
            </table>
        </td>
    </tr>
     <tr>
        <th align="left" align="top" style="border:1px solid #000000; font-size:14px; padding:0; border-right:0; width:300px; color:#001255;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:14px; color:#001255; text-align:left;">
                        Departure at :
                    </td>
                </tr>
            </table>
        </th>
        <td align="left" align="top" style="border:1px solid #000000; font-size:15px; padding:0; width:300px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:15px; text-align:left;">
                      ' . $departure_location . '
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <th align="left" align="top" style="border:1px solid #000000; font-size:14px; padding:0; border-right:0; width:300px; color:#001255;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:14px; color:#001255; text-align:left;">
                          Driver Mobile No :
                    </td>
                </tr>
            </table>
        </th>
        <td align="left" align="top" style="border:1px solid #000000; font-size:15px; padding:0; width:300px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:15px; text-align:left;">
                         ' . $get_driver_mobile_no . '
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <th align="left" align="top" style="border:1px solid #000000; font-size:14px; padding:0; border-right:0; width:300px; color:#001255;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:14px; color:#001255; text-align:left;">
                         Vehicle Type :
                    </td>
                </tr>
            </table>
        </th>
        <td align="left" align="top" style="border:1px solid #000000; font-size:15px; padding:0; width:300px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:15px; text-align:left;">
                      ' . $get_vehicle_type_title . '
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <th align="left" align="top" style="border:1px solid #000000; font-size:14px; padding:0; border-right:0; width:300px; color:#001255;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:14px; color:#001255; text-align:left;">
                         Quantity :
                    </td>
                </tr>
            </table>
        </th>
        <td align="left" align="top" style="border:1px solid #000000; font-size:15px; padding:0; width:300px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:15px; text-align:left;">
                      ' . $vehicle_count . '
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <th align="left" align="top" style="border:1px solid #000000; font-size:14px; padding:0; border-right:0; width:300px; color:#001255;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:14px; color:#001255; text-align:left;">
                         Vehicle Number :
                    </td>
                </tr>
            </table>
        </th>
        <td align="left" align="top" style="border:1px solid #000000; font-size:15px; padding:0; width:300px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:15px; text-align:left;">
                      ' . $get_registration_number . '
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <th align="left" align="top" style="border:1px solid #000000; font-size:14px; padding:0; border-right:0; width:300px; color:#001255;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:14px; color:#001255; text-align:left;">
                        On ground support Number :
                    </td>
                </tr>
            </table>
        </th>
        <td align="left" align="top" style="border:1px solid #000000; font-size:15px; padding:0; width:300px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:15px; text-align:left;">
                      ' . $arrival_location . ' -  ' . $departure_location . '
                    </td>
                </tr>
            </table>
        </td>
    </tr>
      <tr>
        <th align="left" align="top" style="border:1px solid #000000; font-size:14px; padding:0; border-right:0; width:300px; color:#001255;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:14px; color:#001255; text-align:left;">
                        Travel Expert Number :
                    </td>
                </tr>
            </table>
        </th>
        <td align="left" align="top" style="border:1px solid #000000; font-size:15px; padding:0; width:300px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:15px; text-align:left;">
                      ' . $arrival_location . ' -  ' . $departure_location . '
                    </td>
                </tr>
            </table>
        </td>
    </tr>
      <tr>
        <th align="left" align="top" style="border:1px solid #000000; font-size:14px; padding:0; border-right:0; width:300px; color:#001255;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:14px; color:#001255; text-align:left;">
                        Escalation Call Number :
                    </td>
                </tr>
            </table>
        </th>
        <td align="left" align="top" style="border:1px solid #000000; font-size:15px; padding:0; width:300px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:7px; font-size:15px; text-align:left;">
                      ' . $arrival_location . ' -  ' . $departure_location . '
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</thead>
</table>
                                                             </td>
                                                         </tr>
                                                     </table>
                                                 </td>
                                             </tr>
                                         </table>
                                     </td>
                                 </tr>
                             </table>
                         </td>
                     </tr>
                 </table>

                 <table cellpadding="0" cellspacing="0" class="es-content" align="center" role="none" style="
                            mso-table-lspace: 0pt;
                            mso-table-rspace: 0pt;
                            border-collapse: collapse;
                            border-spacing: 0px;
                            table-layout: fixed !important;
                            width: 100%;
                        ">
                     <tr>
                         <td align="center" style="padding: 0; margin: 0">
                             <table bgcolor="#efefef" class="es-content-body" align="center" cellpadding="0" cellspacing="0" role="none" style="
                                mso-table-lspace: 0pt;
                                mso-table-rspace: 0pt;
                                border-collapse: collapse;
                                border-spacing: 0px;
                                background-color: #efefef;
                                width: 600px;
                                ">
                                 <tr>
                                     <td align="center" bgcolor="#ffffff" style="
                                    margin: 0;
                                    padding: 40px;
                                    background-color: #ffffff;
                                         border: 5px solid #f6f8fa;
                                         border-top: 0px;
                                    ">
                                         <table cellpadding="0" cellspacing="0" width="100%" role="none" style="
                                        mso-table-lspace: 0pt;
                                        mso-table-rspace: 0pt;
                                        border-collapse: collapse;
                                        border-spacing: 0px;
                                    ">
                                             <tr>
                                                 <td align="center" style="padding: 0; margin: 0; width: 560px">
                                                     <table cellpadding="0" cellspacing="0" width="100%" role="none" style="
                                            mso-table-lspace: 0pt;
                                            mso-table-rspace: 0pt;
                                            border-collapse: collapse;
                                            border-spacing: 0px;
                                            ">
                                                         <tr>
                                                             <td align="center" style="padding: 0; margin: 0; width: 560px">
                                                                 <table cellpadding="0" cellspacing="0" width="100%" role="presentation" style="
                                                    mso-table-lspace: 0pt;
                                                    mso-table-rspace: 0pt;
                                                    border-collapse: collapse;
                                                    border-spacing: 0px;
                                                ">
                                                                     <tr>
                                                                         <td align="center" style="padding: 0; margin: 0;
                                                                         ">
                                                                             <p style="
                                                        margin: 0;
                                                        -webkit-text-size-adjust: none;
                                                        -ms-text-size-adjust: none;
                                                        mso-line-height-rule: exactly;
                                                        line-height: 18px;
                                                        color: #2d3142;
                                                        font-size: 12px;
                                                        ">' . getGLOBALSETTING('company_name') . '<br />' . getGLOBALSETTING('company_contact_no') . ', ' . getGLOBALSETTING('company_email_id') . '<br />' . getGLOBALSETTING('company_address') . '– ' . getGLOBALSETTING('company_pincode') . '.
                                                                             </p>
                                                                         </td>
                                                                     </tr>
                                                                     <tr>
                                                                         <td align="center" style="
                                                        padding: 0;
                                                        margin: 0;
                                                        padding-top: 20px;
                                                    ">
                                                                             <p style="
                                                        margin: 0;
                                                        -webkit-text-size-adjust: none;
                                                        -ms-text-size-adjust: none;
                                                        mso-line-height-rule: exactly;
                                                        line-height: 18px;
                                                        color: #2d3142;
                                                        font-size: 12px;
                                                        ">
                                                                                 <a target="_blank" href="" style="
                                                            -webkit-text-size-adjust: none;
                                                            -ms-text-size-adjust: none;
                                                            mso-line-height-rule: exactly;
                                                            text-decoration: underline;
                                                            color: #2d3142;
                                                            font-size: 12px;
                                                        "></a>Copyright &copy; ' . date('Y') . ' ' . $site_title . '<a target="_blank" href="" style="
                                                            -webkit-text-size-adjust: none;
                                                            -ms-text-size-adjust: none;
                                                            mso-line-height-rule: exactly;
                                                            text-decoration: underline;
                                                            color: #2d3142;
                                                            font-size: 12px;
                                                        "></a></p>
                                                                         </td>
                                                                     </tr>
                                                                 </table>
                                                             </td>
                                                         </tr>
                                                     </table>
                                                 </td>
                                             </tr>
                                         </table>
                                     </td>
                                 </tr>
                             </table>
                         </td>
                     </tr>
                 </table>
             </td>
         </tr>
     </table>
 </div>
</body>
</html>';

echo $message_template;

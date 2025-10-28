<?php
/*
* JACKUS - An In-house Framework for TDS Apps
*
* Author: Touchmark Descience Private Limited. 
* https://touchmarkdes.com
* Version 5.0.1
* Copyright (c) 2010-2022 Touchmark De`Science
*
*/

//1. Stops mysql injection
function filter($data)
{
	$data = trim(htmlentities(strip_tags($data)));
	$data = sqlREALESCAPESTRING_LABEL($data);
	return $data;
}

//2. Convert String to SEO URL
function EncodeURL($url)
{
	$new = strtolower(preg_replace(' ', '_', $url));
	return ($new);
}

//3. Convert SEO URL to Normal String
function DecodeURL($url)
{
	$new = ucwords(preg_replace('_', ' ', $url));
	return ($new);
}

//4. Remove number of letters from given string
function ChopStr($str, $len)
{
	if (strlen($str) < $len) :
		return $str;
		$str = substr($str, 0, $len);
	endif;

	if ($spc_pos = strrpos($str, " ")) :
		$str = substr($str, 0, $spc_pos);
		return $str . "...";
	endif;
}

//5. Email Validation
function isEmail($email)
{
	return preg_match('/^\S+@[\w\d.-]{2,}\.[\w]{2,6}$/iU', $email) ? TRUE : FALSE;
}

//6. Check if username is combination of Alpha-Numeric Table
function isUserID($username)
{
	if (preg_match('/^[a-z\d_]{5,20}$/i', $username)) :
		return true;
	else :
		return false;
	endif;
}

//7. Check the given string as URL or not
function isURL($url)
{

	if (preg_match('/^(http|https|ftp):\/\/([A-Z0-9][A-Z0-9_-]*(?:\.[A-Z0-9][A-Z0-9_-]*)+):?(\d+)?\/?/i', $url)) :
		return true;
	else :
		return false;
	endif;
}

//8. Check two Passwords
function checkPwd($x, $y)
{

	if (empty($x) || empty($y)) : return false;
	endif;

	if (strlen($x) < 4 || strlen($y) < 4) : return false;
	endif;

	if (strcmp($x, $y) != 0) :
		return false;
	endif;

	return true;
}

//9. Auto-Generate Password
function GenPwd($length = 7)
{

	$password = "";
	$possible = "0123456789bcdfghjkmnpqrstvwxyz"; //no vowels
	$i = 0;
	while ($i < $length) :
		$char = substr($possible, mt_rand(0, strlen($possible) - 1), 1);
		if (!strstr($password, $char)) :
			$password .= $char;
			$i++;
		endif;
	endwhile;

	return $password;
}

//10. Password encoding
function PwdHash($pwd, $salt = null)
{

	if ($salt === null) :
		$salt = substr(md5(uniqid(rand(), true)), 0, SALT_LENGTH);
	else :
		$salt = substr($salt, 0, SALT_LENGTH);
	endif;

	return $salt . sha1($pwd . $salt);
}

//11. Getting file extension
function getExtension($str)
{

	$i = strrpos($str, ".");
	if (!$i) : return "";
	endif;
	$l = strlen($str) - $i;
	$ext = substr($str, $i + 1, $l);
	return $ext;
}

//13. Converting Custom Date to Database Format
function dateformat_database($rawdate)
{

	if ($rawdate != '' && $rawdate != '0000-00-00' && $rawdate != '--') :
		$createdon_timestamp = str_replace('/', '-', $rawdate);
		$customer_createdon = date('Y-m-d', strtotime($createdon_timestamp));
		return $customer_createdon;
	else :
		return '0000-00-00';
	endif;
}

//14. Converting Database Date Format to Custom Date Format
function dateformat_datepicker($rawdate)
{
	if ($rawdate != '' && $rawdate != '0000-00-00') :
		$createdon_timestamp = str_replace('-', '/', $rawdate);
		$customer_createdon = date('d M Y', strtotime($createdon_timestamp));
		return $customer_createdon;
	else :
		return '--';
	endif;
}

//15. Show Time stamp.  Eg.: few seconds ago
function time_stamp($session_time)
{

	$time_difference = time() - $session_time;
	$seconds = $time_difference;
	$minutes = round($time_difference / 60);
	$hours = round($time_difference / 3600);
	$days = round($time_difference / 86400);
	$weeks = round($time_difference / 604800);
	$months = round($time_difference / 2419200);
	$years = round($time_difference / 29030400);
	if ($seconds <= 60) :
		return "$seconds seconds ago";
	elseif ($minutes <= 60) :
		if ($minutes == 1) : return "1 minute ago";
		else : return "$minutes mins ago";
		endif;
	elseif ($hours <= 24) :
		if ($hours == 1) : return "1 hour ago";
		else : return "$hours hours ago";
		endif;
	elseif ($days <= 7) :
		if ($days == 1) : return "1 day ago";
		else : return "$days days ago";
		endif;
	elseif ($weeks <= 4) :
		if ($weeks == 1) : return "1 week ago";
		else : return "$weeks weeks ago";
		endif;
	elseif ($months <= 12) :
		if ($months == 1) : return "1 month ago";
		else : return "$months months ago";
		endif;
	else :
		if ($years == 1) : return "1 year ago";
		else : return "$years years ago";
		endif;
	endif;
}

//16. Convert Cash
function convertCASH($cash)
{

	// strip any commas 
	$cash = (0 + str_replace(',', '', $cash));
	// make sure it's a number...
	if (!is_numeric($cash)) : return FALSE;
	endif;

	// filter and format it 
	if ($cash > 1000000000000) :
		return round(($cash / 1000000000000), 2) . ' T';
	elseif ($cash > 1000000000) :
		return round(($cash / 1000000000), 2) . ' B';
	elseif ($cash > 1000000) :
		return round(($cash / 1000000), 2) . ' M';
	elseif ($cash > 100000) :
		return round(($cash / 100000), 2) . ' L';
	endif;

	return number_format($cash);
}

//17.  Format Currency.  eg.: 1,50,000.00
function formatCASH($amount)
{
	return number_format($amount, 2);
}

//18. Remove ste4ing after a substring
function strafter($string, $substring)
{

	$pos = strpos($string, $substring);
	if ($pos === false) :
		return $string;
	else :
		return (substr($string, $pos + strlen($substring)));
	endif;
}

//strafter($myvar,',');

//19. Remove string before a substring
function strbefore($string, $substring)
{

	$pos = strpos($string, $substring);
	if ($pos === false) :
		return $string;
	else :
		return (substr($string, 0, $pos));
	endif;
}

//20. DAY - list from months
function dayLIST_group($choosenMONTH, $choosenYEAR)
{

	$month = $choosenMONTH;
	$year = $choosenYEAR;
	for ($d = 1; $d <= 31; $d++) :

		$time = mktime(12, 0, 0, $month, $d, $year);
		if (date('m', $time) == $month) :
			$list[] = date('Y-m-d', $time);
		//$list=date('Y-m-d', $time).'<br />';
		endif;
	endfor;

	return $list;
}

//21. DAY - list from two dates
function getDatesBetween2Dates($startTime, $endTime)
{
	$day = 86400;
	$format = 'Y-m-d';
	$startTime = strtotime($startTime);
	$endTime = strtotime($endTime);
	$numDays = round(($endTime - $startTime) / $day) + 1;
	$days = array();

	for ($i = 0; $i < $numDays; $i++) :
		$days[] = date($format, ($startTime + ($i * $day)));
	endfor;

	return $days;
}

//22. Get date from date and time
function limit_date($string, $type)
{

	$datetime = explode(" ", $string);
	$date = $datetime[0];
	$time = $datetime[1];

	if ($type == 'date') :
		return $date;
	endif;

	if ($type == 'time') :
		return $time;
	endif;
}

//23. ADMIN user protect
function admin_reguser_protect()
{
	global $conn;
	global $access_session_timeout;

	// Check the user agent to prevent session hijacking
	if (isset($_SESSION['dvi_HTTP_USER_AGENT'])):
		if ($_SESSION['dvi_HTTP_USER_AGENT'] != md5($_SERVER['HTTP_USER_AGENT'])):
			admin_logout();
			exit;
		endif;
	endif;

	// If session variables are not set, check cookies
	if (!isset($_SESSION['dvi_reg_user_id']) && !isset($_SESSION['dvi_reg_user_name'])):

		$logged_userID = $_SESSION['dvi_reg_user_id'];

		$selected_query = sqlQUERY_LABEL("SELECT `userlogkey` FROM `dvi_users` WHERE `deleted` = '0' AND `status`='1' AND `userID` = '$logged_userID'") or die("#-getUSERDETAILS: " . sqlERROR_LABEL());
		while ($fetch_data = sqlFETCHARRAY_LABEL($selected_query)) :
			$userlogkey = $fetch_data['userlogkey'];
		endwhile;

		// Verify cookie key with more secure hashing (HMAC with SHA-256)
		if (!empty($userlogkey) && hash_hmac('sha256', $userlogkey, SECRET_KEY) == $_COOKIE['dvi_reg_user_key']):
			session_regenerate_id(); // Against session fixation attacks.
			$_SESSION['dvi_reg_user_id'] = $_COOKIE['dvi_reg_user_id'];
			$_SESSION['dvi_reg_vendor_id'] = $_COOKIE['dvi_reg_vendor_id'];
			$_SESSION['dvi_reg_staff_id'] = $_COOKIE['dvi_reg_staff_id'];
			$_SESSION['dvi_reg_agent_id'] = $_COOKIE['dvi_reg_agent_id'];
			$_SESSION['dvi_reg_accounts_id'] = $_SESSION['dvi_reg_accounts_id'];
			$_SESSION['dvi_reg_user_key'] = $_COOKIE['dvi_reg_user_key'];
			$_SESSION['dvi_reg_user_name'] = $_COOKIE['dvi_reg_user_name'];
			$_SESSION['dvi_reg_user_level'] = $_COOKIE['dvi_reg_user_level'];
			$_SESSION['dvi_HTTP_USER_AGENT'] = md5($_SERVER['HTTP_USER_AGENT']);
		else:
			admin_logout();
		endif;
	endif;
}

// Logout function
function admin_logout()
{
	global $conn;
	session_start();
	ob_start();

	/************ Delete the sessions****************/
	unset($_SESSION['dvi_reg_user_id']);
	unset($_SESSION['dvi_reg_vendor_id']);
	unset($_SESSION['dvi_reg_user_name']);
	unset($_SESSION['dvi_reg_staff_id']);
	unset($_SESSION['dvi_reg_agent_id']);
	unset($_SESSION['_sesITINEARY_PLAN_ID']);
	unset($_SESSION['dvi_reg_accounts_id']);
	unset($_SESSION['_sesCANCEL_PERCENTAGE']);
	unset($_SESSION['_sesCANCEL_GUIDE']);
	unset($_SESSION['_sesCANCEL_HOTSPOT']);
	unset($_SESSION['_sesCANCEL_ACTIVITY']);
	unset($_SESSION['_sesCANCEL_HOTEL']);
	unset($_SESSION['_sesCANCEL_VEHICLE']);
	unset($_SESSION['dvi_HTTP_USER_AGENT']);
	session_unset();
	session_destroy();

	/************ Delete the cookies *******************/
	setcookie("dvi_reg_user_id", '', time() - COOKIE_TIME_OUT, "/", "", true, true);
	setcookie("dvi_reg_vendor_id", '', time() - COOKIE_TIME_OUT, "/", "", true, true);
	setcookie("dvi_reg_user_name", '', time() - COOKIE_TIME_OUT, "/", "", true, true);
	setcookie("dvi_reg_staff_id", '', time() - COOKIE_TIME_OUT, "/", "", true, true);
	setcookie("dvi_reg_agent_id", '', time() - COOKIE_TIME_OUT, "/", "", true, true);
	setcookie("_sesITINEARY_PLAN_ID", '', time() - COOKIE_TIME_OUT, "/", "", true, true);
	setcookie("_sesCANCEL_PERCENTAGE", '', time() - COOKIE_TIME_OUT, "/", "", true, true);
	setcookie("_sesCANCEL_GUIDE", '', time() - COOKIE_TIME_OUT, "/", "", true, true);
	setcookie("_sesCANCEL_HOTSPOT", '', time() - COOKIE_TIME_OUT, "/", "", true, true);
	setcookie("_sesCANCEL_ACTIVITY", '', time() - COOKIE_TIME_OUT, "/", "", true, true);
	setcookie("_sesCANCEL_HOTEL", '', time() - COOKIE_TIME_OUT, "/", "", true, true);
	setcookie("_sesCANCEL_VEHICLE", '', time() - COOKIE_TIME_OUT, "/", "", true, true);
	setcookie("dvi_reg_user_level", '', time() - COOKIE_TIME_OUT, "/", "", true, true);
	setcookie("dvi_reg_user_key", '', time() - COOKIE_TIME_OUT, "/", "", true, true);

	// Redirect to login page with logout message
	// echo "<script type='text/javascript'>window.location = 'index.php?msg=log_out'; </script>";
	$get_return_url = basename($_SERVER['REQUEST_URI']);
	if ($get_return_url != 'logout.php'):
		$get_return_url_encoded = base64_encode($get_return_url);
		echo "<script type='text/javascript'>window.location = 'index.php?msg=log_out&returnURL=$get_return_url_encoded'; </script>";
	else :
		echo "<script type='text/javascript'>window.location = 'index.php?msg=log_out'; </script>";
	endif;
}

//25. To get Next 12 months from selected year
function getEndMonth($year, $month)
{

	$endmonth_year = Date("Y-m", strtotime("$year-$month +11 Month"));
	return $endmonth_year;
}

//26. Generate Site-Key
function genSITEKEY()
{
	return strtoupper(md5(uniqid(rand(), true)));
}

//27. Generate Access-Key
function genACCESSKEY()
{
	return strtoupper(md5(microtime() . rand(1000, 9999)));
}

//28. Simple Email
function send_mail($from, $to, $cc, $bcc, $subject, $mail_template)
{

	$headers = "MIME-Version: 1.0\r\n";
	$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
	$headers .= "From:$from \r\n";
	$headers .= "Reply-To: $from\r\n";
	$headers .= "X-Priority: 1\r\n";
	$headers .= "X-MSMail-Priority: High\r\n";
	$headers .= "Cc: $cc\r\n";
	$headers .= "Bcc: $bcc\r\n";

	$sending_email = mail($to, $subject, $mail_template, $headers);

	if ($sending_email) :
		return true;
	else :
		echo "Error: unable to send email";
		return false;
	endif;
}

//29. Converting Database Date Format to Custom Date Format
function dateformat_datepickerhypen($rawdate)
{

	if ($rawdate != '' && $rawdate != '0000-00-00') :
		$createdon_timestamp = str_replace('-', '/', $rawdate);
		$customer_createdon = date('d-m-Y', strtotime($createdon_timestamp));
		return $customer_createdon;
	else :
		return '--';
	endif;
}

//30.  get common total-row count
function commonNOOFROWS_COUNT($table_name, $filter_field)
{

	if ($filter_field != '') :
		$filter_field_data = "where " . $filter_field;
	endif;

	$getcommon_noofrows_count = sqlQUERY_LABEL("select * from $table_name {$filter_field_data}") or die("#1-Unable to get COUNT OF ROWS IN TABLE: " . sqlERROR_LABEL());
	return sqlNUMOFROW_LABEL($getcommon_noofrows_count);
}

//31.  get quick_summary_cash
function quick_summary_cash($cash)
{

	// strip any commas 
	$cash = (0 + str_replace(',', '', $cash));
	// make sure it's a number...
	if (!is_numeric($cash)) : return FALSE;
	endif;
	// filter and format it 
	if ($cash > 1000000000000) :
		return round(($cash / 1000000000000), 2) . ' T';
	elseif ($cash > 1000000000) :
		return round(($cash / 1000000000), 2) . ' B';
	elseif ($cash > 1000000) :
		return round(($cash / 1000000), 2) . ' JT';
	elseif ($cash > 1000) :
		return round(($cash / 1000), 2) . ' K';
	endif;

	return number_format($cash);
}

//32.  get convertSEOURL
function convertSEOURL($orginalTAG)
{

	$seo_strip = strip_tags($orginalTAG, "");
	$seo_name_splchar_removed = preg_replace('/[^A-Za-z0-9\s.\s-]/', '', $seo_strip);
	$seo_name_removedash = str_replace("-", " ", $seo_name_splchar_removed);
	$seo_name_removedoublespacedash = str_replace("  ", "", $seo_name_removedash);
	$seo_name_withdash = strtolower(str_replace(" ", "-", $seo_name_removedoublespacedash));

	return $seo_name_withdash;
}

//33. Currency Format INDIA
function moneyFormatIndia($num)
{
	$nums = explode(".", $num);
	if (count($nums) > 2 || $num == 0 || $num == '') :
		return "0";
	else :
		if (count($nums) == 1) :
			$nums[1] = "00";
		endif;
		if (strlen($nums[1]) > 2) :
			$split_string =  explode(".", number_format($num, 2)); //substr($nums[1],0,2);
			$dec_val = $split_string[1];
		else :
			$dec_val = $nums[1];
		endif;
		$num = $nums[0];
		$explrestunits = "";
		if (strlen($num) > 3) :
			$lastthree = substr($num, strlen($num) - 3, strlen($num));
			$restunits = substr($num, 0, strlen($num) - 3);
			$restunits = (strlen($restunits) % 2 == 1) ? "0" . $restunits : $restunits;
			$expunit = str_split($restunits, 2);
			for ($i = 0; $i < sizeof($expunit); $i++) :
				if ($i == 0) :
					$explrestunits .= (int)$expunit[$i] . ",";
				else :
					$explrestunits .= $expunit[$i] . ",";
				endif;
			endfor;
			$thecash = $explrestunits . $lastthree;
		else :
			$thecash = $num;
		endif;

		return $thecash . "." . ($dec_val);
	endif;
}
//34. END OF CUrrency format
function convertToIndianCurrency($number)
{
	$no = round($number);
	$decimal = round($number - ($no = floor($number)), 2) * 100;
	$digits_length = strlen($no);
	$i = 0;
	$str = array();
	$words = array(
		0 => '',
		1 => 'One',
		2 => 'Two',
		3 => 'Three',
		4 => 'Four',
		5 => 'Five',
		6 => 'Six',
		7 => 'Seven',
		8 => 'Eight',
		9 => 'Nine',
		10 => 'Ten',
		11 => 'Eleven',
		12 => 'Twelve',
		13 => 'Thirteen',
		14 => 'Fourteen',
		15 => 'Fifteen',
		16 => 'Sixteen',
		17 => 'Seventeen',
		18 => 'Eighteen',
		19 => 'Nineteen',
		20 => 'Twenty',
		30 => 'Thirty',
		40 => 'Forty',
		50 => 'Fifty',
		60 => 'Sixty',
		70 => 'Seventy',
		80 => 'Eighty',
		90 => 'Ninety'
	);
	$digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
	while ($i < $digits_length) :
		$divider = ($i == 2) ? 10 : 100;
		$number = floor($no % $divider);
		$no = floor($no / $divider);
		$i += $divider == 10 ? 1 : 2;
		if ($number) :
			$plural = (($counter = count($str)) && $number > 9) ? '' : null;
			$str[] = ($number < 21) ? $words[$number] . ' ' . $digits[$counter] . $plural : $words[floor($number / 10) * 10] . ' ' . $words[$number % 10] . ' ' . $digits[$counter] . $plural;
		else :
			$str[] = null;
		endif;
	endwhile;

	$Rupees = implode(' ', array_reverse($str));
	$paise = ($decimal) ? "And Paise " . ($words[$decimal - $decimal % 10]) . " " . ($words[$decimal % 10])  : '';
	return ($Rupees ? 'Rupees ' . $Rupees : '') . $paise . " Only";
}

//35. get removenumberFORMATTING
function removenumberFORMATTING($number, $dec_point = null)
{
	if (empty($dec_point)) :
		$locale = localeconv();
		$dec_point = $locale['decimal_point'];
	endif;
	return floatval(str_replace($dec_point, '.', preg_replace('/[^\d' . preg_quote($dec_point) . ']/', '', $number)));
}

//36. Country Code and Name
$countryArray = array(
	'N/A' => array('name' => 'CHOOSE YOUR COUNTRY', 'code' => 'N/A'),
	'AD' => array('name' => 'ANDORRA', 'code' => '376'),
	'AE' => array('name' => 'UNITED ARAB EMIRATES', 'code' => '971'),
	'AF' => array('name' => 'AFGHANISTAN', 'code' => '93'),
	'AG' => array('name' => 'ANTIGUA AND BARBUDA', 'code' => '1268'),
	'AI' => array('name' => 'ANGUILLA', 'code' => '1264'),
	'AL' => array('name' => 'ALBANIA', 'code' => '355'),
	'AM' => array('name' => 'ARMENIA', 'code' => '374'),
	'AN' => array('name' => 'NETHERLANDS ANTILLES', 'code' => '599'),
	'AO' => array('name' => 'ANGOLA', 'code' => '244'),
	'AQ' => array('name' => 'ANTARCTICA', 'code' => '672'),
	'AR' => array('name' => 'ARGENTINA', 'code' => '54'),
	'AS' => array('name' => 'AMERICAN SAMOA', 'code' => '1684'),
	'AT' => array('name' => 'AUSTRIA', 'code' => '43'),
	'AU' => array('name' => 'AUSTRALIA', 'code' => '61'),
	'AW' => array('name' => 'ARUBA', 'code' => '297'),
	'AZ' => array('name' => 'AZERBAIJAN', 'code' => '994'),
	'BA' => array('name' => 'BOSNIA AND HERZEGOVINA', 'code' => '387'),
	'BB' => array('name' => 'BARBADOS', 'code' => '1246'),
	'BD' => array('name' => 'BANGLADESH', 'code' => '880'),
	'BE' => array('name' => 'BELGIUM', 'code' => '32'),
	'BF' => array('name' => 'BURKINA FASO', 'code' => '226'),
	'BG' => array('name' => 'BULGARIA', 'code' => '359'),
	'BH' => array('name' => 'BAHRAIN', 'code' => '973'),
	'BI' => array('name' => 'BURUNDI', 'code' => '257'),
	'BJ' => array('name' => 'BENIN', 'code' => '229'),
	'BL' => array('name' => 'SAINT BARTHELEMY', 'code' => '590'),
	'BM' => array('name' => 'BERMUDA', 'code' => '1441'),
	'BN' => array('name' => 'BRUNEI DARUSSALAM', 'code' => '673'),
	'BO' => array('name' => 'BOLIVIA', 'code' => '591'),
	'BR' => array('name' => 'BRAZIL', 'code' => '55'),
	'BS' => array('name' => 'BAHAMAS', 'code' => '1242'),
	'BT' => array('name' => 'BHUTAN', 'code' => '975'),
	'BW' => array('name' => 'BOTSWANA', 'code' => '267'),
	'BY' => array('name' => 'BELARUS', 'code' => '375'),
	'BZ' => array('name' => 'BELIZE', 'code' => '501'),
	'CA' => array('name' => 'CANADA', 'code' => '1'),
	'CC' => array('name' => 'COCOS (KEELING) ISLANDS', 'code' => '61'),
	'CD' => array('name' => 'CONGO, THE DEMOCRATIC REPUBLIC OF THE', 'code' => '243'),
	'CF' => array('name' => 'CENTRAL AFRICAN REPUBLIC', 'code' => '236'),
	'CG' => array('name' => 'CONGO', 'code' => '242'),
	'CH' => array('name' => 'SWITZERLAND', 'code' => '41'),
	'CI' => array('name' => 'COTE D IVOIRE', 'code' => '225'),
	'CK' => array('name' => 'COOK ISLANDS', 'code' => '682'),
	'CL' => array('name' => 'CHILE', 'code' => '56'),
	'CM' => array('name' => 'CAMEROON', 'code' => '237'),
	'CN' => array('name' => 'CHINA', 'code' => '86'),
	'CO' => array('name' => 'COLOMBIA', 'code' => '57'),
	'CR' => array('name' => 'COSTA RICA', 'code' => '506'),
	'CU' => array('name' => 'CUBA', 'code' => '53'),
	'CV' => array('name' => 'CAPE VERDE', 'code' => '238'),
	'CX' => array('name' => 'CHRISTMAS ISLAND', 'code' => '61'),
	'CY' => array('name' => 'CYPRUS', 'code' => '357'),
	'CZ' => array('name' => 'CZECH REPUBLIC', 'code' => '420'),
	'DE' => array('name' => 'GERMANY', 'code' => '49'),
	'DJ' => array('name' => 'DJIBOUTI', 'code' => '253'),
	'DK' => array('name' => 'DENMARK', 'code' => '45'),
	'DM' => array('name' => 'DOMINICA', 'code' => '1767'),
	'DO' => array('name' => 'DOMINICAN REPUBLIC', 'code' => '1809'),
	'DZ' => array('name' => 'ALGERIA', 'code' => '213'),
	'EC' => array('name' => 'ECUADOR', 'code' => '593'),
	'EE' => array('name' => 'ESTONIA', 'code' => '372'),
	'EG' => array('name' => 'EGYPT', 'code' => '20'),
	'ER' => array('name' => 'ERITREA', 'code' => '291'),
	'ES' => array('name' => 'SPAIN', 'code' => '34'),
	'ET' => array('name' => 'ETHIOPIA', 'code' => '251'),
	'FI' => array('name' => 'FINLAND', 'code' => '358'),
	'FJ' => array('name' => 'FIJI', 'code' => '679'),
	'FK' => array('name' => 'FALKLAND ISLANDS (MALVINAS)', 'code' => '500'),
	'FM' => array('name' => 'MICRONESIA, FEDERATED STATES OF', 'code' => '691'),
	'FO' => array('name' => 'FAROE ISLANDS', 'code' => '298'),
	'FR' => array('name' => 'FRANCE', 'code' => '33'),
	'GA' => array('name' => 'GABON', 'code' => '241'),
	'GB' => array('name' => 'UNITED KINGDOM', 'code' => '44'),
	'GD' => array('name' => 'GRENADA', 'code' => '1473'),
	'GE' => array('name' => 'GEORGIA', 'code' => '995'),
	'GH' => array('name' => 'GHANA', 'code' => '233'),
	'GI' => array('name' => 'GIBRALTAR', 'code' => '350'),
	'GL' => array('name' => 'GREENLAND', 'code' => '299'),
	'GM' => array('name' => 'GAMBIA', 'code' => '220'),
	'GN' => array('name' => 'GUINEA', 'code' => '224'),
	'GQ' => array('name' => 'EQUATORIAL GUINEA', 'code' => '240'),
	'GR' => array('name' => 'GREECE', 'code' => '30'),
	'GT' => array('name' => 'GUATEMALA', 'code' => '502'),
	'GU' => array('name' => 'GUAM', 'code' => '1671'),
	'GW' => array('name' => 'GUINEA-BISSAU', 'code' => '245'),
	'GY' => array('name' => 'GUYANA', 'code' => '592'),
	'HK' => array('name' => 'HONG KONG', 'code' => '852'),
	'HN' => array('name' => 'HONDURAS', 'code' => '504'),
	'HR' => array('name' => 'CROATIA', 'code' => '385'),
	'HT' => array('name' => 'HAITI', 'code' => '509'),
	'HU' => array('name' => 'HUNGARY', 'code' => '36'),
	'ID' => array('name' => 'INDONESIA', 'code' => '62'),
	'IE' => array('name' => 'IRELAND', 'code' => '353'),
	'IL' => array('name' => 'ISRAEL', 'code' => '972'),
	'IM' => array('name' => 'ISLE OF MAN', 'code' => '44'),
	'IN' => array('name' => 'INDIA', 'code' => '91'),
	'IQ' => array('name' => 'IRAQ', 'code' => '964'),
	'IR' => array('name' => 'IRAN, ISLAMIC REPUBLIC OF', 'code' => '98'),
	'IS' => array('name' => 'ICELAND', 'code' => '354'),
	'IT' => array('name' => 'ITALY', 'code' => '39'),
	'JM' => array('name' => 'JAMAICA', 'code' => '1876'),
	'JO' => array('name' => 'JORDAN', 'code' => '962'),
	'JP' => array('name' => 'JAPAN', 'code' => '81'),
	'KE' => array('name' => 'KENYA', 'code' => '254'),
	'KG' => array('name' => 'KYRGYZSTAN', 'code' => '996'),
	'KH' => array('name' => 'CAMBODIA', 'code' => '855'),
	'KI' => array('name' => 'KIRIBATI', 'code' => '686'),
	'KM' => array('name' => 'COMOROS', 'code' => '269'),
	'KN' => array('name' => 'SAINT KITTS AND NEVIS', 'code' => '1869'),
	'KP' => array('name' => 'KOREA DEMOCRATIC PEOPLES REPUBLIC OF', 'code' => '850'),
	'KR' => array('name' => 'KOREA REPUBLIC OF', 'code' => '82'),
	'KW' => array('name' => 'KUWAIT', 'code' => '965'),
	'KY' => array('name' => 'CAYMAN ISLANDS', 'code' => '1345'),
	'KZ' => array('name' => 'KAZAKSTAN', 'code' => '7'),
	'LA' => array('name' => 'LAO PEOPLES DEMOCRATIC REPUBLIC', 'code' => '856'),
	'LB' => array('name' => 'LEBANON', 'code' => '961'),
	'LC' => array('name' => 'SAINT LUCIA', 'code' => '1758'),
	'LI' => array('name' => 'LIECHTENSTEIN', 'code' => '423'),
	'LK' => array('name' => 'SRI LANKA', 'code' => '94'),
	'LR' => array('name' => 'LIBERIA', 'code' => '231'),
	'LS' => array('name' => 'LESOTHO', 'code' => '266'),
	'LT' => array('name' => 'LITHUANIA', 'code' => '370'),
	'LU' => array('name' => 'LUXEMBOURG', 'code' => '352'),
	'LV' => array('name' => 'LATVIA', 'code' => '371'),
	'LY' => array('name' => 'LIBYAN ARAB JAMAHIRIYA', 'code' => '218'),
	'MA' => array('name' => 'MOROCCO', 'code' => '212'),
	'MC' => array('name' => 'MONACO', 'code' => '377'),
	'MD' => array('name' => 'MOLDOVA, REPUBLIC OF', 'code' => '373'),
	'ME' => array('name' => 'MONTENEGRO', 'code' => '382'),
	'MF' => array('name' => 'SAINT MARTIN', 'code' => '1599'),
	'MG' => array('name' => 'MADAGASCAR', 'code' => '261'),
	'MH' => array('name' => 'MARSHALL ISLANDS', 'code' => '692'),
	'MK' => array('name' => 'MACEDONIA, THE FORMER YUGOSLAV REPUBLIC OF', 'code' => '389'),
	'ML' => array('name' => 'MALI', 'code' => '223'),
	'MM' => array('name' => 'MYANMAR', 'code' => '95'),
	'MN' => array('name' => 'MONGOLIA', 'code' => '976'),
	'MO' => array('name' => 'MACAU', 'code' => '853'),
	'MP' => array('name' => 'NORTHERN MARIANA ISLANDS', 'code' => '1670'),
	'MR' => array('name' => 'MAURITANIA', 'code' => '222'),
	'MS' => array('name' => 'MONTSERRAT', 'code' => '1664'),
	'MT' => array('name' => 'MALTA', 'code' => '356'),
	'MU' => array('name' => 'MAURITIUS', 'code' => '230'),
	'MV' => array('name' => 'MALDIVES', 'code' => '960'),
	'MW' => array('name' => 'MALAWI', 'code' => '265'),
	'MX' => array('name' => 'MEXICO', 'code' => '52'),
	'MY' => array('name' => 'MALAYSIA', 'code' => '60'),
	'MZ' => array('name' => 'MOZAMBIQUE', 'code' => '258'),
	'NA' => array('name' => 'NAMIBIA', 'code' => '264'),
	'NC' => array('name' => 'NEW CALEDONIA', 'code' => '687'),
	'NE' => array('name' => 'NIGER', 'code' => '227'),
	'NG' => array('name' => 'NIGERIA', 'code' => '234'),
	'NI' => array('name' => 'NICARAGUA', 'code' => '505'),
	'NL' => array('name' => 'NETHERLANDS', 'code' => '31'),
	'NO' => array('name' => 'NORWAY', 'code' => '47'),
	'NP' => array('name' => 'NEPAL', 'code' => '977'),
	'NR' => array('name' => 'NAURU', 'code' => '674'),
	'NU' => array('name' => 'NIUE', 'code' => '683'),
	'NZ' => array('name' => 'NEW ZEALAND', 'code' => '64'),
	'OM' => array('name' => 'OMAN', 'code' => '968'),
	'PA' => array('name' => 'PANAMA', 'code' => '507'),
	'PE' => array('name' => 'PERU', 'code' => '51'),
	'PF' => array('name' => 'FRENCH POLYNESIA', 'code' => '689'),
	'PG' => array('name' => 'PAPUA NEW GUINEA', 'code' => '675'),
	'PH' => array('name' => 'PHILIPPINES', 'code' => '63'),
	'PK' => array('name' => 'PAKISTAN', 'code' => '92'),
	'PL' => array('name' => 'POLAND', 'code' => '48'),
	'PM' => array('name' => 'SAINT PIERRE AND MIQUELON', 'code' => '508'),
	'PN' => array('name' => 'PITCAIRN', 'code' => '870'),
	'PR' => array('name' => 'PUERTO RICO', 'code' => '1'),
	'PT' => array('name' => 'PORTUGAL', 'code' => '351'),
	'PW' => array('name' => 'PALAU', 'code' => '680'),
	'PY' => array('name' => 'PARAGUAY', 'code' => '595'),
	'QA' => array('name' => 'QATAR', 'code' => '974'),
	'RO' => array('name' => 'ROMANIA', 'code' => '40'),
	'RS' => array('name' => 'SERBIA', 'code' => '381'),
	'RU' => array('name' => 'RUSSIAN FEDERATION', 'code' => '7'),
	'RW' => array('name' => 'RWANDA', 'code' => '250'),
	'SA' => array('name' => 'SAUDI ARABIA', 'code' => '966'),
	'SB' => array('name' => 'SOLOMON ISLANDS', 'code' => '677'),
	'SC' => array('name' => 'SEYCHELLES', 'code' => '248'),
	'SD' => array('name' => 'SUDAN', 'code' => '249'),
	'SE' => array('name' => 'SWEDEN', 'code' => '46'),
	'SG' => array('name' => 'SINGAPORE', 'code' => '65'),
	'SH' => array('name' => 'SAINT HELENA', 'code' => '290'),
	'SI' => array('name' => 'SLOVENIA', 'code' => '386'),
	'SK' => array('name' => 'SLOVAKIA', 'code' => '421'),
	'SL' => array('name' => 'SIERRA LEONE', 'code' => '232'),
	'SM' => array('name' => 'SAN MARINO', 'code' => '378'),
	'SN' => array('name' => 'SENEGAL', 'code' => '221'),
	'SO' => array('name' => 'SOMALIA', 'code' => '252'),
	'SR' => array('name' => 'SURINAME', 'code' => '597'),
	'ST' => array('name' => 'SAO TOME AND PRINCIPE', 'code' => '239'),
	'SV' => array('name' => 'EL SALVADOR', 'code' => '503'),
	'SY' => array('name' => 'SYRIAN ARAB REPUBLIC', 'code' => '963'),
	'SZ' => array('name' => 'SWAZILAND', 'code' => '268'),
	'TC' => array('name' => 'TURKS AND CAICOS ISLANDS', 'code' => '1649'),
	'TD' => array('name' => 'CHAD', 'code' => '235'),
	'TG' => array('name' => 'TOGO', 'code' => '228'),
	'TH' => array('name' => 'THAILAND', 'code' => '66'),
	'TJ' => array('name' => 'TAJIKISTAN', 'code' => '992'),
	'TK' => array('name' => 'TOKELAU', 'code' => '690'),
	'TL' => array('name' => 'TIMOR-LESTE', 'code' => '670'),
	'TM' => array('name' => 'TURKMENISTAN', 'code' => '993'),
	'TN' => array('name' => 'TUNISIA', 'code' => '216'),
	'TO' => array('name' => 'TONGA', 'code' => '676'),
	'TR' => array('name' => 'TURKEY', 'code' => '90'),
	'TT' => array('name' => 'TRINIDAD AND TOBAGO', 'code' => '1868'),
	'TV' => array('name' => 'TUVALU', 'code' => '688'),
	'TW' => array('name' => 'TAIWAN, PROVINCE OF CHINA', 'code' => '886'),
	'TZ' => array('name' => 'TANZANIA, UNITED REPUBLIC OF', 'code' => '255'),
	'UA' => array('name' => 'UKRAINE', 'code' => '380'),
	'UG' => array('name' => 'UGANDA', 'code' => '256'),
	'US' => array('name' => 'UNITED STATES', 'code' => '1'),
	'UY' => array('name' => 'URUGUAY', 'code' => '598'),
	'UZ' => array('name' => 'UZBEKISTAN', 'code' => '998'),
	'VA' => array('name' => 'HOLY SEE (VATICAN CITY STATE)', 'code' => '39'),
	'VC' => array('name' => 'SAINT VINCENT AND THE GRENADINES', 'code' => '1784'),
	'VE' => array('name' => 'VENEZUELA', 'code' => '58'),
	'VG' => array('name' => 'VIRGIN ISLANDS, BRITISH', 'code' => '1284'),
	'VI' => array('name' => 'VIRGIN ISLANDS, U.S.', 'code' => '1340'),
	'VN' => array('name' => 'VIET NAM', 'code' => '84'),
	'VU' => array('name' => 'VANUATU', 'code' => '678'),
	'WF' => array('name' => 'WALLIS AND FUTUNA', 'code' => '681'),
	'WS' => array('name' => 'SAMOA', 'code' => '685'),
	'XK' => array('name' => 'KOSOVO', 'code' => '381'),
	'YE' => array('name' => 'YEMEN', 'code' => '967'),
	'YT' => array('name' => 'MAYOTTE', 'code' => '262'),
	'ZA' => array('name' => 'SOUTH AFRICA', 'code' => '27'),
	'ZM' => array('name' => 'ZAMBIA', 'code' => '260'),
	'ZW' => array('name' => 'ZIMBABWE', 'code' => '263')
);

//37. get countrySelector
function countrySelector($defaultCountry)
{
	global $countryArray; // Assuming the array is placed above this function
	$output = NULL;
	foreach ($countryArray as $code => $lead_country) :
		$countryName = ucwords(strtolower($lead_country["name"])); // Making it look good
		$output .= "<option value='" . $code . "' " . (($code == $defaultCountry) ? "selected" : "") . ">" . $code . " - " . $countryName . " (+" . $lead_country["code"] . ")</option>";
	endforeach;

	echo $output; // or echo $output; to print directly
}

//38. get dateDiffInDays
function dateDiffInDays($date1, $date2)
{

	// Calulating the difference in timestamps 
	$diff = strtotime($date2) - strtotime($date1);
	// 1 day = 24 hours
	// 24 * 60 * 60 = 86400 seconds
	return abs(round($diff / 86400));
}

//39. get dateDiffInmonths
function dateDiffInmonths($date1, $date2)
{

	$ts1 = strtotime($date1);
	$ts2 = strtotime($date2);

	$year1 = date('Y', $ts1);
	$year2 = date('Y', $ts2);

	$month1 = date('m', $ts1);
	$month2 = date('m', $ts2);

	$diff = (($year2 - $year1) * 12) + ($month2 - $month1);
	return $diff;
}

//40. get to_utf8
function to_utf8($string)
{
	// From http://w3.org/International/questions/qa-forms-utf-8.html
	if (preg_match('%^(?:
      [\x09\x0A\x0D\x20-\x7E]            # ASCII
    | [\xC2-\xDF][\x80-\xBF]             # non-overlong 2-byte
    | \xE0[\xA0-\xBF][\x80-\xBF]         # excluding overlongs
    | [\xE1-\xEC\xEE\xEF][\x80-\xBF]{2}  # straight 3-byte
    | \xED[\x80-\x9F][\x80-\xBF]         # excluding surrogates
    | \xF0[\x90-\xBF][\x80-\xBF]{2}      # planes 1-3
    | [\xF1-\xF3][\x80-\xBF]{3}          # planes 4-15
    | \xF4[\x80-\x8F][\x80-\xBF]{2}      # plane 16
)*$%xs', $string)) :
		return $string;
	else :
		return iconv('CP1252', 'UTF-8', $string);
	endif;
}

//41. get filter_import
function filter_import($data)
{

	$data =  sqlREALESCAPESTRING_LABEL(htmlentities($data));
	$data = preg_replace('/\s+/', '', $data);
	return $data;
}

//42. get xml_entity_decode
function xml_entity_decode($text, $charset = 'Windows-1252')
{
	// Double decode, so if the value was &amp;trade; it will become Trademark
	$text = html_entity_decode($text, ENT_COMPAT, $charset);
	$text = html_entity_decode($text, ENT_COMPAT, $charset);
	$text = html_entity_decode($text, ENT_COMPAT, $charset);
	return ($text);
}

//43. get xml_entities
function xml_entities($text, $charset = 'Windows-1252')
{
	// Debug and Test
	// $text = "test &amp; &trade; &amp;trade; abc &reg; &amp;reg; &#45;";
	// First we encode html characters that are also invalid in xml
	$text = trim(htmlentities($text, ENT_COMPAT, $charset, false));
	$text = sqlREALESCAPESTRING_LABEL($text);

	// XML character entity array from Wiki
	// Note: &apos; is useless in UTF-8 or in UTF-16
	$arr_xml_special_char = array("&quot;", "&amp;", "&apos;", "&lt;", "&gt;");

	// Building the regex string to exclude all strings with xml special char
	$arr_xml_special_char_regex = "(?";
	foreach ($arr_xml_special_char as $key => $value) :
		$arr_xml_special_char_regex .= "(?!$value)";
	endforeach;
	$arr_xml_special_char_regex .= ")";

	// Scan the array for &something_not_xml; syntax
	$pattern = "/$arr_xml_special_char_regex&([a-zA-Z0-9]+;)/";

	// Replace the &something_not_xml; with &amp;something_not_xml;
	$replacement = '&amp;${1}';
	return preg_replace($pattern, $replacement, $text);
}

//44. get roundPrice
function roundPrice($price)
{
	$intVal = intval($price);
	if ($price - $intVal < .50) : return (float)$intVal;
	endif;
	return $intVal + 1.00;
}

//45. get salesCRM_FORMATCASH
function salesCRM_FORMATCASH($cash)
{
	if ($cash < 99999) :
		return number_format($cash, 2);
	else :
		// strip any commas 
		$cash = (0 + str_replace(',', '', $cash));
		// make sure it's a number...
		if (!is_numeric($cash)) : return FALSE;
		endif;
		// filter and format it 
		if ($cash > 1000000000000) :
			return number_format(($cash / 1000000000000), 2) . ' T';
		elseif ($cash > 1000000000) :
			return number_format(($cash / 1000000000), 2) . ' B';
		elseif ($cash > 10000000) :
			return number_format(($cash / 10000000), 2) . ' Cr';
		elseif ($cash > 100000) :
			return number_format(($cash / 100000), 2) . ' L';
		endif;

		return number_format($cash);

	endif;
}

//46. cURL POST REQUEST
function curl_multiple($url, $data = [])
{
	$handle = curl_init();
	curl_setopt($handle, CURLOPT_URL, $url);
	curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($handle, CURLOPT_POST, true);
	curl_setopt($handle, CURLOPT_POSTFIELDS, ['data' => json_encode($data)]);
	$result = curl_exec($handle);
	if (curl_errno($handle)) :
		echo 'Request Error:' . curl_error($handle);
	endif;
	curl_close($handle);
	return $result;
}

//47. cURL eByar Payment Request
function cURL_eByar_PAYEMNET_GATEWAY_REQUEST($create_bill_URL, $organizationSecretKey, $billName, $billDescription, $categoryCode, $billFixAmount, $externalRefNo, $billTo, $billEmail, $billPhone, $billReturnUrl, $billCallbackUrl, $bankCode)
{
	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => $create_bill_URL,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS => array('organizationSecretKey' => $organizationSecretKey, 'billName' => $billName, 'billDescription' => $billDescription, 'categoryCode' => $categoryCode, 'paymentChannel' => '1', 'package' => '1', 'billFixAmount' => $billFixAmount, 'externalRefNo' => $externalRefNo, 'billTo' => $billTo, 'billEmail' => $billEmail, 'billPhone' => $billPhone, 'billReturnUrl' => $billReturnUrl, 'billCallbackUrl' => $billCallbackUrl, 'bankCode' => $bankCode),
	));

	$response = curl_exec($curl);

	curl_close($curl);
	return $response;
}

//47. cURL eByar Payment Request
function cURL_eByar_VERIFY_PAYEMNET_STATUS($payment_verification_URL, $organizationSecretKey, $billCode,)
{
	$curl = curl_init();

	curl_setopt_array($curl, array(
		CURLOPT_URL => $payment_verification_URL,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS => array('organizationSecretKey' => $organizationSecretKey, 'billCode' => $billCode),
	));

	$response = curl_exec($curl);

	curl_close($curl);
	return $response;
}

function breadcrumbTITLE($page_module)
{
	//all actions performed here
	$stripping_module_name = strbefore($page_module, '.');

	return $stripping_module_name;  //$__{module-page-name}title
}

function breadcrumbGENERATOR($page_module, $action, $show)
{
	//all actions performed here
	$stripping_module_name = strbefore($page_module, '.');

	if ($action == 'list') {
		$requested_page_action = 'List';
	} elseif ($action == 'add') {
		$requested_page_action = 'Add';
	} elseif ($action == 'edit') {
		$requested_page_action = 'Edit';
	} elseif ($action == 'delete') {
		$requested_page_action = 'Delete';
	} elseif ($action == 'preview') {
		$requested_page_action = 'Preview';
	} elseif ($action == 'import' || $action == 'templist' || $action == 'import_response') {
		$requested_page_action = 'Import';
	} elseif ($action == 'step1') {
		$requested_page_action = 'Product Info';
	} elseif ($action == 'step2') {
		$requested_page_action = 'Image & Video';
	} elseif ($action == 'step3') {
		$requested_page_action = 'Related & Upsell Product';
	} elseif ($action == 'step4') {
		$requested_page_action = 'SEO Settings';
	} elseif ($action == 'step5') {
		$requested_page_action = 'Variants';
	} elseif ($action == 'step6') {
		$requested_page_action = 'Gift Option';
	} else {
		$requested_page_action = 'List';
	}

	if ($show == 'mainPAGE') {
		return strtoupper($stripping_module_name);
	}

	if ($show == 'subPAGE') {
		return ucfirst($requested_page_action);
	}

	if ($show == 'productsubPAGETITLE') {
		return $requested_page_action;
	}
}

function calculate_days_difference($input_date, $target_date)
{
	$input_date_obj = new DateTime($input_date);
	$target_date_obj = new DateTime($target_date);
	$interval = $input_date_obj->diff($target_date_obj);
	return $interval->days;
}

function get_custom_label($days)
{
	if ($days == 0) {
		return "Today";
	} elseif ($days == 1) {
		return "Tomorrow";
	} elseif ($days == 2) {
		return "Day after Tomorrow";
	} elseif ($days > 2 && $days <= 7) {
		return $days . " days to Go";
	} elseif ($days <= 30) {
		return "Next Month";
	} else {
		return "More than a Month";
	}
}

// Function to convert date format
function convertDateFormat($date, $format = 'd')
{
	return date($format, strtotime($date));
}

function getMonthsBetweenDates($start_date, $end_date)
{
	// Convert the start and end dates to the first day of the month
	$start = strtotime(date("Y-m-01", strtotime($start_date)));
	$end = strtotime(date("Y-m-01", strtotime($end_date)));

	// Adjust end to include the full month of the end date
	$end = strtotime("+1 month", $end);

	$months = [];

	while ($start < $end) {
		$months[] = date('F-Y', $start);  // Add the current month
		$start = strtotime("+1 month", $start);  // Move to the next month
	}

	return $months;
}

// Function to generate dates within a given range
function generateDateRange($start_date, $end_date)
{
	$dates = [];
	$current_date = strtotime($start_date);
	$end_date = strtotime($end_date);

	while ($current_date <= $end_date) {
		$dates[] = date("Y-m-d", $current_date);
		$current_date = strtotime("+1 day", $current_date);
	}
	return $dates;
}

function getValidDaysForDateRange($start_date, $end_date)
{
	// Convert start and end dates to timestamps
	$start = strtotime($start_date);
	$end = strtotime($end_date . ' +1 day'); // Include the end date in the range

	$valid_days = [];

	// Initialize the current timestamp to the start date
	$current = $start;

	// Loop through each month within the date range
	while ($current < $end) {
		// Get the year and month from the current timestamp
		$year = date('Y', $current);
		$month = date('m', $current);

		// Get the number of days in the current month
		$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

		// Set the start and end timestamps for the current month
		$monthStart = strtotime("$year-$month-01");
		$monthEnd = strtotime("$year-$month-$daysInMonth +1 day"); // Include the last day of the month

		// Ensure the current range is within the provided date range
		$start_day = max($monthStart, $start);
		$end_day = min($monthEnd, $end);

		// Generate valid days within the month based on the overlapping range
		for ($current_day = $start_day; $current_day < $end_day; $current_day += 86400) { // 86400 seconds in a day
			$valid_days[] = date('Y-m-d', $current_day);
		}

		// Move to the first day of the next month
		$current = strtotime('first day of next month', $current);
	}

	return $valid_days;
}

function getFirstLetters($text)
{
	$trim_text = trim($text);
	$words = explode(' ', $trim_text); // Split the text into words
	$firstLetters = '';

	foreach ($words as $word) {
		if (!empty($word)) { // Ensure the word is not empty (e.g., from multiple spaces)
			$firstLetters .= $word[0]; // Extract and append the first letter
		}
	}
	return $firstLetters;
}

// function cURL_post_with_params_json($url, $payload_array)
// {
// 	$curl = curl_init();

// 	// Encode the payload array to JSON string
// 	$json_payload = json_encode($payload_array);

// 	// Prepare multipart POST fields with 'params' key holding JSON string
// 	$post_fields = ['params' => $json_payload];

// 	curl_setopt_array($curl, [
// 		CURLOPT_URL => $url,
// 		CURLOPT_RETURNTRANSFER => true,
// 		CURLOPT_POST => true,
// 		CURLOPT_POSTFIELDS => $post_fields,
// 		CURLOPT_HTTPHEADER => [
// 			"Content-Type: multipart/form-data"
// 		],
// 		CURLOPT_TIMEOUT => 30,
// 	]);

// 	$response = curl_exec($curl);
// 	if (curl_errno($curl)) {
// 		$error_msg = curl_error($curl);
// 		curl_close($curl);
// 		return "cURL Error: $error_msg";
// 	}
// 	curl_close($curl);
// 	return $response;
// }

/* function callApi($url,  $payload)
{
	$ch = curl_init($url);
	curl_setopt($ch, CURLOPT_POST, true);
	curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['params' => json_encode($payload)]));
	curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	$raw = curl_exec($ch);
	$err = curl_error($ch);
	curl_close($ch);

	if ($err) {
		throw new Exception("cURL Error: $err");
	}
	$data = json_decode($raw, true);
	if (json_last_error() !== JSON_ERROR_NONE) {
		throw new Exception("JSON Decode Error: " . json_last_error_msg());
	}
	return $data;
} */

function callApi($url, $method = 'GET', $data = [], $authUser = '', $authPass = '')
{
	$ch = curl_init();

	// Convert data to JSON if it's not empty
	$payload = !empty($data) ? json_encode($data) : '';

	// Set request method and body
	switch (strtoupper($method)) {
		case 'POST':
			curl_setopt($ch, CURLOPT_POST, true);
			if ($payload) curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
			break;
		case 'PUT':
		case 'DELETE':
			curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
			if ($payload) curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
			break;
		case 'GET':
		default:
			// For GET, append data as query string
			if (!empty($data)) {
				$url .= '?' . http_build_query($data);
			}
			break;
	}

	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 4);  // seconds to connect
	curl_setopt($ch, CURLOPT_TIMEOUT,       8);   // total seconds per request
	curl_setopt($ch, CURLOPT_NOSIGNAL,      1);              // safe on some builds
	curl_setopt($ch, CURLOPT_TCP_KEEPALIVE, 1);
	curl_setopt($ch, CURLOPT_TCP_KEEPIDLE,  15);
	curl_setopt($ch, CURLOPT_TCP_KEEPINTVL, 5);

	// Set Basic Auth if provided
	if (!empty($authUser) && !empty($authPass)) {
		curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
		curl_setopt($ch, CURLOPT_USERPWD, "$authUser:$authPass");
	}

	// Set headers
	curl_setopt($ch, CURLOPT_HTTPHEADER, [
		'Content-Type: application/json'
	]);

	// Execute request
	$response = curl_exec($ch);
	$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

	// Error handling
	if (curl_errno($ch)) {
		$error = curl_error($ch);
		curl_close($ch);
		return ['success' => false, 'error' => $error];
	}

	curl_close($ch);

	// Decode and return response
	return [
		'success' => ($httpCode >= 200 && $httpCode < 300),
		'http_code' => $httpCode,
		'data' => json_decode($response, true),
		'raw' => $response
	];
}

/**
 * Makes parallel POST API calls with JSON payloads and Basic Auth.
 *
 * @param string $url API endpoint URL.
 * @param array $batchData Array of data arrays (one per request).
 * @param string $authUser Basic Auth username.
 * @param string $authPass Basic Auth password.
 * @param int $concurrency Max number of parallel requests (default 10).
 * @return array Array of responses (keyed by batchData array index).
 */
function callApiMulti($url, $batchData, $authUser = '', $authPass = '', $concurrency = 10)
{
	$results = [];
	$count = count($batchData);
	$chunks = array_chunk($batchData, $concurrency, true);

	foreach ($chunks as $chunk) {
		$mh = curl_multi_init();
		$curlHandles = [];
		$keyMap = []; // Map cURL handle to batchData index

		// Initialize cURL handles
		foreach ($chunk as $i => $data) {
			$ch = curl_init($url);
			$payload = !empty($data) ? json_encode($data) : '';

			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
			curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
			if (!empty($authUser) && !empty($authPass)) {
				curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
				curl_setopt($ch, CURLOPT_USERPWD, "$authUser:$authPass");
			}
			curl_multi_add_handle($mh, $ch);

			$curlHandles[$i] = $ch;
			$keyMap[(int)$ch] = $i;
		}

		// Execute all queries in parallel
		$running = null;
		do {
			$mrc = curl_multi_exec($mh, $running);
			curl_multi_select($mh);
		} while ($running > 0);

		// Collect results
		foreach ($curlHandles as $i => $ch) {
			$response = curl_multi_getcontent($ch);
			$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

			if (curl_errno($ch)) {
				$results[$i] = [
					'success' => false,
					'error' => curl_error($ch),
					'http_code' => $httpCode,
					'data' => null,
					'raw' => $response
				];
			} else {
				$results[$i] = [
					'success' => ($httpCode >= 200 && $httpCode < 300),
					'http_code' => $httpCode,
					'data' => json_decode($response, true),
					'raw' => $response
				];
			}
			curl_multi_remove_handle($mh, $ch);
			curl_close($ch);
		}
		curl_multi_close($mh);
		// Optional: throttle/break between batches to avoid API limits
		usleep(200000); // 0.2s pause between batches (adjust as needed)
	}

	ksort($results); // preserve original batchData order
	return $results;
}

function callHobseApi($url, $payload)
{
	$ch = curl_init($url);

	$postFields = ['params' => json_encode($payload)];

	curl_setopt($ch, CURLOPT_POST, true);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields); // as form-data
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_TIMEOUT, 60);

	$response = curl_exec($ch);
	$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	$error = curl_error($ch);
	curl_close($ch);

	$data = json_decode($response, true);

	return [
		'success' => $httpcode == 200,
		'http_code' => $httpcode,
		'data' => $data,
		'raw' => $response,
		'error' => $error
	];
}

function parseHotelInfoResponse($hotelData)
{
	$parsed = [];

	// --- Hotel Basic Info ---
	$hotelInfo = $hotelData['hotelInfo'][0] ?? [];
	$parsed['hotel'] = [
		'hotelId'          => $hotelInfo['hotelId'] ?? '',
		'hotelName'        => $hotelInfo['hotelName'] ?? '',
		'phoneNo'          => $hotelInfo['phoneNo'] ?? '',
		'email'            => $hotelInfo['email'] ?? '',
		'fax'              => $hotelInfo['fax'] ?? '',
		'address'          => $hotelInfo['address'] ?? '',
		'latitude'         => $hotelInfo['latitude'] ?? '',
		'longitude'        => $hotelInfo['longitude'] ?? '',
		'cityName'         => $hotelInfo['cityName'] ?? '',
		'stateName'        => $hotelInfo['stateName'] ?? '',
		'countryName'      => $hotelInfo['countryName'] ?? '',
		'distanceFromCity' => $hotelInfo['distanceFromCity'] ?? '',
		'hotelGroupName'   => $hotelInfo['hotelGroupName'] ?? '',
		'hotelCategoryName' => $hotelInfo['hotelCategoryName'] ?? '',
		'starCategory'     => ($hotelInfo['starCategory'] ?? '') . '*',
		'currencyName'     => $hotelInfo['currencyName'] ?? '',
		'checkInTime'      => $hotelInfo['checkInTime'] ?? '',
		'checkOutTime'     => $hotelInfo['checkOutTime'] ?? ''
	];

	// --- Age Info ---
	$parsed['ages'] = [
		'freeChildAge' => $hotelInfo['freeChildAge'] ?? [],
		'childAge'     => $hotelInfo['childAge'] ?? [],
		'adultAge'     => $hotelInfo['adultAge'] ?? []
	];

	// --- Room Info ---
	$parsed['rooms'] = [];
	if (!empty($hotelData['roomInfo'])) {
		foreach ($hotelData['roomInfo'] as $room) {
			$roomParsed = [
				'roomCode'        => $room['roomCode'] ?? '',
				'roomName'        => $room['roomName'] ?? '',
				'roomDescription' => $room['roomDescription'] ?? '',
				'roomSizeInSqFts' => $room['roomSizeInSqFts'] ?? '',
				'totalNoOfRooms'  => $room['totalNoOfRooms'] ?? '',
				'occupancyDetails' => []
			];

			// Occupancy details with rate plans
			if (!empty($room['occupancyDetails'])) {
				foreach ($room['occupancyDetails'] as $occ) {
					$occupancy = [
						'occupancyTypeCode' => $occ['occupancyTypeCode'] ?? '',
						'occupancyTypeName' => $occ['occupancyTypeName'] ?? '',
						'minPaxCount'       => $occ['minPaxCount'] ?? '',
						'maxPaxCount'       => $occ['maxPaxCount'] ?? '',
						'maxInfantCount'    => $occ['maxInfantCount'] ?? '',
						'maxChildCount'     => $occ['maxChildCount'] ?? '',
						'maxAdultCount'     => $occ['maxAdultCount'] ?? '',
						'ratePlanDetails'   => []
					];

					// Include rate plans
					if (!empty($occ['ratePlanDetails'])) {
						foreach ($occ['ratePlanDetails'] as $ratePlan) {
							$occupancy['ratePlanDetails'][] = [
								'ratePlanCode' => $ratePlan['ratePlanCode'] ?? '',
								'ratePlanName' => $ratePlan['ratePlanName'] ?? '',
								'ratePlanDesc' => $ratePlan['ratePlanDesc'] ?? ''
							];
						}
					}

					$roomParsed['occupancyDetails'][] = $occupancy;
				}
			}

			$parsed['rooms'][] = $roomParsed;
		}
	}

	// --- Additional Services ---
	$parsed['additionalServices'] = $hotelData['additionalServiceinfo'] ?? [];

	// --- Hotel & Room Features ---
	$parsed['hotelFeatures'] = $hotelData['hotelAttributes']['hotelFeatures'] ?? [];
	$parsed['roomFeatures']  = $hotelData['hotelAttributes']['roomFeatures'] ?? [];

	// --- Images ---
	$parsed['hotelImages'] = $hotelData['images']['hotelImages'] ?? [];
	$parsed['roomImages']  = $hotelData['images']['roomImages'] ?? [];

	return $parsed;
}

function save_gallery_images($images, $hotelId, $logged_user_id, $type = 'room', $roomId = null, $roomCode = null)
{
	$folder = 'uploads/room_gallery';
	if (!is_dir($folder)) mkdir($folder, 0777, true);

	foreach ($images as $image) {
		// For room images, filter by roomCode
		if ($type == 'room') {
			if (($image['roomCode'] ?? null) != $roomCode) continue;
		}

		$imagePath = $image['imagePath'] ?? $image['url'] ?? '';
		if (empty($imagePath)) continue;

		$filename = basename(parse_url($imagePath, PHP_URL_PATH));
		$save_path = $folder . '/' . $filename;
		$img_data = @file_get_contents($imagePath);

		if ($img_data !== false) {
			file_put_contents($save_path, $img_data);

			if ($type === 'hotel') {
				$galleryCheck = sqlQUERY_LABEL("SELECT `hotel_room_gallery_details_id` FROM `dvi_hotel_room_gallery_details` WHERE hotel_id = '$hotelId' AND `room_gallery_name` = '" . addslashes($filename) . "' AND `deleted` = '0'");
				if (sqlNUMOFROW_LABEL($galleryCheck) == 0) {
					sqlACTIONS(
						"INSERT",
						"dvi_hotel_room_gallery_details",
						['hotel_id', 'room_gallery_name', 'createdby', 'status'],
						[$hotelId, addslashes($filename), $logged_user_id, 1],
						''
					);
				}
			} else {
				$galleryCheck = sqlQUERY_LABEL("SELECT `hotel_room_gallery_details_id` FROM `dvi_hotel_room_gallery_details` WHERE `hotel_id` = '$hotelId' AND `room_id` = '$roomId' AND `room_gallery_name` = '" . addslashes($filename) . "' AND `deleted` = '0'");
				if (sqlNUMOFROW_LABEL($galleryCheck) == 0) {
					sqlACTIONS(
						"INSERT",
						"dvi_hotel_room_gallery_details",
						['hotel_id', 'room_id', 'room_gallery_name', 'createdby', 'status'],
						[$hotelId, $roomId, addslashes($filename), $logged_user_id, 1],
						''
					);
				}
			}
		}
	}
}

function formatIndianCurrency($amount)
{
	$amount = number_format($amount, 2, '.', ''); // Ensure two decimals
	$parts = explode('.', $amount);

	// Format the integer part in Indian style
	$integerPart = $parts[0];
	$len = strlen($integerPart);
	if ($len > 3) {
		$last3 = substr($integerPart, -3);
		$rest = substr($integerPart, 0, $len - 3);
		$rest = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest);
		$formatted = $rest . "," . $last3;
	} else {
		$formatted = $integerPart;
	}

	// Attach decimal part
	if (isset($parts[1])) {
		$formatted .= "." . $parts[1];
	}
	return $formatted;
}

/* Returns [y, mName, dIndex (1..31), dayCol] for a Y-m-d */
function ym_daycol(string $dateYmd): array
{
	$ts  = strtotime($dateYmd);
	$y   = (int)date('Y', $ts);
	$m   = date('F', $ts);          // "August" → matches your DB column
	$col = 'day_' . (int)date('j', $ts);
	return [$y, $m, $col];          // only 3 values
}

function dvi_room_pricebook_min(int $hotelId, string $dateYmd, int $priceType): ?float
{
	[$y, $m, $col] = ym_daycol($dateYmd);
	$sql = "
      SELECT MIN($col) AS p
      FROM dvi_hotel_room_price_book
      WHERE deleted='0' AND status='1'
        AND hotel_id=:hid AND price_type=:ptype AND year=:y AND month=:m
    ";
	$row = dbq($sql, [':hid' => $hotelId, ':ptype' => $priceType, ':y' => $y, ':m' => $m])->fetch();
	return isset($row['p']) && $row['p'] !== null ? (float)$row['p'] : null;
}

/* Meal pricebook (meal_type: 1=Breakfast, 2=Lunch, 3=Dinner)
   Returns float|null (MIN across rows for that hotel/day) */
function dvi_meal_pricebook_min(int $hotelId, string $dateYmd, int $mealType): ?float
{
	[$y, $m, $col] = ym_daycol($dateYmd);
	$sql = "SELECT MIN($col) AS p FROM dvi_hotel_meal_price_book WHERE deleted='0' AND status='1' AND hotel_id=:hid AND meal_type=:mtype AND year=:y AND month=:m";
	$row = dbq($sql, [':hid' => $hotelId, ':mtype' => $mealType, ':y' => $y, ':m' => $m])->fetch();
	return isset($row['p']) && $row['p'] !== null ? (float)$row['p'] : null;
}

/* PAX totals from TBO-style $paxRooms (array of rooms) */
function pax_totals(array $paxRooms): array
{
	$adults = 0;
	$children = 0;
	$infants = 0;
	foreach ($paxRooms as $r) {
		$adults   += (int)($r['Adults']   ?? 0);
		$children += (int)($r['Children'] ?? 0);
		// Some payloads may carry 'Infants' or child ages list; include if present
		$infants  += (int)($r['Infants']  ?? 0);
	}
	return ['adults' => $adults, 'children' => $children, 'infants' => $infants];
}

/* Compute DVI total (room + extras + meals) for one night; returns attempt + summary */
function dvi_compute_one_night_total(
	int $hotelId,
	string $from,
	string $to,
	array $paxRooms,
	array $plan,
	bool $debug
): array {
	$rate = dvi_get_pricebook_rate($hotelId, $from, $to, $paxRooms, [
		'price_type' => '0',
		'require_full_stay' => true,
		'currency' => 'INR'
	]);
	if (!$rate) {
		return [
			'ok'      => false,
			'attempt' => ['vendor' => 'DVI', 'ok' => false, 'note' => 'No base room price in pricebook']
		];
	}

	// ===== Base room (assume pricebook can expose either split or totals) =====
	$room_base = (float)($rate['room_base'] ?? $rate['base'] ?? $rate['room_total'] ?? 0.0);
	$room_tax  = (float)($rate['room_tax']  ?? $rate['tax']  ?? 0.0);
	if ($room_base > 0 && $room_tax === 0.0 && isset($rate['grand_total'])) {
		// Try infer tax if grand_total looks like base+tax
		$guess = (float)$rate['grand_total'] - $room_base;
		if ($guess > 0) $room_tax = $guess;
	}

	// ===== Counts from plan =====
	$cntEB  = (int)($plan['total_extra_bed'] ?? 0);
	$cntCWB = (int)($plan['total_child_with_bed'] ?? 0);
	$cntCNB = (int)($plan['total_child_without_bed'] ?? 0);

	// ===== Extras (fetch per-unit base; tax unknown → 0 unless you have it) =====
	$pEB  = dvi_room_pricebook_min($hotelId, $from, 1); // extra bed
	$pCWB = dvi_room_pricebook_min($hotelId, $from, 2); // child with bed
	$pCNB = dvi_room_pricebook_min($hotelId, $from, 3); // child no bed

	$extra_base   = (float)($pEB  ?? 0.0) * $cntEB;
	$childwb_base = (float)($pCWB ?? 0.0) * $cntCWB;
	$childnb_base = (float)($pCNB ?? 0.0) * $cntCNB;

	$extra_tax = 0.0;     // set these if pricebook returns tax split for extras
	$childwb_tax = 0.0;
	$childnb_tax = 0.0;

	// ===== Meals (per-person per meal) =====
	$mpB = !empty($plan['meal_plan_breakfast']);
	$mpL = !empty($plan['meal_plan_lunch']);
	$mpD = !empty($plan['meal_plan_dinner']);

	$pBrk = dvi_meal_pricebook_min($hotelId, $from, 1);
	$pLn  = dvi_meal_pricebook_min($hotelId, $from, 2);
	$pDin = dvi_meal_pricebook_min($hotelId, $from, 3);

	$pax = pax_totals($paxRooms);
	$totalPersons = (int)$pax['adults'] + (int)$pax['children']; // adjust if infants count

	$meal_base = 0.0;
	if ($mpB && $pBrk !== null) $meal_base += $pBrk * $totalPersons;
	if ($mpL && $pLn  !== null) $meal_base += $pLn  * $totalPersons;
	if ($mpD && $pDin !== null) $meal_base += $pDin * $totalPersons;

	$meal_tax = 0.0;      // set if you have meal tax split

	// ===== Totals =====
	$room_total  = $room_base + $room_tax;
	$extra_total = $extra_base + $extra_tax;
	$child_total = $childwb_base + $childwb_tax + $childnb_base + $childnb_tax;
	$meal_total  = $meal_base + $meal_tax;

	// If pricebook room grand_total includes extras/meals already, prefer that.
	// Else sum components:
	$grand = (float)($rate['grand_total'] ?? 0.0);
	if ($grand <= 0.0) $grand = $room_total + $extra_total + $child_total + $meal_total;

	$currency = (string)($rate['currency'] ?? 'INR');

	$breakup = [
		'room_base' => $room_base,
		'room_tax' => $room_tax,
		'extra_base' => $extra_base,
		'extra_tax' => $extra_tax,
		'childwb_base' => $childwb_base,
		'childwb_tax' => $childwb_tax,
		'childnb_base' => $childnb_base,
		'childnb_tax' => $childnb_tax,
		'meal_base' => $meal_base,
		'meal_tax' => $meal_tax,
		'room_total' => $room_total,
		'extra_total' => $extra_total,
		'child_total' => $child_total,
		'meal_total' => $meal_total,
		'grand_total' => $grand,
	];

	return [
		'ok'       => true,
		'price'    => $grand,
		'currency' => $currency,
		'breakup'  => $breakup,        // <<—— add this
		'rate'     => $debug ? $rate : null,
		'attempt'  => [
			'vendor' => 'DVI',
			'ok' => true,
			'price' => $grand,
			'rate' => $debug ? [
				'base' => $rate,
				'components' => [
					'extras' => [
						'cntEB' => $cntEB,
						'priceEB' => $pEB,
						'cntCWB' => $cntCWB,
						'priceCWB' => $pCWB,
						'cntCNB' => $cntCNB,
						'priceCNB' => $pCNB,
						'totals' => ['extra_base' => $extra_base, 'childwb_base' => $childwb_base, 'childnb_base' => $childnb_base]
					],
					'meals' => [
						'mpB' => $mpB,
						'mpL' => $mpL,
						'mpD' => $mpD,
						'persons' => $totalPersons,
						'priceB' => $pBrk,
						'priceL' => $pLn,
						'priceD' => $pDin,
						'meal_base' => $meal_base
					],
				],
				'grand_total_with_extras_meals' => $grand,
			] : null,
		],
	];
}

/** Generate a simple session id */
function hobseSessionId(): string
{
	return bin2hex(random_bytes(8)) . dechex(time());
}

function day_after(string $ymd): string
{
	return date('Y-m-d', strtotime($ymd . ' +1 day'));
}

/** Turn a sorted list of YYYY-MM-DD dates into [ ['from'=>Y-m-d,'to'=>Y-m-d], ... ] */
function segment_consecutive_dates(array $dates): array
{
	$segments = [];
	$n = count($dates);
	if ($n === 0) return $segments;

	sort($dates);
	$start = $dates[0];
	$prev  = $dates[0];

	for ($i = 1; $i < $n; $i++) {
		$d = $dates[$i];
		if (strtotime($d) === strtotime($prev . ' +1 day')) {
			$prev = $d; // still consecutive
		} else {
			$segments[] = ['from' => $start, 'to' => day_after($prev)];
			$start = $d;
			$prev = $d;
		}
	}
	$segments[] = ['from' => $start, 'to' => day_after($prev)];
	return $segments;
}

/**
 * Map meal flags to shortcode.
 * Rules you gave:
 *  - EP  = No Breakfast, Lunch, Dinner  (0,0,0)
 *  - CP  = Breakfast only               (1,0,0)
 *  - MAP = Breakfast + (Lunch XOR Dinner)
 *  - AP  = Breakfast + Lunch + Dinner   (1,1,1)
 *
 * By default, any other combo (e.g., B=0 with L or D) returns 'EP'.
 * If $strict = true, such combos return null.
 */
function meal_shortcode_from_flags(bool $B, bool $L, bool $D, bool $strict = false): ?string
{
	if (!$B && !$L && !$D) return 'EP';
	if ($B && !$L && !$D)  return 'CP';
	if ($B && ($L xor $D)) return 'MAP';
	if ($B &&  $L &&  $D)  return 'AP';

	// Unspecified combos (e.g., L or D without B)
	return $strict ? null : 'EP';
}

/**
 * Convenience: derive shortcode directly from a $plan row.
 * Expects keys: meal_plan_breakfast, meal_plan_lunch, meal_plan_dinner (0/1).
 */
function meal_shortcode_from_plan(array $plan, bool $strict = false): ?string
{
	$B = !empty($plan['meal_plan_breakfast']);
	$L = !empty($plan['meal_plan_lunch']);
	$D = !empty($plan['meal_plan_dinner']);
	return meal_shortcode_from_flags($B, $L, $D, $strict);
}

/**
 * Fetch HOBSE meal plan rate_plan_code for a hotel, by shortcode.
 * If $hobseHotelCode is provided, it is included in the WHERE for a stricter match.
 *
 * Returns the rate_plan_code string, or null if not found.
 */
function hobse_get_meal_rate_plan_code(int $hotelId, ?string $hobseHotelCode, string $shortcode): ?string
{
	$params = [
		':hid' => $hotelId,
		':sc'  => strtoupper(trim($shortcode)),
	];

	$sql = "
        SELECT rate_plan_code
        FROM dvi_hotel_hobse_mealplan
        WHERE deleted='0' AND status='1'
          AND hotel_ID = :hid
          " . ($hobseHotelCode ? "AND hobse_hotel_code = :hhc" : "") . "
          AND UPPER(rate_plan_shortcode) = :sc
        ORDER BY COALESCE(updatedon, createdon) DESC, hobse_meal_plan_ID DESC
        LIMIT 1
    ";

	if ($hobseHotelCode) {
		$params[':hhc'] = trim($hobseHotelCode);
	}

	$row = dbq($sql, $params)->fetch();
	return $row['rate_plan_code'] ?? null;
}

/**
 * Convenience: get HOBSE rate_plan_code directly from a $plan row.
 * If the plan flags do not map (strict mode), returns null.
 */
function hobse_get_meal_rate_plan_code_from_plan(
	int $hotelId,
	?string $hobseHotelCode,
	array $plan,
	bool $strict = false
): ?string {
	$sc = meal_shortcode_from_plan($plan, $strict);
	if (!$sc) return null;
	return hobse_get_meal_rate_plan_code($hotelId, $hobseHotelCode, $sc);
}

// --- Extract a rate plan code from various HOBSE nodes (be liberal with keys) ---
function hobse_rateplan_code_from_node(array $node): ?string
{
	foreach (['ratePlanCode', 'RatePlanCode', 'rate_plan_code', 'rateplan_code', 'ratePlanId', 'rate_plan_id'] as $k) {
		if (!empty($node[$k])) return (string)$node[$k];
	}
	return null;
}

function hobse_build_room_tariff_payload(
	array $row,
	string $fromDate,
	string $toDate,
	array $rooms,
	?string $cityId = null,
	?string $sessionId = null,
	?string $ratePlanCode = null   // <-- NEW optional param at the end
): array {
	$roomData = array_map(function ($r) {
		return [
			'adultCount'  => (string)($r['adultCount']),
			'childCount'  => (string)($r['childCount']),
			'infantCount' => (string)($r['infantCount']),
		];
	}, $rooms);

	$data = [
		'sessionId'      => $sessionId ?: bin2hex(random_bytes(8)),
		'fromDate'       => $fromDate,
		'toDate'         => $toDate,
		'cityId'         => (string)$cityId,
		'priceOwnerType' => (string)HOBSE_PRICE_OWNER_TYPE_ID,
		'partnerId'      => (string)HOBSE_API_PARTNER_ID,
		'partnerTypeId'  => (string)HOBSE_PARTNER_TYPE_ID,
		'tariffMode'     => HOBSE_TARIFF_MODE,
		'roomData'       => $roomData,
		'hotelFilter'    => [['hotelId' => (string)$row['hobse_hotel_code']]],
		'resultType'     => 'json',
	];

	// NEW: include meal plan rate code when available
	if (!empty($ratePlanCode)) {
		// If HOBSE expects a different field name (e.g. 'RatePlanCode' or 'ratePlanId'),
		// just change this key:
		$data['ratePlanCode'] = $ratePlanCode;
		// If HOBSE wants an array, use: $data['ratePlanCodes'] = [$ratePlanCode];
	}

	return [
		'hobse' => [
			'version'      => '1.0',
			'datetime'     => date('c'),
			'clientToken'  => HOBSE_API_CLIENTTOKEN,
			'accessToken'  => HOBSE_API_ACCESSTOKEN,
			'productToken' => HOBSE_API_PRODUCTTOKEN,
			'request'      => [
				'method'   => 'htl/GetAvailableRoomTariff',
				'datetime' => gmdate('c'),
				'data'     => $data
			]
		]
	];
}

/**
 * Build per-room payload blocks for HOBSE (roomData) and TBO (PaxRooms)
 * using your framework DB helpers (sqlQUERY_LABEL / sqlFETCHARRAY_LABEL).
 *
 * traveller_type: 1=Adult, 2=Child, 3=Infant
 * room_id: groups travellers into rooms
 *
 * @param string|int $itinerary_plan_ID
 * @param array $opts [
 *   'tbo_default_child_age' => 7,          // pad missing child ages with this
 *   'tbo_count_infants_as_children' => true,// map infants to ChildrenAges=1
 *   'fallback_if_empty' => false,          // when no rows, make 1 room with:
 *   'fallback_room' => ['adults'=>2,'children'=>0,'infants'=>0,'childrenAges'=>[]],
 * ]
 * @return array ['hobse'=>[...],'tbo'=>[...],'meta'=>[...]]
 */
function buildRoomsForVendors($itinerary_plan_ID, array $opts = []): array
{
	$cfg = array_merge(['tbo_default_child_age' => 7, 'tbo_count_infants_as_children' => true, 'fallback_if_empty' => false, 'fallback_room' => ['adults' => 2, 'children' => 0, 'infants' => 0, 'childrenAges' => []],], $opts);

	// Normalize/guard plan id (assuming numeric in your system)
	$planId = (int)$itinerary_plan_ID;

	$sql = "SELECT `traveller_type`, `room_id`, `traveller_age` FROM `dvi_itinerary_traveller_details` WHERE `itinerary_plan_ID` = {$planId} AND `status` = '1' AND `deleted` = '0' ORDER BY `room_id`, `traveller_type`, `traveller_age`";

	$q = sqlQUERY_LABEL($sql);
	if (!$q) {
		return [
			'hobse' => [],
			'tbo'   => [],
			'meta'  => ['error' => 'Query failed', 'sql' => $sql]
		];
	}

	// Collect travellers per room
	$rooms = []; // room_id => ['adults'=>int,'children'=>int,'infants'=>int,'childAges'=>[]]
	while ($r = sqlFETCHARRAY_LABEL($q)) {
		$rid = (int)($r['room_id'] ?? 0);
		if ($rid <= 0) {
			$rid = 1;
		} // normalize

		if (!isset($rooms[$rid])) {
			$rooms[$rid] = ['adults' => 0, 'children' => 0, 'infants' => 0, 'childAges' => []];
		}

		$type = (int)($r['traveller_type'] ?? 0);
		$age  = isset($r['traveller_age']) && $r['traveller_age'] !== '' ? (int)$r['traveller_age'] : null;

		if ($type === 1) {                         // Adult
			$rooms[$rid]['adults']++;
		} elseif ($type === 2) {                   // Child
			$rooms[$rid]['children']++;
			if ($age !== null) {
				$rooms[$rid]['childAges'][] = $age;
			}
		} elseif ($type === 3) {                   // Infant
			$rooms[$rid]['infants']++;
			// ages not stored for infants in your schema; we’ll map below for TBO if configured
		}
	}

	// Optional fallback if no travellers captured
	if (empty($rooms) && $cfg['fallback_if_empty']) {
		$rooms[1] = [
			'adults'    => (int)$cfg['fallback_room']['adults'],
			'children'  => (int)$cfg['fallback_room']['children'],
			'infants'   => (int)$cfg['fallback_room']['infants'],
			'childAges' => array_values($cfg['fallback_room']['childrenAges']),
		];
	}

	// Build vendor payloads
	ksort($rooms);
	$hobse = []; // roomData
	$tbo   = []; // PaxRooms

	foreach ($rooms as $rid => $info) {
		$adults   = (int)$info['adults'];
		$children = (int)$info['children'];
		$infants  = (int)$info['infants'];
		$ages     = array_values($info['childAges']);

		// ---------- HOBSE roomData (string counts) ----------
		$hobse[] = [
			'adultCount'  => (string)$adults,
			'childCount'  => (string)$children,
			'infantCount' => (string)$infants,
		];

		// ---------- TBO PaxRooms ----------
		// Map infants to children with age 1 (configurable)
		if ($cfg['tbo_count_infants_as_children'] && $infants > 0) {
			for ($i = 0; $i < $infants; $i++) {
				$ages[] = 1;
			}
			$children += $infants;
		}

		// Ensure ChildrenAges length matches Children count
		if ($children > count($ages)) {
			$missing = $children - count($ages);
			for ($i = 0; $i < $missing; $i++) {
				$ages[] = (int)$cfg['tbo_default_child_age'];
			}
		} elseif ($children < count($ages)) {
			$ages = array_slice($ages, 0, $children);
		}

		$tbo[] = [
			'Adults'       => $adults,
			'Children'     => $children,
			'ChildrenAges' => array_values($ages),
		];
	}

	return [
		'hobse' => $hobse,
		'tbo'   => $tbo,
		'meta'  => [
			'room_ids' => array_keys($rooms),
			'rooms'    => $rooms, // raw tallies for debugging/inspection
		],
	];
}

function tbo_build_search_payload(
	string $checkIn,
	string $checkOut,
	array $hotelCodes,          // ['1035259','1035258', ...]
	array $paxRooms,            // from buildRoomsForVendors()['tbo']
	string $guestNationality = 'IN',
	array $filters = [],
	float $responseTime = 23.0,
	bool $isDetailed = true
): array {
	$defaultFilters = [
		'Refundable' => true,
		'NoOfRooms'  => 0,
		'MealType'   => 0,
		'OrderBy'    => 0,
		'StarRating' => 0,
		'HotelName'  => null,
	];
	$filters = $filters + $defaultFilters;

	return [
		'CheckIn'            => $checkIn,
		'CheckOut'           => $checkOut,
		'HotelCodes'         => implode(',', array_map('strval', $hotelCodes)),
		'GuestNationality'   => $guestNationality,
		'PaxRooms'           => array_values($paxRooms),
		'ResponseTime'       => $responseTime,
		'IsDetailedResponse' => $isDetailed,
		'Filters'            => $filters,
	];
}

function tbo_call_search(array $payload): array
{
	// Your framework’s API caller
	return callApi(TBO_SEARCH_API . '/Search', 'POST', $payload, TBO_API_USERNAME, TBO_API_PASSWORD);
}

function tbo_process_groups(array $tboGroup, array $paxRooms, string $guestNationality = 'IN', array $filters = []): array
{
	$results = [];

	foreach ($tboGroup as $hotelCode => $bundle) {
		// derive dates set even if only rows were collected
		$datesSet = $bundle['dates'] ?? [];
		if (empty($datesSet) && !empty($bundle['rows'])) {
			foreach ($bundle['rows'] as $r) {
				$d = date('Y-m-d', strtotime($r['itinerary_route_date']));
				$datesSet[$d] = true;
			}
		}

		$dates = array_keys($datesSet);
		sort($dates);
		if (!$dates) {
			$results[] = [
				'hotel_code' => $hotelCode,
				'error'      => 'No dates to search for this hotel'
			];
			continue;
		}

		$segments = segment_consecutive_dates($dates);

		foreach ($segments as $seg) {
			$payload = tbo_build_search_payload(
				$seg['from'],            // CheckIn
				$seg['to'],              // CheckOut (checkout day)
				[$hotelCode],            // one hotel per call (simplest). You can batch later.
				$paxRooms,               // from buildRoomsForVendors()['tbo']
				$guestNationality,
				$filters,                // e.g. override Refundable/MealType/etc.
				23.0,                    // ResponseTime
				true                     // IsDetailedResponse
			);

			$resp = tbo_call_search($payload);

			$results[] = [
				'hotel_code' => $hotelCode,
				'from'       => $seg['from'],
				'to'         => $seg['to'],
				'request'    => $payload,
				'response'   => $resp,
			];
		}
	}

	return $results;
}
/**
 * Compute a DVI price for a hotel across [from, to) using the day_1..day_31 pricebook.
 *
 * @param int    $hotelId
 * @param string $from   YYYY-MM-DD (check-in, inclusive)
 * @param string $to     YYYY-MM-DD (checkout, exclusive)
 * @param array  $paxRooms   From buildRoomsForVendors()['tbo'] (only length is used to multiply room count)
 * @param array  $opts  [
 *   'price_type'          => '0',     // match your existing code
 *   'preferred_room_id'   => null,    // if you want to force a specific room_id
 *   'require_full_stay'   => true,    // require every night to have a price
 * ]
 * @return array|false  On success:
 *   [
 *     'hotel_id'       => int,
 *     'room_id'        => int,
 *     'nights'         => int,
 *     'rooms_count'    => int,
 *     'per_room_total' => float,
 *     'grand_total'    => float,   // per_room_total * rooms_count
 *     'per_night'      => [ 'YYYY-MM-DD' => float, ... ], // per-room nightly rate
 *     'currency'       => 'INR'    // change if you store currency
 *   ]
 *  or false if no complete price found.
 */
function dvi_get_pricebook_rate(int $hotelId, string $from, string $to, array $paxRooms, array $opts = [])
{
	$cfg = array_merge([
		'price_type'        => '0',
		'preferred_room_id' => null,
		'require_full_stay' => true,
		'currency'          => 'INR',
	], $opts);

	// Basic date sanity
	$fromTs = strtotime($from);
	$toTs   = strtotime($to);
	if (!$fromTs || !$toTs || $fromTs >= $toTs) {
		return false;
	}

	// Build the list of stay dates (check-in inclusive, checkout exclusive)
	$stayDates = [];
	for ($t = $fromTs; $t < $toTs; $t = strtotime('+1 day', $t)) {
		$stayDates[] = date('Y-m-d', $t);
	}
	$nights = count($stayDates);
	if ($nights === 0) return false;

	// Collect distinct (year, monthName) pairs
	$ymPairs = [];
	foreach ($stayDates as $d) {
		$ts = strtotime($d);
		if ($ts === false) continue;
		$y = (int)date('Y', $ts);
		$m = date('F', $ts); // "January"
		$ymPairs["{$y}-{$m}"] = ['y' => $y, 'm' => $m];
	}

	// Distinct years (ints) and months (strings)
	$years  = array_values(array_unique(array_column($ymPairs, 'y')));
	$months = array_values(array_unique(array_column($ymPairs, 'm')));

	// Build IN lists
	$yearList = implode(',', array_map('intval', $years)); // e.g., 2024,2025
	// Quote months and escape any single quotes (defensive)
	$quote = fn(string $s) => "'" . str_replace("'", "''", $s) . "'";
	$monthList = implode(',', array_map($quote, $months)); // e.g., 'January','February'

	// Optional room filter
	$roomFilter = '';
	if (!empty($cfg['preferred_room_id'])) {
		$roomFilter = " AND `room_id` = '" . intval($cfg['preferred_room_id']) . "' ";
	}

	// Fetch pricebook rows
	$sql = "
        SELECT `hotel_id`, `room_id`, `year`, `month`,
               `day_1`,`day_2`,`day_3`,`day_4`,`day_5`,`day_6`,`day_7`,`day_8`,`day_9`,`day_10`,
               `day_11`,`day_12`,`day_13`,`day_14`,`day_15`,`day_16`,`day_17`,`day_18`,`day_19`,`day_20`,
               `day_21`,`day_22`,`day_23`,`day_24`,`day_25`,`day_26`,`day_27`,`day_28`,`day_29`,`day_30`,`day_31`
        FROM `dvi_hotel_room_price_book`
        WHERE `hotel_id` = '" . intval($hotelId) . "'
          AND `status` = '1' AND `deleted` = '0'
          AND `price_type` = '" . addslashes($cfg['price_type']) . "'
          AND `year` IN ($yearList)
          AND `month` IN ($monthList)
          $roomFilter
    ";
	$q = sqlQUERY_LABEL($sql);
	if (!$q) return false;

	// Build index: $book[room_id][year][monthName] = row
	$book = [];
	while ($r = sqlFETCHARRAY_LABEL($q)) {
		$rid = (int)$r['room_id'];
		$y   = (int)$r['year'];
		// KEEP MONTH AS STRING
		$m   = (string)$r['month']; // e.g., "January"
		if (!isset($book[$rid]))        $book[$rid] = [];
		if (!isset($book[$rid][$y]))    $book[$rid][$y] = [];
		if (!isset($book[$rid][$y][$m])) {
			$book[$rid][$y][$m] = $r; // keep first; add tie-break if needed
		}
	}

	if (empty($book)) return false;

	// Helper: compute total for a given room_id (or false if any day missing)
	$computeTotal = function (int $roomId) use ($book, $stayDates) {
		$perNight = [];
		$sum = 0.0;

		foreach ($stayDates as $d) {
			$ts = strtotime($d);
			if ($ts === false) return false;

			$y = (int)date('Y', $ts);
			$m = date('F', $ts);            // must match DB's month string
			$dayNum = (int)date('j', $ts);  // 1..31
			$col = 'day_' . $dayNum;

			if (!isset($book[$roomId][$y][$m])) return false; // missing month row
			$row = $book[$roomId][$y][$m];

			if (!array_key_exists($col, $row)) return false; // schema mismatch

			$rate = $row[$col];
			if ($rate === '' || $rate === null) return false;

			$rateF = (float)$rate;
			if ($rateF <= 0) return false;

			$perNight[$d] = $rateF;
			$sum += $rateF;
		}

		return ['sum' => $sum, 'perNight' => $perNight];
	};

	// Evaluate rooms; pick cheapest that covers full stay
	$best = null;
	foreach ($book as $roomId => $_) {
		$calc = $computeTotal((int)$roomId);
		if ($calc === false) {
			if ($GLOBALS['cfg']['require_full_stay'] ?? true) {
				continue;
			} else {
				continue; // (placeholder for partial handling)
			}
		}
		if ($best === null || $calc['sum'] < $best['sum']) {
			$best = ['room_id' => (int)$roomId, 'sum' => (float)$calc['sum'], 'perNight' => $calc['perNight']];
		}
	}

	if ($best === null) return false;

	$roomsCount    = max(1, count($paxRooms));
	$perRoomTotal  = $best['sum'];
	$grandTotal    = $perRoomTotal * $roomsCount;

	return [
		'hotel_id'       => (int)$hotelId,
		'room_id'        => (int)$best['room_id'],
		'nights'         => $nights,
		'rooms_count'    => $roomsCount,
		'per_room_total' => (float)$perRoomTotal,
		'grand_total'    => (float)$grandTotal,
		'per_night'      => $best['perNight'],
		'currency'       => $cfg['currency'],
	];
}

/**
 * Build group->categoryTitle map from preferred titles according to rules:
 * 1 chosen  -> all groups use that category
 * 2 chosen  -> each category gets 2 groups  (g1,g2=cat1; g3,g4=cat2)
 * 3 chosen  -> g1=cat1, g2=cat2, g3=cat3, g4 duplicates cat1
 * 4+ chosen -> take first four in order
 * 0 chosen  -> fall back to $defaultMap
 *
 * @param array $preferredTitles titles in user-preferred order (unique/cleaned)
 * @param array $defaultMap      ['group1'=>..., 'group2'=>..., 'group3'=>..., 'group4'=>...]
 * @return array                 ['group1'=>title, ...]
 */
function build_group_map_from_titles(array $preferredTitles, array $defaultMap): array
{
	$groups = ['group1', 'group2', 'group3', 'group4'];
	$uniq = [];
	foreach ($preferredTitles as $t) {
		$t = trim((string)$t);
		if ($t === '') continue;
		if (!in_array($t, $uniq, true)) $uniq[] = $t;
	}

	$n = count($uniq);
	if ($n === 0) return $defaultMap;

	$map = [];
	if ($n === 1) {
		foreach ($groups as $g) $map[$g] = $uniq[0];
	} elseif ($n === 2) {
		$map['group1'] = $uniq[0];
		$map['group2'] = $uniq[0];
		$map['group3'] = $uniq[1];
		$map['group4'] = $uniq[1];
	} elseif ($n === 3) {
		$map['group1'] = $uniq[0];
		$map['group2'] = $uniq[1];
		$map['group3'] = $uniq[2];
		$map['group4'] = $uniq[0]; // duplicate most preferred
	} else {
		// 4 or more → first four
		for ($i = 0; $i < 4; $i++) $map[$groups[$i]] = $uniq[$i];
	}

	// Ensure all groups exist
	foreach ($groups as $g) {
		if (!isset($map[$g])) $map[$g] = $defaultMap[$g] ?? reset($defaultMap);
	}
	return $map;
}

/**
 * Parse preferred list (string with IDs or Titles, comma-separated) → ordered unique IDs.
 * Supports inputs like: "3*,4*,5*" or "2,3,5" or mixed; case-insensitive for titles.
 *
 * @param string $raw
 * @param array  $ID_TO_TITLE  [id => title]
 * @param array  $TITLE_TO_ID  [title => id] (case-sensitive keys)
 * @return int[] ordered, unique, valid IDs
 */
function parse_preferred_list(string $raw, array $ID_TO_TITLE, array $TITLE_TO_ID): array
{
	$TITLE_TO_ID_LC = [];
	foreach ($TITLE_TO_ID as $t => $id) $TITLE_TO_ID_LC[mb_strtolower($t, 'UTF-8')] = $id;

	$out = [];
	foreach (explode(',', $raw) as $tok) {
		$tok = trim($tok);
		if ($tok === '') continue;

		if (ctype_digit($tok)) {
			$id = (int)$tok;
			if (isset($ID_TO_TITLE[$id]) && !in_array($id, $out, true)) $out[] = $id;
			continue;
		}

		if (isset($TITLE_TO_ID[$tok])) {
			$id = $TITLE_TO_ID[$tok];
			if (!in_array($id, $out, true)) $out[] = $id;
			continue;
		}

		$lc = mb_strtolower($tok, 'UTF-8');
		if (isset($TITLE_TO_ID_LC[$lc])) {
			$id = $TITLE_TO_ID_LC[$lc];
			if (!in_array($id, $out, true)) $out[] = $id;
		}
	}
	return $out;
}

/**
 * Build group → category mapping from plan.preferred_hotel_category.
 *
 * Rules:
 * - If no valid preferred categories => use $defaultMap as-is (titles).
 * - If 1 preferred => all 4 groups use it.
 * - If 2 preferred => alternate to fill 4 (e.g., A,B,A,B).
 * - If 3 preferred => first three unique groups use them, 4th repeats the 1st (A,B,C,A).
 * - If 4+ preferred => take the first 4.
 *
 * Returns: [array $groupTitles, array $groupIds]
 *   - $groupTitles: ['group1' => '3*', 'group2' => '4*', ...] (titles)
 *   - $groupIds   : ['group1' => 12,   'group2' => 15,   ...] (ids)
 */
function resolve_group_categories(array $plan, array $defaultMap): array
{
	// 1) Load categories (id <-> title)
	$ID_TO_TITLE = [];
	$TITLE_TO_ID = [];

	$st = dbq("SELECT hotel_category_id, hotel_category_title
               FROM dvi_hotel_category
               WHERE deleted='0' AND status='1'");
	while ($row = $st->fetch()) {
		$id    = (int)$row['hotel_category_id'];
		$title = trim((string)$row['hotel_category_title']);
		if ($title === '') continue;
		$ID_TO_TITLE[$id] = $title;
		if (!isset($TITLE_TO_ID[$title]) || $id < $TITLE_TO_ID[$title]) {
			$TITLE_TO_ID[$title] = $id;
		}
	}

	$fallback_id = !empty($TITLE_TO_ID) ? min(array_values($TITLE_TO_ID)) : 0;

	$rawPref = (string)($plan['preferred_hotel_category'] ?? '');
	$tokens  = array_values(array_filter(array_map('trim', explode(',', $rawPref)), fn($t) => $t !== ''));

	$preferred_titles = [];
	foreach ($tokens as $tok) {
		if (ctype_digit($tok)) {
			$id = (int)$tok;
			if (isset($ID_TO_TITLE[$id])) $preferred_titles[] = $ID_TO_TITLE[$id];
		} else {
			if (isset($TITLE_TO_ID[$tok])) $preferred_titles[] = $tok;
		}
	}

	// de-dupe, keep order
	$seen = [];
	$preferred_titles = array_values(array_filter($preferred_titles, function ($t) use (&$seen) {
		if (isset($seen[$t])) return false;
		$seen[$t] = true;
		return true;
	}));

	// Build group titles by rules
	if (count($preferred_titles) === 0) {
		$groupTitles = [
			'group1' => $defaultMap['group1'] ?? '',
			'group2' => $defaultMap['group2'] ?? '',
			'group3' => $defaultMap['group3'] ?? '',
			'group4' => $defaultMap['group4'] ?? '',
		];
	} else {
		$pt = $preferred_titles;
		$n = count($pt);
		if ($n === 1)      $groupTitles = ['group1' => $pt[0], 'group2' => $pt[0], 'group3' => $pt[0], 'group4' => $pt[0]];
		elseif ($n === 2)  $groupTitles = ['group1' => $pt[0], 'group2' => $pt[1], 'group3' => $pt[0], 'group4' => $pt[1]];
		elseif ($n === 3)  $groupTitles = ['group1' => $pt[0], 'group2' => $pt[1], 'group3' => $pt[2], 'group4' => $pt[0]];
		else               $groupTitles = ['group1' => $pt[0], 'group2' => $pt[1], 'group3' => $pt[2], 'group4' => $pt[3]];
	}

	// Titles -> IDs
	$groupIds = [];
	foreach (['group1', 'group2', 'group3', 'group4'] as $g) {
		$t = $groupTitles[$g] ?? '';
		$groupIds[$g] = $TITLE_TO_ID[$t] ?? $fallback_id;
	}

	return [$groupTitles, $groupIds];
}

/* ---------------- Build rows for DB (reviewable first) ---------------- */
function map_group_key_to_title(array $groupTitles, string $g): string
{
	return $groupTitles[$g] ?? strtoupper($g);
}

function normalize_group_key(string $g): string
{
	// convert "group1" → "1", etc.
	if (preg_match('/^group(\d+)$/i', $g, $m)) {
		return $m[1];
	}
	return $g; // fallback untouched
}

function build_details_row_selected(
	array $plan,
	string $date,
	string $groupKey,
	array $groupTitles,
	array $pick,
	array $candRowForPick
): array {
	// Rooms fallback
	$rooms = (int)($plan['preferred_room_count'] ?? 0);
	if ($rooms <= 0) $rooms = 1;

	// Prefer precomputed breakup from the pick; else normalize now
	$bk = $pick['breakup'] ?? normalize_vendor_breakup_for_db($pick);

	// ---- Vendor component totals (base + tax) ----
	$vendor_room_base   = (float)($bk['room_base']   ?? 0.0);
	$vendor_room_tax    = (float)($bk['room_tax']    ?? 0.0);
	$vendor_extra_base  = (float)($bk['extra_base']  ?? 0.0);
	$vendor_extra_tax   = (float)($bk['extra_tax']   ?? 0.0);
	$vendor_childwb_base = (float)($bk['childwb_base'] ?? 0.0);
	$vendor_childwb_tax = (float)($bk['childwb_tax'] ?? 0.0);
	$vendor_childnb_base = (float)($bk['childnb_base'] ?? 0.0);
	$vendor_childnb_tax = (float)($bk['childnb_tax'] ?? 0.0);
	$vendor_meal_base   = (float)($bk['meal_base']   ?? 0.0);
	$vendor_meal_tax    = (float)($bk['meal_tax']    ?? 0.0);

	$vendor_base_total = $vendor_room_base + $vendor_extra_base + $vendor_childwb_base + $vendor_childnb_base + $vendor_meal_base;
	$vendor_tax_total  = $vendor_room_tax  + $vendor_extra_tax  + $vendor_childwb_tax  + $vendor_childnb_tax  + $vendor_meal_tax;
	$vendor_grand_total = $vendor_base_total + $vendor_tax_total; // same as $bk['grand_total'] usually

	// ---- Margin inputs ----
	$year  = (int)date('Y', strtotime($date));
	$month = (int)date('F', strtotime($date)); // FIX: full name of the month eg. January
	$day   = 'day_' . (int)date('j', strtotime($date));

	$hotelId          = (int)($pick['hotel_id'] ?? 0);
	$margin_pct       = (float)CHECK_DYNAMIC_HOTEL_MARGIN_PRICEBOOK($hotelId, 1, $year, $month, $day); // %
	$margin_gst_type  = (int)  CHECK_DYNAMIC_HOTEL_MARGIN_PRICEBOOK($hotelId, 2, $year, $month, $day); // 1=Inclusive, 2=Exclusive
	$margin_gst_pct   = (float)CHECK_DYNAMIC_HOTEL_MARGIN_PRICEBOOK($hotelId, 3, $year, $month, $day); // %

	// ---- Margin calculations ----
	// Margin is computed on the overall vendor cost (base + tax)
	$hotel_margin_rate = round($vendor_grand_total * ($margin_pct / 100), 2);

	if ($margin_gst_type === 1) {
		// Inclusive GST: margin figure already includes GST → split out GST portion
		$hotel_margin_rate_tax_amt = $margin_gst_pct > 0
			? round($hotel_margin_rate * ($margin_gst_pct / (100.0 + $margin_gst_pct)), 2)
			: 0.00;
		// Add the full (tax-inclusive) margin to vendor grand
		$final_tax_total   = $vendor_tax_total + $hotel_margin_rate_tax_amt;
		$final_grand_total = $vendor_base_total + $hotel_margin_rate;
	} else {
		// Exclusive GST: GST is added on top of the margin
		$hotel_margin_rate_tax_amt = round($hotel_margin_rate * ($margin_gst_pct / 100.0), 2);
		$final_tax_total   = $vendor_tax_total + $hotel_margin_rate_tax_amt;
		$final_grand_total = $vendor_base_total + $hotel_margin_rate;
	}

	return [
		// required
		'group_type'                       => $groupKey,
		'itinerary_plan_id'                => $plan['itinerary_plan_ID'],
		'itinerary_route_id'               => null,
		'itinerary_route_date'             => $date,
		'itinerary_route_location'         => $candRowForPick['destination_location_city'] ?? null,
		'hotel_required'                   => 1,
		'hotel_category_id'                => (int)($candRowForPick['hotel_category_id'] ?? 0),
		'hotel_id'                         => $hotelId,

		// margins
		'hotel_margin_percentage'          => $margin_pct,
		'hotel_margin_gst_type'            => $margin_gst_type,     // 1=Inclusive, 2=Exclusive
		'hotel_margin_gst_percentage'      => $margin_gst_pct,
		'hotel_margin_rate'                => $hotel_margin_rate,    // margin amount (incl GST if type=1)
		'hotel_margin_rate_tax_amt'        => $hotel_margin_rate_tax_amt, // GST portion on margin

		// per-meal totals (keep 0 if you don’t want to store these line-items here)
		'hotel_breakfast_cost'             => 0,
		'hotel_breakfast_cost_gst_amount'  => 0,
		'hotel_lunch_cost'                 => 0,
		'hotel_lunch_cost_gst_amount'      => 0,
		'hotel_dinner_cost'                => 0,
		'hotel_dinner_cost_gst_amount'     => 0,

		// people / counts
		'total_no_of_persons'              => (int)(($plan['total_adult'] ?? 0) + ($plan['total_children'] ?? 0)),

		// combined meal totals (from vendor breakup; set 0 if you don’t store here)
		'total_hotel_meal_plan_cost'       => $vendor_meal_base,
		'total_hotel_meal_plan_cost_gst_amount' => $vendor_meal_tax,

		// extras (from vendor breakup)
		'total_extra_bed_cost'             => $vendor_extra_base,
		'total_extra_bed_cost_gst_amount'  => $vendor_extra_tax,
		'total_childwith_bed_cost'         => $vendor_childwb_base,
		'total_childwith_bed_cost_gst_amount' => $vendor_childwb_tax,
		'total_childwithout_bed_cost'      => $vendor_childnb_base,
		'total_childwithout_bed_cost_gst_amount' => $vendor_childnb_tax,

		// rooms (from vendor breakup)
		'total_no_of_rooms'                => $rooms,
		'total_room_cost'                  => $vendor_room_base,
		'total_room_gst_amount'            => $vendor_room_tax,

		// amenities (not used here)
		'total_amenities_cost'             => 0,
		'total_amenities_gst_amount'       => 0,

		// GRAND totals — include margin (+ margin GST when exclusive)
		'total_hotel_cost'                 => $final_grand_total,
		'total_hotel_tax_amount'           => $final_tax_total,

		// audit
		'createdby'                        => (int)($_SESSION['logged_user_id'] ?? 0),
		'status'                           => 1,
		'deleted'                          => 0,
	];
}

function build_details_row_unselected(string $date, string $groupKey, int $hotelCategoryId, ?string $city): array
{
	return [
		'group_type'                       => $groupKey,
		'itinerary_plan_id'                => null,
		'itinerary_route_id'               => null,
		'itinerary_route_date'             => $date,
		'itinerary_route_location'         => $city,
		'hotel_required'                   => 0,
		'hotel_category_id'                => $hotelCategoryId,
		'hotel_id'                         => 0,
		// All money fields 0
		'hotel_margin_percentage'          => 0,
		'hotel_margin_gst_type'            => 0,
		'hotel_margin_gst_percentage'      => 0,
		'hotel_margin_rate'                => 0,
		'hotel_margin_rate_tax_amt'        => 0,
		'hotel_breakfast_cost'             => 0,
		'hotel_breakfast_cost_gst_amount'  => 0,
		'hotel_lunch_cost'                 => 0,
		'hotel_lunch_cost_gst_amount'      => 0,
		'hotel_dinner_cost'                => 0,
		'hotel_dinner_cost_gst_amount'     => 0,
		'total_no_of_persons'              => 0,
		'total_hotel_meal_plan_cost'       => 0,
		'total_hotel_meal_plan_cost_gst_amount' => 0,
		'total_extra_bed_cost'             => 0,
		'total_extra_bed_cost_gst_amount'  => 0,
		'total_childwith_bed_cost'         => 0,
		'total_childwith_bed_cost_gst_amount' => 0,
		'total_childwithout_bed_cost'      => 0,
		'total_childwithout_bed_cost_gst_amount' => 0,
		'total_no_of_rooms'                => 0,
		'total_room_cost'                  => 0,
		'total_room_gst_amount'            => 0,
		'total_hotel_cost'                 => 0,
		'total_amenities_cost'             => 0,
		'total_amenities_gst_amount'       => 0,
		'total_hotel_tax_amount'           => 0,
		'createdby'                        => (int)($_SESSION['logged_user_id'] ?? 0),
		'status'                           => 1,
		'deleted'                          => 0,
	];
}

function build_room_summary_row(
	array $plan,
	string $date,
	string $groupKey,
	int $hotelDetailsId,
	array $pick,
	?int $hotelId,
	float $totalRoomCost
): array {
	$rooms = (int)($plan['preferred_room_count'] ?? 0);
	if ($rooms <= 0) $rooms = 1;
	$perRoom = $totalRoomCost / $rooms;

	// Prefer precomputed breakup from the pick; else normalize now
	$bk = $pick['breakup'] ?? normalize_vendor_breakup_for_db($pick);

	// ---- Vendor component totals (base + tax) ----
	$vendor_room_base   = (float)($bk['room_base']   ?? 0.0);
	$vendor_room_tax    = (float)($bk['room_tax']    ?? 0.0);
	$vendor_extra_base  = (float)($bk['extra_base']  ?? 0.0);
	$vendor_extra_tax   = (float)($bk['extra_tax']   ?? 0.0);
	$vendor_childwb_base = (float)($bk['childwb_base'] ?? 0.0);
	$vendor_childwb_tax = (float)($bk['childwb_tax'] ?? 0.0);
	$vendor_childnb_base = (float)($bk['childnb_base'] ?? 0.0);
	$vendor_childnb_tax = (float)($bk['childnb_tax'] ?? 0.0);
	$vendor_meal_base   = (float)($bk['meal_base']   ?? 0.0);
	$vendor_meal_tax    = (float)($bk['meal_tax']    ?? 0.0);

	$vendor_base_total = $vendor_room_base + $vendor_extra_base + $vendor_childwb_base + $vendor_childnb_base + $vendor_meal_base;
	$vendor_tax_total  = $vendor_room_tax  + $vendor_extra_tax  + $vendor_childwb_tax  + $vendor_childnb_tax  + $vendor_meal_tax;

	$total_room_cost = $vendor_base_total / $rooms;
	$total_room_gst_amount = $vendor_tax_total / $rooms;

	return [
		'itinerary_plan_hotel_details_id' => $hotelDetailsId,
		'group_type'                      => $groupKey,
		'itinerary_plan_id'               => $plan['itinerary_plan_ID'],  // fill later
		'itinerary_route_id'              => null,  // if you track it
		'itinerary_route_date'            => $date,
		'hotel_id'                        => $hotelId,
		'room_type_id'                    => null,
		'room_id'                         => null,
		'room_qty'                        => $rooms,
		'room_rate'                       => $perRoom,
		'gst_type'                        => 1,  // 1 - 'I' | 2 - 'E' etc. if you use
		'gst_percentage'                  => 0,
		'extra_bed_count'                 => (int)($plan['total_extra_bed'] ?? 0),
		'extra_bed_rate'                  => 0,
		'child_without_bed_count'         => (int)($plan['total_child_without_bed'] ?? 0),
		'child_without_bed_charges'       => 0,
		'child_with_bed_count'            => (int)($plan['total_child_with_bed'] ?? 0),
		'child_with_bed_charges'          => 0,
		'breakfast_required'              => !empty($plan['meal_plan_breakfast']) ? 1 : 0,
		'lunch_required'                  => !empty($plan['meal_plan_lunch']) ? 1 : 0,
		'dinner_required'                 => !empty($plan['meal_plan_dinner']) ? 1 : 0,
		'breakfast_cost_per_person'       => 0,
		'lunch_cost_per_person'           => 0,
		'dinner_cost_per_person'          => 0,
		'total_breafast_cost'             => 0,
		'total_lunch_cost'                => 0,
		'total_dinner_cost'               => 0,
		'total_room_cost'                 => $total_room_cost,
		'total_room_gst_amount'           => $total_room_gst_amount,
		'createdby'                       => (int)($_SESSION['logged_user_id'] ?? 0),
		'status'                          => 1,
		'deleted'                         => 0,
	];
}

/**
 * Build a minimal room row for UNSELECTED cases (selected = 0).
 *
 * @param array       $plan           Full plan row (not strictly used here, kept for parity).
 * @param string      $dateYmd        'Y-m-d'
 * @param string      $groupKey       'group1' | 'group2' | 'group3' | 'group4'
 * @param int         $detailsId      FK to dvi_itinerary_plan_hotel_details (inserted just before this)
 * @param int|null    $categoryId     Preferred category id for this group/date (optional)
 * @param string|null $city           Best-effort city for this date (optional)
 * @param string|null $reason         Why nothing was picked (stored in note)
 * @param int|null    $routeId        itinerary_route_id if you want to pin it here too (optional)
 * @return array                      Row payload for insert_room_details(...)
 */
function build_room_unselected_row(
	array $plan,
	string $date,
	string $groupKey,
	int $hotelDetailsId,
	array $pick,
	?int $hotelId,
	float $totalRoomCost
): array {
	$rooms = (int)($plan['preferred_room_count'] ?? 0);
	if ($rooms <= 0) $rooms = 1;
	$perRoom = $totalRoomCost / $rooms;

	return [
		'itinerary_plan_hotel_details_id' => $hotelDetailsId,
		'group_type'                      => $groupKey,
		'itinerary_plan_id'               => $plan['itinerary_plan_ID'],  // fill later
		'itinerary_route_id'              => null,  // if you track it
		'itinerary_route_date'            => $date,
		'hotel_id'                        => 0,
		'room_type_id'                    => 0,
		'room_id'                         => 0,
		'room_qty'                        => $rooms,
		'room_rate'                       => 0,
		'gst_type'                        => 1,  // 1 - 'I' | 2 - 'E' etc. if you use
		'gst_percentage'                  => 0,
		'extra_bed_count'                 => (int)($plan['total_extra_bed'] ?? 0),
		'extra_bed_rate'                  => 0,
		'child_without_bed_count'         => (int)($plan['total_child_without_bed'] ?? 0),
		'child_without_bed_charges'       => 0,
		'child_with_bed_count'            => (int)($plan['total_child_with_bed'] ?? 0),
		'child_with_bed_charges'          => 0,
		'breakfast_required'              => !empty($plan['meal_plan_breakfast']) ? 1 : 0,
		'lunch_required'                  => !empty($plan['meal_plan_lunch']) ? 1 : 0,
		'dinner_required'                 => !empty($plan['meal_plan_dinner']) ? 1 : 0,
		'breakfast_cost_per_person'       => 0,
		'lunch_cost_per_person'           => 0,
		'dinner_cost_per_person'          => 0,
		'total_breafast_cost'             => 0,
		'total_lunch_cost'                => 0,
		'total_dinner_cost'               => 0,
		'total_room_cost'                 => 0,
		'total_room_gst_amount'           => 0,
		'createdby'                       => (int)($_SESSION['logged_user_id'] ?? 0),
		'status'                          => 1,
		'deleted'                         => 0,
	];
}

function fetch_details_id(PDO $pdo, int $planId, int $routeId, string $groupType, string $date): ?int
{
	$id = dbq(
		"SELECT itinerary_plan_hotel_details_ID
               FROM dvi_itinerary_plan_hotel_details
               WHERE itinerary_plan_id=:pid AND itinerary_route_id=:rid
                 AND group_type=:gt AND itinerary_route_date=:d
               LIMIT 1",
		[':pid' => $planId, ':rid' => $routeId, ':gt' => $groupType, ':d' => $date]
	)->fetchColumn();
	return $id ? (int)$id : null;
}

function insert_hotel_details(PDO $pdo, array $row, int $planId): int
{
	// short waits → quick retry instead of long stalls
	$pdo->exec("SET SESSION innodb_lock_wait_timeout = 5");

	$maxRetries = 3;
	$attempt = 0;

	while (true) {
		try {
			$sql = "INSERT INTO dvi_itinerary_plan_hotel_details
              (group_type,itinerary_plan_id,itinerary_route_id,itinerary_route_date,itinerary_route_location,
               hotel_required,hotel_category_id,hotel_id,hotel_source,
               hotel_margin_percentage,hotel_margin_gst_type,hotel_margin_gst_percentage,
               hotel_margin_rate,hotel_margin_rate_tax_amt,hotel_breakfast_cost,hotel_breakfast_cost_gst_amount,hotel_lunch_cost,
               hotel_lunch_cost_gst_amount,hotel_dinner_cost,hotel_dinner_cost_gst_amount,total_no_of_persons,total_hotel_meal_plan_cost,
               total_hotel_meal_plan_cost_gst_amount,total_extra_bed_cost,total_extra_bed_cost_gst_amount,total_childwith_bed_cost,
               total_childwith_bed_cost_gst_amount,total_childwithout_bed_cost,total_childwithout_bed_cost_gst_amount,total_no_of_rooms,
               total_room_cost,total_room_gst_amount,total_hotel_cost,total_amenities_cost,total_amenities_gst_amount,total_hotel_tax_amount,
               createdby,createdon,updatedon,status,deleted)
              VALUES
              (:group_type,:plan_id,:route_id,:date,:loc,
               :req,:cat_id,:hotel_id,:hotel_source,
               :marg_pct,:marg_gst_type,:marg_gst_pct,
               :marg_rate,:marg_rate_tax,:b_cost,:b_cost_gst,:l_cost,
               :l_cost_gst,:d_cost,:d_cost_gst,:n_persons,:meal_total,
               :meal_total_gst,:eb_total,:eb_total_gst,:cwb_total,
               :cwb_total_gst,:cnb_total,:cnb_total_gst,:n_rooms,
               :room_total,:room_gst,:hotel_total,:amen_total,:amen_total_gst,:hotel_tax,
               :createdby,NOW(),NOW(),:status,:deleted)
              ON DUPLICATE KEY UPDATE
                itinerary_route_location=VALUES(itinerary_route_location),
                hotel_required=VALUES(hotel_required),
                hotel_category_id=VALUES(hotel_category_id),
                hotel_id=VALUES(hotel_id),
                hotel_source=VALUES(hotel_source),
                hotel_margin_percentage=VALUES(hotel_margin_percentage),
                hotel_margin_gst_type=VALUES(hotel_margin_gst_type),
                hotel_margin_gst_percentage=VALUES(hotel_margin_gst_percentage),
                hotel_margin_rate=VALUES(hotel_margin_rate),
                hotel_margin_rate_tax_amt=VALUES(hotel_margin_rate_tax_amt),
                hotel_breakfast_cost=VALUES(hotel_breakfast_cost),
                hotel_breakfast_cost_gst_amount=VALUES(hotel_breakfast_cost_gst_amount),
                hotel_lunch_cost=VALUES(hotel_lunch_cost),
                hotel_lunch_cost_gst_amount=VALUES(hotel_lunch_cost_gst_amount),
                hotel_dinner_cost=VALUES(hotel_dinner_cost),
                hotel_dinner_cost_gst_amount=VALUES(hotel_dinner_cost_gst_amount),
                total_no_of_persons=VALUES(total_no_of_persons),
                total_hotel_meal_plan_cost=VALUES(total_hotel_meal_plan_cost),
                total_hotel_meal_plan_cost_gst_amount=VALUES(total_hotel_meal_plan_cost_gst_amount),
                total_extra_bed_cost=VALUES(total_extra_bed_cost),
                total_extra_bed_cost_gst_amount=VALUES(total_extra_bed_cost_gst_amount),
                total_childwith_bed_cost=VALUES(total_childwith_bed_cost),
                total_childwith_bed_cost_gst_amount=VALUES(total_childwith_bed_cost_gst_amount),
                total_childwithout_bed_cost=VALUES(total_childwithout_bed_cost),
                total_childwithout_bed_cost_gst_amount=VALUES(total_childwithout_bed_cost_gst_amount),
                total_no_of_rooms=VALUES(total_no_of_rooms),
                total_room_cost=VALUES(total_room_cost),
                total_room_gst_amount=VALUES(total_room_gst_amount),
                total_hotel_cost=VALUES(total_hotel_cost),
                total_amenities_cost=VALUES(total_amenities_cost),
                total_amenities_gst_amount=VALUES(total_amenities_gst_amount),
                total_hotel_tax_amount=VALUES(total_hotel_tax_amount),
                updatedon=NOW(),
                status=VALUES(status),
                deleted=VALUES(deleted)";

			$st = $pdo->prepare($sql);

			// Note: allow NULL for :hotel_source (e.g., unselected placeholders).
			$st->execute([
				':group_type'     => $row['group_type'],
				':plan_id'        => $planId,
				':route_id'       => (int)$row['itinerary_route_id'],
				':date'           => $row['itinerary_route_date'],
				':loc'            => $row['itinerary_route_location'],
				':req'            => $row['hotel_required'],
				':cat_id'         => $row['hotel_category_id'],
				':hotel_id'       => isset($row['hotel_id']) ? (int)$row['hotel_id'] : null,
				':hotel_source'   => $row['hotel_source'] ?? null, // 'HOBSE'|'TBO'|'DVI'|'UNKNOWN' or NULL
				':marg_pct'       => $row['hotel_margin_percentage'],
				':marg_gst_type'  => $row['hotel_margin_gst_type'],
				':marg_gst_pct'   => $row['hotel_margin_gst_percentage'],
				':marg_rate'      => $row['hotel_margin_rate'],
				':marg_rate_tax'  => $row['hotel_margin_rate_tax_amt'],
				':b_cost'         => $row['hotel_breakfast_cost'],
				':b_cost_gst'     => $row['hotel_breakfast_cost_gst_amount'],
				':l_cost'         => $row['hotel_lunch_cost'],
				':l_cost_gst'     => $row['hotel_lunch_cost_gst_amount'],
				':d_cost'         => $row['hotel_dinner_cost'],
				':d_cost_gst'     => $row['hotel_dinner_cost_gst_amount'],
				':n_persons'      => $row['total_no_of_persons'],
				':meal_total'     => $row['total_hotel_meal_plan_cost'],
				':meal_total_gst' => $row['total_hotel_meal_plan_cost_gst_amount'],
				':eb_total'       => $row['total_extra_bed_cost'],
				':eb_total_gst'   => $row['total_extra_bed_cost_gst_amount'],
				':cwb_total'      => $row['total_childwith_bed_cost'],
				':cwb_total_gst'  => $row['total_childwith_bed_cost_gst_amount'],
				':cnb_total'      => $row['total_childwithout_bed_cost'],
				':cnb_total_gst'  => $row['total_childwithout_bed_cost_gst_amount'],
				':n_rooms'        => $row['total_no_of_rooms'],
				':room_total'     => $row['total_room_cost'],
				':room_gst'       => $row['total_room_gst_amount'],
				':hotel_total'    => $row['total_hotel_cost'],
				':amen_total'     => $row['total_amenities_cost'],
				':amen_total_gst' => $row['total_amenities_gst_amount'],
				':hotel_tax'      => $row['total_hotel_tax_amount'],
				':createdby'      => $row['createdby'],
				':status'         => $row['status'],
				':deleted'        => $row['deleted'],
			]);

			// If ODKU path taken, lastInsertId() is 0 → fetch existing id by unique key
			$id = (int)$pdo->lastInsertId();
			if ($id === 0) {
				$id = fetch_details_id(
					$pdo,
					$planId,
					(int)$row['itinerary_route_id'],
					(string)$row['group_type'],
					(string)$row['itinerary_route_date']
				);
			}
			return $id;
		} catch (PDOException $e) {
			$code = (int)($e->errorInfo[1] ?? 0);
			$sqlstate = (string)($e->errorInfo[0] ?? '');
			if ($code === 1205 || $code === 1213 || $sqlstate === '40001') {
				if (++$attempt <= $maxRetries) {
					usleep(100000 * $attempt);
					continue;
				}
			}
			throw $e;
		}
	}
}

function insert_room_details(PDO $pdo, array $row, int $planId): int
{
	// DELETE-then-INSERT per itinerary_plan_hotel_details_id
	// No transactions here: caller (persist_picks) manages them.

	static $deletedForDetails = []; // memoize deletes per details_id (per request)

	$detailsId = (int)$row['itinerary_plan_hotel_details_id'];
	if ($detailsId <= 0) {
		throw new InvalidArgumentException('insert_room_details: invalid itinerary_plan_hotel_details_id');
	}

	// keep waits short; caller already in a transaction
	$pdo->exec("SET SESSION innodb_lock_wait_timeout = 5");

	// 1) Narrow DELETE only once for this details_id
	if (empty($deletedForDetails[$detailsId])) {
		$stmtDel = $pdo->prepare("
            DELETE FROM dvi_itinerary_plan_hotel_room_details
            WHERE itinerary_plan_hotel_details_id = :did
        ");
		$stmtDel->execute([':did' => $detailsId]);
		$deletedForDetails[$detailsId] = true;
	}

	// 2) INSERT one row (room_qty can be 1 for unit rows or >1 for summary)
	$sqlIns = "INSERT INTO dvi_itinerary_plan_hotel_room_details
      (itinerary_plan_hotel_details_id, group_type, itinerary_plan_id, itinerary_route_id,
       itinerary_route_date, hotel_id, room_type_id, room_id, room_qty, room_rate, gst_type, gst_percentage,
       extra_bed_count, extra_bed_rate, child_without_bed_count, child_without_bed_charges, child_with_bed_count,
       child_with_bed_charges, breakfast_required, lunch_required, dinner_required, breakfast_cost_per_person,
       lunch_cost_per_person, dinner_cost_per_person, total_breafast_cost, total_lunch_cost, total_dinner_cost,
       total_room_cost, total_room_gst_amount, createdby, createdon, updatedon, status, deleted)
      VALUES
      (:details_id,:group_type,:plan_id,:route_id,:date,:hotel_id,:room_type_id,:room_id,:room_qty,:room_rate,:gst_type,:gst_pct,
       :eb_cnt,:eb_rate,:cnb_cnt,:cnb_chg,:cwb_cnt,:cwb_chg,:b_req,:l_req,:d_req,:b_pp,:l_pp,:d_pp,:b_tot,:l_tot,:d_tot,
       :room_tot,:room_gst,:createdby,NOW(),NOW(),:status,:deleted)";

	$st = $pdo->prepare($sqlIns);
	$st->execute([
		':details_id' => $detailsId,
		':group_type' => (string)$row['group_type'],
		':plan_id'    => (int)$planId,
		':route_id'   => (int)$row['itinerary_route_id'],
		':date'       => (string)$row['itinerary_route_date'],
		':hotel_id'   => (int)$row['hotel_id'],
		':room_type_id' => (int)($row['room_type_id'] ?? 0),
		':room_id'    => (int)($row['room_id'] ?? 0),
		':room_qty'   => (int)$row['room_qty'],
		':room_rate'  => (float)$row['room_rate'],
		':gst_type'   => (int)($row['gst_type'] ?? 1),
		':gst_pct'    => (float)($row['gst_percentage'] ?? 0),
		':eb_cnt'     => (int)($row['extra_bed_count'] ?? 0),
		':eb_rate'    => (float)($row['extra_bed_rate'] ?? 0),
		':cnb_cnt'    => (int)($row['child_without_bed_count'] ?? 0),
		':cnb_chg'    => (float)($row['child_without_bed_charges'] ?? 0),
		':cwb_cnt'    => (int)($row['child_with_bed_count'] ?? 0),
		':cwb_chg'    => (float)($row['child_with_bed_charges'] ?? 0),
		':b_req'      => (int)($row['breakfast_required'] ?? 0),
		':l_req'      => (int)($row['lunch_required'] ?? 0),
		':d_req'      => (int)($row['dinner_required'] ?? 0),
		':b_pp'       => (float)($row['breakfast_cost_per_person'] ?? 0),
		':l_pp'       => (float)($row['lunch_cost_per_person'] ?? 0),
		':d_pp'       => (float)($row['dinner_cost_per_person'] ?? 0),
		':b_tot'      => (float)($row['total_breafast_cost'] ?? 0),
		':l_tot'      => (float)($row['total_lunch_cost'] ?? 0),
		':d_tot'      => (float)($row['total_dinner_cost'] ?? 0),
		':room_tot'   => (float)$row['total_room_cost'],
		':room_gst'   => (float)($row['total_room_gst_amount'] ?? 0),
		':createdby'  => (int)($row['createdby'] ?? 0),
		':status'     => (int)($row['status'] ?? 1),
		':deleted'    => (int)($row['deleted'] ?? 0),
	]);

	return (int)$pdo->lastInsertId();
}

function insert_api_log(PDO $pdo, array $logRow): void
{
	$sql = "INSERT INTO dvi_hotel_api_log
      (itinerary_plan_id, itinerary_route_date, group_type, hotel_id, vendor, picked, price, currency, request_json, response_json, note)
      VALUES (:plan_id,:date,:group,:hotel_id,:vendor,:picked,:price,:currency,:req,:res,:note)";
	$st = $pdo->prepare($sql);
	$st->execute([
		':plan_id'  => $logRow['itinerary_plan_id'],
		':date'     => $logRow['itinerary_route_date'],
		':group'    => $logRow['group_type'],
		':hotel_id' => $logRow['hotel_id'],
		':vendor'   => $logRow['vendor'],
		':picked'   => $logRow['picked'],
		':price'    => $logRow['price'],
		':currency' => $logRow['currency'],
		':req'      => $logRow['request_json'],
		':res'      => $logRow['response_json'],
		':note'     => $logRow['note'],
	]);
}

/* ---------------- Persist everything (call once you review) ---------------- */
/* function persist_picks(int $planId, array $rpt): array
{
	$pdo   = pdo();
	$plan  = $rpt['plan'];
	$dates = $rpt['dates'] ?? [];
	$picks = $rpt['picks'] ?? [];
	$traces = $rpt['traces'] ?? [];
	$groupIds = $rpt['groupIds'] ?? [];
	$cands = $rpt['candidates'] ?? [];

	$summary = ['inserted_details' => 0, 'inserted_room_rows' => 0, 'logs' => 0];

	$pdo->beginTransaction();
	try {
		foreach ($dates as $d) {
			foreach (['group1', 'group2', 'group3', 'group4'] as $g) {
				$pick  = $picks[$d][$g] ?? null;
				$catId = (int)($groupIds[$g] ?? 0);

				// best-effort city for this date
				$cityNames = dbq(
					"SELECT DISTINCT SL.destination_location_city AS city
                                  FROM dvi_itinerary_route_details IRD
                                  JOIN dvi_stored_locations SL ON SL.location_ID = IRD.location_id
                                  WHERE IRD.deleted='0' AND IRD.status='1'
                                    AND IRD.itinerary_plan_ID=:pid AND IRD.itinerary_route_date=:d",
					[':pid' => $planId, ':d' => $d]
				)->fetchAll(PDO::FETCH_COLUMN);
				$city = $cityNames[0] ?? null;

				// ===== PLACE THIS BLOCK HERE =====
				$candRow = null;
				$routeIdForDateGroup = null;

				if ($pick && !empty($pick['ok'])) {
					foreach (($cands[$d][$g] ?? []) as $row) {
						if ((int)$row['hotel_id'] === (int)$pick['hotel_id']) {
							$candRow = $row;
							break;
						}
					}
					// prefer the candidate’s own route id
					if ($candRow && isset($candRow['itinerary_route_id'])) {
						$routeIdForDateGroup = (int)$candRow['itinerary_route_id'];
					}
				}

				// fallback if still empty (covers unselected or edge cases)
				if (!$routeIdForDateGroup) {
					$routeIdForDateGroup = first_route_id_for_date($planId, $d);
					if (!$routeIdForDateGroup) {
						throw new RuntimeException("No itinerary_route_ID found for plan {$planId} on date {$d}");
					}
				}
				// ===== END OF PLACED BLOCK =====

				if ($pick && !empty($pick['ok'])) {
					$details = build_details_row_selected($plan, $d, normalize_group_key($g), $rpt['groupTitles'], $pick, $candRow ?? []);
					$details['itinerary_plan_id'] = $planId; // ensure
					$details['itinerary_route_id'] = $routeIdForDateGroup;   // << inject!

					// NEW: persist source from the winning pick’s vendor
					$details['hotel_source'] = vendor_to_source($pick['vendor'] ?? null);

					$detailsId = insert_hotel_details($pdo, $details, $planId);
					$summary['inserted_details']++;

					// one summary room row (unless you have per-room breakdown to loop)
					$room = build_room_summary_row($plan, $d, normalize_group_key($g), $detailsId, $pick, (int)$pick['hotel_id'], (float)$pick['price']);
					$room['room_type_id'] = (int)($pick['room_type_id'] ?? 0);
					$room['room_id']      = (int)($pick['room_id'] ?? 0);
					$room['itinerary_route_id'] = $routeIdForDateGroup;      // << inject!
					insert_room_details($pdo, $room, $planId);
					$summary['inserted_room_rows']++;

					// log all vendor attempts for that winning candidate (and others we tried)
					foreach (($traces[$d][$g]['candidates'] ?? []) as $cand) {
						foreach (($cand['attempts'] ?? []) as $a) {
							$logRow = [
								'itinerary_plan_id'   => $planId,
								'itinerary_route_date' => $d,
								'group_type'          => $g,
								'hotel_id'            => (int)$cand['hotel_id'],
								'vendor'              => (string)($a['vendor'] ?? ''),
								'picked'              => ((int)$cand['hotel_id'] === (int)$pick['hotel_id']) && (($a['vendor'] ?? '') === ($pick['vendor'] ?? '')) ? 1 : 0,
								'price'               => isset($a['price']) ? (float)$a['price'] : null,
								'currency'            => $a['currency'] ?? null,
								'request_json'        => !empty($a['request']) ? json_encode($a['request'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
								'response_json'       => !empty($a['response']) ? json_encode($a['response'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
								'note'                => $a['note'] ?? null,
							];
							insert_api_log($pdo, $logRow);
							$summary['logs']++;
						}
					}
				} else {
					// unselected — record placeholder (hotel_required=0)
					$details = build_details_row_unselected($d, normalize_group_key($g), $catId, $city);
					$details['itinerary_plan_id'] = $planId;
					$details['itinerary_route_id'] = $routeIdForDateGroup;   // << inject!

					// leave NULL for unselected rows (no vendor)
					$details['hotel_source'] = null;

					insert_hotel_details($pdo, $details, $planId);
					$summary['inserted_details']++;

					// still log all attempts we made
					foreach (($traces[$d][$g]['candidates'] ?? []) as $cand) {
						foreach (($cand['attempts'] ?? []) as $a) {
							$logRow = [
								'itinerary_plan_id'   => $planId,
								'itinerary_route_date' => $d,
								'group_type'          => $g,
								'hotel_id'            => (int)$cand['hotel_id'],
								'vendor'              => (string)($a['vendor'] ?? ''),
								'picked'              => 0,
								'price'               => isset($a['price']) ? (float)$a['price'] : null,
								'currency'            => $a['currency'] ?? null,
								'request_json'        => !empty($a['request']) ? json_encode($a['request'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
								'response_json'       => !empty($a['response']) ? json_encode($a['response'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
								'note'                => $a['note'] ?? ($pick['reason'] ?? null),
							];
							insert_api_log($pdo, $logRow);
							$summary['logs']++;
						}
					}
				}
			}
		}
		$pdo->commit();
	} catch (Throwable $e) {
		if ($pdo->inTransaction()) {
			$pdo->rollBack();
		}
		throw $e;
	}
	return $summary;
} */

function persist_picks(int $planId, array $rpt): array
{
	$pdo    = pdo();
	$plan   = $rpt['plan'];
	$dates  = $rpt['dates'] ?? [];
	$picks  = $rpt['picks'] ?? [];
	$traces = $rpt['traces'] ?? [];
	$groupIds = $rpt['groupIds'] ?? [];
	$cands    = $rpt['candidates'] ?? [];

	$summary = ['inserted_details' => 0, 'inserted_room_rows' => 0, 'logs' => 0];

	$pdo->beginTransaction();
	try {
		foreach ($dates as $d) {
			foreach (['group1', 'group2', 'group3', 'group4'] as $g) {
				$pick  = $picks[$d][$g] ?? null;
				$catId = (int)($groupIds[$g] ?? 0);

				// Best-effort city for this date (optional)
				$cityNames = dbq(
					"SELECT DISTINCT SL.destination_location_city AS city
                     FROM dvi_itinerary_route_details IRD
                     JOIN dvi_stored_locations SL ON SL.location_ID = IRD.location_id
                     WHERE IRD.deleted='0' AND IRD.status='1'
                       AND IRD.itinerary_plan_ID=:pid AND IRD.itinerary_route_date=:d",
					[':pid' => $planId, ':d' => $d]
				)->fetchAll(PDO::FETCH_COLUMN);
				$city = $cityNames[0] ?? null;

				/* ===== find candidate row + route id for this date/group ===== */
				$candRow = null;
				$routeIdForDateGroup = null;

				if ($pick && !empty($pick['ok'])) {
					foreach (($cands[$d][$g] ?? []) as $row) {
						if ((int)$row['hotel_id'] === (int)$pick['hotel_id']) {
							$candRow = $row;
							break;
						}
					}
					if ($candRow && isset($candRow['itinerary_route_id'])) {
						$routeIdForDateGroup = (int)$candRow['itinerary_route_id'];
					}
				}
				if (!$routeIdForDateGroup) {
					$routeIdForDateGroup = first_route_id_for_date($planId, $d);
					if (!$routeIdForDateGroup) {
						throw new RuntimeException("No itinerary_route_ID found for plan {$planId} on date {$d}");
					}
				}
				/* ===== end calc route id ===== */

				if ($pick && !empty($pick['ok'])) {
					// SELECTED — details
					$details = build_details_row_selected(
						$plan,
						$d,
						normalize_group_key($g),
						$rpt['groupTitles'],
						$pick,
						$candRow ?? []
					);
					$details['itinerary_plan_id']  = $planId;
					$details['itinerary_route_id'] = $routeIdForDateGroup;
					$details['hotel_source']       = vendor_to_source($pick['vendor'] ?? null);

					$detailsId = insert_hotel_details($pdo, $details, $planId);
					$summary['inserted_details']++;

					// SELECTED — single summary room row
					$room = build_room_summary_row(
						$plan,
						$d,
						normalize_group_key($g),
						$detailsId,
						$pick,
						(int)$pick['hotel_id'],
						(float)$pick['price']
					);
					$room['room_type_id']       = (int)($pick['room_type_id'] ?? 0);
					$room['room_id']            = (int)($pick['room_id'] ?? 0);
					$room['itinerary_route_id'] = $routeIdForDateGroup;
					// Mark explicitly as selected (if your insert helper respects this)
					$room['selected']           = 1;

					// >>> Map normalized breakup into the room row (prevents zeros)
					if (!empty($pick['breakup']) && is_array($pick['breakup'])) {
						$bk = $pick['breakup'];
						if (isset($bk['grand_total']))         $room['price_total']           = (float)$bk['grand_total'];
						if (isset($bk['room_base']))           $room['total_room_cost']       = (float)$bk['room_base'];
						if (isset($bk['room_tax']))            $room['total_room_gst_amount'] = (float)$bk['room_tax'];
						// add other columns if your schema has them:
						if (isset($bk['extra_total']))         $room['total_extras_amount']   = (float)$bk['extra_total'];
						if (isset($bk['meal_total']))          $room['total_meal_amount']     = (float)$bk['meal_total'];
						if (isset($bk['child_total']))         $room['total_child_amount']    = (float)$bk['child_total'];
					}

					insert_room_details($pdo, $room, $planId);
					$summary['inserted_room_rows']++;

					// VENDOR ATTEMPT LOGS
					foreach (($traces[$d][$g]['candidates'] ?? []) as $cand) {
						foreach (($cand['attempts'] ?? []) as $a) {
							$logRow = [
								'itinerary_plan_id'    => $planId,
								'itinerary_route_date' => $d,
								'group_type'           => $g,
								'hotel_id'             => (int)$cand['hotel_id'],
								'vendor'               => (string)($a['vendor'] ?? ''),
								'picked'               => ((int)$cand['hotel_id'] === (int)$pick['hotel_id']) && (($a['vendor'] ?? '') === ($pick['vendor'] ?? '')) ? 1 : 0,
								'price'                => isset($a['price']) ? (float)$a['price'] : null,
								'currency'             => $a['currency'] ?? null,
								'request_json'         => !empty($a['request'])  ? json_encode($a['request'],  JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
								'response_json'        => !empty($a['response']) ? json_encode($a['response'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
								'note'                 => $a['note'] ?? null,
							];
							insert_api_log($pdo, $logRow);
							$summary['logs']++;
						}
					}
				} else {
					// UNSELECTED — details placeholder
					$details = build_details_row_unselected($d, normalize_group_key($g), $catId, $city);
					$details['itinerary_plan_id']  = $planId;
					$details['itinerary_route_id'] = $routeIdForDateGroup;
					$details['hotel_source']       = null;

					$detailsId = insert_hotel_details($pdo, $details, $planId); // <-- capture id (changed)
					$summary['inserted_details']++;

					$room = build_room_unselected_row(
						$plan,
						$d,
						normalize_group_key($g),
						$detailsId,
						$pick,
						(int)$pick['hotel_id'],
						(float)$pick['price']
					);
					// UNSELECTED — insert a room row as well (selected = 0)
					$room['room_type_id']       = (int)($pick['room_type_id'] ?? 0);
					$room['room_id']            = (int)($pick['room_id'] ?? 0);
					$room['itinerary_route_id'] = $routeIdForDateGroup;
					// Mark explicitly as selected (if your insert helper respects this)
					$room['selected']           = 1;

					insert_room_details($pdo, $room, $planId);
					$summary['inserted_room_rows']++;

					// VENDOR ATTEMPT LOGS (still store)
					foreach (($traces[$d][$g]['candidates'] ?? []) as $cand) {
						foreach (($cand['attempts'] ?? []) as $a) {
							$logRow = [
								'itinerary_plan_id'    => $planId,
								'itinerary_route_date' => $d,
								'group_type'           => $g,
								'hotel_id'             => (int)$cand['hotel_id'],
								'vendor'               => (string)($a['vendor'] ?? ''),
								'picked'               => 0,
								'price'                => isset($a['price']) ? (float)$a['price'] : null,
								'currency'             => $a['currency'] ?? null,
								'request_json'         => !empty($a['request'])  ? json_encode($a['request'],  JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
								'response_json'        => !empty($a['response']) ? json_encode($a['response'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
								'note'                 => $a['note'] ?? ($pick['reason'] ?? null),
							];
							insert_api_log($pdo, $logRow);
							$summary['logs']++;
						}
					}
				}
			}
		}
		$pdo->commit();
	} catch (Throwable $e) {
		if ($pdo->inTransaction()) $pdo->rollBack();
		throw $e;
	}
	return $summary;
}

// helper: first route_id for this plan+date (fallback for unselected or missing candRow)
function first_route_id_for_date(int $planId, string $d): ?int
{
	$row = dbq(
		"SELECT IRD.itinerary_route_ID
         FROM dvi_itinerary_route_details IRD
         WHERE IRD.deleted='0' AND IRD.status='1'
           AND IRD.itinerary_plan_ID=:pid AND IRD.itinerary_route_date=:d
         ORDER BY IRD.itinerary_route_ID ASC
         LIMIT 1",
		[':pid' => $planId, ':d' => $d]
	)->fetch(PDO::FETCH_NUM);
	return $row ? (int)$row[0] : null;
}

if (!function_exists('pick_first')) {
	function pick_first(array $a, array $keys, $fallback = null)
	{
		foreach ($keys as $k) if (array_key_exists($k, $a) && $a[$k] !== null) return $a[$k];
		return $fallback;
	}
}


function persist_picks_with_retry(int $planId, array $rpt): array
{
	$pdo = pdo();
	$pdo->exec("SET SESSION innodb_lock_wait_timeout = 5");
	$maxRetries = 3;
	for ($i = 0; $i < $maxRetries; $i++) {
		try {
			return persist_picks($planId, $rpt);
		} catch (PDOException $e) {
			$code = (int)($e->errorInfo[1] ?? 0);
			$sqlstate = (string)($e->errorInfo[0] ?? '');
			if ($code === 1205 || $code === 1213 || $sqlstate === '40001') {
				usleep(100000 * ($i + 1)); // backoff
				continue;
			}
			throw $e;
		}
	}
	// final attempt
	return persist_picks($planId, $rpt);
}

function vendor_to_source(?string $v): ?string
{
	if ($v === null || $v === '') return null;
	$v = strtoupper(trim($v));
	// normalize common variants
	if (in_array($v, ['HOBSE', 'HOBSE_API', 'HBS'])) return 'HOBSE';
	if (in_array($v, ['TBO', 'TRAVELBOUTIQUE', 'TBOH'])) return 'TBO';
	if (in_array($v, ['DVI', 'INTERNAL', 'MANUAL'])) return 'DVI';
	return 'UNKNOWN'; // keeps you future-proof without failing inserts
}

/**
 * Returns a DB-ready breakup:
 * room_base, room_tax, extra_base, extra_tax, childwb_base, childwb_tax, childnb_base, childnb_tax,
 * meal_base, meal_tax, room_total, extra_total, child_total, meal_total, grand_total
 */
function normalize_vendor_breakup_for_db(array $pick): array
{
	$vendor = strtoupper((string)($pick['vendor'] ?? ''));
	// Initialize all buckets
	$bk = [
		'room_base' => 0.0,
		'room_tax' => 0.0,
		'extra_base' => 0.0,
		'extra_tax' => 0.0,
		'childwb_base' => 0.0,
		'childwb_tax' => 0.0,   // child with bed
		'childnb_base' => 0.0,
		'childnb_tax' => 0.0,   // child no bed
		'meal_base' => 0.0,
		'meal_tax' => 0.0,
	];

	if ($vendor === 'HOBSE') {
		$room  = (float)($pick['roomCost']         ?? 0.0);
		$extra = (float)($pick['extraBedCost']     ?? 0.0);
		$tax   = (float)($pick['taxes']            ?? 0.0);
		$total = (float)($pick['totalCostWithTax'] ?? $pick['price'] ?? 0.0);
		$baseT = $room + $extra;

		if ($tax > 0 && $baseT > 0) {
			$bk['room_tax']  = $tax * ($room / $baseT);
			$bk['extra_tax'] = $tax * ($extra / $baseT);
		}
		$bk['room_base']  = $room;
		$bk['extra_base'] = $extra;

		$room_total  = $bk['room_base']  + $bk['room_tax'];
		$extra_total = $bk['extra_base'] + $bk['extra_tax'];
		$grand_total = $total ?: ($room_total + $extra_total);

		return $bk + [
			'room_total'  => $room_total,
			'extra_total' => $extra_total,
			'child_total' => 0.0,
			'meal_total'  => 0.0,
			'grand_total' => $grand_total,
		];
	}

	if ($vendor === 'TBO') {
		$fare = (float)($pick['totalFare'] ?? $pick['price'] ?? 0.0); // tax-incl
		$tax  = (float)($pick['totalTax']  ?? 0.0);

		$sumBase = 0.0;
		if (!empty($pick['dayRates']) && is_array($pick['dayRates'])) {
			foreach ($pick['dayRates'] as $day) {
				if (is_array($day)) {
					foreach ($day as $dr) {
						if (isset($dr['BasePrice'])) $sumBase += (float)$dr['BasePrice'];
					}
				}
			}
		}
		if ($sumBase > 0) {
			$bk['room_base'] = $sumBase;
			$bk['room_tax']  = $tax;
		} else {
			$bk['room_base'] = max(0.0, $fare - $tax);
			$bk['room_tax']  = $tax;
		}

		return $bk + [
			'room_total'  => $bk['room_base'] + $bk['room_tax'],
			'extra_total' => 0.0,
			'child_total' => 0.0,
			'meal_total'  => 0.0,
			'grand_total' => $fare ?: ($bk['room_base'] + $bk['room_tax']),
		];
	}

	if ($vendor === 'DVI') {
		$d = $pick['breakup'] ?? [];
		// initialize
		$bk = [
			'room_base' => (float)($d['room_base'] ?? 0.0),
			'room_tax'  => (float)($d['room_tax']  ?? 0.0),
			'extra_base' => (float)($d['extra_base'] ?? 0.0),
			'extra_tax' => (float)($d['extra_tax'] ?? 0.0),
			'childwb_base' => (float)($d['childwb_base'] ?? 0.0),
			'childwb_tax'  => (float)($d['childwb_tax']  ?? 0.0),
			'childnb_base' => (float)($d['childnb_base'] ?? 0.0),
			'childnb_tax'  => (float)($d['childnb_tax']  ?? 0.0),
			'meal_base'    => (float)($d['meal_base']    ?? 0.0),
			'meal_tax'     => (float)($d['meal_tax']     ?? 0.0),
		];

		// Totals coming from DVI (may be zeros)
		$room_total  = (float)($d['room_total']  ?? 0.0);
		$extra_total = (float)($d['extra_total'] ?? 0.0);
		$child_total = (float)($d['child_total'] ?? 0.0);
		$meal_total  = (float)($d['meal_total']  ?? 0.0);
		$grand_total = (float)($d['grand_total'] ?? (float)($pick['price'] ?? 0.0));

		// If everything is zero but we do have a total, derive base/tax
		$allZero = (
			$bk['room_base'] === 0.0 && $bk['room_tax'] === 0.0 &&
			$bk['extra_base'] === 0.0 && $bk['extra_tax'] === 0.0 &&
			$bk['childwb_base'] === 0.0 && $bk['childwb_tax'] === 0.0 &&
			$bk['childnb_base'] === 0.0 && $bk['childnb_tax'] === 0.0 &&
			$bk['meal_base'] === 0.0 && $bk['meal_tax'] === 0.0 &&
			$room_total === 0.0 && $extra_total === 0.0 && $child_total === 0.0 && $meal_total === 0.0
		);

		if ($allZero && $grand_total > 0) {
			// Try to read a rate if present, else pick a sensible default (adjust if you have slabs)
			$ratePct = null;
			// look into $pick['rate'] if you carry it along
			if (!empty($pick['rate'])) {
				$rate = $pick['rate'];
				$ratePct = (float)($rate['gst_rate'] ?? $rate['tax_rate'] ?? 0.0);
			}
			if ($ratePct === null || $ratePct < 0) $ratePct = 0.0;     // fallback if unknown
			// Example default if you know your DVI prices include 12% GST typically:
			// if ($ratePct === 0.0) $ratePct = 12.0;

			$taxFrac = $ratePct > 0 ? ($ratePct / 100.0) : 0.0;

			if ($taxFrac > 0) {
				$bk['room_base'] = round($grand_total / (1.0 + $taxFrac), 2);
				$bk['room_tax']  = round($grand_total - $bk['room_base'], 2);
			} else {
				// No rate available: put everything as base, tax = 0
				$bk['room_base'] = $grand_total;
				$bk['room_tax']  = 0.0;
			}

			$room_total  = $bk['room_base'] + $bk['room_tax'];
			$extra_total = 0.0;
			$child_total = 0.0;
			$meal_total  = 0.0;
		}

		if ($grand_total <= 0.0) {
			$grand_total = $room_total + $extra_total + $child_total + $meal_total;
		}

		return $bk + compact('room_total', 'extra_total', 'child_total', 'meal_total', 'grand_total');
	}

	// fallback block unchanged...
	$price = (float)($pick['price'] ?? 0.0);
	return [
		'room_base' => 0.0,
		'room_tax' => 0.0,
		'extra_base' => 0.0,
		'extra_tax' => 0.0,
		'childwb_base' => 0.0,
		'childwb_tax' => 0.0,
		'childnb_base' => 0.0,
		'childnb_tax' => 0.0,
		'meal_base' => 0.0,
		'meal_tax' => 0.0,
		'room_total' => $price,
		'extra_total' => 0.0,
		'child_total' => 0.0,
		'meal_total' => 0.0,
		'grand_total' => $price,
	];

	/* if ($vendor === 'DVI') {
		// The pick carries a DVI breakup we’ll attach below from dvi_compute_one_night_total()
		$d = $pick['breakup'] ?? [];
		foreach ($bk as $k => $_) $bk[$k] = (float)($d[$k] ?? 0.0);

		$room_total  = $bk['room_base']  + $bk['room_tax'];
		$extra_total = $bk['extra_base'] + $bk['extra_tax'];
		$child_total = $bk['childwb_base'] + $bk['childwb_tax'] + $bk['childnb_base'] + $bk['childnb_tax'];
		$meal_total  = $bk['meal_base']  + $bk['meal_tax'];
		$grand_total = (float)($d['grand_total'] ?? ($room_total + $extra_total + $child_total + $meal_total));

		return $bk + compact('room_total', 'extra_total', 'child_total', 'meal_total', 'grand_total');
	}

	// Fallback
	$price = (float)($pick['price'] ?? 0.0);
	return $bk + [
		'room_total'  => $price,
		'extra_total' => 0.0,
		'child_total' => 0.0,
		'meal_total'  => 0.0,
		'grand_total' => $price,
	]; */
}

/* ---------------- Config ---------------- */
// Set to false in prod if you want to trim paxRooms/plan in logs
const DEBUG_FULL_DVI = true;
const DEFAULT_RADIUS_KM         = 10.0;
const SHOW_PER_GROUP            = 25;    // initial rows shown in tables
const MAX_TRIES_PER_GROUP       = 10;   // safety cap on candidates per group
const DEBUG_VENDOR_API          = true;
const CANDIDATE_LIMIT_PER_GROUP = 10;    // was 120
const HARD_STOP_SECONDS         = 300;  // was 55
const HARD_STOP_SECONDS_DEBUG   = 300;  // was 40

/* Simple file cache for vendor responses (no Redis required) */
const VENDOR_CACHE_ENABLED      = false;
const VENDOR_CACHE_TTL_SECONDS  = 900;   // 15 minutes
const VENDOR_CACHE_DIR          = __DIR__ . '/.vendor_cache'; // ensure writable

@ini_set('max_execution_time', '300');
@set_time_limit(300);
@ini_set('default_socket_timeout', '5'); // sockets won't hang

/* ---------------- PDO helpers ---------------- */
function pdo(): PDO
{
	static $pdo = null;
	if ($pdo) return $pdo;
	$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
	$pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [
		PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		PDO::ATTR_EMULATE_PREPARES   => true, // tolerate repeated named params
		PDO::ATTR_PERSISTENT         => true, // keep alive for perf
	]);
	try {
		$pdo->exec("SET SESSION MAX_EXECUTION_TIME=300");
	} catch (Throwable $e) {
	}
	return $pdo;
}

function dbq(string $sql, array $params = []): PDOStatement
{
	$st = pdo()->prepare($sql);
	$st->execute($params);
	return $st;
}

/* ---------------- Small utils ---------------- */
function h($s)
{
	return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
function n2($x)
{
	return number_format((float)$x, 2);
}

function clip_debug($data, int $maxBytes = 120000)
{
	$json = json_encode($data, JSON_UNESCAPED_SLASHES);
	if ($json === false) return $data;
	if (strlen($json) <= $maxBytes) return $data;
	$head = substr($json, 0, (int)($maxBytes * 0.6));
	$tail = substr($json, -(int)($maxBytes * 0.3));
	return [
		'_notice' => "Clipped for debug (" . strlen($json) . " bytes > {$maxBytes})",
		'_head'   => json_decode($head, true),
		'_tail'   => json_decode($tail, true),
	];
}

function time_left(): float
{
	$deadline = $GLOBALS['__deadline'] ?? 0.0;
	return max(0.0, $deadline - microtime(true));
}

/* replace named params with literal values for display-only (phpMyAdmin copy) */
function sql_for_display(string $sql, array $params): string
{
	$out = $sql;
	uksort($params, fn($a, $b) => strlen($b) <=> strlen($a));
	foreach ($params as $k => $v) {
		$ph = $k[0] === ':' ? $k : (':' . $k);
		if (is_numeric($v))       $rep = (string)$v;
		elseif ($v === null)      $rep = 'NULL';
		else                      $rep = "'" . str_replace(["\\", "'"], ["\\\\", "\\'"], (string)$v) . "'";
		$out = str_replace($ph, $rep, $out);
	}
	return $out;
}

/**
 * Build a full attempt log node for DVI so persist_picks() can store request/response JSON verbatim.
 * $dvi is the return from dvi_compute_one_night_total(...)
 */
function build_dvi_attempt_log(
	int $hotelId,
	string $from,
	string $to,
	array $paxRooms,
	array $plan,
	array $dvi
): array {
	$req = [
		'hotel_id'  => $hotelId,
		'from'      => $from,
		'to'        => $to,
		'plan_id'   => (int)($plan['itinerary_plan_ID'] ?? 0),
	];
	if (DEBUG_FULL_DVI) {
		$req['paxRooms'] = $paxRooms;       // include detailed rooming
		// add whatever else helps you debug:
		$req['meal_plan'] = [
			'breakfast' => (int)($plan['meal_plan_breakfast'] ?? 0),
			'lunch'     => (int)($plan['meal_plan_lunch'] ?? 0),
			'dinner'    => (int)($plan['meal_plan_dinner'] ?? 0),
		];
	}

	$resp = [
		'ok'       => (bool)($dvi['ok'] ?? false),
		'price'    => $dvi['price']    ?? null,
		'currency' => $dvi['currency'] ?? null,
		'rate'     => $dvi['rate']     ?? null,   // keep whole rate if you have it
		'breakup'  => $dvi['breakup']  ?? null,   // full breakup (room/extra/child/meal/total...)
		'error'    => $dvi['error']    ?? null,
	];

	return [
		'vendor'    => 'DVI',
		'ok'        => (bool)($dvi['ok'] ?? false),
		'price'     => $dvi['price']    ?? null,
		'currency'  => $dvi['currency'] ?? null,
		'request'   => $req,    // <— FULL REQUEST will go to request_json
		'response'  => $resp,   // <— FULL RESPONSE will go to response_json
		'note'      => 'DVI pricebook',
	];
}

/* ---------------- Facilities WHERE (safe placeholders) ---------------- */
function build_facility_clause(array $facilities, string $alias = 'H', string $prefix = 'fac'): array
{
	$clause = '';
	$params = [];
	if ($facilities) {
		$checks = [];
		foreach ($facilities as $i => $f) {
			$ph = ':' . $prefix . $i;
			$checks[] = "JSON_CONTAINS(COALESCE(NULLIF($alias.hotel_facilities,''),'[]'), JSON_QUOTE($ph))";
			$params[$ph] = $f;
		}
		$clause = ' AND (' . implode(' AND ', $checks) . ') ';
	}
	return [$clause, $params];
}

/* ---------------- Plan + dates ---------------- */
function load_plan_and_dates(int $planId): array
{
	$plan = dbq("
        SELECT
          p.itinerary_plan_ID,
          p.no_of_nights,
          p.preferred_hotel_facilities,
          p.preferred_hotel_category,
          p.trip_start_date_and_time,
          p.meal_plan_breakfast,
          p.meal_plan_lunch,
          p.meal_plan_dinner,
          p.total_extra_bed,
          p.total_child_with_bed,
          p.total_child_without_bed,
          c.shortname
        FROM dvi_itinerary_plan_details p
        LEFT JOIN dvi_countries c ON c.id = p.nationality
        WHERE p.deleted='0' AND p.itinerary_plan_ID = :pid
        LIMIT 1
    ", [':pid' => $planId])->fetch();
	if (!$plan) return [null, [], null, 'IN'];

	$start    = date('Y-m-d', strtotime($plan['trip_start_date_and_time']));
	$checkout = date('Y-m-d', strtotime($start . ' +' . ((int)$plan['no_of_nights']) . ' day'));
	$nation   = $plan['shortname'] ?: 'IN';

	$dates = dbq("
        SELECT DISTINCT itinerary_route_date AS d
        FROM dvi_itinerary_route_details
        WHERE deleted='0' AND status='1'
          AND itinerary_plan_ID = :pid
          AND itinerary_route_date < :checkout
        ORDER BY d
    ", [':pid' => $planId, ':checkout' => $checkout])->fetchAll(PDO::FETCH_COLUMN);

	return [$plan, $dates, $checkout, $nation];
}

/* -------------- ONE QUERY per date (all 4 groups) -------------- */
function query_hotels_for_date_all_groups(
	int $planId,
	string $dateYmd,
	array $categoryIds,            // ['group1'=>cid2, 'group2'=>cid3, ...]
	float $radiusKm,
	string $facilityClause,
	array $facilityParams
): array {

	$sql = "WITH base AS (
  SELECT
    IRD.itinerary_route_date AS route_date,
    IRD.itinerary_route_ID   AS itinerary_route_id,
    SL.destination_location_city,
    SL.destination_location_lattitude,
    SL.destination_location_longitude,
    H.hotel_id, H.hotel_name,
    H.hotel_category   AS hotel_category_id,
    HC.hotel_category_title AS hotel_category,
    H.hotel_latitude, H.hotel_longitude, H.hotel_place,
    COALESCE(NULLIF(H.hotel_facilities,''),'[]') AS hotel_facilities,
    H.is_dvi_hotels, H.tbo_hotel_code, H.tbo_city_code, H.hobse_hotel_code,
    (6371 * ACOS(
      COS(RADIANS(SL.destination_location_lattitude)) *
      COS(RADIANS(H.hotel_latitude)) *
      COS(RADIANS(H.hotel_longitude) - RADIANS(SL.destination_location_longitude)) +
      SIN(RADIANS(SL.destination_location_lattitude)) *
      SIN(RADIANS(H.hotel_latitude))
    )) AS distance_in_km
  FROM dvi_itinerary_route_details IRD
  JOIN dvi_stored_locations SL ON SL.location_ID = IRD.location_id
  JOIN dvi_hotel H ON H.hotel_place = SL.destination_location_city
  LEFT JOIN dvi_hotel_category HC ON HC.hotel_category_id = H.hotel_category
  WHERE IRD.deleted='0' AND IRD.status='1'
    AND IRD.itinerary_plan_ID = :pid
    AND IRD.itinerary_route_date = :d
    AND H.status='1' AND H.deleted='0'
    AND H.hotel_latitude  BETWEEN SL.destination_location_lattitude  - (:R/111.045)
                             AND SL.destination_location_lattitude  + (:R/111.045)
    AND H.hotel_longitude BETWEEN SL.destination_location_longitude - (:R/(111.045 * GREATEST(COS(RADIANS(SL.destination_location_lattitude)), 0.0001)))
                             AND SL.destination_location_longitude + (:R/(111.045 * GREATEST(COS(RADIANS(SL.destination_location_lattitude)), 0.0001)))
    AND H.hotel_category IN (:c2,:c3,:c4,:c5)
	/* {$facilityClause} */
  HAVING distance_in_km <= :R
),
ranked AS (
  SELECT b.*,
         ROW_NUMBER() OVER (PARTITION BY b.hotel_category_id ORDER BY b.distance_in_km, b.hotel_id) AS rn
  FROM base b
)
SELECT * FROM ranked
WHERE rn <= :per_cid_limit
ORDER BY distance_in_km ASC, hotel_id ASC";
	$params = $facilityParams + [
		':pid' => $planId,
		':d'   => $dateYmd,
		':R'   => $radiusKm,
		':c2'  => (int)$categoryIds['group1'],
		':c3'  => (int)$categoryIds['group2'],
		':c4'  => (int)$categoryIds['group3'],
		':c5'  => (int)$categoryIds['group4'],
		':per_cid_limit' => CANDIDATE_LIMIT_PER_GROUP,  // <-- add this
	];


	$rows = dbq($sql, $params)->fetchAll();

	foreach ($rows as &$r) {
		$src = [];
		if (!empty($r['is_dvi_hotels']))    $src[] = 'DVI';
		if (!empty($r['hobse_hotel_code'])) $src[] = 'HOBSE';
		if (!empty($r['tbo_hotel_code']))   $src[] = 'TBO';
		$r['hotel_sources']  = implode(',', $src);
		$r['distance_in_km'] = (float)$r['distance_in_km'];
	}
	unset($r);

	// Split into 4 groups and hard-limit candidates per group
	/* $out = ['group1' => [], 'group2' => [], 'group3' => [], 'group4' => []];
    $caps = ['group1' => 0, 'group2' => 0, 'group3' => 0, 'group4' => 0];

    foreach ($rows as $r) {
        foreach (['group1', 'group2', 'group3', 'group4'] as $g) {
            if ((int)$r['hotel_category_id'] === (int)$categoryIds[$g]) {
                if ($caps[$g] < CANDIDATE_LIMIT_PER_GROUP) {
                    $out[$g][] = $r;
                    $caps[$g]++;
                }
                break;
            }
        }
    } */

	/* // Split into 4 groups and hard-limit candidates per group
	$out  = ['group1' => [], 'group2' => [], 'group3' => [], 'group4' => []];
	$caps = ['group1' => 0,  'group2' => 0,  'group3' => 0,  'group4' => 0];

	$groups = ['group1', 'group2', 'group3', 'group4'];

	// Desired category id per group (already follows your spec via resolve_group_categories)
	$wantCid = [
		'group1' => (int)$categoryIds['group1'],
		'group2' => (int)$categoryIds['group2'],
		'group3' => (int)$categoryIds['group3'],
		'group4' => (int)$categoryIds['group4'],
	];

	// Build a round-robin index per category id, preserving the group order defined by resolve_group_categories
	$cidToGroups = [];   // cid => ['groupX', 'groupY', ...] (may be 1..4 groups)
	foreach ($groups as $g) {
		$cid = $wantCid[$g];
		$cidToGroups[$cid][] = $g;
	}
	$cidPtr = [];        // cid => next index to use (for round-robin)
	foreach ($cidToGroups as $cid => $arr) $cidPtr[$cid] = 0;

	// Iterate rows in distance order and round-robin them into the groups that want that cid
	foreach ($rows as $r) {
		$cid = (int)$r['hotel_category_id'];
		if (!isset($cidToGroups[$cid])) continue;  // row category not requested by any group

		$bucket = $cidToGroups[$cid];              // groups that want this cid in desired order
		$count  = count($bucket);
		if ($count === 0) continue;

		// Try up to 'count' times to find a group with capacity for this cid
		$tries = 0;
		$idx   = $cidPtr[$cid] % $count;
		while ($tries < $count) {
			$g = $bucket[$idx];
			if ($caps[$g] < CANDIDATE_LIMIT_PER_GROUP) {
				$out[$g][] = $r;
				$caps[$g]++;
				// advance RR pointer so the next hotel of this cid goes to the next group that wants it
				$cidPtr[$cid] = ($idx + 1) % $count;
				break;
			}
			// move to next group that wants this cid
			$idx   = ($idx + 1) % $count;
			$tries++;
		}
		// If all those groups are full, we just skip this row
	} */

	// -------- FAST & FAIR BUCKETING --------
	$out  = ['group1' => [], 'group2' => [], 'group3' => [], 'group4' => []];
	$caps = ['group1' => 0,  'group2' => 0,  'group3' => 0,  'group4' => 0];
	$CAP  = CANDIDATE_LIMIT_PER_GROUP;

	$groups  = ['group1', 'group2', 'group3', 'group4'];
	$wantCid = [
		'group1' => (int)$categoryIds['group1'],
		'group2' => (int)$categoryIds['group2'],
		'group3' => (int)$categoryIds['group3'],
		'group4' => (int)$categoryIds['group4'],
	];

	/* 1) Which groups want each category id? (keeps your resolve_group_categories order) */
	$cidToGroups = [];
	foreach ($groups as $g) {
		$cidToGroups[$wantCid[$g]][] = $g;
	}

	/* 2) Bucket hotels by category (single pass over rows) */
	$byCid = [];
	foreach ($rows as $r) {
		$cid = (int)$r['hotel_category_id'];
		if (isset($cidToGroups[$cid])) {          // only keep requested categories
			$byCid[$cid][] = $r;
		}
	}

	/* 3) For each category, fairly distribute to the groups that want it — fast round-robin
      with early stop once all target groups hit their per-group cap. */
	foreach ($cidToGroups as $cid => $targetGroups) {
		if (empty($byCid[$cid])) continue;

		// remaining capacity per target group
		$need = [];
		$totalNeed = 0;
		foreach ($targetGroups as $g) {
			$remain = max(0, $CAP - $caps[$g]);
			$need[$g] = $remain;
			$totalNeed += $remain;
		}
		if ($totalNeed === 0) continue;

		// we only need at most $totalNeed rows from this category
		$list = $byCid[$cid];
		if (count($list) > $totalNeed) {
			$list = array_slice($list, 0, $totalNeed);
		}

		// fast, cache lengths
		$tg = $targetGroups;
		$tgN = count($tg);
		$rr  = 0; // round-robin pointer

		foreach ($list as $r) {
			// find next group with remaining capacity (max tgN steps)
			$tries = 0;
			while ($tries < $tgN) {
				$g = $tg[$rr];
				if ($need[$g] > 0) {
					$out[$g][] = $r;
					$caps[$g]++;
					$need[$g]--;
					$rr = ($rr + 1) % $tgN;
					break;
				}
				$rr = ($rr + 1) % $tgN;
				$tries++;
			}

			// optional early exit if all filled
			if (($need[$tg[0]] ?? 0) + ($need[$tg[1]] ?? 0) + ($need[$tg[2]] ?? 0) + ($need[$tg[3]] ?? 0) === 0) {
				break;
			}
		}
	}
	// -------- END FAST & FAIR BUCKETING --------

	return $out;
}

/* ---------------- File cache helpers ---------------- */
function vendor_cache_path(string $key): string
{
	if (!is_dir(VENDOR_CACHE_DIR)) @mkdir(VENDOR_CACHE_DIR, 0775, true);
	return VENDOR_CACHE_DIR . '/' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $key) . '.json';
}

function vendor_cache_get(string $key)
{
	if (!VENDOR_CACHE_ENABLED) return null;
	$f = vendor_cache_path($key);
	if (!is_file($f)) return null;
	$age = time() - filemtime($f);
	if ($age > VENDOR_CACHE_TTL_SECONDS) return null;
	$raw = file_get_contents($f);
	if ($raw === false) return null;
	return json_decode($raw, true);
}
function vendor_cache_set(string $key, array $val): void
{
	if (!VENDOR_CACHE_ENABLED) return;
	$f = vendor_cache_path($key);
	@file_put_contents($f, json_encode($val, JSON_UNESCAPED_SLASHES));
}
function vendor_cache_key($vendor, $hotelCode, $from, $to, $pax, $rpc)
{
	return 'v1-' . $vendor . '-' . md5(json_encode([$hotelCode, $from, $to, $pax, $rpc ?: '-']));
}

/* ---------------- Vendor result pickers (with cache wrappers) ---------------- */
if (!function_exists('hobse_pick_price')) {
	function hobse_pick_price(array $resp, ?string $mustRatePlanCode = null): array
	{
		$root = $resp['data']['hobse']['response'] ?? ($resp['hobse']['response'] ?? null);
		if (!$root || !is_array($root)) {
			return [
				'ok' => false,
				'price' => null,
				'currency' => 'INR',
				'meta' => ['room_type_id' => 0, 'room_id' => 0, 'rate_plan_code' => null]
			];
		}
		if (isset($root['data']['msg']) && stripos((string)$root['data']['msg'], 'no record') !== false) {
			return [
				'ok' => false,
				'price' => null,
				'currency' => 'INR',
				'meta' => ['room_type_id' => 0, 'room_id' => 0, 'rate_plan_code' => null]
			];
		}

		$data   = $root['data'] ?? null;
		$hotels = [];
		if (is_array($data)) {
			if (isset($data['roomOptions'])) $hotels = [$data];
			elseif (array_is_list($data))     $hotels = $data;
		}

		$bestTotalWithTax = null;
		$bestCcy = 'INR';
		$bestMeta = ['room_type_id' => 0, 'room_id' => 0, 'rate_plan_code' => null];

		$bestRoomCost = 0.0;
		$bestExtraBedCost = 0.0;
		$bestTotalCost = 0.0;
		$bestTaxes = 0.0;
		$bestTotalCostWithTax = 0.0;

		$needle = $mustRatePlanCode ? strtoupper(trim($mustRatePlanCode)) : null;

		foreach ($hotels as $h) {
			if (!empty($h['currencyCode'])) $bestCcy = (string)$h['currencyCode'];

			$optList = $h['roomOptions'] ?? [];
			if (!is_array($optList)) continue;

			foreach ($optList as $opt) {
				$optRpc  = hobse_rateplan_code_from_node(is_array($opt) ? $opt : []);
				$optRpcU = $optRpc ? strtoupper($optRpc) : null;

				$rates = $opt['ratesData'] ?? [];
				if (!is_array($rates)) continue;

				foreach ($rates as $rate) {
					$rateRpc  = hobse_rateplan_code_from_node(is_array($rate) ? $rate : []);
					$rateRpcU = $rateRpc ? strtoupper($rateRpc) : null;

					if ($needle && !($optRpcU === $needle || $rateRpcU === $needle)) continue;

					$roomCost         = isset($rate['roomCost'])         ? (float)$rate['roomCost']         : 0.0;
					$extraBedCost     = isset($rate['extraBedCost'])     ? (float)$rate['extraBedCost']     : 0.0;
					$totalCost        = isset($rate['totalCost'])        ? (float)$rate['totalCost']        : 0.0;
					$taxes            = isset($rate['taxes'])            ? (float)$rate['taxes']            : 0.0;
					$totalCostWithTax = isset($rate['totalCostWithTax']) ? (float)$rate['totalCostWithTax'] : 0.0;

					if ($totalCostWithTax <= 0.0 && $totalCost > 0.0 && $taxes >= 0.0) {
						$totalCostWithTax = $totalCost + $taxes;
					}
					if ($totalCost <= 0.0 && $roomCost > 0.0) {
						$totalCost = $roomCost + $extraBedCost;
					}

					$pickKey = $totalCostWithTax > 0 ? $totalCostWithTax : ($totalCost > 0 ? $totalCost : null);
					if ($pickKey === null) continue;

					if ($bestTotalWithTax === null || $pickKey < $bestTotalWithTax) {
						$bestTotalWithTax   = $pickKey;
						$bestRoomCost       = $roomCost;
						$bestExtraBedCost   = $extraBedCost;
						$bestTotalCost      = $totalCost;
						$bestTaxes          = $taxes;
						$bestTotalCostWithTax = $totalCostWithTax;
						$bestMeta = [
							'room_type_id'   => (int) pick_first($opt,  ['roomTypeId', 'roomtypeid', 'roomTypeCode']),
							'room_id'        => (int) pick_first($rate, ['roomId', 'roomid', 'optionId', 'roomCode']),
							'rate_plan_code' => $rateRpc ?: $optRpc,
						];
					}
				}
			}
		}

		return [
			'ok'       => ($bestTotalWithTax !== null),
			'price'    => $bestTotalWithTax,
			'currency' => $bestCcy,
			'meta'     => $bestMeta,
			// separate variables
			'roomCost'         => $bestRoomCost,
			'extraBedCost'     => $bestExtraBedCost,
			'totalCost'        => $bestTotalCost,
			'taxes'            => $bestTaxes,
			'totalCostWithTax' => $bestTotalCostWithTax
		];
	}
}

if (!function_exists('tbo_pick_price')) {
	function tbo_pick_price(array $resp): array
	{
		$root = $resp['data'] ?? $resp;

		// Treat Status Code 201 (or missing HotelResult) as not-ok
		if ((isset($root['Status']['Code']) && (int)$root['Status']['Code'] === 201) || empty($root['HotelResult'])) {
			return ['ok' => false, 'price' => null, 'currency' => 'INR'];
		}

		$min       = null;
		$currency  = 'INR';
		$bestRoom  = []; // will carry separate variables

		if (!empty($root['HotelResult']) && is_array($root['HotelResult'])) {
			foreach ($root['HotelResult'] as $h) {
				if (!empty($h['Currency'])) $currency = (string)$h['Currency'];
				if (empty($h['Rooms']) || !is_array($h['Rooms'])) continue;

				foreach ($h['Rooms'] as $room) {
					$price     = null;
					$dayRates  = $room['DayRates'] ?? [];
					$totalFare = isset($room['TotalFare']) ? (float)$room['TotalFare'] : null;
					$totalTax  = isset($room['TotalTax'])  ? (float)$room['TotalTax']  : null;

					if ($totalFare !== null) {
						$price = $totalFare; // TBO TotalFare includes tax (vendor-dependent, but typical)
					} elseif (!empty($dayRates)) {
						$sum = 0.0;
						foreach ($dayRates as $day) {
							if (is_array($day)) {
								foreach ($day as $dr) {
									if (isset($dr['BasePrice'])) $sum += (float)$dr['BasePrice'];
								}
							}
						}
						if ($sum > 0) $price = $sum;
					}

					if ($price !== null && ($min === null || $price < $min)) {
						$min = $price;
						$bestRoom = [
							// separate variables you asked for:
							'DayRates'   => $dayRates,
							'TotalFare'  => $totalFare,
							'TotalTax'   => $totalTax,
							// a bit more context (handy for downstream):
							'RoomName'    => $room['Name'][0]   ?? '',
							'BookingCode' => $room['BookingCode'] ?? '',
							'MealType'    => $room['MealType']    ?? null,
							'IsRefundable' => $room['IsRefundable'] ?? null,
						];
					}
				}
			}
		}

		return [
			'ok'        => ($min !== null),
			'price'     => $min,
			'currency'  => $currency,
			'details'   => $bestRoom,   // <- contains DayRates, TotalFare, TotalTax
		];
	}
}

/* --------- Cached wrappers used inside check_hotel_one_night --------- */
function hobse_try_cached(array $row, string $from, string $to, array $roomsForHobse, ?string $rpc, bool $debug): array
{
	$key = vendor_cache_key('HOBSE', (string)($row['hobse_hotel_code'] ?? ''), $from, $to, $roomsForHobse, $rpc);
	if ($c = vendor_cache_get($key)) return $c + ['_cached' => true];

	$payload = hobse_build_room_tariff_payload($row, $from, $to, $roomsForHobse, null, null, null);
	$resp    = callHobseApi(HOBSE_API_BASEPATH . '/GetAvailableRoomTariff', $payload);
	$pick    = hobse_pick_price($resp, $rpc);

	$attempt = [
		'vendor'           => 'HOBSE',
		'ok'               => $pick['ok'],
		'price'            => $pick['price'],
		'currency'         => $pick['currency'] ?? 'INR',
		'meta'             => $pick['meta'] ?? ['room_type_id' => 0, 'room_id' => 0],
		// expose the separate variables already computed by hobse_pick_price:
		'roomCost'         => $pick['roomCost']         ?? null,
		'extraBedCost'     => $pick['extraBedCost']     ?? null,
		'totalCost'        => $pick['totalCost']        ?? null,
		'taxes'            => $pick['taxes']            ?? null,
		'totalCostWithTax' => $pick['totalCostWithTax'] ?? null,

		'request'          => $payload ? clip_debug($payload) : null,
		'response'         => $resp ? clip_debug($resp)    : null,
		'note'             => $rpc ? ('filtered by rate_plan_code=' . $rpc) : 'no rate plan filter',
	];

	vendor_cache_set($key, $attempt);
	return $attempt + ['_cached' => false];
}


function tbo_try_cached(array $row, string $from, string $to, array $paxRooms, string $nationality, bool $debug): array
{
	$key = vendor_cache_key('TBO', (string)($row['tbo_hotel_code'] ?? ''), $from, $to, $paxRooms, null);
	if ($c = vendor_cache_get($key)) return $c + ['_cached' => true];

	$payload = tbo_build_search_payload($from, $to, [(string)$row['tbo_hotel_code']], $paxRooms, $nationality ?: 'IN', [], 23.0, true);
	$resp    = tbo_call_search($payload);
	$pick    = tbo_pick_price($resp);

	$attempt = [
		'vendor'     => 'TBO',
		'ok'         => $pick['ok'],
		'price'      => $pick['price'],
		'currency'   => $pick['currency'] ?? 'INR',
		// expose the separate variables + a bit more context if present:
		'dayRates'   => $pick['details']['DayRates']   ?? null,
		'totalFare'  => $pick['details']['TotalFare']  ?? null,
		'totalTax'   => $pick['details']['TotalTax']   ?? null,
		'bookingCode' => $pick['details']['BookingCode'] ?? null,
		'roomName'   => $pick['details']['RoomName']   ?? null,
		'mealType'   => $pick['details']['MealType']   ?? null,
		'refundable' => $pick['details']['IsRefundable'] ?? null,

		'request'    => $payload ? clip_debug($payload) : null,
		'response'   => $resp ? clip_debug($resp) : null,
	];

	vendor_cache_set($key, $attempt);
	return $attempt + ['_cached' => false];
}

/* ---------------- Vendor checker (one night) ---------------- */
/* function check_hotel_one_night(array $row, string $from, string $to, array $roomsForHobse, array $paxRooms, string $nationality, array $plan, bool $debug = false): array
{
	$attempts = [];

	$deadline = $GLOBALS['__deadline'] ?? 0.0;
	$tooLate = function () use ($deadline) {
		return ($deadline > 0.0) && (microtime(true) >= $deadline);
	};

	// HOBSE
	if (!empty($row['hobse_hotel_code'])) {
		try {
			$rpc = hobse_get_meal_rate_plan_code_from_plan((int)$row['hotel_id'], $row['hobse_hotel_code'] ?? null, $plan);
			$a   = hobse_try_cached($row, $from, $to, $roomsForHobse, $rpc, $debug);
			$attempts[] = $a;

			if (!empty($a['ok'])) {
				$meta = $a['meta'] ?? ['room_type_id' => 0, 'room_id' => 0];

				$breakup = normalize_vendor_breakup_for_db(['vendor' => 'HOBSE'] + $a);

				return [
					'ok'          => true,
					'vendor'      => 'HOBSE',
					'price'       => $a['price'],
					'currency'    => $a['currency'] ?? 'INR',
					'breakup'     => $breakup,    // <<—— expose normalized breakup in the pick
					'room_type_id' => (int)($meta['room_type_id'] ?? 0),
					'room_id'     => (int)($meta['room_id'] ?? 0),
					'attempts'    => $attempts,
					'request'     => $a['request'] ? ($a['request'] ?? null) : null,
					'response'    => $a['response'] ? ($a['response'] ?? null) : null,
				];
			}
		} catch (Throwable $e) {
			$attempts[] = ['vendor' => 'HOBSE', 'ok' => false, 'error' => $e->getMessage()];
		}
	}

	// TBO
	if (!empty($row['tbo_hotel_code'])) {
		try {
			$a    = tbo_try_cached($row, $from, $to, $paxRooms, $nationality, $debug);
			$attempts[] = $a;

			if (!empty($a['ok'])) {
				// BEFORE returning TBO → try DVI pricebook for the same night/hotel
				$hid = (int)$row['hotel_id'];
				$dvi = dvi_compute_one_night_total($hid, $from, $to, $paxRooms, $plan, $debug);
				$attempts[] = build_dvi_attempt_log($hid, $from, $to, $paxRooms, $plan, $dvi);
				$breakup = normalize_vendor_breakup_for_db(['vendor' => 'DVI', 'breakup' => $dvi['breakup'] ?? []]);

				if (!empty($dvi['ok'])) {
					$rate = $dvi['rate'] ?? [];
					return [
						'ok'          => true,
						'vendor'      => 'DVI', // selected under DVI
						'price'       => $dvi['price'],
						'currency'    => $dvi['currency'],
						'rate'        => $dvi['rate'] ?? null,
						'breakup'     => $breakup,    // <<—— expose normalized breakup in the pick
						'room_type_id' => (int)($rate['room_type_id'] ?? 0),
						'room_id'     => (int)($rate['room_id'] ?? 0),
						'attempts'    => $attempts,
					];
				}

				$breakup = normalize_vendor_breakup_for_db(['vendor' => 'TBO'] + $a);

				// Otherwise keep the TBO result
				return [
					'ok'          => true,
					'vendor'      => 'TBO',
					'price'       => $a['price'],
					'currency'    => $a['currency'] ?? 'INR',
					'breakup'     => $breakup,    // <<—— expose normalized breakup in the pick
					'room_type_id' => 0,
					'room_id'     => 0,
					'attempts'    => $attempts,
					'request'     => $a['request'] ? ($a['request'] ?? null) : null,
					'response'    => $a['response'] ? ($a['response'] ?? null) : null,
				];
			}
		} catch (Throwable $e) {
			$attempts[] = ['vendor' => 'TBO', 'ok' => false, 'error' => $e->getMessage()];
		}
	}

	// DVI
	try {
		$hid = (int)$row['hotel_id'];
		$dvi = dvi_compute_one_night_total($hid, $from, $to, $paxRooms, $plan, $debug);

		$attempts[] = build_dvi_attempt_log($hid, $from, $to, $paxRooms, $plan, $dvi);
		if (!empty($dvi['ok'])) {
			// Attach a vendor tag + breakup so the normalizer can read it
			$pick = [
				'vendor'   => 'DVI',
				'price'    => $dvi['price'],
				'currency' => $dvi['currency'],
				'rate'     => $dvi['rate'] ?? null,
				'breakup'  => $dvi['breakup'] ?? null, // <<—— carry breakup
			];

			// Normalize to DB buckets (optional but handy to keep one place of truth)
			$breakup = normalize_vendor_breakup_for_db(['vendor' => 'DVI', 'breakup' => $dvi['breakup'] ?? []]);

			return [
				'ok'          => true,
				'vendor'      => 'DVI',
				'price'       => $dvi['price'],
				'currency'    => $dvi['currency'],
				'rate'        => $dvi['rate'] ?? null,
				'breakup'     => $breakup,    // <<—— expose normalized breakup in the pick
				'room_type_id' => (int)($breakup['room_base'] > 0 ? ($row['room_type_id'] ?? 0) : 0),
				'room_id'     => (int)($row['room_id'] ?? 0),
				'attempts'    => $attempts,
			];
		}
	} catch (Throwable $e) {
		$attempts[] = ['vendor' => 'DVI', 'ok' => false, 'error' => $e->getMessage()];
	}

	if ($tooLate()) {
		$attempts[] = ['vendor' => 'TIME', 'ok' => false, 'error' => 'Deadline exceeded'];
	}

	return ['ok' => false, 'attempts' => $attempts];
} */

function check_hotel_one_night(
	array $row,
	string $from,
	string $to,
	array $roomsForHobse,
	array $paxRooms,
	string $nationality,
	array $plan,
	bool $debug = false
): array {
	$attempts = [];

	$deadline = $GLOBALS['__deadline'] ?? 0.0;
	$tooLate = function () use ($deadline) {
		return ($deadline > 0.0) && (microtime(true) >= $deadline);
	};

	// EARLY EXIT if we're out of time
	if ($tooLate()) {
		return ['ok' => false, 'attempts' => [['vendor' => 'TIME', 'ok' => false, 'error' => 'Deadline exceeded']]];
	}

	/* -------- 1) DVI FIRST (local/fast) -------- */
	try {
		$hid = (int)$row['hotel_id'];
		$dvi = dvi_compute_one_night_total($hid, $from, $to, $paxRooms, $plan, $debug);

		// keep a consistent attempt log shape
		$attempts[] = function_exists('build_dvi_attempt_log')
			? build_dvi_attempt_log($hid, $from, $to, $paxRooms, $plan, $dvi)
			: ($dvi['attempt'] ?? ['vendor' => 'DVI', 'ok' => (bool)($dvi['ok'] ?? false)]);

		if (!empty($dvi['ok'])) {
			$breakup = normalize_vendor_breakup_for_db(['vendor' => 'DVI', 'breakup' => $dvi['breakup'] ?? []]);
			$rate    = $dvi['rate'] ?? [];
			return [
				'ok'           => true,
				'vendor'       => 'DVI',
				'price'        => $dvi['price'],
				'currency'     => $dvi['currency'],
				'rate'         => $rate,
				'breakup'      => $breakup,
				'room_type_id' => (int)($rate['room_type_id'] ?? 0),
				'room_id'      => (int)($rate['room_id'] ?? 0),
				'attempts'     => $attempts,
			];
		}
	} catch (Throwable $e) {
		$attempts[] = ['vendor' => 'DVI', 'ok' => false, 'error' => $e->getMessage()];
	}

	if ($tooLate()) {
		$attempts[] = ['vendor' => 'TIME', 'ok' => false, 'error' => 'Deadline exceeded'];
		return ['ok' => false, 'attempts' => $attempts];
	}

	/* -------- 2) HOBSE -------- */
	if (!empty($row['hobse_hotel_code'])) {
		try {
			$rpc = hobse_get_meal_rate_plan_code_from_plan((int)$row['hotel_id'], $row['hobse_hotel_code'] ?? null, $plan);
			$a   = hobse_try_cached($row, $from, $to, $roomsForHobse, $rpc, $debug);
			$attempts[] = $a;

			if (!empty($a['ok'])) {
				$meta    = $a['meta'] ?? ['room_type_id' => 0, 'room_id' => 0];
				$breakup = normalize_vendor_breakup_for_db(['vendor' => 'HOBSE'] + $a);

				return [
					'ok'           => true,
					'vendor'       => 'HOBSE',
					'price'        => $a['price'],
					'currency'     => $a['currency'] ?? 'INR',
					'breakup'      => $breakup,
					'room_type_id' => (int)($meta['room_type_id'] ?? 0),
					'room_id'      => (int)($meta['room_id'] ?? 0),
					'attempts'     => $attempts,
					'request'      => $a['request'] ?? null,
					'response'     => $a['response'] ?? null,
				];
			}
		} catch (Throwable $e) {
			$attempts[] = ['vendor' => 'HOBSE', 'ok' => false, 'error' => $e->getMessage()];
		}
	}

	if ($tooLate()) {
		$attempts[] = ['vendor' => 'TIME', 'ok' => false, 'error' => 'Deadline exceeded'];
		return ['ok' => false, 'attempts' => $attempts];
	}

	/* -------- 3) TBO -------- */
	if (!empty($row['tbo_hotel_code'])) {
		try {
			$a = tbo_try_cached($row, $from, $to, $paxRooms, $nationality, $debug);
			$attempts[] = $a;

			if (!empty($a['ok'])) {
				// DVI re-check for pricebook advantage before accepting TBO
				$hid = (int)$row['hotel_id'];
				$dvi = dvi_compute_one_night_total($hid, $from, $to, $paxRooms, $plan, $debug);
				$attempts[] = function_exists('build_dvi_attempt_log')
					? build_dvi_attempt_log($hid, $from, $to, $paxRooms, $plan, $dvi)
					: ($dvi['attempt'] ?? ['vendor' => 'DVI', 'ok' => (bool)($dvi['ok'] ?? false)]);
				if (!empty($dvi['ok'])) {
					$rate    = $dvi['rate'] ?? [];
					$breakup = normalize_vendor_breakup_for_db(['vendor' => 'DVI', 'breakup' => $dvi['breakup'] ?? []]);
					return [
						'ok'           => true,
						'vendor'       => 'DVI',
						'price'        => $dvi['price'],
						'currency'     => $dvi['currency'],
						'rate'         => $rate,
						'breakup'      => $breakup,
						'room_type_id' => (int)($rate['room_type_id'] ?? 0),
						'room_id'      => (int)($rate['room_id'] ?? 0),
						'attempts'     => $attempts,
					];
				}

				// keep TBO
				$breakup = normalize_vendor_breakup_for_db(['vendor' => 'TBO'] + $a);
				return [
					'ok'           => true,
					'vendor'       => 'TBO',
					'price'        => $a['price'],
					'currency'     => $a['currency'] ?? 'INR',
					'breakup'      => $breakup,
					'room_type_id' => 0,
					'room_id'      => 0,
					'attempts'     => $attempts,
					'request'      => $a['request'] ?? null,
					'response'     => $a['response'] ?? null,
				];
			}
		} catch (Throwable $e) {
			$attempts[] = ['vendor' => 'TBO', 'ok' => false, 'error' => $e->getMessage()];
		}
	}

	if ($tooLate()) {
		$attempts[] = ['vendor' => 'TIME', 'ok' => false, 'error' => 'Deadline exceeded'];
	}
	return ['ok' => false, 'attempts' => $attempts];
}

/* function build_picks(int $planId, float $radiusKm, int $showPerGroup, bool $debugVendor): array
{
    $t0 = microtime(true);
    $budget = $debugVendor ? HARD_STOP_SECONDS_DEBUG : HARD_STOP_SECONDS;

    // Global absolute deadline visible to helpers
    $GLOBALS['__deadline'] = $t0 + $budget;

    [$plan, $dates, $checkout, $nation] = load_plan_and_dates($planId);
    if (!$plan) return ['plan' => null];

    $defaultMap = ['group1' => '2*', 'group2' => '3*', 'group3' => '4*', 'group4' => '5*'];
    [$groupTitles, $groupIds] = resolve_group_categories($plan, $defaultMap);

    // facilities
    $facArr = array_values(array_filter(array_map('trim', explode(',', (string)$plan['preferred_hotel_facilities']))));
    [$facilityClause, $facilityParams] = build_facility_clause($facArr, 'H', 'fac_');

    // build rooms for vendors
    $roomsBuilt    = buildRoomsForVendors($planId, ['tbo_default_child_age' => 7, 'tbo_count_infants_as_children' => true]);
    $roomsForHobse = $roomsBuilt['hobse'] ?? [];
    $paxRooms      = $roomsBuilt['tbo']   ?? [];

    // candidates per date (one query per date)
    $candidates = [];
    $today = date('Y-m-d');

    foreach ($dates as $d) {
        if ($d < $today) continue; // skip past dates entirely
        if (time_left() <= 0.0) break;

        $res = query_hotels_for_date_all_groups($planId, $d, $groupIds, $radiusKm, $facilityClause, $facilityParams);
        $candidates[$d] = $res;
    }

    if ($debugVendor) {
        error_log('Candidate counts: ' . json_encode(
            array_map(fn($byG) => array_map(fn($rows) => count($rows), $byG), $candidates),
            JSON_UNESCAPED_SLASHES
        ));
    }

    $picks = [];        // [$date][$group] = final pick or reason
    $traces = [];       // attempts per date/group
    $usedByDate = [];   // [$date][hotel_id] = true (avoid reuse across groups)
    $lastPickedByGroup = []; // remember last pick to keep same hotel on consecutive dates

    // iterate dates in order
    $prevDate = null;
    foreach ($dates as $d) {
        if ($d < $today) {
            // do not book past dates
            foreach (['group1', 'group2', 'group3', 'group4'] as $g) {
                $picks[$d][$g] = ['ok' => false, 'reason' => 'Date < today'];
            }
            $prevDate = $d;
            continue;
        }

        $usedByDate[$d] = [];
        $isConsecutive = ($prevDate && (strtotime($d) === strtotime($prevDate . ' +1 day')));

        foreach (['group1', 'group2', 'group3', 'group4'] as $g) {
            if (time_left() <= 0.0) {
                $traces[$d][$g] = ['candidates' => []];
                $picks[$d][$g] = ['ok' => false, 'reason' => 'Deadline exceeded'];
                continue;
            }

            $from = $d;
            $to   = date('Y-m-d', strtotime($d . ' +1 day'));

            $list = $candidates[$d][$g] ?? [];
            if (!$list) {
                $picks[$d][$g] = ['ok' => false, 'reason' => 'No candidates within filters'];
                continue;
            }

            // 1) If consecutive date and same hotel was picked yesterday for this group → try it first
            $triedHotelIds = [];
            if ($isConsecutive && !empty($lastPickedByGroup[$g])) {
                $keepHotelId = (int)$lastPickedByGroup[$g]['hotel_id'];
                if (empty($usedByDate[$d][$keepHotelId])) {
                    foreach ($list as $row) {
                        if (time_left() <= 0.0) break;
                        if ((int)$row['hotel_id'] === $keepHotelId) {
                            $keepTry = check_hotel_one_night($row, $from, $to, $roomsForHobse, $paxRooms, $nation, $plan,  $debugVendor);
                            $traces[$d][$g]['candidates'][] = [
                                'hotel_id'    => (int)$row['hotel_id'],
                                'hotel_name'  => $row['hotel_name'],
                                'distance_km' => (float)$row['distance_in_km'],
                                'sources'     => $row['hotel_sources'],
                                'attempts'    => $keepTry['attempts'] ?? [],
                                'result_ok'   => (bool)($keepTry['ok'] ?? false),
                                'vendor'      => $keepTry['vendor'] ?? null,
                                'price'       => $keepTry['price'] ?? null,
                                'currency'    => $keepTry['currency'] ?? null,
                            ];
                            $triedHotelIds[$keepHotelId] = true;

                            if (!empty($keepTry['ok'])) {
                                $usedByDate[$d][$keepHotelId] = true;
                                $picks[$d][$g] = [
                                    'ok'           => true,
                                    'vendor'       => $keepTry['vendor'],
                                    'hotel_id'     => $row['hotel_id'],
                                    'hotel_name'   => $row['hotel_name'],
                                    'price'        => $keepTry['price'] ?? null,
                                    'currency'     => $keepTry['currency'] ?? null,
                                    'distance_km'  => $row['distance_in_km'],
                                    'room_type_id' => (int)($keepTry['room_type_id'] ?? 0),
                                    'room_id'      => (int)($keepTry['room_id'] ?? 0),
                                    'breakup'      => $keepTry['breakup'] ?? null,   // <-- keep breakup
                                    // 'rate'       => $keepTry['rate'] ?? null,      // (optional)
                                ];
                                $lastPickedByGroup[$g] = ['hotel_id' => $row['hotel_id'], 'hotel_name' => $row['hotel_name']];
                                continue 2; // next group
                            }
                            break;
                        }
                    }
                }
            }

            // 2) Walk candidates by distance asc, skip duplicates within the date
            $found = false;
            $attemptsCount = 0;
            foreach ($list as $row) {
                if (time_left() <= 0.0) break;

                $hid = (int)$row['hotel_id'];
                if (!empty($usedByDate[$d][$hid])) continue; // already used by another group today
                if (isset($triedHotelIds[$hid])) continue;   // already tried
                $attemptsCount++;
                if ($attemptsCount > MAX_TRIES_PER_GROUP) break;

                $try = check_hotel_one_night($row, $from, $to, $roomsForHobse, $paxRooms, $nation, $plan, $debugVendor);
                $traces[$d][$g]['candidates'][] = [
                    'hotel_id'    => $hid,
                    'hotel_name'  => $row['hotel_name'],
                    'distance_km' => (float)$row['distance_in_km'],
                    'sources'     => $row['hotel_sources'],
                    'attempts'    => $try['attempts'] ?? [],
                    'result_ok'   => (bool)($try['ok'] ?? false),
                    'vendor'      => $try['vendor'] ?? null,
                    'price'       => $try['price'] ?? null,
                    'currency'    => $try['currency'] ?? null,
                ];

                if (!empty($try['ok'])) {
                    $usedByDate[$d][$hid] = true;
                    $picks[$d][$g] = [
                        'ok'           => true,
                        'vendor'       => $try['vendor'],
                        'hotel_id'     => $row['hotel_id'],
                        'hotel_name'   => $row['hotel_name'],
                        'price'        => $try['price'] ?? null,
                        'currency'     => $try['currency'] ?? null,
                        'distance_km'  => $row['distance_in_km'],
                        'room_type_id' => (int)($try['room_type_id'] ?? 0),
                        'room_id'      => (int)($try['room_id'] ?? 0),
                        'breakup'      => $try['breakup'] ?? null,       // <-- keep breakup
                        // 'rate'       => $try['rate'] ?? null,          // (optional)
                    ];
                    $lastPickedByGroup[$g] = ['hotel_id' => $row['hotel_id'], 'hotel_name' => $row['hotel_name']];
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $picks[$d][$g] = ['ok' => false, 'reason' => 'No availability across vendors for this date/group'];
            }
        }

        $prevDate = $d;
    }

    return [
        'plan'         => $plan,
        'dates'        => $dates,
        'groupTitles'  => $groupTitles,
        'groupIds'     => $groupIds,
        'radiusKm'     => $radiusKm,
        'facilities'   => $facArr,
        'candidates'   => $candidates,
        'sqlEcho'      => [], // reserved
        'picks'        => $picks,
        'traces'       => $traces,
    ];
} */

/* function build_picks(int $planId, float $radiusKm, int $showPerGroup, bool $debugVendor): array
{
	// Tunables for quick response
	// First pass is light + fast; second pass is fuller; third pass allows reuse if still needed.
	$FIRST_PASS_TRIES_PER_GROUP  = 4;                         // quick skim
	$SECOND_PASS_TRIES_PER_GROUP = 8;       // deeper search
	$FINAL_PASS_TRIES_PER_GROUP  = 4;                         // limited reuse
	$RANDOMIZE_GROUP_START       = true;                      // reduce bias

	$t0     = microtime(true);
	$budget = $debugVendor ? HARD_STOP_SECONDS_DEBUG : HARD_STOP_SECONDS;
	$GLOBALS['__deadline'] = $t0 + $budget;

	[$plan, $dates, $checkout, $nation] = load_plan_and_dates($planId);
	if (!$plan) return ['plan' => null];

	$defaultMap = ['group1' => '2*', 'group2' => '3*', 'group3' => '4*', 'group4' => '5*'];
	[$groupTitles, $groupIds] = resolve_group_categories($plan, $defaultMap);

	// facilities
	$facArr = array_values(array_filter(array_map('trim', explode(',', (string)$plan['preferred_hotel_facilities']))));
	[$facilityClause, $facilityParams] = build_facility_clause($facArr, 'H', 'fac_');

	// build rooms for vendors
	$roomsBuilt    = buildRoomsForVendors($planId, ['tbo_default_child_age' => 7, 'tbo_count_infants_as_children' => true]);
	$roomsForHobse = $roomsBuilt['hobse'] ?? [];
	$paxRooms      = $roomsBuilt['tbo']   ?? [];

	// candidates per date
	$candidates = [];
	$today = date('Y-m-d');
	foreach ($dates as $d) {
		if ($d < $today) continue;
		if (time_left() <= 0.0) break;
		$res = query_hotels_for_date_all_groups($planId, $d, $groupIds, $radiusKm, $facilityClause, $facilityParams);
		$candidates[$d] = $res; // already distance-asc from SQL
	}

	if ($debugVendor) {
		error_log('Candidate counts: ' . json_encode(
			array_map(fn($byG) => array_map(fn($rows) => count($rows), $byG), $candidates),
			JSON_UNESCAPED_SLASHES
		));
	}

	$picks              = [];       // [$date][$group] = final pick or reason
	$traces             = [];       // debug attempts
	$usedByDate         = [];       // [$date][hotel_id] = true (avoid reuse across groups)
	$lastPickedByGroup  = [];       // keep continuity per group across consecutive dates

	$groupsAll = ['group1', 'group2', 'group3', 'group4'];
	$prevDate  = null;

	foreach ($dates as $d) {
		// mark past dates as not bookable
		if ($d < $today) {
			foreach ($groupsAll as $g) $picks[$d][$g] = ['ok' => false, 'reason' => 'Date < today'];
			$prevDate = $d;
			continue;
		}

		if (time_left() <= 0.0) {
			foreach ($groupsAll as $g) $picks[$d][$g] = ['ok' => false, 'reason' => 'Deadline exceeded'];
			break;
		}

		$usedByDate[$d] = [];
		$isConsecutive  = ($prevDate && (strtotime($d) === strtotime($prevDate . ' +1 day')));

		// Optionally rotate group order to reduce bias
		$groups = $groupsAll;
		if ($RANDOMIZE_GROUP_START) {
			$seed  = crc32($d); // deterministic per date
			$shift = $seed % count($groups);
			$groups = array_merge(array_slice($groups, $shift), array_slice($groups, 0, $shift));
		}

		// 0) Try to keep same hotel for consecutive dates (per group), unique per date
		foreach ($groups as $g) {
			if (time_left() <= 0.0) {
				$picks[$d][$g] = ['ok' => false, 'reason' => 'Deadline exceeded'];
				continue;
			}

			$list = $candidates[$d][$g] ?? [];
			if (!$list) {
				$picks[$d][$g] = ['ok' => false, 'reason' => 'No candidates within filters'];
				continue;
			}

			$traces[$d][$g]['candidates'] = $traces[$d][$g]['candidates'] ?? [];

			if ($isConsecutive && !empty($lastPickedByGroup[$g])) {
				$keepHotelId = (int)$lastPickedByGroup[$g]['hotel_id'];
				if (empty($usedByDate[$d][$keepHotelId])) {
					foreach ($list as $row) {
						if (time_left() <= 0.0) break;
						if ((int)$row['hotel_id'] !== $keepHotelId) continue;

						$try = check_hotel_one_night($row, $d, date('Y-m-d', strtotime("$d +1 day")), $roomsForHobse, $paxRooms, $nation, $plan, $debugVendor);
						$traces[$d][$g]['candidates'][] = [
							'hotel_id'    => (int)$row['hotel_id'],
							'hotel_name'  => $row['hotel_name'],
							'distance_km' => (float)$row['distance_in_km'],
							'sources'     => $row['hotel_sources'],
							'attempts'    => $try['attempts'] ?? [],
							'result_ok'   => (bool)($try['ok'] ?? false),
							'vendor'      => $try['vendor'] ?? null,
							'price'       => $try['price'] ?? null,
							'currency'    => $try['currency'] ?? null,
						];
						if (!empty($try['ok'])) {
							$usedByDate[$d][$keepHotelId] = true;
							$picks[$d][$g] = [
								'ok'           => true,
								'vendor'       => $try['vendor'],
								'hotel_id'     => $row['hotel_id'],
								'hotel_name'   => $row['hotel_name'],
								'price'        => $try['price'] ?? null,
								'currency'     => $try['currency'] ?? null,
								'distance_km'  => $row['distance_in_km'],
								'room_type_id' => (int)($try['room_type_id'] ?? 0),
								'room_id'      => (int)($try['room_id'] ?? 0),
								'breakup'      => $try['breakup'] ?? null,
							];
							// keep continuity memory
							$lastPickedByGroup[$g] = ['hotel_id' => $row['hotel_id'], 'hotel_name' => $row['hotel_name']];
						}
						break; // whether ok or not, we tried the continuity hotel
					}
				}
			}
		}

		// Helper to run a pass with uniqueness toggle and try caps
		$run_pass = function (array $groups, int $maxTriesPerGroup, bool $allowReuse) use (&$picks, &$traces, &$usedByDate, $d, $roomsForHobse, $paxRooms, $nation, $plan, $debugVendor) {
			foreach ($groups as $g) {
				if (!empty($picks[$d][$g]['ok'])) continue;               // already filled (maybe via continuity)
				if (time_left() <= 0.0) {
					$picks[$d][$g] = ['ok' => false, 'reason' => 'Deadline exceeded'];
					continue;
				}

				$list = $candidates = $GLOBALS['__cached_candidates'][$d][$g] ?? null;
				if ($list === null) { // pull once and cache in a global for this closure
					$list = $GLOBALS['__cached_candidates'][$d][$g] = $GLOBALS['__local_candidates'][$d][$g] ?? [];
				}
				if (!$list) {
					$picks[$d][$g] = ['ok' => false, 'reason' => 'No candidates within filters'];
					continue;
				}

				$attempts = 0;
				foreach ($list as $row) {
					if (time_left() <= 0.0) {
						$picks[$d][$g] = ['ok' => false, 'reason' => 'Deadline exceeded'];
						break;
					}
					$hid = (int)$row['hotel_id'];
					if (!$allowReuse && !empty($usedByDate[$d][$hid])) continue; // enforce uniqueness

					$attempts++;
					if ($attempts > $maxTriesPerGroup) break;

					$try = check_hotel_one_night($row, $d, date('Y-m-d', strtotime("$d +1 day")), $roomsForHobse, $paxRooms, $nation, $plan, $debugVendor);
					$traces[$d][$g]['candidates'][] = [
						'hotel_id'    => $hid,
						'hotel_name'  => $row['hotel_name'],
						'distance_km' => (float)$row['distance_in_km'],
						'sources'     => $row['hotel_sources'],
						'attempts'    => $try['attempts'] ?? [],
						'result_ok'   => (bool)($try['ok'] ?? false),
						'vendor'      => $try['vendor'] ?? null,
						'price'       => $try['price'] ?? null,
						'currency'    => $try['currency'] ?? null,
					];

					if (!empty($try['ok'])) {
						// accept; mark used if uniqueness enforced
						if (!$allowReuse) $usedByDate[$d][$hid] = true;

						$picks[$d][$g] = [
							'ok'           => true,
							'vendor'       => $try['vendor'],
							'hotel_id'     => $row['hotel_id'],
							'hotel_name'   => $row['hotel_name'],
							'price'        => $try['price'] ?? null,
							'currency'     => $try['currency'] ?? null,
							'distance_km'  => $row['distance_in_km'],
							'room_type_id' => (int)($try['room_type_id'] ?? 0),
							'room_id'      => (int)($try['room_id'] ?? 0),
							'breakup'      => $try['breakup'] ?? null,
						];
						$GLOBALS['__last_pick_set'][$g] = ['hotel_id' => $row['hotel_id'], 'hotel_name' => $row['hotel_name']];
						break;
					}
				}
			}
		};

		// stash local candidates for the closure (to avoid capturing by reference oddities)
		$GLOBALS['__local_candidates']  = $candidates;
		$GLOBALS['__cached_candidates'] = []; // per date cache
		$GLOBALS['__last_pick_set']     = [];

		// 1) First pass (fast), enforce unique
		$run_pass($groups, $FIRST_PASS_TRIES_PER_GROUP, false);

		// 2) Second pass (deeper), still unique
		$unfilled = array_filter($groups, fn($g) => empty($picks[$d][$g]['ok']));
		if ($unfilled && time_left() > 0.0) {
			$run_pass($unfilled, $SECOND_PASS_TRIES_PER_GROUP, false);
		}

		// 3) Final pass: allow reuse ONLY for remaining unfilled groups
		$unfilled = array_filter($groups, fn($g) => empty($picks[$d][$g]['ok']));
		if ($unfilled && time_left() > 0.0) {
			$run_pass($unfilled, $FINAL_PASS_TRIES_PER_GROUP, true);
		}

		// If anything still unfilled, record reason
		foreach ($groups as $g) {
			if (empty($picks[$d][$g])) {
				$picks[$d][$g] = ['ok' => false, 'reason' => 'No availability across vendors for this date/group'];
			} else {
				// persist continuity memory for next day
				if (!empty($picks[$d][$g]['ok'])) {
					$lastPickedByGroup[$g] = [
						'hotel_id'   => $picks[$d][$g]['hotel_id'],
						'hotel_name' => $picks[$d][$g]['hotel_name']
					];
				}
			}
		}

		// clean per-date globals
		unset($GLOBALS['__local_candidates'], $GLOBALS['__cached_candidates'], $GLOBALS['__last_pick_set']);

		$prevDate = $d;
	}

	return [
		'plan'         => $plan,
		'dates'        => $dates,
		'groupTitles'  => $groupTitles,
		'groupIds'     => $groupIds,
		'radiusKm'     => $radiusKm,
		'facilities'   => $facArr,
		'candidates'   => $candidates,
		'sqlEcho'      => [],
		'picks'        => $picks,
		'traces'       => $traces,
	];
} */

function build_picks(int $planId, float $radiusKm, int $showPerGroup, bool $debugVendor): array
{
	// Tunables for quick response
	$FIRST_PASS_TRIES_PER_GROUP  = 6;   // quick skim
	$SECOND_PASS_TRIES_PER_GROUP = MAX_TRIES_PER_GROUP; // deeper search
	$FINAL_PASS_TRIES_PER_GROUP  = 6;   // limited reuse
	$RANDOMIZE_GROUP_START       = true;

	$t0     = microtime(true);
	$budget = $debugVendor ? HARD_STOP_SECONDS_DEBUG : HARD_STOP_SECONDS;
	$GLOBALS['__deadline'] = $t0 + $budget;

	[$plan, $dates, $checkout, $nation] = load_plan_and_dates($planId);
	if (!$plan) return ['plan' => null];

	$defaultMap = ['group1' => '2*', 'group2' => '3*', 'group3' => '4*', 'group4' => '5*'];
	[$groupTitles, $groupIds] = resolve_group_categories($plan, $defaultMap);

	// facilities
	$facArr = array_values(array_filter(array_map('trim', explode(',', (string)$plan['preferred_hotel_facilities']))));
	[$facilityClause, $facilityParams] = build_facility_clause($facArr, 'H', 'fac_');

	// rooms for vendors
	$roomsBuilt    = buildRoomsForVendors($planId, ['tbo_default_child_age' => 7, 'tbo_count_infants_as_children' => true]);
	$roomsForHobse = $roomsBuilt['hobse'] ?? [];
	$paxRooms      = $roomsBuilt['tbo']   ?? [];

	// candidates per date
	$candidates = [];
	$today = date('Y-m-d');
	foreach ($dates as $d) {
		if ($d < $today) continue;
		if (time_left() <= 0.0) break;
		$candidates[$d] = query_hotels_for_date_all_groups($planId, $d, $groupIds, $radiusKm, $facilityClause, $facilityParams);
	}

	if ($debugVendor) {
		error_log('Candidate counts: ' . json_encode(
			array_map(fn($byG) => array_map(fn($rows) => count($rows), $byG), $candidates),
			JSON_UNESCAPED_SLASHES
		));
	}

	$picks             = [];
	$traces            = [];
	$usedByDate        = [];
	$lastPickedByGroup = [];
	$groupsAll         = ['group1', 'group2', 'group3', 'group4'];
	$prevDate          = null;

	// MEMO: cache probe result per (hid|from|to) across ALL groups
	$probeCache = [];

	// helper: memoized probe
	$probe_once = function (array $row, string $from, string $to) use (&$probeCache, $roomsForHobse, $paxRooms, $nation, $plan, $debugVendor) {
		$hid = (int)$row['hotel_id'];
		$key = $hid . '|' . $from . '|' . $to;
		if (isset($probeCache[$key])) return $probeCache[$key];
		$res = check_hotel_one_night($row, $from, $to, $roomsForHobse, $paxRooms, $nation, $plan, $debugVendor);
		$probeCache[$key] = $res;
		return $res;
	};

	foreach ($dates as $d) {
		if ($d < $today) {
			foreach ($groupsAll as $g) $picks[$d][$g] = ['ok' => false, 'reason' => 'Date < today'];
			$prevDate = $d;
			continue;
		}
		if (time_left() <= 0.0) {
			foreach ($groupsAll as $g) $picks[$d][$g] = ['ok' => false, 'reason' => 'Deadline exceeded'];
			break;
		}

		$usedByDate[$d] = [];
		$isConsecutive  = ($prevDate && (strtotime($d) === strtotime($prevDate . ' +1 day')));

		// rotate group order to reduce bias
		$groups = $groupsAll;
		if ($RANDOMIZE_GROUP_START) {
			$seed  = crc32($d);
			$shift = $seed % count($groups);
			$groups = array_merge(array_slice($groups, $shift), array_slice($groups, 0, $shift));
		}

		// 0) continuity try per group
		foreach ($groups as $g) {
			if (time_left() <= 0.0) {
				$picks[$d][$g] = ['ok' => false, 'reason' => 'Deadline exceeded'];
				continue;
			}

			$list = $candidates[$d][$g] ?? [];
			if (!$list) {
				$picks[$d][$g] = ['ok' => false, 'reason' => 'No candidates within filters'];
				continue;
			}

			$traces[$d][$g]['candidates'] = $traces[$d][$g]['candidates'] ?? [];

			if ($isConsecutive && !empty($lastPickedByGroup[$g])) {
				$keepHotelId = (int)$lastPickedByGroup[$g]['hotel_id'];
				if (empty($usedByDate[$d][$keepHotelId])) {
					foreach ($list as $row) {
						if (time_left() <= 0.0) break;
						if ((int)$row['hotel_id'] !== $keepHotelId) continue;

						$to  = date('Y-m-d', strtotime("$d +1 day"));
						$try = $probe_once($row, $d, $to);

						$traces[$d][$g]['candidates'][] = [
							'hotel_id'    => (int)$row['hotel_id'],
							'hotel_name'  => $row['hotel_name'],
							'distance_km' => (float)$row['distance_in_km'],
							'sources'     => $row['hotel_sources'],
							'attempts'    => $try['attempts'] ?? [],
							'result_ok'   => (bool)($try['ok'] ?? false),
							'vendor'      => $try['vendor'] ?? null,
							'price'       => $try['price'] ?? null,
							'currency'    => $try['currency'] ?? null,
						];
						if (!empty($try['ok'])) {
							$usedByDate[$d][$keepHotelId] = true;
							$picks[$d][$g] = [
								'ok'           => true,
								'vendor'       => $try['vendor'],
								'hotel_id'     => $row['hotel_id'],
								'hotel_name'   => $row['hotel_name'],
								'price'        => $try['price'] ?? null,
								'currency'     => $try['currency'] ?? null,
								'distance_km'  => $row['distance_in_km'],
								'room_type_id' => (int)($try['room_type_id'] ?? 0),
								'room_id'      => (int)($try['room_id'] ?? 0),
								'breakup'      => $try['breakup'] ?? null,
							];
							$lastPickedByGroup[$g] = ['hotel_id' => $row['hotel_id'], 'hotel_name' => $row['hotel_name']];
						}
						break;
					}
				}
			}
		}

		// pass runner with memoization + uniqueness flag
		$run_pass = function (array $groups, int $maxTriesPerGroup, bool $allowReuse) use (&$picks, &$traces, &$usedByDate, $d, $probe_once) {
			foreach ($groups as $g) {
				if (!empty($picks[$d][$g]['ok'])) continue;
				if (time_left() <= 0.0) {
					$picks[$d][$g] = ['ok' => false, 'reason' => 'Deadline exceeded'];
					continue;
				}

				$list = $GLOBALS['__cached_candidates'][$d][$g] ?? null;
				if ($list === null) {
					$list = $GLOBALS['__cached_candidates'][$d][$g] = $GLOBALS['__local_candidates'][$d][$g] ?? [];
				}
				if (!$list) {
					$picks[$d][$g] = ['ok' => false, 'reason' => 'No candidates within filters'];
					continue;
				}

				$attempts = 0;
				$to = date('Y-m-d', strtotime("$d +1 day"));

				foreach ($list as $row) {
					if (time_left() <= 0.0) {
						$picks[$d][$g] = ['ok' => false, 'reason' => 'Deadline exceeded'];
						break;
					}
					$hid = (int)$row['hotel_id'];
					if (!$allowReuse && !empty($usedByDate[$d][$hid])) continue;

					$attempts++;
					if ($attempts > $maxTriesPerGroup) break;

					$try = $probe_once($row, $d, $to);

					$traces[$d][$g]['candidates'][] = [
						'hotel_id'    => $hid,
						'hotel_name'  => $row['hotel_name'],
						'distance_km' => (float)$row['distance_in_km'],
						'sources'     => $row['hotel_sources'],
						'attempts'    => $try['attempts'] ?? [],
						'result_ok'   => (bool)($try['ok'] ?? false),
						'vendor'      => $try['vendor'] ?? null,
						'price'       => $try['price'] ?? null,
						'currency'    => $try['currency'] ?? null,
					];

					if (!empty($try['ok'])) {
						if (!$allowReuse) $usedByDate[$d][$hid] = true;
						$picks[$d][$g] = [
							'ok'           => true,
							'vendor'       => $try['vendor'],
							'hotel_id'     => $row['hotel_id'],
							'hotel_name'   => $row['hotel_name'],
							'price'        => $try['price'] ?? null,
							'currency'     => $try['currency'] ?? null,
							'distance_km'  => $row['distance_in_km'],
							'room_type_id' => (int)($try['room_type_id'] ?? 0),
							'room_id'      => (int)($try['room_id'] ?? 0),
							'breakup'      => $try['breakup'] ?? null,
						];
						$GLOBALS['__last_pick_set'][$g] = ['hotel_id' => $row['hotel_id'], 'hotel_name' => $row['hotel_name']];
						break;
					}
				}
			}
		};

		// closure candidate view
		$GLOBALS['__local_candidates']  = $candidates;
		$GLOBALS['__cached_candidates'] = [];
		$GLOBALS['__last_pick_set']     = [];

		// 1) fast pass unique
		$run_pass($groups, $FIRST_PASS_TRIES_PER_GROUP, false);

		// 2) deeper pass unique
		$unfilled = array_filter($groups, fn($g) => empty($picks[$d][$g]['ok']));
		if ($unfilled && time_left() > 0.0) {
			$run_pass($unfilled, $SECOND_PASS_TRIES_PER_GROUP, false);
		}

		// 3) final pass allow reuse
		$unfilled = array_filter($groups, fn($g) => empty($picks[$d][$g]['ok']));
		if ($unfilled && time_left() > 0.0) {
			$run_pass($unfilled, $FINAL_PASS_TRIES_PER_GROUP, true);
		}

		foreach ($groups as $g) {
			if (empty($picks[$d][$g])) {
				$picks[$d][$g] = ['ok' => false, 'reason' => 'No availability across vendors for this date/group'];
			} elseif (!empty($picks[$d][$g]['ok'])) {
				$lastPickedByGroup[$g] = [
					'hotel_id'   => $picks[$d][$g]['hotel_id'],
					'hotel_name' => $picks[$d][$g]['hotel_name']
				];
			}
		}

		unset($GLOBALS['__local_candidates'], $GLOBALS['__cached_candidates'], $GLOBALS['__last_pick_set']);
		$prevDate = $d;
	}

	return [
		'plan'         => $plan,
		'dates'        => $dates,
		'groupTitles'  => $groupTitles,
		'groupIds'     => $groupIds,
		'radiusKm'     => $radiusKm,
		'facilities'   => $facArr,
		'candidates'   => $candidates,
		'sqlEcho'      => [],
		'picks'        => $picks,
		'traces'       => $traces,
	];
}

<?php

// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// If necessary, modify the path in the require statement below to refer to the
// location of your Composer autoload.php file.
require_once 'phpmailer_vendor/autoload.php';

// Ensure the function is defined only once
if (!function_exists('flattenAndValidateEmails')) {
	function flattenAndValidateEmails($emails)
	{
		$valid_emails = [];
		if (is_array($emails)) {
			foreach ($emails as $email) {
				if (is_array($email)) {
					$valid_emails = array_merge($valid_emails, flattenAndValidateEmails($email));
				} elseif (filter_var($email, FILTER_VALIDATE_EMAIL)) {
					$valid_emails[] = $email;
				}
			}
		} elseif (filter_var($emails, FILTER_VALIDATE_EMAIL)) {
			$valid_emails[] = $emails;
		}
		return $valid_emails;
	}
}

function SMTP_EMAIL_CONFIG($to, $cc, $reply_to, $send_from, $Bcc, $sender_name, $subject, $body, $attachment = NULL)
{

	$to = ['ariyappan@touchmarkdes.com'];
	$cc = ['ariyappan@touchmarkdes.com'];
	$Bcc = ['ariyappan@touchmarkdes.com'];

	// Replace smtp_username with your Amazon SES SMTP user name.
	$AWS_SMTP_UN = 'sales@dvi.co.in';
	// Replace smtp_password with your Amazon SES SMTP password.
	$AWS_SMTP_PWD = 'dfkhgdwybctxxtnp';
	$SMTP_HOST = 'smtp.office365.com';
	$SMTP_PORT = 587;

	$mail = new PHPMailer(true);
	try {
		// Server settings
		$mail->isSMTP(); // Set mailer to use SMTP
		$mail->SetFrom($send_from, $sender_name);
		$mail->Username = $AWS_SMTP_UN; // SMTP username
		$mail->Password = $AWS_SMTP_PWD; // SMTP password
		$mail->Host = $SMTP_HOST; // Specify main and backup SMTP servers
		$mail->Port = $SMTP_PORT; // 465 - https | 587 - http | 2465 - AWS CLOUD
		$mail->SMTPAuth = true; // Enable SMTP authentication
		$mail->SMTPSecure = 'tls'; // Enable TLS encryption, `ssl` also accepted
		$mail->SMTPDebug = 3;
		
		// Set the Reply-To address
		if ($reply_to && filter_var($reply_to, FILTER_VALIDATE_EMAIL)) {
			$mail->addReplyTo($reply_to);
		}

		// Collect and validate TO addresses
		$to_addresses = flattenAndValidateEmails($to);

		// Collect and validate BCC addresses
		$bcc_addresses = flattenAndValidateEmails($Bcc);

		// Collect and validate CC addresses
		$cc_addresses = flattenAndValidateEmails($cc);

		// Add addresses to the mail object
		foreach ($to_addresses as $email) {
			$mail->addAddress($email);
		}
		foreach ($bcc_addresses as $email) {
			$mail->addBCC($email);
		}
		foreach ($cc_addresses as $email) {
			$mail->addCC($email);
		}

		$mail->isHTML(true);
		$mail->Subject = $subject;
		$mail->Body = $body;

		if ($attachment) {
			$mail->addAttachment($attachment);
		}

		$send = $mail->send();
		return $send;
		echo "Message has been sent";
	} catch (Exception $e) {
		// Handle PHPMailer exceptions
		echo("PHPMailer error: {$e->getMessage()}");
		// return false;
	} catch (\Exception $e) {
		// Handle other exceptions
		echo("General error: {$e->getMessage()}");
		// return false;
	}
}

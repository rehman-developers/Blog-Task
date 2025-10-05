<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

include 'PHPMailer/PHPMailer.php';
include 'PHPMailer/SMTP.php';
include 'PHPMailer/Exception.php';

$mail = new PHPMailer(true);
//  $mail->SMTPDebug = SMTP::DEBUG_SERVER;

// development time only — production me 0 kar do
$mail->SMTPDebug = 0;        // 2 ya 3 detailed logs dikhayega
$mail->Debugoutput = 'html';


$mail->isSMTP();
// Example (Gmail):
// $mail->SMTPSecure = 'tls';
$mail->Host = "sandbox.smtp.mailtrap.io";
$mail->SMTPAuth = true;
$mail->Username = "";
$mail->Password = "";
$mail->Port = 2525;
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

$mail->isHtml(true);

// return $mail;

?>
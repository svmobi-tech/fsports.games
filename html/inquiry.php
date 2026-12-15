<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

$mail_host = "smtp.hostinger.com";
$mail_port = 465;
$mail_username = "no-reply@fsportsgames.com";
$mail_password = "Zn^fv76imH9]";
$mail_from = "no-reply@fsportsgames.com";
$mail_from_name = "Fantasy Sports Games";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $mobile = $_POST['full_mobile'];
    $message = $_POST['message'];

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = $mail_host;
        $mail->SMTPAuth = true;
        $mail->Username = $mail_username;
        $mail->Password = $mail_password;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = $mail_port;

        $mail->setFrom($mail_from, $mail_from_name);
        $mail->addAddress("hello@fsportsgames.com");
        $mail->isHTML(true);
        $mail->Subject = "New Customer Inquiry";
        $mail->Body = "
            <h2>New Customer Inquiry</h2>
            <p><strong>Full Name:</strong> $fullname</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Mobile:</strong> $mobile</p>
            <p><strong>Message:</strong> $message</p>
        ";

        $mail->send();
        echo "success";
    } catch (Exception $e) {
        error_log("PHPMailer error: " . $mail->ErrorInfo);
        echo "email_error: " . $mail->ErrorInfo;
    }
}
?>

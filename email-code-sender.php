<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/phpmailer/src/PHPMailer.php';
require __DIR__ . '/vendor/phpmailer/src/Exception.php';
require __DIR__ . '/vendor/phpmailer/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $confirmationCode = $_POST['confirmationCode'];

    if (!$email || !$subject || !$message) {
        echo "<p style='color:red;'>Fill all the inputs!</p>";
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        // Server Settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'joneric13tripulca@gmail.com'; // Replace with your email
        $mail->Password = 'ftijtxbvkpdvefkx'; // Replace with your email password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Recipient
        $mail->setFrom('joneric13tripulca@gmail.com', 'Jon Eric');
        $mail->addAddress($email);
        $mail->addReplyTo('joneric13tripulca@gmail.com', 'Jon Eric');

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;

        // Send Email
        $mail->send();

        // Redirect back to index.php with a success status
        header("Location: index.php?status=success");
        exit;
    } catch (Exception $e) {
        // Log the error for debugging
        error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");

        // Redirect back to index.php with a failure status
        header("Location: index.php?status=failure");
        exit;
    }
} else {
    // Redirect back to index.php if the request method is invalid
    header("Location: index.php?status=failure");
    exit;
}
?>
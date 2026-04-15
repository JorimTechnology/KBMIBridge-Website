<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstName = $_POST['first_name'] ?? '';
    $lastName  = $_POST['last_name'] ?? '';
    $name      = $_POST['name'] ?? '';
    $email     = $_POST['email'] ?? '';
    $phone     = $_POST['phone'] ?? '';
    $message   = $_POST['message'] ?? '';

    $mail = new PHPMailer(true);

    try {

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'sivakumarsk.jorim@gmail.com';
        $mail->Password   = 'ihml qbtn wivq zalb';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('sivakumarsk.jorim@gmail.com', 'Website Contact');
        $mail->addAddress('sharon.jorimts@gmail.com');
        $mail->addAddress('nirmalapaulraj@gmail.com');
        $mail->addAddress('sharon.jorimts@gmail.com');

        $mail->isHTML(true);
        $mail->Subject = "New Website Enquiry";

        $mail->Body = "
        <h2>New Contact Submission</h2>

        <p><strong>Name:</strong> $firstName $lastName $name</p>

        <p><strong>Email:</strong> $email</p>

        <p><strong>Phone:</strong> $phone</p>

        <p><strong>Message:</strong><br>$message</p>
        ";

        $mail->send();

        echo "success";

    } catch (Exception $e) {
        echo "error";
    }
}
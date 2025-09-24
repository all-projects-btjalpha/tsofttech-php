<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $service = htmlspecialchars(trim($_POST['service'] ?? ''));
    $requirement = htmlspecialchars(trim($_POST['requirement'] ?? ''));

    // Input validation
    if (empty($name) || empty($email) || empty($phone) || empty($service) || empty($requirement)) {
        echo "All fields are required.";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit;
    }

    // Create PHPMailer instance
    $mail = new PHPMailer(true);
    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.example.com'; // Replace with your SMTP host
        $mail->SMTPAuth = true;
        $mail->Username = 'tsofttech2901@gmail.com'; // Replace with your SMTP username
        $mail->Password = 'rljzohnlspwdwnhs'; // Replace with your SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587; // Common SMTP port

        // Email settings
        $mail->setFrom('tsofttech2901@gmail.com', 'T SOFT TECH');
        $mail->addAddress('tsofttech2901@gmail.com'); // Replace with recipient email
        $mail->addReplyTo($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'New Service Request';
        $mail->Body = "
            <h2>New Service Request</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone No:</strong> $phone</p>
            <p><strong>Service:</strong> $service</p>
            <p><strong>Requirement:</strong> $requirement</p>
        ";

        // Send email
        $mail->send();
        echo "Message sent successfully!";
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>

<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Composer autoload file include karen
require 'vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = $_POST['company_name'] ?? '';
    $name = $_POST['name'];
    $phone_number = $_POST['phone_number'];
    $email = $_POST['email'];
    $service = $_POST['service'];
    $message = $_POST['message'] ?? '';

    // Send email to the admin
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Correct SMTP server for Gmail
        $mail->SMTPAuth = true;
        $mail->Username = 'tsofttech2901@gmail.com'; // Your Gmail email
        $mail->Password = 'wbauqpfhbrfizzpm'; // Your Gmail app password (NOT regular Gmail password)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS encryption
        $mail->Port = 587; // SMTP port for TLS

        // Admin email settings
        $mail->setFrom('tsofttech2901@gmail.com', 'T Soft Tech');
        $mail->addAddress('tsofttech2901@gmail.com'); // Admin recipient email

        // Admin email content
        $mail->isHTML(true);
        $mail->Subject = 'New Service Request';
        $mail->Body = "
            <h3>New Service Request</h3>
            <p><strong>Company Name:</strong> $company_name</p>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Phone Number:</strong> $phone_number</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Service:</strong> $service</p>
            <p><strong>Message:</strong> $message</p>
        ";

        $mail->send();

        // Thank you email to user
        $mail->clearAddresses();
        $mail->addAddress($email);
        $mail->Subject = 'Thank You for Your Service Request';
        $mail->Body = "
            <h3>Thank You for Contacting Us</h3>
            <p>Dear $name,</p>
            <p>Thank you for reaching out to T Soft Tech. We have received your service request and will get back to you shortly.</p>
            <p>Best regards,<br>T Soft Tech Team</p>
        ";
        $mail->send();

        // SweetAlert success with delay
        echo "
            <!DOCTYPE html>
            <html lang='en'>
            <head>
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            </head>
            <body>
                <script>
                    Swal.fire({
                        title: 'Success!',
                        text: 'Your service request has been received successfully.',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        timer: 2000,  // 2000ms = 2 seconds
                        timerProgressBar: true
                    }).then(() => {
                        window.location.href = 'https://tsofttech.co/contact-us.php';
                    });
                </script>
            </body>
            </html>
        ";
        exit();

    } catch (Exception $e) {
        // SweetAlert error
        echo "
            <!DOCTYPE html>
            <html lang='en'>
            <head>
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            </head>
            <body>
                <script>
                    Swal.fire({
                        title: 'Error!',
                        text: 'Message could not be sent. Error: {$mail->ErrorInfo}',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                </script>
            </body>
            </html>
        ";
    }
}
?>

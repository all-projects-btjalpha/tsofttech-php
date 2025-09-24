<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Composer autoload file include karen
require 'vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $industry = $_POST['industry'] ?? 'Not Selected';
    $businessPurpose = $_POST['business-purpose'] ?? 'Not Selected';
    $sub_select = $_POST['sub_select'];
    $message = $_POST['message'];

    // Output buffering start
    ob_start();

    // Create PHPMailer instance
    $mail = new PHPMailer(true);

    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Change to your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'tsofttech2901@gmail.com'; // Your email address
        $mail->Password = 'wbauqpfhbrfizzpm'; // Your email password or app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Email to Admin
        $mail->setFrom('tsofttech2901@gmail.com', 'T Soft Tech');
        $mail->addAddress('tsofttech2901@gmail.com', 'Recipient Name'); // Add recipient email

        // Email Content for Admin
        $mail->isHTML(true);
        $mail->Subject = 'New Inquiry from Website';
        $mail->Body = "
            <h3>New Inquiry Details:</h3>
            <p><strong>First Name:</strong> $firstName</p>
            <p><strong>Last Name:</strong> $lastName</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Industry:</strong> $industry</p>
            <p><strong>Business Purpose:</strong> $businessPurpose</p>
            <p><strong>Types of Sms:</strong> $sub_select</p>
            <p><strong>Message:</strong> $message</p>
        ";
        $mail->send();

        // Send Thank You Email to User
        $mail->clearAddresses(); // Clear previous recipients
        $mail->addAddress($email, "$firstName $lastName"); // User's email

        $mail->Subject = 'Thank You for Your Inquiry';
        $mail->Body = "
            <h3>Dear $firstName $lastName,</h3>
            <p>Thank you for reaching out to us. We have received your inquiry and will get back to you soon.</p>
            <p>Best Regards,</p>
            <p>T Soft Tech</p>
        ";
        $mail->send();

        // Sweet Alert Success
        ob_clean(); // Clear buffer
        echo "
            <!DOCTYPE html>
            <html lang='en'>
            <head>
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            </head>
            <body>
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Inquiry Sent',
                        text: 'Thank you! Your inquiry has been sent successfully.',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = 'our-services.php';
                    });
                </script>
            </body>
            </html>
        ";
    } catch (Exception $e) {
        // Sweet Alert Error
        ob_clean(); // Clear buffer
        echo "
            <!DOCTYPE html>
            <html lang='en'>
            <head>
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            </head>
            <body>
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Message could not be sent. Please try again later.',
                        confirmButtonText: 'OK'
                    });
                </script>
            </body>
            </html>
        ";
    }

    // End script execution
    exit;
}
?>

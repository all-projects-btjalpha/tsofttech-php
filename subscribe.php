<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Composer autoload file
require 'vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']); // Ensure proper input trimming

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mail = new PHPMailer(true);

        try {
            // SMTP server configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com'; // Use Gmail's SMTP server
            $mail->SMTPAuth = true;
            $mail->Username = 'tsofttech2901@gmail.com'; // Your Gmail address
            $mail->Password = 'wbauqpfhbrfizzpm'; // Your app password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Email details
            $mail->setFrom('tsofttech2901@gmail.com', 'Subscribe - T SOFT TECH');
            $mail->addAddress($email);

            // Email content
            $mail->isHTML(true);
            $mail->Subject = 'Thank you for subscribing!';
            $mail->Body = '<p>Thank you for subscribing to T SOFT TECH. Stay tuned for updates!</p>';

            $mail->send();

            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                setTimeout(function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Subscribed!',
                        text: 'You have successfully subscribed.',
                        timer: 3000,
                        showConfirmButton: false
                    });
                }, 100);
                setTimeout(function() {
                    window.location = 'https://tsofttech.co/index.php';
                }, 3000);
            </script>";
        } catch (Exception $e) {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Subscription failed. Please try again later. Error: " . $mail->ErrorInfo . "',
                    timer: 3000,
                    showConfirmButton: false
                });
            </script>";
        }
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Email!',
                text: 'Please enter a valid email address.',
                timer: 3000,
                showConfirmButton: false
            });
        </script>";
    }
}
?>

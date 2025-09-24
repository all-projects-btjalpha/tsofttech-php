<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Composer autoload file include karen
require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize user input
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $service = htmlspecialchars($_POST['service']);
    $message = htmlspecialchars($_POST['message']);

    $mail = new PHPMailer(true);

    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Gmail SMTP host
        $mail->SMTPAuth = true;
        $mail->Username = 'tsofttech2901@gmail.com'; // Gmail address
        $mail->Password = 'wbauqpfhbrfizzpm'; // App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS Encryption
        $mail->Port = 587; // Port for TLS

        // Sender and Recipient
        $mail->setFrom('tsofttech2901@gmail.com', 'T Soft Tech');
        $mail->addAddress('tsofttech2901@gmail.com', 'T Soft Tech Team');

        // Email Content
        $mail->isHTML(true);
        $mail->Subject = 'New Service Inquiry';
        $mail->Body = "
            <h3>Service Inquiry Details</h3>
            <p><b>Name:</b> $name</p>
            <p><b>Email:</b> $email</p>
            <p><b>Phone:</b> $phone</p>
            <p><b>Service:</b> $service</p>
            <p><b>Message:</b> $message</p>
        ";

        // Send Email
        if ($mail->send()) {
            // Display success SweetAlert message
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                    setTimeout(function() {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Your inquiry has been sent successfully!',
                            timer: 1000,
                            showConfirmButton: false
                        });
                    }, 100);
                    setTimeout(function() {
                        window.location.href = 'https://tsofttech.co/index.php';
                    }, 1000);
                  </script>";
        } else {
            // Display failure SweetAlert message
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                    setTimeout(function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Failed to send your inquiry. Please try again.',
                            timer: 1000,
                            showConfirmButton: false
                        });
                    }, 100);
                    setTimeout(function() {
                        window.location.href = 'https://tsofttech.co/index.php';
                    }, 1000);
                  </script>";
        }
    } catch (Exception $e) {
        // Display error SweetAlert message
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
                setTimeout(function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Mailer Error!',
                        text: 'Mailer Error: {$mail->ErrorInfo}',
                        timer: 1000,
                        showConfirmButton: false
                    });
                }, 100);
                setTimeout(function() {
                    window.location.href = 'https://tsofttech.co/index.php';
                }, 1000);
              </script>";
    }
    exit;
}
?>

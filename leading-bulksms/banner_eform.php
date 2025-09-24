<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Composer autoload file include karen
require 'vendor/autoload.php';

function sendEmail($recipient, $subject, $body) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->SMTPDebug = 0; // Set to 0 in production
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username = 'tsofttech2901@gmail.com';  
        $mail->Password = 'ccocedoqwyixqhvi';  
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('tsofttech2901@gmail.com', 'T Soft Tech');
        $mail->addAddress($recipient);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo); // Log error for debugging
        return false;
    }
}

if (isset($_POST['first_enq']) && $_POST['first_enq'] === 'submit_enq') {
   
    $name = htmlspecialchars($_POST['name']);
    $number = htmlspecialchars($_POST['number']);
    $industry_type = htmlspecialchars($_POST['industry_type']);
    $email = htmlspecialchars($_POST['email']);
    $businessname = htmlspecialchars($_POST['businessname']);
    $messagett = htmlspecialchars($_POST['message']);

    $message = "
    <html>
    <head>
        <style>
            body {
                font-family: 'Arial', sans-serif;
                background-color: #f9f9f9;
                color: #333;
                line-height: 1.6;
                margin: 0;
                padding: 0;
            }
            .email-container {
                max-width: 600px;
                margin: 20px auto;
                padding: 20px;
                background-color: #ffffff;
                border: 1px solid #ddd;
                border-radius: 8px;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            }
            .header {
                text-align: center;
                background-color: #4CAF50;
                color: #ffffff;
                padding: 15px 0;
                border-radius: 8px 8px 0 0;
            }
            .header h3 {
                margin: 0;
                font-size: 24px;
            }
            .content {
                padding: 20px;
            }
            .content p {
                margin: 10px 0;
                font-size: 16px;
            }
            .content p strong {
                color: #4CAF50;
            }
            .footer {
                text-align: center;
                padding: 10px;
                font-size: 12px;
                color: #777;
            }
            .footer a {
                color: #4CAF50;
                text-decoration: none;
            }
        </style>
    </head>
    <body>
        <div class='email-container'>
            <div class='header'>
                <h3>New Enquiry Details</h3>
            </div>
            <div class='content'>
                <p><strong>Name:</strong> $name</p>
                <p><strong>Phone:</strong> $number</p>
                <p><strong>Email:</strong> $email</p>
                <p><strong>Industry Type:</strong> $industry_type</p>
                <p><strong>Business Name:</strong> $businessname</p>
                <p><strong>Comment:</strong> $messagett</p>
            </div>
        </div>
    </body>
    </html>";
    

    if (sendEmail($email, "Enquiry Details", $message)) {
        sendEmail("tsofttech2901@gmail.com", "Enquiry Details", $message);
        echo json_encode(['status' => 'success', 'message' => 'Email sent successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to send the email. Please try again later.']);
    }
}
?>

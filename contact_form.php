<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Include PHPMailer (use the correct path to PHPMailer)

if (isset($_POST['submit'])) {
    // Collect form data
    $to = ["shahnoor.hamza@dotdesigns.net", "info@greenwoodpublishinggroupinc.com", "rexstevesmith@gmail.com"]; // Multiple Recipient Emails as an array
    $from = $_POST['Email']; // Sender's Email address
    $fullname = $_POST['Name_First']; // Full Name (First Name)
    $phone = $_POST['PhoneNumber_countrycode']; // Phone Number
    $message = $_POST['MultiLine']; // Message field

    // Email content
    $subject = "New Business Form Submission";
    $subject2 = "Copy of your form submission";
    $email_message = $fullname . " (" . $phone . ") wrote the following:" . "\n\n" . $message;
    $email_message2 = "Here is a copy of your message " . $fullname . "\n\n" . $message;

    // Set up the PHPMailer object
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();                                      // Set mailer to use SMTP
        $mail->Host = 'smtp.gmail.com';                        // Specify Gmail's SMTP server
        $mail->SMTPAuth = true;                               // Enable SMTP authentication
        $mail->Username = 'rexstevesmith@gmail.com';           // Your Gmail address
        $mail->Password = 'shin utoa tbru zpmy';               // App Password generated (if 2FA is enabled)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;    // Enable TLS encryption
        $mail->Port = 587;                                    // Port for TLS

        // Set From email and Name
        $mail->setFrom($from, $fullname);                      // From email address

        // Loop through recipients and add them one by one
        foreach ($to as $recipient) {
            $mail->addAddress($recipient);                     // Add each recipient
        }

        // Reply-to address
        $mail->addReplyTo($from, $fullname);

        // Set email format to plain text
        $mail->isHTML(false);                                  // Set email format to plain text
        $mail->Subject = $subject;
        $mail->Body    = $email_message;

        // Send email to the main recipient(s)
        $mail->send();

        // Send a copy of the email to the sender
        $mail->clearAllRecipients();  // Clear previous recipients
        $mail->addAddress($from);     // Add the sender's email address
        $mail->Subject = $subject2;
        $mail->Body    = $email_message2;
        $mail->send();

        echo "Mail Sent. Thank you " . $fullname . ", we will contact you shortly.";
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>

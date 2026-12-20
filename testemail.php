<?php
// Email details
$to = 'ethoreagle@gmail.com';  // ⚠️ This seems like a domain, not an email. Make sure this is a valid email like "example@ethoreagle.com"
$from = 'contact@smilodata.com';
$subject = 'Test Email';
$message = "This message is sent for the test.";
$headers = "From: $from\r\n";
$headers .= "Reply-To: $from\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Send the email
if (filter_var($to, FILTER_VALIDATE_EMAIL)) {
    if (mail($to, $subject, $message, $headers)) {
        echo "Email sent successfully to $to.";
    } else {
        echo "Failed to send email.";
    }
} else {
    echo "Invalid recipient email address: $to";
}
?>

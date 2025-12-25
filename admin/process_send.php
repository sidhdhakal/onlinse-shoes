<?php
include('../db/dbconn.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../function/PHPMailer/Exception.php';
require '../function/PHPMailer/PHPMailer.php';
require '../function/PHPMailer/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject = $_POST['subject'];
    $messageContent = $_POST['message'];

    $query = "SELECT email FROM subscribers WHERE status = 'active'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $mail = new PHPMailer(true);

        // 1. Set up Server Settings ONCE (Outside the loop)
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'siddharthadhakal54@gmail.com'; // CHANGE THIS
            $mail->Password   = 'czbj lmxo mkmy newt';    // CHANGE THIS
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->setFrom('siddharthadhakal54@gmail.com', 'Stylish Store');
            $mail->isHTML(true);
            $mail->Subject = $subject;
        } catch (Exception $e) {
            die("Mail server setup failed: {$mail->ErrorInfo}");
        }

        // 2. The Sending Loop
        $sentCount = 0;
        $failCount = 0;

        while($row = $result->fetch_assoc()) {
            try {
                $mail->clearAddresses(); 
                $mail->addAddress($row['email']); 
                $mail->Body = $messageContent;

                if($mail->send()) {
                    $sentCount++;
                }
            } catch (Exception $e) {
                // If one email fails, we log it and CONTINUE to the next one
                error_log("Failed to send to: " . $row['email']);
                $failCount++;
            }
        }
        echo "Done! Sent: <strong>$sentCount</strong> | Failed: <strong>$failCount</strong>";

    } else {
        echo "No active subscribers found.";
    }
}
?>
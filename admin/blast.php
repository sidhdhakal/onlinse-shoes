<?php
require_once '../db/dbconn.php';

// 1. Fetch all emails
$query = "SELECT email FROM subscribers";
$result = $conn->query($query);

$subject = "Check out our new Football Gear!";
$message = "Hi there! Visit our store at yoursite.com to see our latest arrivals.";
$headers = "From: marketing@yoursite.com";

// 2. Loop and send
$count = 0;
while ($row = $result->fetch_assoc()) {
    if (mail($row['email'], $subject, $message, $headers)) {
        $count++;
    }
}

echo "Successfully sent to $count subscribers.";
?>
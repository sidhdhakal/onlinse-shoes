<?php
require_once 'db/dbconn.php'; // Use your existing DB connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // "INSERT IGNORE" prevents errors if the email already exists
        $stmt = $conn->prepare("INSERT IGNORE INTO subscribers (email) VALUES (?)");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        
        echo "Thanks for subscribing!";
    } else {
        echo "Invalid email address.";
    }
}
?>
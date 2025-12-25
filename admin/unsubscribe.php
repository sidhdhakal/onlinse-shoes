<?php
include('db/dbconn.php');

if(isset($_GET['email'])) {
    $email = mysqli_real_escape_string($conn, $_GET['email']);
    
    // Set status to inactive instead of deleting (better for record keeping)
    $query = "UPDATE subscribers SET status = 'inactive' WHERE email = '$email'";
    
    if($conn->query($query)) {
        echo "<h1>Unsubscribed Successfully</h1><p>You will no longer receive emails from us.</p>";
    }
}
?>
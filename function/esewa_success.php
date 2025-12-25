<?php
include("../db/dbconn.php");
include("session.php");

// eSewa V2 returns a 'data' parameter in GET which is a Base64 encoded JSON string
if (isset($_GET['data'])) {
    $encodedData = $_GET['data'];
    $decodedData = base64_decode($encodedData);
    
    // FIXED: Changed json_json_decode to json_decode
    $jsonResponse = json_decode($decodedData, true);

    // Extract necessary information from the response
    $status = $jsonResponse['status']; 
    $total_amount = $jsonResponse['total_amount'];
    $transaction_uuid = $jsonResponse['transaction_uuid']; 
    $transaction_code = $jsonResponse['transaction_code']; 

    // Extract the original Transaction ID (TID) from the UUID
    $parts = explode('-', $transaction_uuid);
    $t_id = $parts[0]; 

    if ($status === 'COMPLETE') {
        // 1. Update the Transaction Status in the database
        // Using NOW() to set the current date/time of payment
        $update = $conn->query("UPDATE `transaction` SET 
            order_stat = 'Confirmed', 
            order_date = NOW() 
            WHERE transaction_id = '$t_id'") or die(mysqli_error($conn));

        if ($update) {
            // 2. Redirect to the receipt page
            echo "<script>alert('Payment Successful! eSewa Ref: $transaction_code');</script>";
            echo "<script>window.location = '../receipt.php?tid=$t_id';</script>";
        }
    } else {
        echo "Payment was not completed. Status: " . $status;
    }
} else {
    echo "Invalid Request. No data received from eSewa.";
}
?>
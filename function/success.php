<?php
include("../db/dbconn.php");

$oid  = $_GET['oid'];   // transaction id
$amt  = $_GET['amt'];
$refId = $_GET['refId']; // eSewa reference id

// Update transaction as PAID
$conn->query("UPDATE transaction 
              SET status='Paid', reference_no='$refId' 
              WHERE transaction_id='$oid'");

header("Location: ../order_success.php?tid=".$oid);
exit();

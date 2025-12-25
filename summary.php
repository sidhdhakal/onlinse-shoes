<?php
    include("db/dbconn.php");
    include("function/session.php");

    if(!isset($_GET['tid'])) { 
        header("location: home.php"); 
        exit(); 
    }
    
    // 1. Clean the ID
    $t_id = trim($_GET['tid']);
    $t_id = str_replace(' ', '', $t_id); 
    $t_id = mysqli_real_escape_string($conn, $t_id);

    // 2. Fetch Transaction
    $query = $conn->query("SELECT * FROM transaction WHERE transaction_id = '$t_id'") or die (mysqli_error($conn));
    if($query->num_rows == 0) {
        die("Error: Transaction ID $t_id not found.");
    }
    
    $fetch_trans = $query->fetch_array();
    $amnt = $fetch_trans['amount'];

    // 3. eSewa Configuration (UPDATED SECRET KEY)
    $epay_url = "https://rc-epay.esewa.com.np/api/epay/main/v2/form"; 
    $merchant_code = "EPAYTEST"; 
    $secret_key = "8gBm/:&EnhH.1/q"; // <--- THIS IS THE CORRECT TEST KEY
    
    // 4. Format Amount (eSewa V2 prefers no trailing zeros for whole numbers)
    $total_amount = (string)((float)$amnt); 
    
    // 5. Create a unique UUID for this session
    // We use a simple format to avoid any special character encoding issues
    $transaction_uuid = $t_id . "-" . date("YmdHis"); 

    // 6. Generate Signature
    // String format: total_amount=X,transaction_uuid=Y,product_code=Z
    $data_to_sign = "total_amount=$total_amount,transaction_uuid=$transaction_uuid,product_code=$merchant_code";
    
    $hash = hash_hmac('sha256', $data_to_sign, $secret_key, true);
    $signature = base64_encode($hash);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Summary | STYLISH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root { --primary-red: #e61e2a; --text-dark: #1a1a1a; --bg-light: #f9f9f9; }
        body { font-family: 'Inter', sans-serif; color: var(--text-dark); background-color: #fff; }
        
        .navbar { padding: 20px 0; border-bottom: 1px solid #eee; background: #fff; }
        .navbar-brand { font-weight: 800; font-size: 24px; text-transform: uppercase; letter-spacing: -1px; }
        .navbar-brand span { color: var(--primary-red); }

        .summary-card { background: #fff; border: 1px solid #eee; border-radius: 15px; padding: 40px; margin-top: 50px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .table thead { background: var(--bg-light); }
        .table thead th { font-size: 12px; text-transform: uppercase; letter-spacing: 1px; padding: 15px; border: none; }
        
        .payment-box { background: var(--bg-light); border-radius: 12px; padding: 30px; text-align: center; }
        .total-label { font-size: 12px; text-transform: uppercase; font-weight: 700; color: #888; }
        .total-amount-display { font-weight: 800; font-size: 36px; color: var(--primary-red); margin-bottom: 20px; }
        
        .btn-esewa { 
            background: #60bb46; 
            color: #fff; 
            border-radius: 8px; 
            padding: 16px; 
            font-weight: 700; 
            border: none; 
            width: 100%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            gap: 10px;
            transition: 0.3s;
        }
        .btn-esewa:hover { background: #52a03b; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(96, 187, 70, 0.3); }
        
        .footer-note { font-size: 13px; color: #777; line-height: 1.6; }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar sticky-top">
        <div class="container">
            <a class="navbar-brand" href="home.php">Stylish<span>.</span></a>
            <div class="d-flex align-items-center">
                <span class="badge bg-dark rounded-pill px-3">Transaction #<?php echo $t_id; ?></span>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="summary-card">
                    <h2 class="fw-800 mb-4">Review Your Order</h2>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Product Description</th>
                                    <th>Size</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $query2 = $conn->query("SELECT * FROM transaction_detail 
                                                           LEFT JOIN product ON product.product_id = transaction_detail.product_id 
                                                           WHERE transaction_detail.transaction_id = '$t_id'") or die (mysqli_error($conn));
                                    while($row = $query2->fetch_array()){
                                ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?php echo $row['product_name']; ?></div>
                                        <div class="text-muted small">ID: <?php echo $row['product_id']; ?></div>
                                    </td>
                                    <td><span class="badge bg-light text-dark border"><?php echo $row['product_size']; ?></span></td>
                                    <td class="text-center"><?php echo $row['order_qty']; ?></td>
                                    <td class="text-end fw-bold">Rs. <?php echo number_format($row['product_price'] * $row['order_qty'], 2); ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="row mt-5 align-items-center">
                        <div class="col-md-6">
                            <div class="footer-note pe-lg-5">
                                <i class="fa-solid fa-shield-halved text-success me-2"></i>
                                <strong>Secure Checkout</strong><br>
                                You will be redirected to eSewa's official secure portal to complete this transaction. 
                                Stylish. does not store your payment credentials.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="payment-box">
                                <div class="total-label">Payable Amount</div>
                                <div class="total-amount-display">Rs. <?php echo number_format($amnt, 2); ?></div>
                               <form action="<?php echo $epay_url; ?>" method="POST">
    <!-- Mandatory Fields for Signature -->
    <input type="hidden" name="amount" value="<?php echo $total_amount; ?>">
    <input type="hidden" name="total_amount" value="<?php echo $total_amount; ?>">
    <input type="hidden" name="transaction_uuid" value="<?php echo $transaction_uuid; ?>">
    <input type="hidden" name="product_code" value="<?php echo $merchant_code; ?>">
    
    <!-- Other Required Fields -->
    <input type="hidden" name="tax_amount" value="0">
    <input type="hidden" name="product_service_charge" value="0">
    <input type="hidden" name="product_delivery_charge" value="0">
    
    <!-- Success/Failure URLs (Ensure port 8081 is correct for your local setup) -->
    <input type="hidden" name="success_url" value="http://localhost:8081/function/esewa_success.php">
    <input type="hidden" name="failure_url" value="http://localhost:8081/summary.php?tid=<?php echo $t_id; ?>">
    
    <!-- Signature Fields -->
    <input type="hidden" name="signed_field_names" value="total_amount,transaction_uuid,product_code">
    <input type="hidden" name="signature" value="<?php echo $signature; ?>">
    
    <button type="submit" class="btn-esewa">
        <img src="https://esewa.com.np/common/images/esewa-logo.png" height="20" alt="eSewa">
        PAY WITH eSEWA
    </button>
</form>
                                <div class="mt-3">
                                    <a href="home.php" class="text-muted small text-decoration-none">
                                        <i class="fa-solid fa-arrow-left me-1"></i> Cancel and Return
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
	include("../function/session.php");
	include("../db/dbconn.php");

    // Fetch Admin Data
    $id = (int) $_SESSION['id'];
    $query_admin = $conn->query("SELECT * FROM admin WHERE adminid = '$id'") or die(mysqli_error($conn));
    $fetch_admin = $query_admin->fetch_array();

    // Fetch Transaction Details
    if(!isset($_GET['tid'])) { header("location: transaction.php"); exit(); }
    $t_id = mysqli_real_escape_string($conn, $_GET['tid']);
    $query_trans = $conn->query("SELECT * FROM transaction WHERE transaction_id = '$t_id'") or die(mysqli_error($conn));
    $fetch_trans = $query_trans->fetch_array();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin | Order Details</title>
	<link rel="icon" href="../img/logo.jpg" />
    
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	
	<style>
		:root {
			--primary-red: #e61e2a;
			--text-dark: #1a1a1a;
            --bg-light: #f8f9fa;
            --sidebar-width: 260px;
		}

		body { font-family: 'Inter', sans-serif; color: var(--text-dark); background-color: var(--bg-light); overflow-x: hidden; }

		/* --- ADMIN NAVIGATION --- */
		.admin-nav { background: #fff; border-bottom: 1px solid #eee; padding: 15px 30px; position: fixed; width: 100%; top: 0; z-index: 1000; }
		.navbar-brand { font-weight: 800; font-size: 22px; text-transform: uppercase; letter-spacing: -1px; }
		.navbar-brand span { color: var(--primary-red); }

		/* --- SIDEBAR --- */
		.sidebar { width: var(--sidebar-width); background: #fff; height: 100vh; position: fixed; top: 0; left: 0; padding-top: 80px; border-right: 1px solid #eee; }
        .nav-list { list-style: none; padding: 20px; }
        .nav-list li { margin-bottom: 5px; }
        .nav-list a { display: block; padding: 12px 20px; color: #555; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 14px; transition: 0.3s; }
        .nav-list a:hover, .nav-list a.active { background: var(--bg-light); color: var(--primary-red); }
        .nav-list i { width: 25px; }

		/* --- CONTENT AREA --- */
        .main-content { margin-left: var(--sidebar-width); padding: 110px 40px 40px; }
        
        .receipt-card { background: #fff; border: 1px solid #eee; border-radius: 15px; padding: 50px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); max-width: 800px; margin: auto; }
        .receipt-header { border-bottom: 2px solid var(--bg-light); padding-bottom: 30px; margin-bottom: 30px; }
        
        .table thead th { background: var(--bg-light); font-size: 11px; text-transform: uppercase; letter-spacing: 1px; padding: 15px; border: none; }
        .table tbody td { padding: 15px; vertical-align: middle; border-bottom: 1px solid #f8f9fa; }

        .btn-print { background: var(--text-dark); color: #fff; border-radius: 8px; padding: 12px 25px; font-weight: 700; border: none; transition: 0.3s; }
        .btn-print:hover { background: #333; transform: translateY(-2px); }

        /* PRINT STYLES */
        @media print {
            .admin-nav, .sidebar, .btn-print, .btn-back { display: none !important; }
            .main-content { margin-left: 0; padding: 0; }
            .receipt-card { border: none; box-shadow: none; width: 100%; max-width: 100%; }
            body { background: #fff; }
        }
	</style>
</head>
<body>

	<!-- Top Navigation -->
	<nav class="admin-nav d-flex justify-content-between align-items-center">
		<a class="navbar-brand" href="admin_home.php">Stylish<span>.</span> Admin</a>
		<div class="d-flex align-items-center gap-3">
			<span class="text-muted small fw-600">Welcome, <?php echo $fetch_admin['username']; ?></span>
			<a href="../function/admin_logout.php" class="btn btn-sm btn-outline-danger px-3 fw-bold">Logout</a>
		</div>
	</nav>

	<!-- Sidebar -->
	<div class="sidebar">
		<ul class="nav-list">
			<li><a href="admin_home.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
			<li><a href="admin_product.php"><i class="fa-solid fa-box"></i> Products</a></li>
			<li><a href="transaction.php" class="active"><i class="fa-solid fa-receipt"></i> Transactions</a></li>
			<li><a href="customer.php"><i class="fa-solid fa-users"></i> Customers</a></li>
			<li><a href="order.php"><i class="fa-solid fa-cart-shopping"></i> Orders</a></li>
		</ul>
	</div>

	<!-- Main Content -->
	<div class="main-content">
        <div class="container">
            
            <div class="d-flex justify-content-between align-items-center mb-4 max-width-800 m-auto" style="max-width: 800px;">
                <a href="transaction.php" class="btn btn-light btn-back fw-bold px-3">
                    <i class="fa-solid fa-arrow-left me-2"></i> Back to list
                </a>
                <button onclick="window.print()" class="btn-print">
                    <i class="fa-solid fa-print me-2"></i> Print Official Receipt
                </button>
            </div>

            <div class="receipt-card" id="printablediv">
                <div class="receipt-header text-center">
                    <div class="navbar-brand mb-1">Stylish<span>.</span></div>
                    <p class="text-muted small mb-4">Official Payment Receipt</p>
                    
                    <div class="row text-start mt-5">
                        <div class="col-6">
                            <span class="text-muted small text-uppercase fw-bold d-block">Transaction ID</span>
                            <h6 class="fw-800">#<?php echo $fetch_trans['transaction_id']; ?></h6>
                        </div>
                        <div class="col-6 text-end">
                            <span class="text-muted small text-uppercase fw-bold d-block">Order Date</span>
                            <h6 class="fw-800"><?php echo date("F d, Y", strtotime($fetch_trans['order_date'])); ?></h6>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th class="text-center">Size</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $query2 = $conn->query("SELECT * FROM transaction_detail LEFT JOIN product ON product.product_id = transaction_detail.product_id WHERE transaction_detail.transaction_id = '$t_id'") or die (mysqli_error($conn));
                                while($row = $query2->fetch_array()){
                            ?>
                            <tr>
                                <td>
                                    <span class="fw-bold d-block text-uppercase"><?php echo $row['product_name']; ?></span>
                                    <span class="text-muted x-small">Brand: <?php echo $row['brand']; ?></span>
                                </td>
                                <td class="text-center"><span class="badge bg-light text-dark border"><?php echo $row['product_size']; ?></span></td>
                                <td class="text-center fw-bold"><?php echo $row['order_qty']; ?></td>
                                <td class="text-end fw-800">Rs. <?php echo number_format($row['product_price'], 2); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="row mt-5">
                    <div class="col-6 mt-4">
                        <div class="border-top pt-2" style="width: 150px;">
                            <p class="small text-muted mb-0">Authorized Signature</p>
                        </div>
                    </div>
                    <div class="col-6 text-end">
                        <p class="text-muted mb-1 fw-bold small text-uppercase">Total Amount Payable</p>
                        <h2 class="fw-800" style="color: var(--primary-red);">Rs. <?php echo number_format($fetch_trans['amount'], 2); ?></h2>
                    </div>
                </div>

                <div class="mt-5 pt-5 text-center">
                    <p class="text-muted x-small">Thank you for shopping with Stylish Store Inc.</p>
                </div>
            </div>
        </div>
	</div>

	<!-- JS Dependencies -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
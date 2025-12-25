<?php
	include("../function/session.php");
	include("../db/dbconn.php");

    // Fetch Admin Info
    $admin_id = (int) $_SESSION['id'];
    $admin_query = $conn->query("SELECT * FROM admin WHERE adminid = '$admin_id'");
    $admin_fetch = $admin_query->fetch_array();

    // Fetch Order Stats
    $total_confirmed = $conn->query("SELECT * FROM transaction WHERE order_stat = 'Confirmed'")->num_rows;
    $revenue_query = $conn->query("SELECT sum(amount) as total FROM transaction WHERE order_stat = 'Confirmed'");
    $revenue_data = $revenue_query->fetch_array();
    $total_revenue = $revenue_data['total'] ? $revenue_data['total'] : 0;

    // Money Formatter Function
    function formatMoney($number, $fractional=false) {
        if ($fractional) { $number = sprintf('%.2f', $number); }
        while (true) {
            $replaced = preg_replace('/(-?\d+)(\d\d\d)/', '$1,$2', $number);
            if ($replaced != $number) { $number = $replaced; } else { break; }
        }
        return $number;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Orders Report - Online Shoe Store</title>
	
	<!-- Fonts & Icons -->
	<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	
	<!-- Bootstrap 5 -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	
	<style>
		:root {
			--primary-purple: #9c27b0;
			--warning-orange: #fb8c00;
			--success-green: #43a047;
		}

		body { background-color: #f5f5f5; font-family: 'Roboto', sans-serif; overflow-x: hidden; }
		
		/* Sidebar */
		#sidebar {
			min-width: 260px; max-width: 260px; min-height: 100vh; position: fixed; z-index: 1;
			background-image: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), url('https://images.unsplash.com/photo-1518005020453-99cf5186f851?q=80&w=1964&auto=format&fit=crop');
			background-size: cover; background-position: center center; color: #fff;
			box-shadow: 0 16px 38px -12px rgba(0,0,0,0.56);
		}
		.sidebar-header { padding: 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.2); font-weight: 700; }
		#sidebar ul { padding: 15px; }
		#sidebar ul li a {
			padding: 12px 15px; margin-bottom: 5px; display: flex; align-items: center; color: #fff; text-decoration: none; border-radius: 3px; font-size: 14px; transition: 0.3s;
		}
		#sidebar ul li a i { margin-right: 15px; font-size: 20px; }
		#sidebar ul li a:hover { background: rgba(255,255,255,0.1); }
		#sidebar ul li.active a { background-color: var(--warning-orange); box-shadow: 0 4px 20px 0 rgba(0,0,0,.14); }

		/* Content */
		#content { width: calc(100% - 260px); margin-left: 260px; padding: 30px; }

		/* Material Cards */
		.card-stats { border: none; border-radius: 6px; position: relative; margin-top: 20px; box-shadow: 0 1px 4px 0 rgba(0,0,0,0.14); background: #fff; }
		.card-stats .card-header {
			position: absolute; top: -20px; left: 15px; border-radius: 3px; padding: 15px;
			box-shadow: 0 4px 20px 0 rgba(0,0,0,.14), 0 7px 10px -5px rgba(0,0,0,.4);
		}
		.card-stats .card-header i { font-size: 24px; color: #fff; }
		.card-body-stats { text-align: right; padding: 10px 15px; }
		
		/* Report Table Card */
		.card-table { border: none; border-radius: 6px; box-shadow: 0 1px 4px 0 rgba(0,0,0,0.14); background: #fff; margin-top: 50px; }
		.card-table-header {
			background: linear-gradient(60deg, #ffa726, #fb8c00);
			color: #fff; padding: 20px; border-radius: 3px; margin: -20px 15px 10px;
			box-shadow: 0 4px 20px 0 rgba(0,0,0,.14), 0 7px 10px -5px rgba(255, 152, 0, 0.4);
		}

		.bg-orange { background: linear-gradient(60deg, #ffa726, #fb8c00) !important; }
		.bg-green  { background: linear-gradient(60deg, #66bb6a, #43a047) !important; }

		@media print {
			#sidebar, .navbar, .no-print { display: none !important; }
			#content { margin-left: 0; width: 100%; padding: 0; }
			.card-table { box-shadow: none; margin-top: 20px; }
			.card-table-header { background: #eee !important; color: #000 !important; box-shadow: none !important; margin: 0; }
		}
	</style>

	<script>
        function printFunc(divID) {
            var divElements = document.getElementById(divID).innerHTML;
            var oldPage = document.body.innerHTML;
            document.body.innerHTML = "<html><head><title>Orders Report</title></head><body>" + divElements + "</body>";
            window.print();
            document.body.innerHTML = oldPage;
            window.location.reload();
        }
	</script>
</head>
<body>

<div class="d-flex">
	<!-- Sidebar -->
	<nav id="sidebar">
		<div class="sidebar-header">CREATIVE SHOE</div>
		<ul class="list-unstyled">
			<li><a href="admin_home.php"><i class="material-icons">dashboard</i> Dashboard</a></li>
			<li><a href="admin_product.php"><i class="material-icons">inventory_2</i> Products</a></li>
			<li><a href="transaction.php"><i class="material-icons">receipt_long</i> Transactions</a></li>
			<li><a href="customer.php"><i class="material-icons">person</i> Customers</a></li>
			<li class="active"><a href="order.php"><i class="material-icons">shopping_bag</i> Orders</a></li>
			<li><a href="message.php"><i class="material-icons">mail</i> Messages</a></li>
			<li class="mt-5"><a href="../function/admin_logout.php" class="text-danger"><i class="material-icons">power_settings_new</i> Logout</a></li>
		</ul>
	</nav>

	<!-- Main Content -->
	<div id="content">
		<!-- Top Navbar -->
		<nav class="navbar navbar-expand-lg bg-white rounded shadow-sm mb-4 no-print">
			<div class="container-fluid px-3">
				<span class="navbar-brand fw-light">Orders & Revenue Report</span>
				<div class="ms-auto d-flex align-items-center">
					<button onclick="printFunc('printArea')" class="btn btn-dark btn-sm me-3">
						<i class="fa fa-print me-1"></i> Print Report
					</button>
					<span class="fw-bold me-2 text-muted"><?php echo $admin_fetch['username']; ?></span>
					<i class="material-icons text-muted">account_circle</i>
				</div>
			</div>
		</nav>

		<!-- Stats Row -->
		<div class="row no-print">
			<div class="col-md-6">
				<div class="card card-stats">
					<div class="card-header bg-orange"><i class="material-icons">assignment_turned_in</i></div>
					<div class="card-body-stats">
						<p class="text-muted mb-0">Total Confirmed Orders</p>
						<h3 class="fw-light"><?php echo $total_confirmed; ?></h3>
					</div>
				</div>
			</div>
			<div class="col-md-6">
				<div class="card card-stats">
					<div class="card-header bg-green"><i class="material-icons">monetization_on</i></div>
					<div class="card-body-stats">
						<p class="text-muted mb-0">Total Revenue</p>
						<h3 class="fw-light">Php <?php echo formatMoney($total_revenue); ?></h3>
					</div>
				</div>
			</div>
		</div>

		<!-- Report Table Card -->
		<div id="printArea">
			<div class="card card-table">
				<div class="card-table-header d-flex justify-content-between align-items-center">
					<h4 class="mb-0 fw-light">Confirmed Orders Summary</h4>
					<span class="small no-print">As of <?php echo date("F d, Y"); ?></span>
				</div>
				<div class="card-body px-4 pb-4">
					<div class="table-responsive mt-3">
						<table class="table table-hover align-middle">
							<thead class="text-warning">
								<tr>
									<th>Product Name</th>
									<th>Transaction ID</th>
									<th class="text-end">Amount</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$Q1 = $conn->query("SELECT * FROM transaction WHERE order_stat = 'Confirmed' ORDER BY transaction_id DESC");
								while($r1 = $Q1->fetch_array()){
									$tid = $r1['transaction_id'];
									// Get detail of product
									$Q2 = $conn->query("SELECT * FROM transaction_detail LEFT JOIN product ON product.product_id = transaction_detail.product_id WHERE transaction_detail.transaction_id = '$tid' ");
									$r2 = $Q2->fetch_array();
									
									if($r2) {
										echo "<tr>";
										echo "<td class='fw-bold'>".$r2['product_name']."</td>";
										echo "<td>#".$tid."</td>";
										echo "<td class='text-end'>Php ".formatMoney($r2['product_price'])."</td>";
										echo "</tr>";
									}
								}
								?>
							</tbody>
							<tfoot class="table-light">
								<tr>
									<td></td>
									<td class="text-end fw-bold text-uppercase">Total Revenue:</td>
									<td class="text-end fw-bold text-success fs-5">Php <?php echo formatMoney($total_revenue); ?></td>
								</tr>
							</tfoot>
						</table>
					</div>
					<div class="mt-4 text-center d-none d-print-block">
						<hr>
						<p>Authorized Signature: __________________________</p>
						<small>Report generated on <?php echo date("Y-m-d H:i:s"); ?></small>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
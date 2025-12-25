<?php
	include("../function/session.php");
	include("../db/dbconn.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Admin Dashboard - Online Shoe Store</title>
	<!-- Google Fonts & Icons -->
	<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<!-- Bootstrap 5 -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	
	<style>
		body { background-color: #f8f9fa; font-family: 'Roboto', sans-serif; }
		
		/* Sidebar Styling */
		#sidebar {
			min-width: 260px;
			max-width: 260px;
			background: linear-gradient(180deg, #333 0%, #000 100%);
			color: #fff;
			min-height: 100vh;
			position: fixed;
			transition: all 0.3s;
		}
		#sidebar .sidebar-header { padding: 20px; text-align: center; border-bottom: 1px solid #444; }
		#sidebar ul li a {
			padding: 15px 25px;
			display: block;
			color: rgba(255,255,255,0.8);
			text-decoration: none;
			font-size: 14px;
		}
		#sidebar ul li a:hover { background: rgba(255,255,255,0.1); color: #fff; }
		#sidebar ul li.active > a { background: #9c27b0; color: #fff; border-radius: 4px; margin: 0 10px; }

		/* Main Content Area */
		#content { width: calc(100% - 260px); margin-left: 260px; padding: 20px; }

		/* Material Stats Cards */
		.card-stats { margin-top: 30px; border: none; border-radius: 6px; box-shadow: 0 1px 4px 0 rgba(0,0,0,0.14); }
		.card-stats .card-header {
			float: left;
			padding: 15px;
			margin-top: -20px;
			margin-right: 15px;
			border-radius: 3px;
			background: #999;
			position: relative;
			box-shadow: 0 4px 20px 0 rgba(0,0,0,.14), 0 7px 10px -5px rgba(0,0,0,.4);
		}
		.card-stats .card-header i { font-size: 36px; color: #fff; width: 56px; height: 56px; text-align: center; line-height: 56px; }
		.card-header-warning { background: linear-gradient(60deg, #ffa726, #fb8c00) !important; }
		.card-header-success { background: linear-gradient(60deg, #66bb6a, #43a047) !important; }
		.card-header-danger { background: linear-gradient(60deg, #ef5350, #e53935) !important; }
		.card-header-info { background: linear-gradient(60deg, #26c6da, #00acc1) !important; }

		.card-stats .card-content { text-align: right; padding-top: 10px; }
		.card-stats .card-category { color: #999; font-size: 14px; }
		.card-stats .card-title { font-size: 25px; margin: 0; }
		.card-footer { border-top: 1px solid #eee !important; background: none; font-size: 12px; color: #999; padding: 10px 15px; }
	</style>

	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://code.highcharts.com/highcharts.js"></script>
	
	<script type="text/javascript">
		$(function () {
			$('#chart-container').highcharts({
				chart: { type: 'pie', backgroundColor: null },
				title: { text: 'Product Brand Share <?php echo date("Y"); ?>' },
				plotOptions: {
					pie: { allowPointSelect: true, cursor: 'pointer', dataLabels: { enabled: true } }
				},
				series: [{
					name: 'Total Products',
					data: [
						<?php
						$result = $conn->query("SELECT brand FROM product Group by brand");
						while($row = $result->fetch_array()){
							$brnd = $row['brand'];
							$result1 = $conn->query("SELECT * FROM product WHERE brand = '$brnd'");
							echo "['".$brnd."', ".$result1->num_rows."],";
						}
						?>
					]
				}]
			});
		});
	</script>
</head>
<body>

<div class="d-flex">
	<!-- Sidebar -->
	<nav id="sidebar">
		<div class="sidebar-header">
			<h4>CREATIVE SHOE</h4>
		</div>
		<ul class="list-unstyled">
			<li class="active"><a href="admin_home.php"><i class="fa fa-dashboard me-2"></i> Dashboard</a></li>
			<li><a href="admin_product.php"><i class="fa fa-store me-2"></i> Products</a></li>
			<li><a href="transaction.php"><i class="fa fa-exchange-alt me-2"></i> Transactions</a></li>
			<li><a href="customer.php"><i class="fa fa-users me-2"></i> Customers</a></li>
			<li><a href="order.php"><i class="fa fa-shopping-cart me-2"></i> Orders</a></li>
			<li><a href="send_marketing.php"><i class="fa fa-cog me-2"></i> Send Marketing</a></li>
			<li><a href="../function/admin_logout.php" class="text-danger"><i class="fa fa-power-off me-2"></i> Logout</a></li>
		</ul>
	</nav>

	<!-- Main Content -->
	<div id="content">
		<!-- Top Navbar -->
		<nav class="navbar navbar-expand-lg navbar-light bg-white px-4 py-3 shadow-sm rounded">
			<div class="container-fluid">
				<span class="navbar-brand">Dashboard</span>
				<div class="ms-auto">
					<?php
						$id = (int) $_SESSION['id'];
						$query = $conn->query ("SELECT * FROM admin WHERE adminid = '$id' ");
						$fetch = $query->fetch_array();
					?>
					<span class="me-3 text-muted">Welcome, <strong><?php echo $fetch['username']; ?></strong></span>
				</div>
			</div>
		</nav>

		<!-- Stats Cards Row -->
		<div class="row mt-4">
			<!-- Used Space -->
			<div class="col-lg-3 col-md-6">
				<div class="card card-stats">
					<div class="card-header card-header-warning">
						<i class="fa fa-copy"></i>
					</div>
					<div class="card-content px-3 pb-3">
						<p class="card-category">Used Space</p>
						<h3 class="card-title">49/50 <small>GB</small></h3>
					</div>
					<div class="card-footer">
						<i class="fa fa-exclamation-triangle text-danger"></i> <a href="#" class="text-decoration-none text-danger">Get More Space</a>
					</div>
				</div>
			</div>
			<!-- Revenue -->
			<div class="col-lg-3 col-md-6">
				<div class="card card-stats">
					<div class="card-header card-header-success">
						<i class="fa fa-store"></i>
					</div>
					<div class="card-content px-3 pb-3">
						<p class="card-category">Revenue</p>
						<h3 class="card-title">Rs.34,245</h3>
					</div>
					<div class="card-footer">
						<i class="fa fa-calendar"></i> Last 24 Hours
					</div>
				</div>
			</div>
			<!-- Fixed Issues -->
			<div class="col-lg-3 col-md-6">
				<div class="card card-stats">
					<div class="card-header card-header-danger">
						<i class="fa fa-info-circle"></i>
					</div>
					<div class="card-content px-3 pb-3">
						<p class="card-category">Fixed Issues</p>
						<h3 class="card-title">75</h3>
					</div>
					<div class="card-footer">
						<i class="fa fa-tag"></i> Tracked from Github
					</div>
				</div>
			</div>
			<!-- Followers -->
			<div class="col-lg-3 col-md-6">
				<div class="card card-stats">
					<div class="card-header card-header-info">
						<i class="fab fa-twitter"></i>
					</div>
					<div class="card-content px-3 pb-3">
						<p class="card-category">Followers</p>
						<h3 class="card-title">+245</h3>
					</div>
					<div class="card-footer">
						<i class="fa fa-history"></i> Just Updated
					</div>
				</div>
			</div>
		</div>

		<!-- Chart Section -->
		<div class="row mt-5">
			<div class="col-md-12">
				<div class="card shadow-sm border-0">
					<div class="card-body">
						<div id="chart-container" style="height: 500px;"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
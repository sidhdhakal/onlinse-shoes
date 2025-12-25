<?php
	include("../function/session.php");
	include("../db/dbconn.php");

    // Fetch Admin Info for Navbar
    $admin_id = (int) $_SESSION['id'];
    $admin_query = $conn->query("SELECT * FROM admin WHERE adminid = '$admin_id'");
    $admin_fetch = $admin_query->fetch_array();

    // Fetch Customer Statistics
    $total_customers = $conn->query("SELECT * FROM customer")->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Customers - Online Shoe Store</title>
	
	<!-- Fonts & Icons -->
	<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	
	<!-- Bootstrap 5 -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	
	<style>
		:root {
			--primary-purple: #9c27b0;
			--info-blue: #00acc1;
			--success-green: #43a047;
			--warning-orange: #fb8c00;
		}

		body { background-color: #eee; font-family: 'Roboto', sans-serif; overflow-x: hidden; }
		
		/* --- SIDEBAR --- */
		#sidebar {
			min-width: 260px; max-width: 260px; min-height: 100vh; position: fixed; z-index: 1;
			background-image: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), url('https://images.unsplash.com/photo-1518005020453-99cf5186f851?q=80&w=1964&auto=format&fit=crop');
			background-size: cover; background-position: center center; color: #fff;
			box-shadow: 0 16px 38px -12px rgba(0,0,0,0.56), 0 4px 25px 0 rgba(0,0,0,0.12);
		}
		.sidebar-header { padding: 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.2); font-weight: 700; letter-spacing: 1px; }
		#sidebar ul { padding: 15px; }
		#sidebar ul li a {
			padding: 12px 15px; margin-bottom: 5px; display: flex; align-items: center; color: #fff; text-decoration: none; border-radius: 3px; font-size: 14px; transition: 0.3s;
		}
		#sidebar ul li a i { margin-right: 15px; font-size: 20px; }
		#sidebar ul li a:hover { background: rgba(255,255,255,0.1); }
		#sidebar ul li.active a { background-color: var(--primary-purple); box-shadow: 0 4px 20px 0 rgba(0,0,0,.14); }

		/* --- CONTENT --- */
		#content { width: calc(100% - 260px); margin-left: 260px; padding: 30px; }

		/* --- STATS CARDS --- */
		.card-stats { border: none; border-radius: 6px; position: relative; margin-top: 20px; box-shadow: 0 1px 4px 0 rgba(0,0,0,0.14); background: #fff; }
		.card-stats .card-header {
			position: absolute; top: -20px; left: 15px; border-radius: 3px; padding: 15px;
			box-shadow: 0 4px 20px 0 rgba(0,0,0,.14), 0 7px 10px -5px rgba(0,0,0,.4);
		}
		.card-stats .card-header i { font-size: 24px; color: #fff; }
		.card-body-stats { text-align: right; padding: 10px 15px; }
		
		/* --- TABLE CARD --- */
		.card-table { border: none; border-radius: 6px; box-shadow: 0 1px 4px 0 rgba(0,0,0,0.14); background: #fff; margin-top: 50px; }
		.card-table-header {
			background: linear-gradient(60deg, #26c6da, #00acc1); /* Blue for Customers */
			color: #fff; padding: 20px; border-radius: 3px; margin: -20px 15px 10px;
			box-shadow: 0 4px 20px 0 rgba(0,0,0,.14), 0 7px 10px -5px rgba(0, 172, 193, 0.4);
		}

		.bg-blue   { background: linear-gradient(60deg, #26c6da, #00acc1) !important; }
		.bg-purple { background: linear-gradient(60deg, #ab47bc, #8e24aa) !important; }

		.table thead th { border-top: 0; border-bottom-width: 1px; font-weight: 300; font-size: 1.1rem; color: var(--info-blue); }
        .customer-name { font-weight: 500; color: #333; }
	</style>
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
			<li class="active"><a href="customer.php"><i class="material-icons">person</i> Customers</a></li>
			<li><a href="order.php"><i class="material-icons">shopping_cart</i> Orders</a></li>
			<li><a href="message.php"><i class="material-icons">mail</i> Messages</a></li>
			<li class="mt-5"><a href="../function/admin_logout.php" class="text-danger"><i class="material-icons">power_settings_new</i> Logout</a></li>
		</ul>
	</nav>

	<!-- Content -->
	<div id="content">
		<!-- Top Navbar -->
		<nav class="navbar navbar-expand-lg bg-white rounded shadow-sm mb-4">
			<div class="container-fluid px-3">
				<span class="navbar-brand fw-light">Customer Management</span>
				<div class="ms-auto d-flex align-items-center">
					<div class="text-end me-3">
						<small class="text-muted d-block">Logged in as</small>
						<span class="fw-bold"><?php echo $admin_fetch['username']; ?></span>
					</div>
					<i class="material-icons text-muted">account_circle</i>
				</div>
			</div>
		</nav>

		<!-- Stats Row -->
		<div class="row">
			<div class="col-md-6 col-lg-4">
				<div class="card card-stats">
					<div class="card-header bg-blue"><i class="material-icons">people</i></div>
					<div class="card-body-stats">
						<p class="text-muted mb-0">Total Registered</p>
						<h3 class="fw-light"><?php echo $total_customers; ?></h3>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-4">
				<div class="card card-stats">
					<div class="card-header bg-purple"><i class="material-icons">verified_user</i></div>
					<div class="card-body-stats">
						<p class="text-muted mb-0">Active Accounts</p>
						<h3 class="fw-light"><?php echo $total_customers; ?></h3>
					</div>
				</div>
			</div>
		</div>

		<!-- Customer Table Card -->
		<div class="card card-table">
			<div class="card-table-header d-flex justify-content-between align-items-center">
				<h4 class="mb-0 fw-light">Customer List</h4>
				<div class="w-25">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-0"><i class="material-icons text-muted" style="font-size: 18px;">search</i></span>
                        <input type="text" id="filter" class="form-control border-0 shadow-none" placeholder="Filter customers...">
                    </div>
                </div>
			</div>
			<div class="card-body px-4 pb-4">
				<div class="table-responsive mt-3">
					<table class="table table-hover align-middle">
						<thead>
							<tr>
								<th>Full Name</th>
								<th>Location</th>
								<th>Contacts</th>
								<th>Email Address</th>
							</tr>
						</thead>
						<tbody id="customerTable">
						<?php
							$query = $conn->query("SELECT * FROM `customer` ORDER BY lastname ASC");
							while($fetch = $query->fetch_array()) {
						?>
							<tr>
								<td class="customer-name">
                                    <?php echo $fetch['firstname']." ".$fetch['mi']." ".$fetch['lastname'];?>
                                </td>
								<td>
                                    <div class="small fw-bold text-dark"><?php echo $fetch['address']?></div>
                                    <div class="small text-muted"><?php echo $fetch['country']." - ".$fetch['zipcode']?></div>
                                </td>
								<td>
                                    <div class="small"><i class="fa fa-mobile-screen me-1 text-muted"></i> <?php echo $fetch['mobile']?></div>
                                    <div class="small"><i class="fa fa-phone me-1 text-muted"></i> <?php echo $fetch['telephone']?></div>
                                </td>
								<td>
                                    <a href="mailto:<?php echo $fetch['email']?>" class="text-decoration-none text-info">
                                        <?php echo $fetch['email']?>
                                    </a>
                                </td>
							</tr>
						<?php } ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function(){
    // Filter Table Search
    $("#filter").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#customerTable tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});
</script>

</body>
</html>
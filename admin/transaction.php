<?php
	include("../function/session.php");
	include("../db/dbconn.php");

	// Fetch Summary Stats for the Top Row
	$count_pending = $conn->query("SELECT * FROM transaction WHERE order_stat = '' OR order_stat = 'Pending'")->num_rows;
	$count_confirmed = $conn->query("SELECT * FROM transaction WHERE order_stat = 'Confirmed'")->num_rows;
	$total_sales_query = $conn->query("SELECT SUM(amount) as total FROM transaction WHERE order_stat = 'Confirmed'");
	$sales_data = $total_sales_query->fetch_array();
	$total_sales = $sales_data['total'] ? number_format($sales_data['total'], 2) : "0.00";
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Transactions - Online Shoe Store</title>
	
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
			--danger-red: #f44336;
		}

		body { background-color: #eee; font-family: 'Roboto', sans-serif; overflow-x: hidden; }
		
		/* SIDEBAR (Same as Admin Home) */
		#sidebar {
			min-width: 260px; max-width: 260px; min-height: 100vh; position: fixed; z-index: 1;
			background-image: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), url('https://images.unsplash.com/photo-1518005020453-99cf5186f851?q=80&w=1964&auto=format&fit=crop');
			background-size: cover; background-position: center center; color: #fff;
			box-shadow: 0 16px 38px -12px rgba(0,0,0,0.56), 0 4px 25px 0 rgba(0,0,0,0.12);
		}
		.sidebar-header { padding: 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.2); font-weight: 700; }
		#sidebar ul { padding: 15px; }
		#sidebar ul li a {
			padding: 12px 15px; margin-bottom: 5px; display: flex; align-items: center; color: #fff; text-decoration: none; border-radius: 3px; font-size: 14px; transition: 0.3s;
		}
		#sidebar ul li a i { margin-right: 15px; font-size: 20px; }
		#sidebar ul li a:hover { background: rgba(255,255,255,0.1); }
		#sidebar ul li.active a { background-color: var(--primary-purple); box-shadow: 0 4px 20px 0 rgba(0,0,0,.14); }

		/* CONTENT */
		#content { width: calc(100% - 260px); margin-left: 260px; padding: 30px; }

		/* STATS CARDS */
		.card-stats { border: none; border-radius: 6px; position: relative; margin-top: 20px; box-shadow: 0 1px 4px 0 rgba(0,0,0,0.14); background: #fff; }
		.card-stats .card-header {
			position: absolute; top: -20px; left: 15px; border-radius: 3px; padding: 15px;
			box-shadow: 0 4px 20px 0 rgba(0,0,0,.14), 0 7px 10px -5px rgba(0,0,0,.4);
		}
		.card-stats .card-header i { font-size: 24px; color: #fff; }
		.card-body-stats { text-align: right; padding: 10px 15px; }
		
		/* TABLE CARD */
		.card-table { border: none; border-radius: 6px; box-shadow: 0 1px 4px 0 rgba(0,0,0,0.14); background: #fff; margin-top: 50px; }
		.card-table-header {
			background: linear-gradient(60deg, #ab47bc, #8e24aa);
			color: #fff; padding: 20px; border-radius: 3px; margin: -20px 15px 10px;
			box-shadow: 0 4px 20px 0 rgba(0,0,0,.14), 0 7px 10px -5px rgba(156, 39, 176, 0.4);
		}

		/* BG COLORS */
		.bg-purple { background: linear-gradient(60deg, #ab47bc, #8e24aa) !important; }
		.bg-orange { background: linear-gradient(60deg, #ffa726, #fb8c00) !important; }
		.bg-green  { background: linear-gradient(60deg, #66bb6a, #43a047) !important; }
		.bg-blue   { background: linear-gradient(60deg, #26c6da, #00acc1) !important; }

		.btn-action { padding: 5px 10px; font-size: 12px; border-radius: 4px; }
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
			<li class="active"><a href="transaction.php"><i class="material-icons">receipt_long</i> Transactions</a></li>
			<li><a href="customer.php"><i class="material-icons">person</i> Customers</a></li>
			<li><a href="order.php"><i class="material-icons">shopping_cart</i> Orders</a></li>
			<li><a href="message.php"><i class="material-icons">mail</i> Messages</a></li>
			<li class="mt-5"><a href="../function/admin_logout.php" class="text-danger"><i class="material-icons">power_settings_new</i> Logout</a></li>
		</ul>
	</nav>

	<!-- Content -->
	<div id="content">
		<!-- Top Navbar -->
		<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg bg-white rounded shadow-sm mb-4">
    <div class="container-fluid px-3">
        <span class="navbar-brand fw-light">Transaction Management</span>
        <div class="ms-auto d-flex align-items-center">
            
            
            <!-- THE MISSING PART: Fetching Admin Info -->
            <?php
                $id = (int) $_SESSION['id'];
                $query = $conn->query("SELECT * FROM admin WHERE adminid = '$id'");
                $fetch = $query->fetch_array();
            ?>
            
            <div class="text-end me-3">
                <small class="text-muted d-block">Admin Account</small>
                <span class="fw-bold"><?php echo isset($fetch['username']) ? $fetch['username'] : 'Admin'; ?></span>
            </div>
            <i class="material-icons text-muted">account_circle</i>
        </div>
    </div>
</nav>

		<!-- Stats Row -->
		<div class="row">
			<div class="col-md-4">
				<div class="card card-stats">
					<div class="card-header bg-orange"><i class="material-icons">pending_actions</i></div>
					<div class="card-body-stats">
						<p class="text-muted mb-0">Pending Orders</p>
						<h3 class="fw-light"><?php echo $count_pending; ?></h3>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="card card-stats">
					<div class="card-header bg-green"><i class="material-icons">check_circle</i></div>
					<div class="card-body-stats">
						<p class="text-muted mb-0">Confirmed</p>
						<h3 class="fw-light"><?php echo $count_confirmed; ?></h3>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="card card-stats">
					<div class="card-header bg-blue"><i class="material-icons">payments</i></div>
					<div class="card-body-stats">
						<p class="text-muted mb-0">Total Sales</p>
						<h3 class="fw-light">Rs.<?php echo $total_sales; ?></h3>
					</div>
				</div>
			</div>
		</div>

		<!-- Transactions Table Card -->
		<div class="card card-table">
			<div class="card-table-header d-flex justify-content-between align-items-center">
				<h4 class="mb-0 fw-light">Transaction History</h4>
				<input type="text" id="filter" class="form-control form-control-sm w-25 border-0 shadow-sm" placeholder="Search transactions...">
			</div>
			<div class="card-body px-4 pb-4">
				<div class="table-responsive mt-3">
					<table class="table table-hover align-middle">
						<thead class="text-primary">
							<tr>
								<th>ID</th>
								<th>Date</th>
								<th>Customer</th>
								<th>Amount</th>
								<th>Status</th>
								<th class="text-end">Actions</th>
							</tr>
						</thead>
						<tbody id="transactionTable">
						<?php
							$query = $conn->query("SELECT * FROM transaction LEFT JOIN customer ON customer.customerid = transaction.customerid ORDER BY order_date DESC");
							while($fetch = $query->fetch_array()) {
								$id = $fetch['transaction_id'];
								$o_stat = $fetch['order_stat'];
								
								// Status Badge logic
								$badge_class = "bg-secondary";
								if($o_stat == 'Confirmed') $badge_class = "bg-success";
								elseif($o_stat == 'Cancelled') $badge_class = "bg-danger";
								elseif($o_stat == 'Pending' || $o_stat == '') { $badge_class = "bg-warning text-dark"; $o_stat = "Pending"; }
						?>
							<tr>
								<td>#<?php echo $id; ?></td>
								<td><?php echo date("M d, Y", strtotime($fetch['order_date'])); ?></td>
								<td><?php echo $fetch['firstname'].' '.$fetch['lastname']; ?></td>
								<td class="fw-bold">Rs.<?php echo number_format($fetch['amount'], 2); ?></td>
								<td><span class="badge <?php echo $badge_class; ?>"><?php echo $o_stat; ?></span></td>
								<td class="text-end">
									<a href="receipt.php?tid=<?php echo $id; ?>" class="btn btn-outline-info btn-sm btn-action">View</a>
									<?php if($o_stat == 'Pending'): ?>
										<a href="confirm.php?id=<?php echo $id; ?>" class="btn btn-success btn-sm btn-action">Confirm</a>
										<a href="cancel.php?id=<?php echo $id; ?>" class="btn btn-danger btn-sm btn-action">Cancel</a>
									<?php endif; ?>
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

<!-- Modernized Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-purple text-white">
				<h5 class="modal-title">Add New Product</h5>
				<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
			</div>
			<form method="post" enctype="multipart/form-data">
				<div class="modal-body">
					<?php include("random_id.php"); ?>
					<input type="hidden" name="product_code" value="<?php echo $code; ?>">
					
					<div class="mb-3">
						<label class="form-label small text-muted">Product Image</label>
						<input type="file" name="product_image" class="form-control" required>
					</div>
					<div class="mb-3">
						<input type="text" name="product_name" class="form-control" placeholder="Product Name" required>
					</div>
					<div class="row">
						<div class="col-md-6 mb-3">
							<input type="text" name="product_price" class="form-control" placeholder="Price ($)" required>
						</div>
						<div class="col-md-6 mb-3">
							<input type="text" name="product_size" class="form-control" placeholder="Size" required>
						</div>
					</div>
					<div class="mb-3">
						<input type="text" name="brand" class="form-control" placeholder="Brand Name" required>
					</div>
					<div class="mb-3">
						<input type="number" name="qty" class="form-control" placeholder="No. of Stock" required>
					</div>
					<input type="hidden" name="category" value="basketball">
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
					<button type="submit" name="add" class="btn btn-primary">Add Product</button>
				</div>
			</form>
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
        $("#transactionTable tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});
</script>

</body>
</html>
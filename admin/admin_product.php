<?php
	include("../function/session.php");
	include("../db/dbconn.php");

    // --- START PHP LOGIC: ADD PRODUCT ---
    if (isset($_POST['add'])) {
        $product_code = $_POST['product_code'];
        $product_name = $_POST['product_name'];
        $product_price = $_POST['product_price'];
        $product_size = $_POST['product_size'];
        $brand = $_POST['brand'];
        $category = $_POST['category'];
        $qty = $_POST['qty'];
        $code = rand(0,98987787866533499);

        $name = $code.$_FILES["product_image"]["name"];
        $temp = $_FILES["product_image"]["tmp_name"];
        $size = $_FILES["product_image"]["size"];
        $error = $_FILES["product_image"]["error"];

        if ($error > 0) {
            echo "<script>alert('Error uploading file!');</script>";
        } else {
            if($size > 30000000) {
                echo "<script>alert('File size too big!');</script>";
            } else {
                move_uploaded_file($temp, "../photo/".$name);
                $conn->query("INSERT INTO product (product_id, product_name, product_price, product_size, product_image, brand, category)
                VALUES ('$product_code','$product_name','$product_price','$product_size','$name', '$brand', '$category')");
                $conn->query("INSERT INTO stock (product_id, qty) VALUES ('$product_code','$qty')");
                header("location:admin_product.php");
            }
        }
    }

    // --- START PHP LOGIC: STOCK IN/OUT ---
    if(isset($_POST['stockin']) || isset($_POST['stockout'])){
        $pid = $_POST['pid'];
        $result = $conn->query("SELECT * FROM `stock` WHERE product_id='$pid'");
        $row = $result->fetch_array();
        $old_stck = $row['qty'];
        $new_stck = $_POST['new_stck'];
        
        if(isset($_POST['stockin'])) {
            $total = $old_stck + $new_stck;
        } else {
            $total = $old_stck - $new_stck;
        }
        
        $conn->query("UPDATE `stock` SET `qty` = '$total' WHERE `product_id`='$pid'");
        echo "<script>window.location = 'admin_product.php'</script>";
    }

    // Fetch Admin Info for Navbar
    $id = (int) $_SESSION['id'];
    $query_admin = $conn->query("SELECT * FROM admin WHERE adminid = '$id'");
    $fetch_admin = $query_admin->fetch_array();

    // Stats
    $total_items = $conn->query("SELECT * FROM product WHERE category='basketball'")->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Basketball Inventory - Admin</title>
	
	<!-- Fonts & Icons -->
	<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	
    <!-- Facebox for Stock In/Out Popups -->
    <link href="../facefiles/facebox.css" media="screen" rel="stylesheet" type="text/css" />

	<style>
		:root {
			--primary-purple: #9c27b0;
			--success-green: #43a047;
			--warning-orange: #fb8c00;
			--danger-red: #f44336;
		}

		body { background-color: #eee; font-family: 'Roboto', sans-serif; overflow-x: hidden; }
		
		/* --- SIDEBAR --- */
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
		#sidebar ul li.active a { background-color: var(--success-green); box-shadow: 0 4px 20px 0 rgba(0,0,0,.14); }

		/* --- CONTENT --- */
		#content { width: calc(100% - 260px); margin-left: 260px; padding: 30px; }

		/* --- MATERIAL CARDS --- */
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
			background: linear-gradient(60deg, #66bb6a, #43a047);
			color: #fff; padding: 20px; border-radius: 3px; margin: -20px 15px 10px;
			box-shadow: 0 4px 20px 0 rgba(0,0,0,.14), 0 7px 10px -5px rgba(76, 175, 80, 0.4);
		}

		.bg-green  { background: linear-gradient(60deg, #66bb6a, #43a047) !important; }
		.product-thumb { border-radius: 4px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
	</style>
</head>
<body>

<div class="d-flex">
	<!-- Sidebar -->
	<nav id="sidebar">
		<div class="sidebar-header">CREATIVE SHOE</div>
		<ul class="list-unstyled">
			<li><a href="admin_home.php"><i class="material-icons">dashboard</i> Dashboard</a></li>
			<li class="active"><a href="admin_product.php"><i class="material-icons">inventory_2</i> Products</a></li>
			<li><a href="transaction.php"><i class="material-icons">receipt_long</i> Transactions</a></li>
			<li><a href="customer.php"><i class="material-icons">person</i> Customers</a></li>
			<li><a href="order.php"><i class="material-icons">shopping_bag</i> Orders</a></li>
			<li><a href="message.php"><i class="material-icons">mail</i> Messages</a></li>
			<li class="mt-5"><a href="../function/admin_logout.php" class="text-danger"><i class="material-icons">power_settings_new</i> Logout</a></li>
		</ul>
	</nav>

	<!-- Content -->
	<div id="content">
		<!-- Navbar -->
		<nav class="navbar navbar-expand-lg bg-white rounded shadow-sm mb-4">
			<div class="container-fluid px-3">
				<span class="navbar-brand fw-light">Basketball Inventory</span>
				<div class="ms-auto d-flex align-items-center">
					<button class="btn btn-success btn-sm me-3" data-bs-toggle="modal" data-bs-target="#add">
						<i class="fa fa-plus me-1"></i> Add Product
					</button>
					<span class="fw-bold me-2 text-muted"><?php echo $fetch_admin['username']; ?></span>
					<i class="material-icons text-muted">account_circle</i>
				</div>
			</div>
		</nav>

		<!-- Stats Row -->
		<div class="row">
			<div class="col-md-4">
				<div class="card card-stats">
					<div class="card-header bg-green shadow"><i class="material-icons">sports_basketball</i></div>
					<div class="card-body-stats">
						<p class="text-muted mb-0">Total Products</p>
						<h3 class="fw-light"><?php echo $total_items; ?></h3>
					</div>
				</div>
			</div>
		</div>

		<!-- Table Card -->
		<div class="card card-table">
			<div class="card-table-header d-flex justify-content-between align-items-center">
				<h4 class="mb-0 fw-light">Basketball Stock Management</h4>
				<input type="text" id="filter" class="form-control form-control-sm w-25 border-0 shadow-sm" placeholder="Search product...">
			</div>
			<div class="card-body px-4 pb-4">
				<div class="table-responsive mt-3">
					<table class="table table-hover align-middle">
						<thead class="text-success">
							<tr>
								<th>Image</th>
								<th>Product Name</th>
								<th>Price</th>
								<th>Size</th>
								<th>Stock</th>
								<th class="text-end">Action</th>
							</tr>
						</thead>
						<tbody id="productTable">
						<?php
							$query = $conn->query("SELECT * FROM `product` WHERE category='basketball' ORDER BY product_id DESC");
							while($fetch = $query->fetch_array()) {
								$id = $fetch['product_id'];
								$query1 = $conn->query("SELECT * FROM `stock` WHERE product_id='$id'");
								$fetch1 = $query1->fetch_array();
						?>
							<tr class="del<?php echo $id?>">
								<td><img class="product-thumb" src="../photo/<?php echo $fetch['product_image']?>" height="50" width="60"></td>
								<td class="fw-bold"><?php echo $fetch['product_name']?></td>
								<td>Php <?php echo number_format($fetch['product_price'], 2)?></td>
								<td><span class="badge bg-light text-dark border"><?php echo $fetch['product_size']?></span></td>
								<td>
                                    <span class="fw-bold <?php echo ($fetch1['qty'] < 10) ? 'text-danger' : ''; ?>">
                                        <?php echo $fetch1['qty']?>
                                    </span>
                                </td>
								<td class="text-end">
									<a href="stockin.php?id=<?php echo $id; ?>" class="btn btn-outline-success btn-sm" rel="facebox"><i class="fa fa-plus me-1"></i> Stock In</a>
									<a href="stockout.php?id=<?php echo $id; ?>" class="btn btn-outline-danger btn-sm" rel="facebox"><i class="fa fa-minus me-1"></i> Stock Out</a>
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

<!-- MODERN ADD PRODUCT MODAL -->
<div class="modal fade" id="add" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header bg-green text-white">
				<h5 class="modal-title">Add New Basketball Shoe</h5>
				<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
			</div>
			<form method="post" enctype="multipart/form-data">
				<div class="modal-body px-4">
					<?php include("random_id.php"); ?>
					<input type="hidden" name="product_code" value="<?php echo $code; ?>">
					<input type="hidden" name="category" value="basketball">
					
					<div class="mb-3">
						<label class="form-label small text-muted">Product Image</label>
						<input type="file" name="product_image" class="form-control" required>
					</div>
					<div class="mb-3">
						<input type="text" name="product_name" class="form-control" placeholder="Product Name" required>
					</div>
					<div class="row">
						<div class="col-6 mb-3">
							<input type="text" name="product_price" class="form-control" placeholder="Price (Numeric)" required>
						</div>
						<div class="col-6 mb-3">
							<input type="text" name="product_size" class="form-control" placeholder="Size" maxlength="2" required>
						</div>
					</div>
					<div class="mb-3">
						<input type="text" name="brand" class="form-control" placeholder="Brand Name" required>
					</div>
					<div class="mb-3">
						<input type="number" name="qty" class="form-control" placeholder="Initial Stock Count" required>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
					<button type="submit" name="add" class="btn btn-success px-4">Save Product</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- SCRIPTS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../facefiles/jquery-1.2.2.pack.js" type="text/javascript"></script>
<script src="../facefiles/facebox.js" type="text/javascript"></script>

<script type="text/javascript">
    $(document).ready(function($) {
        // Initialize Facebox
        $('a[rel*=facebox]').facebox();

        // Search Filter
        $("#filter").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#productTable tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });
</script>

</body>
</html>
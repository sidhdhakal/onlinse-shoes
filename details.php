<?php
	include("function/session.php");
	include("db/dbconn.php");
	include("function/cash.php");
	include("function/paypal.php");

    // Fetch User Data for Navbar and Profile
    $user_id = (int) $_SESSION['id'];
    $query_user = $conn->query("SELECT * FROM customer WHERE customerid = '$user_id'") or die(mysqli_error($conn));
    $fetch = $query_user->fetch_array();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Product Details | STYLISH</title>
	<link rel="icon" href="img/logo.jpg" />
    
    <!-- Modern Fonts & Frameworks -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	
	<style>
		:root {
			--primary-red: #e61e2a;
			--text-dark: #1a1a1a;
            --bg-light: #f9f9f9;
		}

		body { font-family: 'Inter', sans-serif; color: var(--text-dark); background-color: #fff; overflow-x: hidden; }

		/* --- NAVIGATION --- */
		.navbar { padding: 20px 0; border-bottom: 1px solid #eee; background: #fff; }
		.navbar-brand { font-weight: 800; font-size: 24px; letter-spacing: -1px; text-transform: uppercase; line-height: 1; }
		.navbar-brand span { color: var(--primary-red); }
		.nav-link { font-weight: 600; color: var(--text-dark) !important; font-size: 13px; text-transform: uppercase; margin: 0 15px; letter-spacing: 1px; }
        .nav-icon { color: var(--text-dark); text-decoration: none; font-size: 18px; transition: 0.3s; position: relative; }
        .nav-icon:hover { color: var(--primary-red); }

		/* --- PRODUCT DETAILS LAYOUT --- */
        .details-container { margin-top: 60px; margin-bottom: 100px; }
        .product-image-holder { 
            background: var(--bg-light); border-radius: 20px; padding: 40px; 
            display: flex; align-items: center; justify-content: center; height: 500px;
        }
        .product-image-holder img { max-width: 100%; max-height: 100%; object-fit: contain; }
        
        .product-info-side { padding-left: 40px; }
        .product-category-tag { color: var(--primary-red); font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px; display: block; }
        .product-main-title { font-weight: 800; font-size: 42px; margin-bottom: 15px; text-transform: uppercase; }
        .product-main-price { font-weight: 400; font-size: 28px; color: #555; margin-bottom: 30px; }
        
        .spec-label { font-weight: 700; font-size: 14px; margin-bottom: 5px; color: #888; text-transform: uppercase; }
        .spec-value { font-weight: 600; font-size: 18px; margin-bottom: 25px; }

		/* --- BUTTONS --- */
		.btn-dark-custom { background: #000; color: #fff; border-radius: 8px; padding: 15px 40px; font-weight: 700; border: none; transition: 0.3s; }
        .btn-dark-custom:hover { background: #333; transform: translateY(-2px); }
        .btn-outline-custom { background: transparent; color: #111; border: 1px solid #ddd; border-radius: 8px; padding: 15px 40px; font-weight: 700; text-decoration: none; transition: 0.3s; }
        .btn-outline-custom:hover { background: #f5f5f5; }

        /* --- MODALS --- */
		.modal-content { border-radius: 25px; border: none; padding: 20px; }
        .form-control, .form-select { border-radius: 10px; padding: 12px; border: 1px solid #eee; background: #f9f9f9; }
        .profile-table td { padding: 10px 0; font-size: 14px; color: #555; border-bottom: 1px solid #f1f1f1; }
        .profile-label { font-weight: 700; color: #111; width: 160px; }
	</style>
</head>
<body>

	<!-- Navigation -->
	<nav class="navbar navbar-expand-lg sticky-top">
		<div class="container">
			<a class="navbar-brand" href="home.php">Stylish<span>.</span></a>
			<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav mx-auto">
					<li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
					<li class="nav-item"><a class="nav-link" href="product1.php">Products</a></li>
					<li class="nav-item"><a class="nav-link" href="aboutus1.php">About Us</a></li>
					<li class="nav-item"><a class="nav-link" href="contactus1.php">Contact</a></li>
				</ul>
				<div class="d-flex justify-content-center gap-4 align-items-center">
					<a href="#" class="nav-icon" data-bs-toggle="modal" data-bs-target="#profile" title="My Account">
                        <i class="fa-regular fa-circle-user"></i>
                    </a>
					<a href="cart.php?id=<?php echo $user_id; ?>&action=view" class="nav-icon" title="View Cart">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </a>
                    <a href="function/logout.php" class="nav-icon text-danger" title="Logout">
                        <i class="fa-solid fa-power-off"></i>
                    </a>
				</div>
			</div>
		</div>
	</nav>

	<div class="container details-container">
		<?php
			if(isset($_GET['id'])){
			$id = (int)$_GET['id'];
			$query_prod = $conn->query("SELECT * FROM product WHERE product_id = '$id' ");
			$row = $query_prod->fetch_array();
		?>
        <div class="row align-items-center">
            <!-- Left Side: Product Image -->
            <div class="col-lg-6">
                <div class="product-image-holder shadow-sm">
                    <img src="photo/<?php echo $row['product_image']; ?>" alt="<?php echo $row['product_name']?>">
                </div>
            </div>

            <!-- Right Side: Info -->
            <div class="col-lg-6 product-info-side mt-5 mt-lg-0">
                <span class="product-category-tag"><?php echo $row['category']?> Collection</span>
                <h1 class="product-main-title"><?php echo $row['product_name']?></h1>
                <div class="product-main-price">Rs. <?php echo number_format($row['product_price'], 2)?></div>
                
                <div class="spec-label">Availability</div>
                <div class="spec-value text-success">In Stock (Standard Size Available)</div>

                <div class="spec-label">Default Size</div>
                <div class="spec-value"><?php echo $row['product_size']?></div>

                <div class="d-flex gap-3 mt-4">
                    <a href="cart.php?id=<?php echo $id; ?>&action=add" class="btn btn-dark-custom flex-grow-1">
                        <i class="fa-solid fa-cart-plus me-2"></i> ADD TO CART
                    </a>
                    <a href="product1.php" class="btn btn-outline-custom">BACK</a>
                </div>
                
                <p class="text-muted mt-4 small lh-lg">
                    Free shipping on orders over Rs. 5,000. Express 2-3 day delivery across the country. 
                    Authentic quality guaranteed by Stylish Store Inc.
                </p>
            </div>
        </div>
		<?php } ?>
	</div>

	<!-- FOOTER -->
	<footer>
		<div class="container text-center">
            <div class="navbar-brand mb-3">Stylish<span>.</span></div>
			<p class="text-muted small">© <?php echo date("Y"); ?> STYLISH Shoe Store Inc. All Rights Reserved.</p>
		</div>
	</footer>

    <!-- PROFILE MODAL -->
    <div id="profile" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h4 class="fw-800 m-0">My Account</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <table class="table table-borderless profile-table m-0">
                        <tr><td class="profile-label">Name</td><td><?php echo $fetch['firstname']." ".$fetch['lastname'];?></td></tr>
                        <tr><td class="profile-label">Email</td><td><?php echo $fetch['email'];?></td></tr>
                        <tr><td class="profile-label">Contact</td><td><?php echo $fetch['mobile'];?></td></tr>
                    </table>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <a href="account.php?id=<?php echo $fetch['customerid']; ?>" class="btn btn-dark-custom">Edit Profile</a>
                </div>
            </div>
        </div>
    </div>

    <!-- TERMS MODAL (Modernized) -->
    <div id="terms" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h4 class="fw-800 m-0">Terms & Conditions</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item border-0 px-0">Guaranteed delivery within 2-3 business days.</li>
                        <li class="list-group-item border-0 px-0">Schedules may shift due to extreme weather conditions.</li>
                        <li class="list-group-item border-0 px-0">Prices are in PHP and subject to change without notice.</li>
                        <li class="list-group-item border-0 px-0">We accept PayPal and Cash on Delivery (COD).</li>
                        <li class="list-group-item border-0 px-0">Standard delivery fee: 150 PHP (varies by location).</li>
                    </ul>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button class="btn btn-dark-custom" data-bs-dismiss="modal">I UNDERSTAND</button>
                </div>
            </div>
        </div>
    </div>

	<!-- JS Dependencies -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
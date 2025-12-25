<?php
	//include("function/session.php");
	include("db/dbconn.php");
	include("function/cash.php");
	include("function/paypal.php");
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

        /* --- FOOTER --- */
		footer { background: #fff; border-top: 1px solid #eee; padding: 60px 0; margin-top: 80px; }
	</style>
</head>
<body>

	<!-- Navigation -->
	<nav class="navbar navbar-expand-lg sticky-top">
		<div class="container">
			<a class="navbar-brand" href="index.php">Stylish<span>.</span></a>
			<button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav mx-auto">
					<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
					<li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
					<li class="nav-item"><a class="nav-link" href="aboutus.php">About Us</a></li>
				</ul>
				<div class="d-flex justify-content-center gap-4 align-items-center">
                    <!-- Login -->
					<a href="#" class="nav-icon" data-bs-toggle="modal" data-bs-target="#login" title="Login">
                        <i class="fa-regular fa-user"></i>
                    </a>
                    <!-- Signup -->
					<a href="#" class="nav-icon" data-bs-toggle="modal" data-bs-target="#signup" title="Create Account">
                        <i class="fa-solid fa-user-plus"></i>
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
            
            // Check if product exists
            if($row) {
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
                <div class="spec-value text-success">In Stock</div>

                <div class="spec-label">Default Size</div>
                <div class="spec-value"><?php echo $row['product_size']?></div>

                <div class="d-flex gap-3 mt-4">
                    <!-- Add to cart logic -->
                    <a href="cart2.php?id=<?php echo $id; ?>&action=add" class="btn btn-dark-custom flex-grow-1">
                        <i class="fa-solid fa-cart-plus me-2"></i> ADD TO CART
                    </a>
                    <a href="product.php" class="btn btn-outline-custom">BACK</a>
                </div>
                
                <p class="text-muted mt-4 small lh-lg">
                    Login to your account to complete your purchase. We offer 2-3 day nationwide delivery and secure payment options including PayPal and Cash on Delivery.
                </p>
            </div>
        </div>
		<?php 
            } else {
                echo "<div class='alert alert-danger'>Product not found.</div>";
            }
        } ?>
	</div>

	<!-- FOOTER -->
	<footer>
		<div class="container text-center">
            <div class="navbar-brand mb-3">Stylish<span>.</span></div>
			<p class="text-muted small">© <?php echo date("Y"); ?> Online Shoe Store Inc. All Rights Reserved.</p>
            <div class="d-flex justify-content-center gap-4 mt-3">
                <a href="#" class="text-dark"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="text-dark"><i class="fa-brands fa-twitter"></i></a>
                <a href="#" class="text-dark"><i class="fa-brands fa-instagram"></i></a>
            </div>
		</div>
	</footer>

    <!-- LOGIN MODAL -->
	<div class="modal fade" id="login" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content text-center shadow-lg">
				<div class="modal-header border-0 pb-0"><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
				<div class="modal-body p-4 pt-0">
					<h3 class="fw-bold mb-4">Login</h3>
					<form method="post" action="function/login.php">
						<input type="email" name="email" class="form-control mb-3" placeholder="Email Address" required>
						<input type="password" name="password" class="form-control mb-4" placeholder="Password" required>
						<button type="submit" name="login" class="btn btn-dark-custom">LOG IN</button>
					</form>
				</div>
			</div>
		</div>
	</div>

	<!-- SIGNUP MODAL -->
	<div class="modal fade" id="signup" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content shadow-lg">
				<div class="modal-header border-0 pb-0"><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
				<div class="modal-body p-5 pt-0">
					<h3 class="fw-bold text-center mb-4">Create Account</h3>
					<form method="post" action="function/customer_signup.php">
						<div class="row g-3">
							<div class="col-md-5"><input type="text" name="firstname" class="form-control" placeholder="First Name" required></div>
							<div class="col-md-2"><input type="text" name="mi" class="form-control" placeholder="M.I." required></div>
							<div class="col-md-5"><input type="text" name="lastname" class="form-control" placeholder="Last Name" required></div>
							<div class="col-12"><input type="text" name="address" class="form-control" placeholder="Complete Address" required></div>
							<div class="col-md-6"><input type="text" name="country" class="form-control" placeholder="Province" required></div>
							<div class="col-md-6"><input type="text" name="zipcode" class="form-control" placeholder="ZIP Code" required></div>
							<div class="col-md-6"><input type="email" name="email" c
<?php
	include("function/login.php");
	include("function/customer_signup.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Basketball Collection | STYLISH</title>
	<link rel="icon" href="img/logo.jpg" />
    
    <!-- Modern Fonts & Frameworks -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	
	<style>
		:root {
			--primary-red: #e61e2a;
			--text-dark: #1a1a1a;
		}

		body { font-family: 'Inter', sans-serif; color: var(--text-dark); background-color: #fff; }

		/* --- NAVIGATION --- */
		.navbar { padding: 20px 0; border-bottom: 1px solid #eee; background: #fff; }
		.navbar-brand { font-weight: 800; font-size: 24px; letter-spacing: -1px; text-transform: uppercase; line-height: 1; }
		.navbar-brand span { color: var(--primary-red); }
		.nav-link { font-weight: 600; color: var(--text-dark) !important; font-size: 13px; text-transform: uppercase; margin: 0 15px; letter-spacing: 1px; }

		/* --- CATEGORY SUB-NAV --- */
		.category-nav { background: #f9f9f9; padding: 15px 0; border-bottom: 1px solid #eee; }
		.category-nav ul { list-style: none; margin: 0; padding: 0; display: flex; justify-content: center; gap: 30px; }
		.category-nav a { text-decoration: none; color: #888; font-weight: 700; font-size: 12px; text-transform: uppercase; transition: 0.3s; }
		.category-nav a:hover, .category-nav a.active { color: var(--text-dark); border-bottom: 2px solid var(--text-dark); padding-bottom: 5px; }

		/* --- PRODUCT GRID --- */
		.product-card { border: none; background: transparent; transition: 0.3s; margin-bottom: 40px; }
		.product-card:hover { transform: translateY(-10px); }
		.img-wrapper { 
            background: #f9f9f9; border-radius: 15px; padding: 20px; 
            height: 300px; display: flex; align-items: center; justify-content: center; overflow: hidden;
        }
		.img-wrapper img { max-width: 100%; max-height: 100%; object-fit: contain; }
		.product-info { padding: 20px 5px; text-align: center; }
		.product-name { font-weight: 600; font-size: 16px; color: #333; margin-bottom: 5px; text-decoration: none; display: block; }
		.product-price { font-weight: 800; color: #555; font-size: 14px; }
        .size-tag { font-size: 11px; font-weight: 700; color: var(--primary-red); text-transform: uppercase; margin-top: 8px; display: block; }

		/* --- MODALS --- */
		.modal-content { border-radius: 25px; border: none; padding: 20px; }
		.btn-dark-custom { background: #000; color: #fff; border-radius: 10px; padding: 12px 30px; font-weight: 700; border: none; width: 100%; }
        .form-control { border-radius: 10px; padding: 12px; border: 1px solid #eee; background: #f9f9f9; }

		/* --- FOOTER --- */
		footer { background: #fff; border-top: 1px solid #eee; padding: 60px 0; margin-top: 50px; }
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
				<ul class="navbar-nav mx-auto text-center">
					<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
					<li class="nav-item"><a class="nav-link active" href="product.php">Products</a></li>
					<li class="nav-item"><a class="nav-link" href="aboutus.php">About Us</a></li>
					<li class="nav-item"><a class="nav-link" href="contactus.php">Contact</a></li>
				</ul>
				<div class="d-flex justify-content-center gap-3">
					<a href="#" class="text-dark fs-5" data-bs-toggle="modal" data-bs-target="#login"><i class="fa-regular fa-user"></i></a>
					<a href="cart.php" class="text-dark fs-5"><i class="fa-solid fa-cart-shopping"></i></a>
				</div>
			</div>
		</div>
	</nav>

    <!-- Category Sub-Navigation -->
    <div class="category-nav">
        <div class="container">
            <ul>
                <li><a href="product.php" class="active">Basketball</a></li>
                <li><a href="football.php">Football</a></li>
                <li><a href="running.php">Running</a></li>
            </ul>
        </div>
    </div>

	<div class="container mt-5">
        <div class="row g-4">
			<?php
			include ('function/addcart.php');

				$query = $conn->query("SELECT * FROM product WHERE category='basketball' ORDER BY product_id DESC") or die (mysqli_error());

					while($fetch = $query->fetch_array())
						{
						$pid = $fetch['product_id'];
						$query1 = $conn->query("SELECT * FROM stock WHERE product_id = '$pid'") or die (mysqli_error());
						$rows = $query1->fetch_array();
						$qty = $rows['qty'];

						if($qty > 5){
			?>
            <div class="col-6 col-md-4 col-lg-3">
				<div class="product-card">
					<div class="img-wrapper">
						<a href="details.php?id=<?php echo $fetch['product_id']; ?>">
							<img src="photo/<?php echo $fetch['product_image']; ?>" alt="">
						</a>
					</div>
					<div class="product-info">
						<a href="details.php?id=<?php echo $fetch['product_id']; ?>" class="product-name"><?php echo $fetch['product_name']; ?></a>
						<div class="product-price">Rs.<?php echo number_format($fetch['product_price'], 2); ?></div>
                        <span class="size-tag">Size: <?php echo $fetch['product_size']; ?></span>
					</div>
				</div>
			</div>
			<?php
						}
					}
			?>
		</div>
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

    <!-- LOGIN MODAL (Standard) -->
	<div class="modal fade" id="login" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content text-center shadow-lg">
				<div class="modal-header border-0 pb-0"><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
				<div class="modal-body p-4 pt-0">
					<h3 class="fw-bold mb-4">Login</h3>
					<form method="post">
						<input type="email" name="email" class="form-control mb-3" placeholder="Email Address" required>
						<input type="password" name="password" class="form-control mb-4" placeholder="Password" required>
						<button type="submit" name="login" class="btn btn-dark-custom">LOG IN</button>
					</form>
				</div>
			</div>
		</div>
	</div>

    <!-- LOGIN MODAL 1 (Prompt before purchase) -->
	<div class="modal fade" id="login1" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content text-center shadow-lg">
				<div class="modal-header border-0 pb-0"><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
				<div class="modal-body p-4 pt-0">
					<h4 class="fw-bold mb-3">Please login before purchasing</h4>
					<form method="post">
						<input type="email" name="email" class="form-control mb-3" placeholder="Email Address" required>
						<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                        <p class="small">No account? <a href="#signup" data-bs-toggle="modal" data-bs-dismiss="modal">Sign up here!</a></p>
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
					<form method="post">
						<div class="row g-3">
							<div class="col-md-5"><input type="text" name="firstname" class="form-control" placeholder="First Name" required></div>
							<div class="col-md-2"><input type="text" name="mi" class="form-control" placeholder="M.I." required></div>
							<div class="col-md-5"><input type="text" name="lastname" class="form-control" placeholder="Last Name" required></div>
							<div class="col-12"><input type="text" name="address" class="form-control" placeholder="Complete Address" required></div>
							<div class="col-md-6"><input type="text" name="country" class="form-control" placeholder="Province" required></div>
							<div class="col-md-6"><input type="text" name="zipcode" class="form-control" placeholder="ZIP Code" required></div>
							<div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email Address" required></div>
							<div class="col-md-6"><input type="password" name="password" class="form-control" placeholder="Create Password" required></div>
						</div>
						<button type="submit" name="signup" class="btn btn-dark-custom mt-4">SIGN UP NOW</button>
					</form>
				</div>
			</div>
		</div>
	</div>

	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
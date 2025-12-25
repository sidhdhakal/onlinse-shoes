<?php
    // Preserving your original logic
	include("db/dbconn.php"); 
	include("function/login.php");
	include("function/customer_signup.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>STYLISH | Online Shoe Store</title>
	<link rel="icon" href="img/logo.jpg" />
    
    <!-- Modern Frameworks & Fonts -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	
	<style>
		:root {
			--primary-red: #e61e2a;
			--text-dark: #1a1a1a;
            --bg-soft: #f9f9f9;
		}

		body { font-family: 'Inter', sans-serif; color: var(--text-dark); background-color: #fff; overflow-x: hidden; }

		/* --- MODERN NAVIGATION --- */
		.navbar { padding: 20px 0; border-bottom: 1px solid #eee; background: #fff; }
		.navbar-brand { font-weight: 800; font-size: 26px; letter-spacing: -1px; text-transform: uppercase; }
		.navbar-brand span { color: var(--primary-red); }
		.nav-link { font-weight: 600; color: var(--text-dark) !important; font-size: 13px; text-transform: uppercase; margin: 0 15px; letter-spacing: 1px; }
		.nav-icon { color: var(--text-dark); text-decoration: none; font-size: 18px; transition: 0.3s; cursor: pointer; }
        .nav-icon:hover { color: var(--primary-red); }

		/* --- BENTO HERO GRID --- */
		.hero-section { padding: 40px 0; }
		.bento-main { 
            background: #d6e8f7; border-radius: 24px; height: 520px; 
            display: flex; align-items: center; position: relative; overflow: hidden; padding: 60px;
        }
		.bento-side-red { 
            background: var(--primary-red); border-radius: 24px; height: 250px; 
            margin-bottom: 20px; color: white; display: flex; align-items: center; padding: 40px; position: relative;
        }
		.bento-side-dark { 
            background: #f3f3f3; border-radius: 24px; height: 250px; 
            display: flex; align-items: center; padding: 40px; position: relative;
        }
        .bento-title { font-weight: 800; font-size: 52px; line-height: 1.1; margin-bottom: 20px; }
        .bento-subtitle { font-weight: 700; font-size: 28px; margin-bottom: 10px; }
        .bento-link { font-weight: 700; text-decoration: none; color: inherit; border-bottom: 2px solid; padding-bottom: 2px; text-transform: uppercase; font-size: 12px; }

		/* --- PRODUCT GRID --- */
		.product-card { border: none; background: transparent; transition: 0.4s ease; margin-bottom: 40px; }
		.product-card:hover { transform: translateY(-10px); }
		.img-wrapper { 
            background: var(--bg-soft); border-radius: 20px; padding: 25px; 
            height: 300px; display: flex; align-items: center; justify-content: center; overflow: hidden;
            border: 1px solid #f1f1f1;
        }
		.img-wrapper img { max-width: 100%; max-height: 100%; object-fit: contain; transition: 0.5s; }
        .product-card:hover img { transform: scale(1.1); }
		.product-info { padding: 15px 5px; text-align: center; }
		.product-name { font-weight: 600; font-size: 16px; color: #333; margin-bottom: 5px; }
		.product-price { font-weight: 800; color: var(--primary-red); font-size: 14px; }
        .size-tag { font-size: 11px; font-weight: 700; color: #999; text-transform: uppercase; }

		/* --- MODALS --- */
		.modal-content { border-radius: 28px; border: none; padding: 15px; }
		.btn-dark-custom { background: #000; color: #fff; border-radius: 12px; padding: 14px 30px; font-weight: 700; border: none; width: 100%; transition: 0.3s; }
        .btn-dark-custom:hover { background: #333; }
        .form-control { border-radius: 12px; padding: 14px; background: #f9f9f9; border: 1px solid #eee; }

        /* --- VIDEO SECTION --- */
        .video-box { border-radius: 24px; overflow: hidden; height: 100%; background: #000; }
	</style>
</head>
<body>

	<!-- Navigation -->
	<nav class="navbar navbar-expand-lg sticky-top">
		<div class="container">
			<a class="navbar-brand" href="index.php">Stylish<span>.</span></a>
			<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav mx-auto">
					<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
					<li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
					<li class="nav-item"><a class="nav-link" href="aboutus.php">About</a></li>
					<li class="nav-item"><a class="nav-link" href="contactus.php">Contact</a></li>
				</ul>
				<div class="d-flex align-items-center gap-4">
                    <!-- Login Trigger -->
					<a class="nav-icon" data-bs-toggle="modal" data-bs-target="#login" title="Login">
                        <i class="fa-regular fa-user"></i>
                    </a>
                    <!-- Signup Trigger -->
					<a class="nav-icon" data-bs-toggle="modal" data-bs-target="#signup" title="Create Account">
                        <i class="fa-solid fa-user-plus"></i>
                    </a>
					<a href="cart.php" class="nav-icon"><i class="fa-solid fa-cart-shopping"></i></a>
				</div>
			</div>
		</div>
	</nav>

	<div class="container">
		<!-- Hero Bento Grid -->
		<div class="hero-section">
			<div class="row g-4">
				<div class="col-lg-7">
					<div class="bento-main">
						<div class="position-relative z-2">
							<div class="bento-title">New Season<br>Essentials</div>
							<a href="product.php" class="btn btn-dark-custom w-auto px-5">EXPLORE NOW</a>
						</div>
						<!-- Video as Background element -->
						<video autoplay muted loop class="position-absolute end-0 bottom-0 opacity-50" style="width: 60%; height: 100%; object-fit: cover;">
							<source src="video/commercial.mp4" type="video/mp4">
						</video>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="bento-side-red">
						<div>
							<div class="bento-subtitle">Sports Collection</div>
							<a href="product.php" class="bento-link">Shop Now</a>
						</div>
						<i class="fa-solid fa-bolt position-absolute end-0 bottom-0 m-4 fs-1 opacity-25"></i>
					</div>
					<div class="bento-side-dark">
						<div>
							<div class="bento-subtitle">Street Wear</div>
							<a href="product.php" class="bento-link text-dark">View Trends</a>
						</div>
						<i class="fa-solid fa-fire position-absolute end-0 bottom-0 m-4 fs-1 opacity-10"></i>
					</div>
				</div>
			</div>
		</div>

		<!-- Featured Products -->
		<div class="d-flex justify-content-between align-items-end mt-5 mb-5">
			<h3 class="fw-800 text-uppercase m-0">Featured Items</h3>
			<a href="product.php" class="text-dark fw-bold text-decoration-none small border-bottom border-dark">VIEW ALL</a>
		</div>

		<div class="row g-4 mb-5">
			<?php
                // Preserving your original product loop and stock check logic
				$query = $conn->query("SELECT * FROM product WHERE category='feature' ORDER BY product_id DESC");
				while($fetch = $query->fetch_array()) {
					$pid = $fetch['product_id'];
					$query1 = $conn->query("SELECT * FROM stock WHERE product_id = '$pid'");
					$rows = $query1->fetch_array();
					if($rows['qty'] > 5){
			?>
			<div class="col-6 col-md-4 col-lg-3">
				<div class="product-card">
					<div class="img-wrapper">
						<a href="details.php?id=<?php echo $fetch['product_id']; ?>">
							<img src="photo/<?php echo $fetch['product_image']; ?>" alt="Shoe Image">
						</a>
					</div>
					<div class="product-info">
						<div class="size-tag">Size: <?php echo $fetch['product_size']; ?></div>
						<div class="product-name"><?php echo $fetch['product_name']; ?></div>
						<div class="product-price">Rs. <?php echo number_format($fetch['product_price'], 2); ?></div>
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
	<footer class="bg-white border-top pt-5 pb-4 mt-5">
		<div class="container text-center text-md-start">
			<div class="row g-4">
				<div class="col-md-6">
					<div class="navbar-brand mb-3">Stylish<span>.</span></div>
					<p class="text-muted small">Elevating footwear since 2017. Experience the perfect blend of performance and style.</p>
				</div>
				<div class="col-md-6">
					<form action="subscribe.php" method="POST">
						<input type="email" name="email" placeholder="Join our newsletter" required>
						<button type="submit">Subscribe</button>
					</form>
				</div>

				<div class="col-md-3">
					<h6 class="fw-bold text-uppercase small mb-4">Support</h6>
					<ul class="list-unstyled small lh-lg">
						<li><a href="faqs.php" class="text-muted text-decoration-none">FAQs</a></li>
						<li><a href="privacy.php" class="text-muted text-decoration-none">Privacy Policy</a></li>
					</ul>
				</div>
				<div class="col-md-3">
					<h6 class="fw-bold text-uppercase small mb-4">Connect</h6>
					<div class="d-flex gap-3">
						<a href="#" class="text-dark"><i class="fa-brands fa-facebook-f"></i></a>
						<a href="#" class="text-dark"><i class="fa-brands fa-twitter"></i></a>
						<a href="#" class="text-dark"><i class="fa-brands fa-instagram"></i></a>
					</div>
				</div>
			</div>
			<hr class="my-4 opacity-5">
			<div class="text-center text-muted small">
				&copy; <?php echo date("Y"); ?> Stylish Online Store. All rights reserved.
			</div>
		</div>
	</footer>

	<!-- LOGIN MODAL (Uses your exact existing logic) -->
	<div class="modal fade" id="login" tabindex="-1">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content shadow-lg">
				<div class="modal-body p-5">
					<h3 class="fw-800 text-center mb-4">Welcome Back</h3>
					<form method="post">
						<input type="email" name="email" class="form-control mb-3" placeholder="Email Address" required>
						<input type="password" name="password" class="form-control mb-4" placeholder="Password" required>
						<button type="submit" name="login" class="btn btn-dark-custom">LOG IN</button>
					</form>
				</div>
			</div>
		</div>
	</div>


	<!-- Place this in index.php or footer -->


	<!-- SIGNUP MODAL (Uses your exact existing logic) -->
	<div class="modal fade" id="signup" tabindex="-1">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content shadow-lg">
				<div class="modal-body p-5">
					<h3 class="fw-800 text-center mb-4">Create Account</h3>
					<form method="post">
						<div class="row g-3">
							<div class="col-md-5"><input type="text" name="firstname" class="form-control" placeholder="First Name" required></div>
							<div class="col-md-2"><input type="text" name="mi" class="form-control" placeholder="M.I." required></div>
							<div class="col-md-5"><input type="text" name="lastname" class="form-control" placeholder="Last Name" required></div>
							<div class="col-12"><input type="text" name="address" class="form-control" placeholder="Complete Home Address" required></div>
							<div class="col-md-6"><input type="text" name="country" class="form-control" placeholder="Province" required></div>
							<div class="col-md-6"><input type="text" name="zipcode" class="form-control" placeholder="ZIP Code" required></div>
                            <div class="col-md-6"><input type="text" name="mobile" class="form-control" placeholder="Mobile Number" maxlength="11"></div>
                            <div class="col-md-6"><input type="text" name="telephone" class="form-control" placeholder="Telephone Number"></div>
							<div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email Address" required></div>
							<div class="col-md-6"><input type="password" name="password" class="form-control" placeholder="Create Password" required></div>
						</div>
						<button type="submit" name="signup" class="btn btn-dark-custom mt-4">REGISTER NOW</button>
					</form>
				</div>
			</div>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
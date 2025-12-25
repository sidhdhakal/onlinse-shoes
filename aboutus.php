<?php
	include("function/login.php");
	include("function/customer_signup.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>About Us - Stylish Online Shoe Store</title>
	<link rel="icon" href="img/logo.jpg" />
    
    <!-- Modern Fonts & Frameworks -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	
	<style>
		:root {
			--primary-red: #e61e2a;
			--text-dark: #1a1a1a;
            --muted: #666;
		}

		body { font-family: 'Inter', sans-serif; color: var(--text-dark); background-color: #fff; line-height: 1.6; }

		/* Header & Nav (Consistent with Index) */
		.navbar { border-bottom: 1px solid #eee; padding: 20px 0; background: #fff; }
		.navbar-brand { font-weight: 700; font-size: 24px; letter-spacing: -1px; line-height: 0.8; }
		.nav-link { font-weight: 500; color: var(--text-dark) !important; font-size: 14px; text-transform: uppercase; margin: 0 10px; }
		
        /* About Us Banner */
        .about-banner-container { margin-top: 40px; margin-bottom: 60px; overflow: hidden; border-radius: 15px; }
        .about-banner { width: 100%; height: 350px; object-fit: cover; filter: brightness(0.9); }

        /* Content Sections */
        .section-header { position: relative; display: inline-block; margin-bottom: 30px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; font-size: 1.5rem; }
        .section-header::after { content: ''; position: absolute; bottom: -8px; left: 0; width: 40px; height: 3px; background: var(--primary-red); }
        
        .content-box { background: #fcfcfc; padding: 40px; border-radius: 12px; border: 1px solid #f1f1f1; margin-bottom: 40px; }
        .content-text { font-size: 1.1rem; color: var(--muted); font-weight: 300; }

		/* Footer */
		footer { background: #fff; border-top: 1px solid #eee; padding: 80px 0 40px; margin-top: 80px; }
		footer h5 { font-weight: 700; font-size: 14px; text-transform: uppercase; margin-bottom: 25px; }
		footer ul { list-style: none; padding: 0; }
		footer ul li { margin-bottom: 12px; }
		footer ul li a { color: #666; text-decoration: none; font-size: 14px; transition: 0.3s; }
        footer ul li a:hover { color: var(--primary-red); }

		/* Modals & Buttons */
		.modal-content { border-radius: 20px; border: none; padding: 20px; }
		.btn-dark-custom { background: #000; color: #fff; border-radius: 5px; padding: 10px 25px; font-weight: 600; border: none; transition: 0.3s; }
        .btn-dark-custom:hover { background: #333; color: #fff; }
	</style>
</head>
<body>

	<!-- Navigation -->
	<nav class="navbar navbar-expand-lg sticky-top bg-white">
		<div class="container">
			<a class="navbar-brand" href="index.php">Stylish<br><small style="font-size:10px; display:block; margin-top:5px;">ONLINE STORE</small></a>
			<div class="collapse navbar-collapse justify-content-center">
				<ul class="navbar-nav">
					<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
					<li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
					<li class="nav-item"><a class="nav-link active" href="aboutus.php">About Us</a></li>
					<li class="nav-item"><a class="nav-link" href="contactus.php">Contact</a></li>
				</ul>
			</div>
			<div class="d-flex align-items-center">
				<a href="#" class="text-dark me-3" data-bs-toggle="modal" data-bs-target="#login"><i class="fa-regular fa-user"></i></a>
				<a href="#" class="text-dark"><i class="fa-solid fa-cart-shopping"></i></a>
			</div>
		</div>
	</nav>

	<div class="container">
        <!-- Banner Image -->
        <div class="about-banner-container shadow-sm">
		    <img src="img/about1.jpg" class="about-banner" alt="About Stylish Store">
        </div>

		<div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Mission Section -->
                <div class="content-box">
                    <h3 class="section-header">Our Mission</h3>
                    <p class="content-text">
                        To provide high-quality footwear that suits the athlete's style and to be one of the leading sports footwear apparel brands in the country.
                    </p>
                </div>

                <!-- Vision Section -->
                <div class="content-box">
                    <h3 class="section-header">Our Vision</h3>
                    <p class="content-text">
                        Stylish Online Shoe Store: the company that inspires, motivates, and provides determination to sports enthusiasts everywhere.
                    </p>
                </div>
            </div>
		</div>
	</div>

	<!-- Footer -->
	<footer>
		<div class="container">
			<div class="row g-5">
				<div class="col-md-4">
					<a class="navbar-brand mb-4 d-block" href="#">Stylish</a>
					<p class="text-muted small">© <?php echo date("Y"); ?> Stylish Shoe Store Inc.<br>Crafting the future of sports footwear.</p>
				</div>
				<div class="col-md-2">
					<h5>Info</h5>
					<ul>
						<li><a href="faqs.php">FAQs</a></li>
						<li><a href="privacy.php">Privacy Policy</a></li>
					</ul>
				</div>
				<div class="col-md-2">
					<h5>Quick Links</h5>
					<ul>
						<li><a href="index.php">Home</a></li>
						<li><a href="product.php">Products</a></li>
						<li><a href="aboutus.php">About Us</a></li>
					</ul>
				</div>
				<div class="col-md-4">
					<h5>Connect With Us</h5>
					<div class="d-flex gap-3 mt-3">
						<a href="http://www.facebook.com" class="text-dark fs-5"><i class="fa-brands fa-facebook"></i></a>
						<a href="http://www.twitter.com" class="text-dark fs-5"><i class="fa-brands fa-twitter"></i></a>
						<a href="http://www.instagram.com" class="text-dark fs-5"><i class="fa-brands fa-instagram"></i></a>
					</div>
				</div>
			</div>
		</div>
	</footer>

	<!-- LOGIN MODAL -->
	<div class="modal fade" id="login" tabindex="-1">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content text-center">
				<div class="modal-header border-0"><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
				<h3 class="fw-bold mb-4">Login</h3>
				<form method="post">
					<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
					<input type="password" name="password" class="form-control mb-4" placeholder="Password" required>
					<button type="submit" name="login" class="btn btn-dark-custom w-100">LOGIN</button>
				</form>
			</div>
		</div>
	</div>

	<!-- SIGNUP MODAL -->
	<div class="modal fade" id="signup" tabindex="-1">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header border-0"><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
				<h3 class="fw-bold text-center mb-4">Create Account</h3>
				<form method="post">
					<div class="row g-3">
						<div class="col-md-5"><input type="text" name="firstname" class="form-control" placeholder="Firstname" required></div>
						<div class="col-md-2"><input type="text" name="mi" class="form-control" placeholder="M.I." required></div>
						<div class="col-md-5"><input type="text" name="lastname" class="form-control" placeholder="Lastname" required></div>
						<div class="col-12"><input type="text" name="address" class="form-control" placeholder="Address" required></div>
						<div class="col-md-6"><input type="text" name="country" class="form-control" placeholder="Province" required></div>
						<div class="col-md-6"><input type="text" name="zipcode" class="form-control" placeholder="ZIP Code" required></div>
						<div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
						<div class="col-md-6"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
					</div>
					<button type="submit" name="signup" class="btn btn-dark-custom w-100 mt-4">SIGN UP</button>
				</form>
			</div>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
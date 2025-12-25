<?php
	include("function/login.php");
	include("function/customer_signup.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Contact Us - Stylish Online Shoe Store</title>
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

		/* Header & Nav (Consistent with previous pages) */
		.navbar { border-bottom: 1px solid #eee; padding: 20px 0; background: #fff; }
		.navbar-brand { font-weight: 700; font-size: 24px; letter-spacing: -1px; line-height: 0.8; }
		.nav-link { font-weight: 500; color: var(--text-dark) !important; font-size: 14px; text-transform: uppercase; margin: 0 10px; }
		
        /* Banner Area */
        .banner-container { margin-top: 40px; margin-bottom: 60px; overflow: hidden; border-radius: 15px; }
        .banner-img { width: 100%; height: 300px; object-fit: cover; }

        /* Form Styling */
        .contact-box { background: #fff; padding: 40px; border-radius: 12px; border: 1px solid #eee; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .section-header { font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 30px; border-bottom: 2px solid var(--primary-red); display: inline-block; padding-bottom: 5px; }
        
        .form-control { border: 1px solid #e1e1e1; padding: 12px; border-radius: 8px; box-shadow: none !important; }
        .form-control:focus { border-color: var(--primary-red); }
        
        label { font-weight: 600; font-size: 14px; margin-bottom: 8px; color: #444; }

		/* Footer */
		footer { background: #fff; border-top: 1px solid #eee; padding: 80px 0 40px; margin-top: 80px; }
		footer h5 { font-weight: 700; font-size: 14px; text-transform: uppercase; margin-bottom: 25px; }
		footer ul { list-style: none; padding: 0; }
		footer ul li { margin-bottom: 12px; }
		footer ul li a { color: #666; text-decoration: none; font-size: 14px; transition: 0.3s; }
        footer ul li a:hover { color: var(--primary-red); }

		/* Buttons */
		.btn-dark-custom { background: #000; color: #fff; border-radius: 5px; padding: 12px 30px; font-weight: 600; border: none; transition: 0.3s; width: 100%; }
        .btn-dark-custom:hover { background: #333; color: #fff; }
        .btn-outline-custom { background: transparent; color: var(--muted); border: 1px solid #ddd; padding: 12px 30px; border-radius: 5px; font-weight: 600; text-decoration: none; display: block; text-align: center; }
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
					<li class="nav-item"><a class="nav-link" href="aboutus.php">About Us</a></li>
					<li class="nav-item"><a class="nav-link active" href="contactus.php">Contact</a></li>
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
        <div class="banner-container shadow-sm">
		    <img src="img/contactus.jpg" class="banner-img" alt="Contact Us">
        </div>

		<div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="contact-box">
                    <h3 class="section-header">Get In Touch</h3>
                    <p class="text-muted mb-4 small">Have a question or feedback? We'd love to hear from you. Fill out the form below and we'll get back to you shortly.</p>
                    
                    <form method="post">
                        <div class="mb-3">
                            <label>Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="example@domain.com" required>
                        </div>
                        <div class="mb-4">
                            <label>Your Message</label>
                            <textarea name="message" class="form-control" placeholder="How can we help you?" style="height: 180px;" required></textarea>
                        </div>
                        <div class="row g-2">
                            <div class="col-8">
                                <button type="submit" name="send" class="btn btn-dark-custom">
                                    <i class="fa-regular fa-paper-plane me-2"></i> Submit Message
                                </button>
                            </div>
                            <div class="col-4">
                                <a href="index.php" class="btn-outline-custom">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
		</div>
	</div>

	<!-- Logic (Keep original logic but fix PHP superglobal and semicolon) -->
	<?php
		if(isset($_POST['send']))
		{
			$email = $_POST['email'];
			$message = $_POST['message'];

			$conn->query ("INSERT INTO `contact` (email, message) VALUES ('$email', '$message')") or die (mysqli_error());
            echo "<script>alert('Message Sent Successfully!'); window.location='contactus.php';</script>";
		}
	?>

	<!-- Footer -->
	<footer>
		<div class="container">
			<div class="row g-5">
				<div class="col-md-4">
					<a class="navbar-brand mb-4 d-block" href="#">Stylish</a>
					<p class="text-muted small">Quality sports footwear delivered to your doorstep. Join our community of athletes today.</p>
				</div>
				<div class="col-md-2">
					<h5>Help</h5>
					<ul>
						<li><a href="faqs.php">FAQs</a></li>
						<li><a href="privacy.php">Privacy Policy</a></li>
					</ul>
				</div>
				<div class="col-md-2">
					<h5>Menu</h5>
					<ul>
						<li><a href="index.php">Home</a></li>
						<li><a href="product.php">Products</a></li>
						<li><a href="aboutus.php">About Us</a></li>
					</ul>
				</div>
				<div class="col-md-4">
					<h5>Follow Us</h5>
					<div class="d-flex gap-3 mt-2">
						<a href="#" class="text-dark fs-5"><i class="fa-brands fa-facebook"></i></a>
						<a href="#" class="text-dark fs-5"><i class="fa-brands fa-twitter"></i></a>
						<a href="#" class="text-dark fs-5"><i class="fa-brands fa-instagram"></i></a>
					</div>
				</div>
			</div>
		</div>
	</footer>

	<!-- LOGIN MODAL -->
	<div class="modal fade" id="login" tabindex="-1">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content text-center shadow">
				<div class="modal-header border-0"><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
				<h3 class="fw-bold mb-4">Login</h3>
				<form method="post">
					<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
					<input type="password" name="password" class="form-control mb-4" placeholder="Password" required>
					<button type="submit" name="login" class="btn btn-dark-custom">LOGIN</button>
				</form>
			</div>
		</div>
	</div>

	<!-- SIGNUP MODAL -->
	<div class="modal fade" id="signup" tabindex="-1">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content shadow">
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
					<button type="submit" name="signup" class="btn btn-dark-custom mt-4">SIGN UP</button>
				</form>
			</div>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
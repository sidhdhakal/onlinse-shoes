<?php
	include("function/session.php");
	include("db/dbconn.php");

    // Fetch User Data for Navbar and Profile
    $id = (int) $_SESSION['id'];
    $query_user = $conn->query ("SELECT * FROM customer WHERE customerid = '$id' ") or die (mysqli_error($conn));
    $fetch = $query_user->fetch_array();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>STYLISH | Home</title>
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

		/* --- MODERN NAVIGATION --- */
		.navbar { padding: 20px 0; border-bottom: 1px solid #eee; background: #fff; }
		.navbar-brand { font-weight: 800; font-size: 26px; letter-spacing: -1px; text-transform: uppercase; line-height: 1; }
		.navbar-brand span { color: var(--primary-red); }
		.nav-link { font-weight: 600; color: var(--text-dark) !important; font-size: 13px; text-transform: uppercase; margin: 0 15px; letter-spacing: 1px; }
		.nav-icon { color: var(--text-dark); text-decoration: none; font-size: 18px; transition: 0.3s; }
        .nav-icon:hover { color: var(--primary-red); }

		/* --- HERO BENTO GRID --- */
		.hero-section { padding: 40px 0; }
		.bento-main { 
            background: #d6e8f7; border-radius: 20px; height: 500px; 
            display: flex; align-items: center; position: relative; overflow: hidden; padding: 60px;
        }
		.bento-side-red { 
            background: var(--primary-red); border-radius: 20px; height: 240px; 
            margin-bottom: 20px; color: white; display: flex; align-items: center; padding: 40px; position: relative;
        }
		.bento-side-grey { 
            background: #f3f3f3; border-radius: 20px; height: 240px; 
            display: flex; align-items: center; padding: 40px; position: relative;
        }
        .bento-title { font-weight: 800; font-size: 48px; line-height: 1.1; margin-bottom: 20px; }
        .bento-subtitle { font-weight: 700; font-size: 28px; margin-bottom: 10px; }
        .bento-link { font-weight: 700; text-decoration: none; color: inherit; border-bottom: 2px solid; padding-bottom: 2px; text-transform: uppercase; font-size: 12px; }

		/* --- PROMO BANNER --- */
		.promo-banner { 
            background: #f8f8f8; padding: 50px; border-radius: 15px; 
            margin: 60px 0; border: 1px solid #eee; position: relative; overflow: hidden;
        }
        .promo-bg-text { 
            position: absolute; right: 5%; top: 50%; transform: translateY(-50%); 
            font-size: 120px; font-weight: 900; color: rgba(0,0,0,0.03); pointer-events: none;
        }

		/* --- PRODUCT GRID --- */
		.product-card { border: none; background: transparent; transition: 0.3s; margin-bottom: 30px; }
		.product-card:hover { transform: translateY(-10px); }
		.img-wrapper { 
            background: #f9f9f9; border-radius: 15px; padding: 20px; 
            height: 280px; display: flex; align-items: center; justify-content: center; overflow: hidden;
        }
		.img-wrapper img { max-width: 100%; max-height: 100%; object-fit: contain; }
		.product-info { padding: 15px 5px; text-align: center; }
		.product-name { font-weight: 600; font-size: 15px; color: #333; margin-bottom: 5px; }
		.product-price { font-weight: 700; color: #e61e2a; font-size: 14px; }

		/* --- MODALS --- */
		.modal-content { border-radius: 20px; border: none; }
		.btn-dark-custom { background: #000; color: #fff; border-radius: 8px; padding: 12px 30px; font-weight: 700; border: none; width: 100%; transition: 0.3s; }
        .btn-dark-custom:hover { background: #333; }
        .profile-table td { padding: 10px 0; font-size: 14px; color: #555; border-bottom: 1px solid #f1f1f1; }
        .profile-label { font-weight: 700; color: #111; width: 160px; }
	</style>
</head>
<body>

	<!-- Navigation -->
	<nav class="navbar navbar-expand-lg sticky-top">
		<div class="container">
			<a class="navbar-brand" href="home.php">Stylish<span>.</span></a>
			<button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav mx-auto">
					<li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
					<li class="nav-item"><a class="nav-link" href="product1.php">Products</a></li>
					<li class="nav-item"><a class="nav-link" href="aboutus1.php">About Us</a></li>
					<li class="nav-item"><a class="nav-link" href="contactus1.php">Contact</a></li>
				</ul>
				<div class="d-flex align-items-center gap-4">
                    <!-- Welcome Text & Profile Icon -->
                    <span class="small fw-bold d-none d-lg-block">Hello, <?php echo $fetch['firstname']; ?></span>
					<a href="#" class="nav-icon" data-bs-toggle="modal" data-bs-target="#profile" title="My Account">
                        <i class="fa-regular fa-circle-user"></i>
                    </a>
					<a href="cart.php" class="nav-icon" title="View Cart"><i class="fa-solid fa-cart-shopping"></i></a>
                    <!-- Logout -->
                    <a href="function/logout.php" class="nav-icon text-danger" title="Logout">
                        <i class="fa-solid fa-power-off"></i>
                    </a>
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
						<div class="position-relative z-1">
							<div class="bento-title">Stylish shoes<br>for Women</div>
							<a href="product1.php" class="btn btn-dark-custom w-auto px-5">SHOP NOW</a>
						</div>
						<video autoplay muted loop class="position-absolute end-0 bottom-0 opacity-50" style="width: 50%; height: 100%; object-fit: cover;">
							<source src="video/commercial.mp4" type="video/mp4">
						</video>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="bento-side-red">
						<div>
							<div class="bento-subtitle">Sports Wear</div>
							<a href="product1.php" class="bento-link">Shop Collection</a>
						</div>
					</div>
					<div class="bento-side-grey">
						<div>
							<div class="bento-subtitle">Fashion Shoes</div>
							<a href="product1.php" class="bento-link">Explore Trends</a>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Promo Bar -->
		<div class="promo-banner">
			<div class="promo-bg-text">VIP SALE</div>
			<div class="d-md-flex justify-content-between align-items-center position-relative z-1">
				<div class="promo-text">
					<h2 class="fw-800">Exclusive Member Discount</h2>
					<p class="text-muted mb-0">Check your account for 10% OFF discount coupons on all purchases.</p>
				</div>
				<button class="btn btn-dark-custom mt-4 mt-md-0 w-auto px-5" data-bs-toggle="modal" data-bs-target="#profile">MY ACCOUNT</button>
			</div>
		</div>

		<!-- Featured Products -->
		<div class="d-flex justify-content-between align-items-end mb-5">
			<h3 class="fw-800 text-uppercase m-0">Featured Items</h3>
			<a href="product1.php" class="text-dark fw-bold text-decoration-none border-bottom border-dark">VIEW ALL</a>
		</div>

		<div class="row g-4 mb-5">
			<?php
				$query_prod = $conn->query("SELECT * FROM product WHERE category='feature' ORDER BY product_id DESC");
				while($fetch_p = $query_prod->fetch_array()) {
					$pid = $fetch_p['product_id'];
					$query_stock = $conn->query("SELECT * FROM stock WHERE product_id = '$pid'");
					$rows = $query_stock->fetch_array();
					if($rows['qty'] > 5){
			?>
			<div class="col-6 col-md-4 col-lg-3">
				<div class="product-card">
					<div class="img-wrapper">
						<a href="details.php?id=<?php echo $fetch_p['product_id']; ?>">
							<img src="photo/<?php echo $fetch_p['product_image']; ?>" alt="">
						</a>
					</div>
					<div class="product-info">
						<div class="product-name fw-bold"><?php echo $fetch_p['product_name']; ?></div>
						<div class="product-price">Rs. <?php echo number_format($fetch_p['product_price'], 2); ?></div>
                        <div class="small text-muted">Size: <?php echo $fetch_p['product_size']; ?></div>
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
	<footer class="bg-white border-top py-5">
		<div class="container text-center">
            <div class="navbar-brand mb-3">Stylish<span>.</span></div>
			<p class="text-muted small">© <?php echo date("Y"); ?> Online Shoe Store Inc. All Rights Reserved.</p>
		</div>
	</footer>

    <!-- MODERNIZED PROFILE MODAL -->
    <div id="profile" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h4 class="fw-800 m-0">My Profile</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <table class="table table-borderless profile-table m-0">
                        <tr>
                            <td class="profile-label">Full Name</td>
                            <td><?php echo $fetch['firstname']." ".$fetch['mi']." ".$fetch['lastname'];?></td>
                        </tr>
                        <tr>
                            <td class="profile-label">Address</td>
                            <td><?php echo $fetch['address'];?></td>
                        </tr>
                        <tr>
                            <td class="profile-label">Location</td>
                            <td><?php echo $fetch['country'];?> (ZIP: <?php echo $fetch['zipcode'];?>)</td>
                        </tr>
                        <tr>
                            <td class="profile-label">Mobile</td>
                            <td><?php echo $fetch['mobile'];?></td>
                        </tr>
                        <tr>
                            <td class="profile-label">Email</td>
                            <td><?php echo $fetch['email'];?></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <a href="account.php?id=<?php echo $fetch['customerid']; ?>" class="btn btn-dark-custom">Edit Account Info</a>
                </div>
            </div>
        </div>
    </div>

	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
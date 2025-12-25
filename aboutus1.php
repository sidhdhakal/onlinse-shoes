<?php
	include("function/session.php");
	include("db/dbconn.php");

    // Fetch Logged-in User Data for Navbar and Profile
    $id = (int) $_SESSION['id'];
    $query = $conn->query ("SELECT * FROM customer WHERE customerid = '$id' ") or die (mysqli_error($conn));
    $fetch = $query->fetch_array ();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>About Us | STYLISH</title>
	<link rel="icon" href="img/logo.jpg" />
    
    <!-- Modern Fonts & Frameworks -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	
	<style>
		:root {
			--primary-red: #e61e2a;
			--text-dark: #1a1a1a;
            --muted: #666;
		}

		body { font-family: 'Inter', sans-serif; color: var(--text-dark); background-color: #fff; line-height: 1.6; }

		/* --- NAVIGATION --- */
		.navbar { padding: 20px 0; border-bottom: 1px solid #eee; background: #fff; }
		.navbar-brand { font-weight: 800; font-size: 24px; letter-spacing: -1px; text-transform: uppercase; line-height: 1; }
		.navbar-brand span { color: var(--primary-red); }
		.nav-link { font-weight: 600; color: var(--text-dark) !important; font-size: 13px; text-transform: uppercase; margin: 0 15px; letter-spacing: 1px; }
        .nav-icon { color: var(--text-dark); text-decoration: none; font-size: 18px; transition: 0.3s; position: relative; }
        .nav-icon:hover { color: var(--primary-red); }

        /* --- ABOUT US CONTENT --- */
        .banner-container { margin-top: 40px; margin-bottom: 60px; overflow: hidden; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .banner-img { width: 100%; height: 350px; object-fit: cover; filter: brightness(0.9); }

        .section-header { position: relative; display: inline-block; margin-bottom: 30px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; font-size: 1.5rem; }
        .section-header::after { content: ''; position: absolute; bottom: -8px; left: 0; width: 40px; height: 3px; background: var(--primary-red); }
        
        .content-box { background: #fcfcfc; padding: 40px; border-radius: 12px; border: 1px solid #f1f1f1; margin-bottom: 40px; transition: 0.3s; }
        .content-box:hover { box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .content-text { font-size: 1.1rem; color: var(--muted); font-weight: 300; }

		/* --- FOOTER --- */
		footer { background: #fff; border-top: 1px solid #eee; padding: 60px 0; margin-top: 80px; }

        /* --- MODALS --- */
		.modal-content { border-radius: 20px; border: none; padding: 20px; }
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
				<ul class="navbar-nav mx-auto text-center">
					<li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
					<li class="nav-item"><a class="nav-link" href="product1.php">Products</a></li>
					<li class="nav-item"><a class="nav-link active" href="aboutus1.php">About Us</a></li>
					<li class="nav-item"><a class="nav-link" href="contactus1.php">Contact</a></li>
				</ul>
				<div class="d-flex justify-content-center gap-4 align-items-center">
                    <!-- Profile trigger -->
					<a href="#" class="nav-icon text-center" data-bs-toggle="modal" data-bs-target="#profile">
                        <i class="fa-regular fa-circle-user"></i>
                        <div class="d-none d-lg-block small fw-bold" style="font-size: 10px;"><?php echo $fetch['firstname']; ?></div>
                    </a>
                    <!-- View Cart -->
					<a href="cart.php?id=<?php echo $id; ?>&action=view" class="nav-icon" title="View Cart">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </a>
                    <!-- Logout -->
                    <a href="function/logout.php" class="nav-icon text-danger" title="Logout">
                        <i class="fa-solid fa-power-off"></i>
                    </a>
				</div>
			</div>
		</div>
	</nav>

	<div class="container">
        <!-- Banner Image -->
        <div class="banner-container">
		    <img src="img/about1.jpg" class="banner-img" alt="About Stylish Store">
        </div>

		<div class="row justify-content-center">
            <div class="col-lg-10">
                <h2 class="fw-800 text-uppercase mb-5 text-center">Our Story</h2>

                <!-- Mission Section -->
                <div class="content-box">
                    <h3 class="section-header">Mission</h3>
                    <p class="content-text">
                        To provide high-quality footwear that suits the athletes' style and to be one of the leading sports footwear apparel brands in the country.
                    </p>
                </div>

                <!-- Vision Section -->
                <div class="content-box">
                    <h3 class="section-header">Vision</h3>
                    <p class="content-text">
                        STYLISH Online Shoe Store: the company that inspires, motivates, and provides determination to sports enthusiasts across the nation.
                    </p>
                </div>
            </div>
		</div>
	</div>

	<!-- FOOTER -->
	<footer>
		<div class="container text-center">
            <div class="navbar-brand mb-3">Stylish<span>.</span></div>
			<p class="text-muted small">© <?php echo date("Y"); ?> STYLISH Shoe Store Inc. All Rights Reserved.</p>
            <div class="d-flex justify-content-center gap-4 mt-3">
                <a href="#" class="text-dark"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="text-dark"><i class="fa-brands fa-twitter"></i></a>
                <a href="#" class="text-dark"><i class="fa-brands fa-instagram"></i></a>
            </div>
		</div>
	</footer>

    <!-- PROFILE MODAL (Modernized) -->
    <div id="profile" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header border-0 pb-0">
                    <h4 class="fw-800 m-0">My Account</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <table class="table table-borderless profile-table m-0">
                        <tr>
                            <td class="profile-label">Full Name</td>
                            <td><?php echo $fetch['firstname']." ".$fetch['mi']." ".$fetch['lastname'];?></td>
                        </tr>
                        <tr>
                            <td class="profile-label">Home Address</td>
                            <td><?php echo $fetch['address'];?></td>
                        </tr>
                        <tr>
                            <td class="profile-label">Email Address</td>
                            <td><?php echo $fetch['email'];?></td>
                        </tr>
                        <tr>
                            <td class="profile-label">Contact No.</td>
                            <td><?php echo $fetch['mobile'];?></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <a href="account.php?id=<?php echo $fetch['customerid']; ?>" class="btn btn-dark-custom">Edit Profile</a>
                </div>
            </div>
        </div>
    </div>

	<!-- JS Dependencies -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
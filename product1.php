<?php
	include("function/session.php");
	include("db/dbconn.php");

    // Fetch User Data for Navbar and Profile
    $id = (int) $_SESSION['id'];
    $query = $conn->query ("SELECT * FROM customer WHERE customerid = '$id' ") or die (mysqli_error($conn));
    $fetch = $query->fetch_array ();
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
        .nav-icon { color: var(--text-dark); text-decoration: none; font-size: 18px; transition: 0.3s; position: relative; }
        .nav-icon:hover { color: var(--primary-red); }

		/* --- CATEGORY SUB-NAV --- */
		.category-nav { background: #f9f9f9; padding: 15px 0; border-bottom: 1px solid #eee; }
		.category-nav ul { list-style: none; margin: 0; padding: 0; display: flex; justify-content: center; gap: 30px; align-items: center; }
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
		.modal-content { border-radius: 20px; border: none; padding: 20px; }
		.btn-dark-custom { background: #000; color: #fff; border-radius: 10px; padding: 12px 30px; font-weight: 700; border: none; width: 100%; }
        .profile-table td { padding: 8px 0; font-size: 14px; color: #555; }
        .profile-label { font-weight: 700; color: #111; width: 150px; }

		/* --- FOOTER --- */
		footer { background: #fff; border-top: 1px solid #eee; padding: 60px 0; margin-top: 50px; }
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
					<li class="nav-item"><a class="nav-link active" href="product1.php">Products</a></li>
					<li class="nav-item"><a class="nav-link" href="aboutus1.php">About Us</a></li>
					<li class="nav-item"><a class="nav-link" href="contactus1.php">Contact</a></li>
				</ul>
				<div class="d-flex justify-content-center gap-4 align-items-center">
					<a href="#" class="nav-icon" data-bs-toggle="modal" data-bs-target="#profile" title="My Account">
                        <i class="fa-regular fa-circle-user"></i>
                        <small class="d-none d-lg-inline ms-1" style="font-size: 12px; font-weight: 700; vertical-align: middle;">
                            <?php echo $fetch['firstname']; ?>
                        </small>
                    </a>
					<a href="cart.php?id=<?php echo $id; ?>&action=view" class="nav-icon" title="View Cart">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </a>
                    <a href="function/logout.php" class="nav-icon text-danger" title="Logout">
                        <i class="fa-solid fa-power-off"></i>
                    </a>
				</div>
			</div>
		</div>
	</nav>

    <!-- Category Sub-Navigation -->
    <div class="category-nav">
        <div class="container d-flex justify-content-center align-items-center position-relative">
            <ul>
                <li><a href="product1.php" class="active">Basketball</a></li>
                <li><a href="football1.php">Football</a></li>
                <li><a href="running1.php">Running</a></li>
            </ul>
        </div>
    </div>

	<div class="container mt-5">
        <div class="row g-4">
			<form method="post" class="row g-4">
			<?php
				include ('function/addcart.php');
				$query = $conn->query("SELECT * FROM product WHERE category='basketball' ORDER BY product_id DESC") or die (mysqli_error($conn));

					while($fetch_prod = $query->fetch_array())
						{
						$pid = $fetch_prod['product_id'];
						$query1 = $conn->query("SELECT * FROM stock WHERE product_id = '$pid'") or die (mysqli_error($conn));
						$rows = $query1->fetch_array();
						$qty = $rows['qty'];

						if($qty > 5){
			?>
            <div class="col-6 col-md-4 col-lg-3">
				<div class="product-card">
					<div class="img-wrapper">
						<a href="details.php?id=<?php echo $fetch_prod['product_id']; ?>">
							<img src="photo/<?php echo $fetch_prod['product_image']; ?>" alt="">
						</a>
					</div>
					<div class="product-info">
						<a href="details.php?id=<?php echo $fetch_prod['product_id']; ?>" class="product-name"><?php echo $fetch_prod['product_name']; ?></a>
						<div class="product-price">Rs. <?php echo number_format($fetch_prod['product_price'], 2); ?></div>
                        <span class="size-tag">Size: <?php echo $fetch_prod['product_size']; ?></span>
					</div>
				</div>
			</div>
			<?php
						}
					}
			?>
			</form>
		</div>
	</div>

	<!-- FOOTER -->
	<footer>
		<div class="container text-center">
            <div class="navbar-brand mb-3">Stylish<span>.</span></div>
			<p class="text-muted small">© <?php echo date("Y"); ?> Online Shoe Store Inc. All Rights Reserved.</p>
		</div>
	</footer>

    <!-- PROFILE MODAL -->
    <div id="profile" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h4 class="fw-800 m-0">My Account</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <table class="table table-borderless profile-table m-0">
                        <tr>
                            <td class="profile-label">Name:</td>
                            <td><?php echo $fetch['firstname']." ".$fetch['mi']." ".$fetch['lastname'];?></td>
                        </tr>
                        <tr>
                            <td class="profile-label">Address:</td>
                            <td><?php echo $fetch['address'];?></td>
                        </tr>
                        <tr>
                            <td class="profile-label">Country:</td>
                            <td><?php echo $fetch['country'];?></td>
                        </tr>
                        <tr>
                            <td class="profile-label">ZIP Code:</td>
                            <td><?php echo $fetch['zipcode'];?></td>
                        </tr>
                        <tr>
                            <td class="profile-label">Mobile:</td>
                            <td><?php echo $fetch['mobile'];?></td>
                        </tr>
                        <tr>
                            <td class="profile-label">Email:</td>
                            <td><?php echo $fetch['email'];?></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <a href="account.php?id=<?php echo $fetch['customerid']; ?>" class="btn btn-dark-custom">Edit Account</a>
                </div>
            </div>
        </div>
    </div>

	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
	include("function/session.php");
	include("db/dbconn.php");

    // Fetch User Data for Navbar and Profile
    $id = (int) $_SESSION['id'];
    $query_user = $conn->query("SELECT * FROM customer WHERE customerid = '$id'") or die(mysqli_error($conn));
    $fetch_user = $query_user->fetch_array();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>My Cart | STYLISH</title>
	<link rel="icon" href="img/logo.jpg" />
    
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

		/* --- CART TABLE --- */
        .cart-container { margin-top: 50px; margin-bottom: 100px; }
        .cart-header { font-weight: 800; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 30px; }
        .table thead { background: #f9f9f9; border-top: 2px solid #111; }
        .table thead th { font-size: 12px; text-transform: uppercase; font-weight: 700; padding: 15px; }
        .table tbody td { vertical-align: middle; padding: 20px 15px; border-bottom: 1px solid #eee; }
        .prod-img { border-radius: 8px; background: #f9f9f9; object-fit: contain; border: 1px solid #f1f1f1; }
        
        .qty-control { color: #111; font-size: 18px; transition: 0.2s; }
        .qty-control:hover { color: var(--primary-red); }

        .total-box { background: #f9f9f9; border-radius: 12px; padding: 30px; }
        .total-amount { font-weight: 800; font-size: 24px; color: var(--primary-red); }

		/* --- BUTTONS --- */
		.btn-dark-custom { background: #000; color: #fff; border-radius: 8px; padding: 12px 30px; font-weight: 700; border: none; transition: 0.3s; }
        .btn-dark-custom:hover { background: #333; color: #fff; }
        .btn-outline-custom { background: transparent; color: #111; border: 2px solid #111; border-radius: 8px; padding: 10px 25px; font-weight: 700; text-decoration: none; transition: 0.3s; }
        .btn-outline-custom:hover { background: #111; color: #fff; }

        /* MODAL */
		.modal-content { border-radius: 20px; border: none; padding: 20px; }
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
					<li class="nav-item"><a class="nav-link" href="aboutus1.php">About Us</a></li>
					<li class="nav-item"><a class="nav-link" href="contactus1.php">Contact</a></li>
				</ul>
				<div class="d-flex justify-content-center gap-4 align-items-center">
					<a href="#" class="nav-icon" data-bs-toggle="modal" data-bs-target="#profile" title="My Account">
                        <i class="fa-regular fa-circle-user"></i>
                    </a>
					<a href="cart.php?id=<?php echo $id; ?>&action=view" class="nav-icon text-danger" title="View Cart">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </a>
                    <a href="function/logout.php" class="nav-icon" title="Logout">
                        <i class="fa-solid fa-power-off"></i>
                    </a>
				</div>
			</div>
		</div>
	</nav>

	<div class="container cart-container">
        <h2 class="cart-header">Your Shopping Bag</h2>

        <form method="post">
            <div class="row g-5">
                <div class="col-lg-8">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Size</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    // CART LOGIC
                                    $cart_id = isset($_GET['id']) ? $_GET['id'] : 1;
                                    $action = isset($_GET['action']) ? $_GET['action'] : "view";

                                    switch($action) {
                                        case "add":
                                            if (isset($_SESSION['cart'][$cart_id])) $_SESSION['cart'][$cart_id]++;
                                            else $_SESSION['cart'][$cart_id] = 1;
                                            break;
                                        case "remove":
                                            if (isset($_SESSION['cart'][$cart_id])) {
                                                $_SESSION['cart'][$cart_id]--;
                                                if ($_SESSION['cart'][$cart_id] == 0) unset($_SESSION['cart'][$cart_id]);
                                            }
                                            break;
                                        case "empty":
                                            unset($_SESSION['cart']);
                                            break;
                                    }

                                    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                                        $total = 0;
                                        foreach($_SESSION['cart'] as $pid => $qty) {
                                            $result = $conn->query("SELECT * FROM product WHERE product_id=$pid");
                                            $myrow = $result->fetch_array();
                                            $line_cost = $myrow['product_price'] * $qty;
                                            $total += $line_cost;
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="photo/<?php echo $myrow['product_image']; ?>" width="80" height="80" class="prod-img me-3">
                                            <div>
                                                <div class="fw-bold mb-0"><?php echo substr($myrow['product_name'], 0, 40); ?></div>
                                                <input type="hidden" name="pid[]" value="<?php echo $pid; ?>">
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-light text-dark border"><?php echo $myrow['product_size']; ?></span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <a href="cart.php?id=<?php echo $pid; ?>&action=remove" class="qty-control"><i class="fa-solid fa-circle-minus"></i></a>
                                            <span class="fw-bold"><?php echo $qty; ?></span>
                                            <input type="hidden" name="qty[]" value="<?php echo $qty; ?>">
                                            <a href="cart.php?id=<?php echo $pid; ?>&action=add" class="qty-control"><i class="fa-solid fa-circle-plus"></i></a>
                                        </div>
                                    </td>
                                    <td>Rs. <?php echo number_format($myrow['product_price'], 2); ?></td>
                                    <td class="text-end fw-bold text-dark">Rs. <?php echo number_format($line_cost, 2); ?></td>
                                </tr>
                                <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='5' class='text-center py-5 text-muted'>Your cart is currently empty.</td></tr>";
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="product1.php" class="btn-outline-custom small"><i class="fa-solid fa-arrow-left me-2"></i> Continue Shopping</a>
                        <?php if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                            <a href="cart.php?action=empty" class="text-danger text-decoration-none fw-bold small"><i class="fa-solid fa-trash-can me-1"></i> Clear Cart</a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Summary Box -->
                <div class="col-lg-4">
                    <div class="total-box shadow-sm">
                        <h4 class="fw-800 mb-4">Order Summary</h4>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-bold">Rs.<?php echo isset($total) ? number_format($total, 2) : "0.00"; ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="text-muted">Shipping</span>
                            <span class="text-success fw-bold">FREE</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-800 m-0">Total</h5>
                            <span class="total-amount">Rs.<?php echo isset($total) ? number_format($total, 2) : "0.00"; ?></span>
                            <input type="hidden" name="total" value="<?php echo $total ?? 0; ?>">
                        </div>
                        
                        <?php if(isset($total) && $total > 0): ?>
                            <button name="pay_now" type="submit" class="btn-dark-custom w-100 mb-3">CHECKOUT NOW</button>
                            <div class="text-center">
                                <?php include ("function/paypal.php"); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </form>
	</div>

	<!-- FOOTER -->
	<footer>
		<div class="container text-center">
            <div class="navbar-brand mb-3">Stylish<span>.</span></div>
			<p class="text-muted small">© <?php echo date("Y"); ?> STYLISH Store Inc. All Rights Reserved.</p>
		</div>
	</footer>

    <!-- PROFILE MODAL -->
    <div id="profile" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h4 class="fw-800 m-0">My Profile</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <table class="table table-borderless profile-table m-0">
                        <tr><td class="profile-label">Full Name</td><td><?php echo $fetch_user['firstname']." ".$fetch_user['lastname'];?></td></tr>
                        <tr><td class="profile-label">Email</td><td><?php echo $fetch_user['email'];?></td></tr>
                        <tr><td class="profile-label">Address</td><td><?php echo $fetch_user['address'];?></td></tr>
                        <tr><td class="profile-label">Mobile</td><td><?php echo $fetch_user['mobile'];?></td></tr>
                    </table>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <a href="account.php?id=<?php echo $fetch_user['customerid']; ?>" class="btn btn-dark-custom">Edit Account</a>
                </div>
            </div>
        </div>
    </div>

	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
	include("function/session.php");
	include("db/dbconn.php");

    // Fetch Logged-in User Data
    $id = (int) $_SESSION['id'];
    $query = $conn->query("SELECT * FROM customer WHERE customerid = '$id'") or die(mysqli_error($conn));
    $fetch = $query->fetch_array();

    // Map variables for the form
    $firstname  = $fetch['firstname'];
    $mi         = $fetch['mi'];
    $lastname   = $fetch['lastname'];
    $address    = $fetch['address'];
    $country    = $fetch['country'];
    $zipcode    = $fetch['zipcode'];
    $mobile     = $fetch['mobile'];
    $telephone  = $fetch['telephone'];
    $email      = $fetch['email'];
    $password   = $fetch['password'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Edit Account | STYLISH</title>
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

		body { font-family: 'Inter', sans-serif; color: var(--text-dark); background-color: var(--bg-light); overflow-x: hidden; }

		/* --- NAVIGATION --- */
		.navbar { padding: 20px 0; border-bottom: 1px solid #eee; background: #fff; }
		.navbar-brand { font-weight: 800; font-size: 24px; letter-spacing: -1px; text-transform: uppercase; line-height: 1; }
		.navbar-brand span { color: var(--primary-red); }
		.nav-link { font-weight: 600; color: var(--text-dark) !important; font-size: 13px; text-transform: uppercase; margin: 0 15px; letter-spacing: 1px; }
        .nav-icon { color: var(--text-dark); text-decoration: none; font-size: 18px; transition: 0.3s; }
        .nav-icon:hover { color: var(--primary-red); }

		/* --- EDIT ACCOUNT CARD --- */
        .account-container { margin-top: 60px; margin-bottom: 100px; }
        .account-card { 
            background: #fff; border-radius: 20px; border: none; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.05); padding: 40px; 
        }
        .section-header { font-weight: 800; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 30px; text-align: center; }
        
        /* Form Styling */
        label { font-size: 12px; font-weight: 700; text-transform: uppercase; color: #888; margin-bottom: 8px; margin-left: 5px; }
        .form-control { 
            border-radius: 12px; padding: 12px 15px; background: #fcfcfc; 
            border: 1px solid #eee; font-size: 15px; transition: 0.3s; 
        }
        .form-control:focus { background: #fff; border-color: var(--primary-red); box-shadow: none; }

		/* --- BUTTONS --- */
		.btn-dark-custom { background: #000; color: #fff; border-radius: 12px; padding: 15px; font-weight: 700; border: none; width: 100%; transition: 0.3s; }
        .btn-dark-custom:hover { background: #333; transform: translateY(-2px); }
        .btn-link-custom { color: #888; text-decoration: none; font-weight: 600; font-size: 14px; transition: 0.3s; }
        .btn-link-custom:hover { color: var(--primary-red); }
	</style>
</head>
<body>

	<!-- Navigation -->
	<nav class="navbar navbar-expand-lg sticky-top">
		<div class="container">
			<a class="navbar-brand" href="home.php">Stylish<span>.</span></a>
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav mx-auto text-center">
					<li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
					<li class="nav-item"><a class="nav-link" href="product1.php">Products</a></li>
					<li class="nav-item"><a class="nav-link" href="aboutus1.php">About Us</a></li>
					<li class="nav-item"><a class="nav-link" href="contactus1.php">Contact</a></li>
				</ul>
				<div class="d-flex justify-content-center gap-4 align-items-center">
                    <span class="small fw-bold d-none d-lg-block">Welcome, <?php echo $fetch['firstname']; ?></span>
					<a href="function/logout.php" class="nav-icon text-danger" title="Logout">
                        <i class="fa-solid fa-power-off"></i>
                    </a>
				</div>
			</div>
		</div>
	</nav>

	<div class="container account-container">
		<div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
                <div class="account-card">
                    <h3 class="section-header">Settings</h3>
                    
                    <form method="POST" action="function/edit_customer.php">
                        <div class="row g-3">
                            <!-- Name Row -->
                            <div class="col-md-5">
                                <label>First Name</label>
                                <input type="text" name="firstname" class="form-control" required value="<?php echo $firstname; ?>">
                            </div>
                            <div class="col-md-2">
                                <label>M.I.</label>
                                <input type="text" name="mi" class="form-control text-center" maxlength="1" required value="<?php echo $mi;?>">
                            </div>
                            <div class="col-md-5">
                                <label>Last Name</label>
                                <input type="text" name="lastname" class="form-control" required value="<?php  echo $lastname;?>">
                            </div>

                            <!-- Address -->
                            <div class="col-12">
                                <label>Complete Address</label>
                                <input type="text" name="address" class="form-control" required value="<?php echo $address;?>">
                            </div>

                            <!-- Province & Zip -->
                            <div class="col-md-8">
                                <label>Province / Country</label>
                                <input type="text" name="country" class="form-control" required value="<?php echo $country;?>">
                            </div>
                            <div class="col-md-4">
                                <label>ZIP Code</label>
                                <input type="text" name="zipcode" class="form-control" required value="<?php echo $zipcode;?>" maxlength="4">
                            </div>

                            <!-- Contact -->
                            <div class="col-md-6">
                                <label>Mobile Number</label>
                                <input type="text" name="mobile" class="form-control" value="<?php echo $mobile;?>" maxlength="11">
                            </div>
                            <div class="col-md-6">
                                <label>Telephone</label>
                                <input type="text" name="telephone" class="form-control" value="<?php echo $telephone;?>" maxlength="8">
                            </div>

                            <!-- Auth -->
                            <div class="col-md-6">
                                <label>Email Address</label>
                                <input type="email" name="email" class="form-control" required value="<?php echo $email;?>">
                            </div>
                            <div class="col-md-6">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required value="<?php echo $password;?>">
                            </div>

                            <!-- Buttons -->
                            <div class="col-12 mt-5">
                                <button type="submit" name="edit" class="btn btn-dark-custom mb-3">SAVE CHANGES</button>
                                <div class="text-center">
                                    <a href="home.php" class="btn-link-custom">Discard Changes and Return Home</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
		</div>
	</div>

	<!-- JS Dependencies -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
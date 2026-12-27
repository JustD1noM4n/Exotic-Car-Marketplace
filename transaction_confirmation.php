<?php
session_start();
// Include configuration and db file
require_once 'db.php';
include 'config.php';
// If transaction data is available in the URL 
if(!empty($_GET['tx']) && !empty($_GET['amt']) && !empty($_GET['cc']) && !empty($_GET['st'])){ 
	// Get transaction information from URL
	$txn_id = $_GET['tx']; 
	$payment_gross = $_GET['amt']; 
	$currency_code = $_GET['cc']; 
	$payment_status = $_GET['st'];
    $cart = '';
    
                <?php foreach ($_SESSION['cart'] as $item) {
                    $product_name = $item['name'] ?? '';
                    $product_price = number_format(($item['price'] ?? 0), 2);
                    $product_quantity = $item['qty'] ?? 1;
                    echo '<li>' . htmlspecialchars($product_quantity) . ' x ' . htmlspecialchars($product_name) . ': $' . htmlspecialchars($product_price) . '</li>';
                } ?>
                </ul>
				<?php $_SESSION['cart'] = []; ?>
    foreach ($_SESSION['cart'] as $product) {
        $cart .= $product['qty'] . ' x ' . $product['name']
    }
    
    // Add order to database
    $stmt = $db->prepare("INSERT INTO `Orders` (`txn_id`, `price`, `currency`, `payment`, `status`, `cart`, `uid`) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$txn_id, $payment_gross, $currency_code, $payment_status, 'In factory', $cart, $_SESSION['id']]);
    
$stmt = $db->query("SELECT * FROM `Users` ORDER BY `Id` DESC LIMIT 1");
$lastid = $stmt->fetch(PDO::FETCH_ASSOC);
$id = $lastid["Id"] + 1;
$gname = (string) ($_POST['given']);
$lname = (string) ($_POST['last']);
$address = (string) ($_POST['address']) . ', ' . (string) ($_POST['address2']) . ', ' . (string) ($_POST['city']) . ', ' . (string) ($_POST['country']) . ', ' . (string) ($_POST['state']) . ', ' . (string) ($_POST['zip']);
$email = (string) ($_POST['email']);
$uname = (string) ($_POST['username']);
$pwd = (string) ($_POST['password']);
$phone = (string) ($_POST['phone']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $pwd === '' || $gname === '' || $lname === '') {
    header('Location: signup.php?error=1');
    exit;
}
$stmt = $db->prepare("INSERT INTO `Users` (`Id`, `Given Names`, `Last Name`, `Address`, `Email`, `Username`, `Password`, `Phone`, `Admin`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0)");
$stmt->execute([$id, $gname, $lname, $address, $email, $uname, $pwd, $phone]);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
	<title>Payment Gateway</title>
    <!-- Bootstrap core CSS -->
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <!-- Fontawesome core CSS -->
    <link href="assets/css/font-awesome.min.css" rel="stylesheet" />
    <!--GOOGLE FONT -->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css'>
    <!--Slide Show Css -->
    <link href="assets/ItemSlider/css/main-style.css" rel="stylesheet" />
    <!-- custom CSS here -->
    <link href="assets/css/style.css" rel="stylesheet" />
</head>
<body>
	<nav class="navbar navbar-default" role="navigation">
        <div class="container-fluid">
            <!-- Brand and toggle get grouped for better mobile display -->
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="index.php"><strong>ExoticAuto</strong></a>
            </div>

            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav navbar-right">
                    <?php if (!empty($_SESSION['id'])): ?>
                        <li><a href="order_track.php">Track Order</a></li>
                    <?php else: ?>
                        <li><a href="login.php?value=2">Track Order</a></li>
                    <?php endif; ?>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">24x7 Support <b class="caret"></b></a>
                        <ul class="dropdown-menu">
                            <li><a href="#"><strong>Call: </strong>+61-3-9000-0000</a></li>
                            <li><a href="#"><strong>Mail: </strong>info@exoticauto.local</a></li>
                            <li class="divider"></li>
                            <li><a href="#"><strong>Address: </strong>
                                <div>
                                    970 Swanston St, Melbourne,<br />
                                    VIC 3000, AUSTRALIA
                                </div>
                            </a></li>
                        </ul>
                    </li>
                    <li><a href="cart.php">Cart</a></li>
                    <?php if (!empty($_SESSION['id'])): ?>
                        <li><a href="account.php">My Account</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login/Signup</a></li>
                    <?php endif; ?>
                </ul>
                <form action="index.php" method="GET" class="navbar-form navbar-right" role="search">
                    <input type="text" name="search" placeholder="Enter Keyword Here ..." class="form-control">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
            <!-- /.navbar-collapse -->
        </div>
        <!-- /.container-fluid -->
    </nav>
	<div class="container">
	    <div class="status">
            <h1><strong>Payment Info</strong></h1>
	        <?php
	        if($paymentStatus === 'success'){ 
	        ?>
	            <h2 class="success">Your Payment has been Successful. Thank you for your order.</h2>
				
	            <h4>Payment Information</h4>
	            <p><b>Transaction ID:</b> <?php echo $txn_id; ?></p>
	            <p><b>Paid Amount: $</b> <?php echo $payment_gross; ?></p>
	            <p><b>Payment Status:</b> <?php echo $payment_status; ?></p>
				
	            <h4>Cart Information</h4>
                <ul>
                <?php foreach ($_SESSION['cart'] as $item) {
                    $product_name = $item['name'] ?? '';
                    $product_price = number_format(($item['price'] ?? 0), 2);
                    $product_quantity = $item['qty'] ?? 1;
                    echo '<li>' . htmlspecialchars($product_quantity) . ' x ' . htmlspecialchars($product_name) . ': $' . htmlspecialchars($product_price) . '</li>';
                } ?>
                </ul>
				<?php $_SESSION['cart'] = []; ?>
	        <?php 
	        }else{ 
	        ?>
	            <h1 class="error">Your Payment has Failed, please try again.</h1>
	        <?php 
	        } 
	        ?>

			<?php // }else{ ?>
				<!-- <h1 class="error">Payment was cancelled. Your cart is still available.</h1> -->
			<?php // } ?>
	    </div>
		<a href="order_track.php<?php echo isset($txn_id) && $txn_id !== '' ? '?txn_id=' . rawurlencode((string) $txn_id) : ''; ?>" class="btn btn-primary">Track your order</a>
	    <a href="index.php" class="btn btn-primary">Back to Products</a>
	</div>
    
	<!--Footer -->
    <div class="col-md-12 footer-box">
        <div class="row">
            <div class="col-md-4">
                <strong>Quick Links</strong>
                <hr>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="cart.php">Cart</a></li>
                    <li><a href="order_track.php">Track Order</a></li>
                    <li><a href="login.php">Login/Signup</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <strong>References</strong>
                <hr>
                <p>
                    All assets regarding the Forza Horizon and Forza Motorsport series were retrieved from the Forza Fandom wiki: <a href="https://forza.fandom.com/wiki/Forza_Wiki">https://forza.fandom.com/wiki/Forza_Wiki</a>
                <br>
                </br>
                    All assets regarding the Asphalt series were retrieved from the Asphalt Fandom wiki: <a href="https://asphalt.fandom.com/wiki/Asphalt_Wiki">https://asphalt.fandom.com/wiki/Asphalt_Wiki</a>
                <br>
                </br>
                    All other assets were retrieved from official media releases.
                <br>
                </br>
                    CSS provided from <a href="https://www.binarytheme.com">www.binarytheme.com</a> (Expired link)
                </p>
            </div>
            <div class="col-md-4">
                <strong>Our Location</strong>
                <hr>
                <p>
                    970 Swanston St, Melbourne,<br />
                    VIC 3000, Australia<br />
                    Call: +61-3-9000-0000<br>
                    Email: info@exoticauto.local<br>
                </p>
            </div>
        </div>
        <hr>
        2026 www.exoticauto.local
    </div>
    <!-- /.col -->
    <div class="col-md-12 end-box ">
        2026 &nbsp; | &nbsp; All Rights Reserved &nbsp; | &nbsp; www.exoticauto.local &nbsp; | &nbsp; 24x7 support &nbsp; | &nbsp; Email us: info@exoticauto.local
    </div>
    <!-- /.col -->
    <!--Footer end -->
</body>
</html>
<?php
session_start();
require_once 'db.php';
if (!empty($_GET['txn_id'])) {
    $txn_id = $_GET['txn_id'];
    // Fetch order details based on the transaction ID
    $stmt = $db->prepare("SELECT * FROM `Orders` WHERE `txn_id` = ?");
    $stmt->execute([$txn_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if (($result != null) and ($result['uid'] === $_SESSION['id'])) {
        $currency = strtoupper($result['currency']);
        if ($currency === 'AUD') {
            $sign = '$';
        } else {
            $sign = '€';
        }
	    $price = $sign . (string) $result['price'] . ' ' . $currency;
    	$payment = $result['payment'];
        $status = $result['status'];
        $cart = $result['cart'];
        $orderDetails = 1;
    } else {
        $orderDetails = 0;
    }
} else {
    header('Location: order_track.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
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
    
    <style>
        .cart-container {
            width: calc(100% - 40px);
            max-width: 1200px;
            margin: 20px auto;
            border: 1px solid #ddd;
            padding: 20px;
            box-sizing: border-box;
        }
        .cart-header, .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .cart-header {
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        .cart-item {
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
        }
        .cart-item img {
            max-width: 100px;
        }
        .cart-item p {
            margin: 0;
        }
        .cart-item .description {
            flex: 2;
            padding: 0 10px;
        }
        .cart-item .price, .cart-item .qty, .cart-item .total {
            flex: 1;
            text-align: center;
        }
        .cart-item .qty input {
            width: 50px;
            text-align: center;
        }
        .update-btn, .remove-btn {
            background-color: black;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
        }
        .checkout-row {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }
        .checkout-field {
            flex: 1;
        }
        .checkout-field label {
            display: block;
            margin-bottom: 5px;
        }
        .checkout-field input,
        .checkout-field select {
            box-sizing: border-box;
            width: 100%;
            min-height: 34px;
        }
        .checkout-field--wide {
            flex: 2;
        }
        .payment-icons {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .payment-icons form {
            margin: 0;
            flex: 0 0 150px;
            width: 150px;
            display: flex;
        }
        .payment-button {
            display: block;
            width: 150px;
            height: 70px;
            padding: 8px;
            background: white;
            border: 1px solid #ccc;
            cursor: pointer;
        }
        .payment-button img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .payment-icons #gpay {
            flex: 0 0 150px;
            width: 150px;
        }
        @media (max-width: 600px) {
            .checkout-row {
                display: block;
                margin-bottom: 0;
            }
            .checkout-field {
                margin-bottom: 15px;
            }
            .payment-icons {
                justify-content: center;
            }
        }
    </style>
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
                    <li><a href="advanced_search.php">Advanced Search</a></li>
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
<div class="cart-container" style="font-family: sans-serif;">
    <h1>Order Details:</h1>
    <h2>Transaction ID: <?php echo htmlspecialchars($txn_id); ?></h2>
    <table class="table">
        <thead>
            <tr>
                <th>Price</th>
                <th>Payment Status</th>
                <th>Status</th>
                <th>Cart</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($orderDetails != 0) {
                echo "<tr>";
                echo "<td>{$price}</td>";
                echo "<td>{$payment}</td>";
                echo "<td>{$status}</td>";
                echo "<td>{$cart}</td>";
                echo "</tr>";
            } else {
                echo "<tr><td colspan='7'>No details were found for this order id.</td></tr>";
            }
            ?>
        </tbody>
    </table>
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
    <!--Core JavaScript file  -->
    <script src="assets/js/jquery-1.10.2.js"></script>
</body>
</html>
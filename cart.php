<?php
session_start();
require_once 'config.php';

$_SESSION['total'] = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $_SESSION['total'] += (float) $item['price'] * max(1, (int) ($item['qty'] ?? 1));
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Cart</title>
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
            width: 80%;
            margin: 0 auto;
            border: 1px solid #ddd;
            padding: 20px;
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
        .payment-icons img {
            width: 100px;
            height: 50px;
            object-fit: contain;
            margin-right: 10px;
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
<div class="cart-container">
    <h1>Shopping Cart:</h1>
    <form action="cart_update.php" method="post">
    <table class="table">
        <thead>
            <tr>
                <th>Image</th>
                <th>Product</th>
                <th>Description</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Remove</th>
            </tr>
        </thead>

        <tbody>
            <?php
            if (!empty($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $index => $item) {
                    $quantity = max(1, (int) ($item['qty'] ?? 1));
                    $lineTotal = (float) $item['price'] * $quantity;
                    echo "<tr>";
                    echo "<td><img src='assets/img/Cars/{$item['picture']}' width='150' onerror=\"this.src='assets/img/Cars/Missing_Car.webp';\"></td>";
                    echo "<td>{$item['name']}</td>";
                    echo '<td>' . nl2br(htmlspecialchars($item['description'] ?? 'Description unavailable.', ENT_QUOTES, 'UTF-8')) . '</td>';
                    echo "<td>\$" . number_format($item['price'], 2) . " " . PAYPAL_CURRENCY . "</td>";
                    echo "<td><input type='number' name='quantities[{$index}]' value='{$quantity}' min='1' class='qty-input'></td>";
                    echo "<td>\$" . number_format($lineTotal, 2) . " " . PAYPAL_CURRENCY . "</td>";
                    echo "<td><a href='cart_remove.php?index={$index}' class='remove-btn'>REMOVE</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>Your cart is empty.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <a href="index.php" class="btn btn-primary">CONTINUE SHOPPING</a>
    <button type="submit" class="btn btn-primary">UPDATE QTY</button>
    <a href="cart_remove.php?clear=1" class="btn btn-primary">CLEAR CART</a>
</form>
    <div class="cart-total">
        <h4>Total: $ <?php echo number_format($_SESSION['total'], 2) . " " . PAYPAL_CURRENCY; ?></h4>
    </div>

    <div class="payment-section">
        <h3>Available Payment Options:</h3>
        <div class="payment-icons">
            <img src="assets/img/square.png" alt="Square">
            <img src="assets/img/stripe-power.svg" alt="Stripe">
            <img src="assets/img/PayPal-icon.png" alt="PayPal">
            <img src="assets/img/gpay.png" alt="Google Pay">
        </div>
    </div>
    <br>
    <div class="checkout-footer">
        <form action="checkout.php" method="get">
            <button type="submit" class="btn btn-primary">CHECKOUT NOW</button>
        </form>
    </div>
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
<!-- Pass PHP total into a global JavaScript variable -->
<script>
  window.cartTotalFromPHP = "<?php echo number_format($_SESSION['total'], 2, '.', ''); ?>";
</script>
</body>
</html>
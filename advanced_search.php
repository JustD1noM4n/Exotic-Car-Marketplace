<?php
session_start();
require_once 'db.php';
require_once 'functions.php';

$stmt = $db->query("SELECT DISTINCT CAST(CAST(`Year` AS INTEGER) / 10 AS INTEGER) AS `DECADE` FROM `DATA` ORDER BY `DECADE`;");
$decades = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $db->query("SELECT DISTINCT `COUNTRY` FROM `BRANDS` ORDER BY `COUNTRY`");
$countries = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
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
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Advanced Search</title>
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
    <div class="container">
        <div>
            <h2 class="active">Advanced Search Options:</h2>
            <hr>
        </div>
        <?php if (isset($_GET['error'])) : ?>
            <p class="text-danger" role="alert">Cannot have values for both decade and value.</p>
        <?php endif; ?>
        <!-- /.div -->
        <form id="advanced-search" action="results.php" method="GET">
        <!-- Tracking Information Section -->
            <div class="checkout-row">
                <div class="checkout-field">
                    <label for="brand">Brand:</label>
                    <input id="brand" type="text" name="brand">
                </div>
                <div class="checkout-field">
                    <label for="model">Model:</label>
                    <input id="model" type="text" name="model">
                </div>
                <div class="checkout-field">
                    <label for="year">Year:</label>
                    <input id="year" type="text" name="year">
                </div>
            </div>
            <div class="checkout-row">
                <div class="checkout-field">
                    <label for="decade">Decade:</label>
                    <select id="decade" name="decade">
                        <option value="" selected>Choose...</option>
                        <?php foreach ($decades as $decade): ?>
                            <option value="<?= htmlspecialchars((string) $decade['DECADE'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars((string) $decade['DECADE'], ENT_QUOTES, 'UTF-8') ?>0's
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="checkout-field">
                    <label for="class">Class:</label>
                    <select id="class" name="class">
                        <option value="" selected>Choose...</option>
                        <option value="F">F</option> 
                        <option value="E">E</option>
                        <option value="D4">D4</option>
                        <option value="D3">D3</option>
                        <option value="D2">D2</option>
                        <option value="D1">D1</option>
                        <option value="D">D</option>
                        <option value="C4">C4</option>
                        <option value="C3">C3</option>
                        <option value="C2">C2</option>
                        <option value="C1">C1</option>
                        <option value="C">C</option>
                        <option value="B4">B4</option>
                        <option value="B3">B3</option>
                        <option value="B2">B2</option>
                        <option value="B1">B1</option>
                        <option value="B">B</option>
                        <option value="A4">A4</option>
                        <option value="A3">A3</option>
                        <option value="A2">A2</option>
                        <option value="A1">A1</option>
                        <option value="A">A</option>
                        <option value="S4">S4</option>
                        <option value="S3">S3</option>
                        <option value="S2">S2</option>
                        <option value="S1">S1</option>
                        <option value="S">S</option>
                        <option value="R3">R3</option>
                        <option value="R2">R2</option>
                        <option value="R1">R1</option>
                        <option value="R">R</option>
                        <option value="GTS">GTS</option>
                        <option value="GT">GT</option>
                        <option value="P1">P1</option>
                        <option value="N.A.">N.A.</option>
                    </select>
                </div>
                <div class="checkout-field">
                    <label for="country">Country:</label>
                    <select id="country" name="country">
                        <option value="" selected>Choose...</option>
                        <?php foreach ($countries as $country): ?>
                            <option value="<?= htmlspecialchars((string) $country['Country'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars((string) $country['Country'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="checkout-field">
                    <label for="v-type">Vehicle Type:</label>
                    <select id="v-type" name="v-type">
                        <option value="" selected>Choose...</option>
                        <option value="Car">Car</option>
                        <option value="Bike">Bike</option>
                    </select>
                </div>
                <div class="checkout-field">
                    <label for="game">Game:</label>
                    <select id="game" name="game">
                        <option value="" selected>Choose...</option>
                        <option value="FM1">Forza Motorsport (2005)</option>
                        <option value="FM4">Forza Motorsport 4</option>
                        <option value="FH3">Forza Horizon 3</option>
                        <option value="FH5">Forza Horizon 5</option>
                        <option value="FH6">Forza Horizon 6</option>
                        <option value="AS8">Asphalt 8: Airborne</option>
                        <option value="TST">Test</option>
                    </select>
                </div>
            </div>
            <div class="checkout-row">
                <div class="checkout-field">
                    <label for="min">Min Price:</label>
                    $<input id="min" type="text" name="min" style="width: 50%" value="<?php echo htmlspecialchars($billing['address2'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="checkout-field">
                    <label for="max">Max Price:</label>
                    $<input id="max" type="text" name="max" style="width: 50%" value="<?php echo htmlspecialchars($billing['address2'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>
    <!-- /.container -->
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
    <!--bootstrap JavaScript file  -->
    <script src="assets/js/bootstrap.js"></script>
    <!--Slider JavaScript file  -->
    <script src="assets/ItemSlider/js/modernizr.custom.63321.js"></script>
    <script src="assets/ItemSlider/js/jquery.catslider.js"></script>
    <script>
        $(function () {
            $('#mi-slider').catslider();
        });
    </script>
</body>
</html>

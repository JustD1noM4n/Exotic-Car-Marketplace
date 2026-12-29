<?php
session_start();
require_once 'db.php';
require_once 'functions.php';

$id = $_GET['id'] ?? '';
$stmt = $db->prepare("SELECT * FROM `Data` WHERE `Id` LIKE ?");
    $keyword = "%$id%";
    $stmt->execute([$keyword]);
$car = $stmt->fetch(PDO::FETCH_ASSOC);
if ($car === false) {
    die("Car not found.");
}
$car['Name'] = $car['Year'] . ' ' . $car['Brand'] . ' ' . $car['Model'];
$car['Picture'] = sanitizeFilename($car['Name']) . '.webp';
$car['Price'] = (float) ($car['Value'] ?? 0);
$car['Description'] = (string) $id;

$stmt = $db->prepare("SELECT * FROM `Brands` WHERE `Brand` = ?");
$stmt->execute([$car['Brand']]);
$brand = $stmt->fetch(PDO::FETCH_ASSOC);
$brand['Picture'] = sanitizeFilename($brand['Brand']) . ($brand['Brand'] === 'Yangwang' ? '.png' : ($brand['Brand'] === 'Ducati' ? '.svg' : '.webp'));

$stmt = $db->prepare("SELECT * FROM `Data` WHERE `Brand` LIKE ? AND `Model` LIKE ? AND `Year` LIKE ? AND `Id` NOT LIKE ?");
    $kbrand = "%$car[Brand]%";
    $kmodel = "%$car[Model]%";
    $kyear = "%$car[Year]%";
    $kid = "%$car[Id]%";
    $stmt->execute([$kbrand, $kmodel, $kyear, $kid]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
$cars = [];

foreach ($data as $dupe) {
    $dupe['Name'] = $dupe['Year'] . ' ' . $dupe['Brand'] . ' ' . $dupe['Model'];
    $dupe['Picture'] = sanitizeFilename($dupe['Name']) . '.webp';
    $dupe['Price'] = (float) ($dupe['Value'] ?? 0);
    $dupe['Description'] = (string) $id;
    $cars[] = $dupe;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title><?php echo htmlspecialchars($car['Name']); ?></title>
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
    </div>
    <!-- /.container -->
    <div class="container">
        <div class="row car-details-layout">
            <div class="col-md-7 col-sm-6 text-center">
                <div class="thumbnail product-box">
                    <img src="assets/img/Cars/<?php echo $car['Picture']; ?>" alt="Car Image" class="img-responsive" onerror="this.src='assets/img/Cars/Missing_Car.webp';">
                    <h3><a href="#"><?php echo htmlspecialchars($car['Name']); ?></a></h3>
                </div>
                <hr>
                <div class="thumbnail product-box text-center">
                    <img src="assets/img/Brand/<?php echo $brand['Picture']; ?>" alt="Brand Image" class="img-responsive" <?php if (backgroundCheck($brand['Brand'])) echo 'style="background-color: black;"'; ?>>
                    <?php if ($brand['Brand'] === 'Yangwang') {
                        echo '<p>' . htmlspecialchars("By Yangwang Auto - https://www.yangwangauto.com/, Public Domain, https://en.wikipedia.org/wiki/Special:Redirect/page/74988414") . '</p>';
                    }
                    ?>
                    <h3><a href="#"><?php echo htmlspecialchars($brand['Full Name']); ?></a></h3>
                    <h4>Founded: <?php echo htmlspecialchars($brand['Founded']); ?>, <?php echo htmlspecialchars($brand['Country']); ?></h4>
                </div>
            </div>
            <div class="col-md-5 col-sm-6">
                <div class="thumbnail product-box text-left car-info-box">
                    <h4>Product ID: <strong><?php echo htmlspecialchars($car['Id']); ?></strong></h4>
                    <h4>Vehicle Type: <strong><?php echo htmlspecialchars($car['Vehicle Type']); ?></strong></h4>
                    <h4>Class: <strong><?php echo htmlspecialchars($car['Class']); ?></strong></h4>
                    <?php if (!empty($car['Type'])): ?>
                        <h4>Type: <strong><?php echo htmlspecialchars($car['Type']); ?></strong></h4>
                    <?php endif; ?>
                    <h4>Price: <strong>$<?php echo number_format($car['Price']); ?></strong></h4>
                    <p class="text-center"><a href="cart_add.php?id=<?php echo urlencode($car['Id']); ?>" class="btn btn-success" role="button">Add To Cart</a></p>
                </div>
                <div class="similar-products-grid">
                    <?php if ($cars) {
                        echo "<h3 class='text-center'><strong>Similar Products:</strong></h3>";
                        }
                    ?>
                    <?php foreach($cars as $dupe): ?>
                        <div class="thumbnail product-box col-md-6 col-sm-6 text-center">
                            <p>Product ID: <strong><?php echo htmlspecialchars($dupe['Id']); ?></strong></p>
                            <p>Product Name: <strong><?php echo htmlspecialchars($dupe['Name']); ?></strong></p>
                            <p>Price: <strong>$<?php echo number_format($dupe['Price']); ?></strong></p>
                            <p><a href="cart_add.php?id=<?php echo urlencode($dupe['Id']); ?>" class="btn btn-success" role="button">Add To Cart</a>
                            <a href="car_details.php?id=<?php echo urlencode($dupe['Id']); ?>" class="btn btn-primary" role="button">See Details</a></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <!-- /.row -->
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

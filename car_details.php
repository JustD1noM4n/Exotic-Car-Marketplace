<?php
session_start();
require_once 'db.php';
require_once 'functions.php';

$id    = $_GET['id'] ?? '';
$stmt = $db->prepare("SELECT * FROM `FH Data` WHERE `Id` LIKE ?");
    $keyword = "%$id%";
    $stmt->execute([$keyword]);
$car = $stmt->fetch(PDO::FETCH_ASSOC) ?? die("Car not found.");
$car['Name'] = $car['Year'] . ' ' . $car['Brand'] . ' ' . $car['Model'];
$car['Picture'] = sanitizeFilename($car['Name']) . '.webp';

$stmt = $db->prepare("SELECT * FROM `FH Data` WHERE `Brand` LIKE ? AND `Model` LIKE ? AND `Year` LIKE ?");
    $kbrand = "%$car[Brand]%";
    $kmodel = "%$car[Model]%";
    $kyear = "%$car[Year]%";
    $stmt->execute([$kbrand, $kmodel, $kyear]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($data as $dupe) {
    $dupe['Name'] = $dupe['Year'] . ' ' . $dupe['Brand'] . ' ' . $dupe['Model'];
    $dupe['Picture'] = sanitizeFilename($dupe['Name']) . '.webp';
    $dupe['Price'] = (float) ($dupe['Value'] ?? 0);
    $dupe['Description'] = (string) $id;
    $cars[] = $dupe;
}
// if (!empty($_SESSION['cart'])) {
//     $matchingIndex = null;
//     $quantity = 1;

//     foreach ($_SESSION['cart'] as $index => $item) {
//         if ((string) $item['id'] !== (string) $id) {
//             continue;
//         }

//         if ($matchingIndex === null) {
//             $matchingIndex = $index;
//             $quantity += max(1, (int) ($item['qty'] ?? 1));
//         } else {
//             $quantity += max(1, (int) ($item['qty'] ?? 1));
//             unset($_SESSION['cart'][$index]);
//         }
//     }

//     if ($matchingIndex !== null) {
//         $_SESSION['cart'][$matchingIndex]['qty'] = $quantity;
//         $_SESSION['cart'][$matchingIndex]['description'] = $description;
//         $_SESSION['cart'] = array_values($_SESSION['cart']);
//         header('Location: cart.php');
//         exit;
//     }
// }

// $_SESSION['cart'][] = [
//     'id'    => $id,
//     'name'  => $name,
//     'picture' => $picture,
//     'price' => $price,
//     'description' => $id,
//     'qty'   => 1
// ];

// header("Location: cart.php");
// exit;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>ExoticAutos</title>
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
                <a class="navbar-brand" href="index.php">ExoticAutos</a>
            </div>

            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav navbar-right">
                    <li><a href="order-track.php">Track Order</a></li>
                    <li><a href="login.php">Login/Signup</a></li>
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
                </ul>
                <form method="GET" class="navbar-form navbar-right" role="search">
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
        <div class="row">    
            <div class="col-md-4 text-center col-sm-6">
                <div class="thumbnail product-box">
                    <img src="assets/img/<?php echo $car['Picture']; ?>" alt="Car Image" class="img-responsive" onerror="this.src='assets/img/Missing_Car.webp';">
                    <h3><a href="#"><?php echo htmlspecialchars($car['Name']); ?></a></h3>
                </div>
                <?php foreach($cars as $car): ?>
                    <div class="thumbnail product-box">
                        <p>Product ID: <strong><?php echo htmlspecialchars($car['Id']); ?></strong></p>
                        <p>Price : <strong>$ <?php echo number_format($car['Price']); ?></strong></p>
                        <p><a href="cart_add.php?id=<?php echo urlencode($car['Id']); ?>" class="btn btn-success" role="button">Add To Cart</a></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <!-- /.row -->
    </div>
    <!--Footer -->
    <div class="col-md-12 footer-box">
        <div class="col-md-4">
            <strong>Our Location</strong>
            <hr>
            <p>
                 970 Swanston St, Melbourne,<br />
                                VIC 3000, Australia<br />
                Call: +61-3-9000-0000<br>
                Email: info@exoticauto.local<br>
            </p>
            2026 www.exoticauto.local | All Right Reserved
        </div>
        <hr>
    </div>
    <!-- /.col -->
    <div class="col-md-12 end-box ">
        &copy; 2026 &nbsp; | &nbsp; All Rights Reserved &nbsp; | &nbsp; www.exoticauto.local &nbsp; | &nbsp; 24x7 support &nbsp; | &nbsp; Email us: info@exoticauto.local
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

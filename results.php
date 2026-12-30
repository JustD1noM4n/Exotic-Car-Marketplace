<?php
session_start();
require_once 'db.php';
require_once 'functions.php';

$order = $_GET['order'] ?? '';
$orderBy = '';
switch ($order) {
    case 'price_low':
        $orderBy = 'Value ASC';
        break;
    case 'price_high':
        $orderBy = 'Value DESC';
        break;
    case 'name':
        $orderBy = 'Brand, Model, Year';
        break;
    case 'date':
        $orderBy = 'Year DESC';
        break;
    default:
        $orderBy = 'Brand, Model, Year';
}
$brand = (string) ($_GET['brand'] ?? '');
$model = (string) ($_GET['model'] ?? '');
$year = (string) ($_GET['year'] ?? '');
$decade = (string) ($_GET['decade'] ?? '');
$class = (string) ($_GET['class'] ?? '');
$country = (string) ($_GET['country'] ?? '');
$vtype = (string) ($_GET['v-type'] ?? '');
$min = trim((string) ($_GET['min'] ?? ''));
$max = trim((string) ($_GET['max'] ?? ''));
$game = (string) ($_GET['game'] ?? '');
if (!empty($year) && !empty($decade)) {
    header('Location: advanced_search.php?error=1');
    exit;
}
$search = http_build_query(['brand' => $brand, 'model' => $model, 'year' => $year, 'decade' => $decade, 'class' => $class, 'country' => $country, 'v-type' => $vtype, 'min' => $min, 'max' => $max, 'game' => $game]);
$sql = "SELECT *, CAST(CAST(`Year` AS INTEGER) / 10 AS INTEGER) AS `Decade`, SUBSTR(`Id`, 1, 3) AS `Game` FROM `Data` JOIN `BRANDS` ON `DATA`.`BRAND` = `BRANDS`.`BRAND` WHERE `DATA`.`BRAND` LIKE ? AND `MODEL` LIKE ?";
$params = ["%$brand%", "%$model%"];
if ($year !== '') {
    $sql .= " AND `YEAR` = ?";
    $params[] = $year;
} elseif ($decade !== '') {
    $sql .= " AND `Decade` = ?";
    $params[] = $decade;
}
$sql .= " AND `COUNTRY` LIKE ? AND `Vehicle Type` LIKE ?";
$params = array_merge($params, ["%$country%", "%$vtype%"]);
if ($min !== '') {
    $sql .= " AND `VALUE` >= ?";
    $params[] = $min;
}
if ($max !== '') {
    $sql .= " AND `VALUE` <= ?";
    $params[] = $max;
}
if ($class !== '') {
    $sql .= " AND `CLASS` = ?";
    $params[] = $class;
}
if ($game !== '') {
    $sql .= " AND `Game` = ?";
    $params[] = $game;
}
$sql .= " ORDER BY $orderBy";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cars = [];
$carIndexes = [];
foreach ($data as $car) {
    $car['carName'] = $car['Year'] . ' ' . $car['Brand'] . ' ' . $car['Model'];
    if (isset($carIndexes[$car['carName']])) {
        $carIndex = $carIndexes[$car['carName']];
        $cars[$carIndex]['Value'][] = $car['Value'];
        $cars[$carIndex]['Id'][] = $car['Id'];
        continue;
    }
    $car['Value'] = [$car['Value']];
    $car['Id'] = [$car['Id']];
    $carIndexes[$car['carName']] = count($cars);
    $cars[] = $car;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>ExoticAuto</title>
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
        <div class="row">    
            <div class="col-md-9">
                <div>
                    <h2 class="active">Products matching filters:</h2>
                    <hr>
                </div>
                <!-- /.div -->
                <div class="row">
                    <div class="btn-group alg-right-pad">
                        <button type="button" class="btn btn-default"><strong><?php echo count($cars); ?> </strong>items</button>
                        <div class="btn-group">
                            <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown">
                                Sort Products &nbsp;
                                <span class="caret"></span>
                            </button>
                            <form method="GET" class="dropdown-menu" role="order">
                                <li><a href="results.php?<?php echo htmlspecialchars($search . '&order=price_low', ENT_QUOTES, 'UTF-8'); ?>">By Price Low</a></li>
                                <li class="divider"></li>
                                <li><a href="results.php?<?php echo htmlspecialchars($search . '&order=price_high', ENT_QUOTES, 'UTF-8'); ?>">By Price High</a></li>
                                <li class="divider"></li>
                                <li><a href="results.php?<?php echo htmlspecialchars($search . '&order=name', ENT_QUOTES, 'UTF-8'); ?>">By Name</a></li>
                                <li class="divider"></li>
                                <li><a href="results.php?<?php echo htmlspecialchars($search . '&order=date', ENT_QUOTES, 'UTF-8'); ?>">By Date</a></li>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- /.row -->
                <?php if (count($cars) === 0): ?>
                    <h3>No results found.</h3>
                <?php endif; ?>
                <?php $counter = 0; ?>
                <?php foreach ($cars as $car): ?>
                    <?php if ($counter % 3 === 0): ?>
                        <div class="row">
                    <?php endif; ?>
                    <?php
                        $carName = $car['carName'];
                        $hasMultipleIds = count($car['Id']) > 1;
                    ?>
                        <div class="col-md-4 text-center col-sm-6">
                            <div class="thumbnail product-box">
                                <img src="assets/img/Cars/<?php echo sanitizeFilename($car['Year'] . '_' . $car['Brand'] . '_' . $car['Model']); ?>.webp" alt="Car Image" class="img-responsive" onerror="this.src='assets/img/Cars/Missing_Car.webp';">
                                <div class="caption">
                                    <h3><a href="car_details.php?id=<?php echo urlencode($car['Id'][0]); ?>&name=<?php echo urlencode($carName); ?>"><?php echo htmlspecialchars($carName); ?></a></h3>
                                    <?php if ($hasMultipleIds): ?>
                                        <p>Product IDs: <strong><?php echo htmlspecialchars(implode(', ', $car['Id'])); ?></strong></p>
                                    <?php else: ?>
                                        <p> Product ID: <strong><?php echo htmlspecialchars(implode(', ', $car['Id'])); ?></strong></p>
                                    <?php endif; ?>
                                    <p>Price: <strong><?php if ($hasMultipleIds): ?>Multiple Prices<?php else: ?>$<?php echo number_format($car['Value'][0]); ?><?php endif; ?></strong></p>
                                    <p class="text-center"><?php if (!$hasMultipleIds): ?><a href="cart_add.php?id=<?php echo urlencode($car['Id'][0]); ?>" class="btn btn-success" role="button">Add To Cart</a> <?php endif; ?>
                                        <a href="car_details.php?id=<?php echo urlencode($car['Id'][0]); ?>" class="btn btn-primary" role="button">See Details</a></p>
                                </div>
                            </div>
                        </div>
                    <?php
                        $counter++;
                        if ($counter % 3 === 0 || $counter === count($cars)):
                            echo '</div>';
                        endif;
                    ?>
                <?php endforeach; ?>
                <!-- /.row -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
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
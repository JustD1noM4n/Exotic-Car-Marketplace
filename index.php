<?php
require_once 'db.php';

$search = $_GET['search'] ?? '';

if ($search === '') {
    $stmt = $db->query("SELECT * FROM `FORZA HORIZON 5` WHERE `VALUE` > 3000000");
} else {
    $stmt = $db->prepare("SELECT * FROM `FORZA HORIZON 5` WHERE `BRAND` LIKE ? OR `MODEL` LIKE ?");
    $keyword = "%$search%";
    $stmt->execute([$keyword, $keyword]);
}

$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

function sanitizeFilename($text) {
    $text = str_replace(['/', ':', '*', '?', '"', '<', '>', '|', '#'], '', $text);
    $text = preg_replace('/\s+/', '_', $text);
    return $text;
}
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
                <a class="navbar-brand" href="#">ExoticAutos</a>
            </div>

            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav navbar-right">
                    <li><a href="order-track.php">Track Order</a></li>
                    <li><a href="login.php">Login/Signup</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">24x7 Support <b class="caret"></b></a>
                        <ul class="dropdown-menu">
                            <li><a href="#"><strong>Call: </strong>+61-000-000-000</a></li>
                            <li><a href="#"><strong>Mail: </strong>info@exoticauto.com</a></li>
                            <li class="divider"></li>
                            <li><a href="#"><strong>Address: </strong>
                                <div>
                                    Melbourne,<br />
                                    VIC 3000, AUSTRALIA
                                </div>
                            </a></li>
                        </ul>
                    </li>
                    <li><a href="cart.php">Cart</a></li>
                </ul>
                <form method="GET" class="navbar-form navbar-right" role="search">
                    <input type="text" name="search" placeholder="Enter Keyword Here ..." class="form-control">
                    <button type="submit">Search</button>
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
                    <ol class="breadcrumb">
                        <li class="active">Featured Models</li>
                    </ol>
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
                            <ul class="dropdown-menu">
                                <li><a href="#">By Price Low</a></li>
                                <li class="divider"></li>
                                <li><a href="#">By Price High</a></li>
                                <li class="divider"></li>
                                <li><a href="#">By Popularity</a></li>
                                <li class="divider"></li>
                                <li><a href="#">By Reviews</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- /.row -->
                <div class="row">
                    <?php foreach ($cars as $car): ?>
                        <div class="col-md-4 text-center col-sm-6">
                            <div class="thumbnail product-box">
                                <img src="assets/img/<?php echo sanitizeFilename($car['Year'] . '_' . $car['Brand'] . '_' . $car['Model']); ?>.webp" alt="Car Image" class="img-responsive" onerror="this.src='assets/img/Missing_Car.webp';">
                                <div class="caption">
                                    <h3><a href="#"><?php echo htmlspecialchars($car['Year'] . ' ' . $car['Brand'] . ' ' . $car['Model']); ?></a></h3>
                                    <p>Price : <strong>$ <?php echo number_format($car['Value']); ?></strong></p>
                                    <p><a href="#" class="btn btn-success" role="button">Add To Cart</a> <a href="#" class="btn btn-primary" role="button">See Details</a></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>    
                <!-- /.row -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container -->
     
    <!-- Debug table -->
    <!-- <table>
        <thead>
            <tr>
                <th>Brand</th>
                <th>Model</th>
                <th>Year</th>
                <th>Value</th>
                <th>Class</th>
                <th>Image</th>
                <th>Mileage</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cars as $car): ?>
                <tr>
                    <td><?php echo htmlspecialchars($car['Brand']); ?></td>
                    <td><?php echo htmlspecialchars($car['Model']); ?></td>
                    <td><?php echo htmlspecialchars($car['Year']); ?></td>
                    <td><?php echo htmlspecialchars($car['Value']); ?></td>
                    <td><?php echo htmlspecialchars($car['Class']); ?></td>
                    <td><img src="assets/img/<?php echo sanitizeFilename($car['Brand'] . '_' . $car['Model']); ?>.webp" alt="Car Image" width="300"></td>
                    <td><?php echo htmlspecialchars($car['MILEAGE']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table> -->

    <!--Footer -->
    <div class="col-md-12 footer-box">
            <div class="col-md-4">
                <strong>Our Location</strong>
                <hr>
                <p>
                     Swanston St, Melbourne,<br />
                                    VIC 3000, Australia<br />
                    Call: +61-000-000-000<br>
                    Email: info@exoticauto.com<br>
                </p>

                2020 www.exoticauto.com | All Right Reserved
            </div>
          
        </div>
        <hr>
    </div>
    <!-- /.col -->
    <div class="col-md-12 end-box ">
        &copy; 2020 | &nbsp; All Rights Reserved | &nbsp; www.exoticauto.com | &nbsp; 24x7 support | &nbsp; Email us: info@exoticauto.com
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

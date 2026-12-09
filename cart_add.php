<?php
session_start();
require_once 'db.php';
require_once 'functions.php';

// Get the car ID from the query parameter
$id    = $_GET['id'] ?? '';
// Prepare and execute the SQL statement to fetch the car details
$stmt = $db->query("SELECT * FROM `FH Data` WHERE `Id` LIKE ?");
$keyword = "%$id%";
$stmt->execute([$keyword]);
$car = $stmt->fetch(PDO::FETCH_ASSOC);
// Construct the car name, picture filename, price and description
$name  = $car['Year'] . ' ' . $car['Brand'] . ' ' . $car['Model'];
$picture = sanitizeFilename($name) . '.webp';
$price = (float) ($car['Value'] ?? 0);


if (!empty($_SESSION['cart'])) {
    $matchingIndex = null;
    $quantity = 1;

    foreach ($_SESSION['cart'] as $index => $item) {
        if ((string) $item['id'] !== (string) $id) {
            continue;
        }

        if ($matchingIndex === null) {
            $matchingIndex = $index;
            $quantity += max(1, (int) ($item['qty'] ?? 1));
        } else {
            $quantity += max(1, (int) ($item['qty'] ?? 1));
            unset($_SESSION['cart'][$index]);
        }
    }

    if ($matchingIndex !== null) {
        $_SESSION['cart'][$matchingIndex]['qty'] = $quantity;
        $_SESSION['cart'][$matchingIndex]['description'] = $description;
        $_SESSION['cart'] = array_values($_SESSION['cart']);
        header('Location: cart.php');
        exit;
    }
}

$_SESSION['cart'][] = [
    'id'    => $id,
    'name'  => $name,
    'picture' => $picture,
    'price' => $price,
    'description' => $id,
    'qty'   => 1
];

header("Location: cart.php");
exit;
?>
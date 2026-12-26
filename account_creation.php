<?php
session_start();
require_once 'db.php';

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

header('Location: login.php?value=1');
exit;
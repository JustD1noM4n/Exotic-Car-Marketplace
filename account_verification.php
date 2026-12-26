<?php
session_start();
require_once 'db.php';

$uname = trim((string) ($_POST['uname'] ?? ''));
$pwd = (string) ($_POST['password'] ?? '');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $uname === '' || $pwd === '') {
    header('Location: login.php?error=1');
    exit;
}

$stmt = $db->prepare("SELECT * FROM `Users` WHERE (`Email` = ? OR `Username` = ?) AND `Password` = ?");
$stmt->execute([$uname, $uname, $pwd]);
$verification = $stmt->fetch(PDO::FETCH_ASSOC);

if ($verification !== false) {
    session_regenerate_id(true);
    $_SESSION['id'] = $verification['Id'];
    header('Location: account.php');
    exit;
}

header('Location: login.php?error=1');
exit;
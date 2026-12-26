<?php
session_start();
require_once 'db.php';
$stmt = $db->prepare("DELETE FROM `USERS` WHERE `Id` = ?");
$id = $_SESSION['id'];
$stmt->execute([$id]);
header('Location: logout.php');
exit;
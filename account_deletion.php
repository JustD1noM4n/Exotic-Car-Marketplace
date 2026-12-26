<?php
session_start();
require_once 'db.php';
$stmt = $db->prepare("DELETE FROM `USERS` WHERE `Id` = ?");
$stmt->execute([$_SESSION['id']]);
header('Location: logout.php');
exit;
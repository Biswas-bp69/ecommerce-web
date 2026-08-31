<?php

require_once "../../config/database.php";
require_once "../../includes/functions.php";

requireSuperAdmin('../../login.php');

$id = $_GET['id'];
$status = $_GET['status'];

if ($status != 'active' && $status != 'blocked') {
  die("Invilade Status.");
}
$sql = "UPDATE users SET status = ? WHERE id = ? AND role = 'admin'";
$stmt = $pdo->prepare($sql);

$stmt->execute([
  $status,
  $id
]);
header("Location: list.php");
exit();

<?php

require_once "../../config/database.php";
require_once "../../includes/functions.php";

requireSuperAdmin("../../login.php");

$id = $_GET['id'];
$sql = "DELETE FROM categories WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

header("Location: list.php");
exit();

?>
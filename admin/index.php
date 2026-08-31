<?php
// C:\xampp\htdocs\ecommerce\admin\index.php

require_once '../includes/functions.php';

requireAdmin('../login.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

  <title>Admin Dashboard</title>

</head>

<body>

  <h1>Admin Dashboard</h1>

  <p>
    Welcome,
    <?= htmlspecialchars($_SESSION['name']) ?>
  </p>

  <p>
    Role:
    <?= htmlspecialchars($_SESSION['role']) ?>
  </p>

  <p><a href="products/list.php">My product</a></p>

  <a href="../logout.php">
    Logout
  </a>

</body>

</html>
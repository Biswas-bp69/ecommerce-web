<?php
// C:\xampp\htdocs\ecommerce\super-admin\index.php

require_once '../includes/functions.php';

requireSuperAdmin('../login.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

  <title>Super Admin Dashboard</title>

</head>

<body>

  <h1>Super Admin Dashboard</h1>

  <p>
    Welcome,
    <?= htmlspecialchars($_SESSION['name']) ?>
  </p>

  <p>
    Role:
    <?= htmlspecialchars($_SESSION['role']) ?>
  </p>

  <a href="../logout.php">
    Logout
  </a>

</body>

</html>
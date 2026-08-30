<?php
// C:\xampp\htdocs\ecommerce\index.php

require_once 'config/database.php';
require_once 'includes/functions.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

  <title>Ecommerce</title>

</head>

<body>

  <h1>Ecommerce Homepage</h1>

  <?php if (isLoggedIn()): ?>

    <p>
      Welcome,
      <?= htmlspecialchars($_SESSION['name']) ?>
    </p>

    <p>
      Role:
      <?= htmlspecialchars($_SESSION['role']) ?>
    </p>

    <a href="logout.php">
      Logout
    </a>

  <?php else: ?>

    <a href="login.php">
      Login
    </a>

    <br>

    <a href="register.php">
      Register
    </a>

  <?php endif; ?>

</body>

</html>
<?php
// C:\xampp\htdocs\ecommerce\user\index.php

require_once '../includes/functions.php';

requireLogin('../login.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

  <title>User Dashboard</title>

</head>

<body>

  <h1>User Dashboard</h1>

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
<?php

require_once '../config/database.php';
require_once '../includes/functions.php';

requireSuperAdmin('../login.php');


// =========================
// TOTAL USERS
// =========================

$stmt = $pdo->query(
  "SELECT COUNT(*) FROM users WHERE role = 'user'"
);

$totalUsers = $stmt->fetchColumn();


// =========================
// TOTAL ADMINS
// =========================

$stmt = $pdo->query(
  "SELECT COUNT(*) FROM users WHERE role = 'admin'"
);

$totalAdmins = $stmt->fetchColumn();


// =========================
// TOTAL CATEGORIES
// =========================

$stmt = $pdo->query(
  "SELECT COUNT(*) FROM categories"
);

$totalCategories = $stmt->fetchColumn();


// =========================
// TOTAL PRODUCTS
// =========================

$stmt = $pdo->query(
  "SELECT COUNT(*) FROM products"
);

$totalProducts = $stmt->fetchColumn();


// =========================
// TOTAL ORDERS
// =========================

$stmt = $pdo->query(
  "SELECT COUNT(*) FROM orders"
);

$totalOrders = $stmt->fetchColumn();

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


  <hr>


  <h2>System Statistics</h2>


  <div>

    <h3>Total Users</h3>

    <p>
      <?= $totalUsers ?>
    </p>

  </div>


  <div>

    <h3>Total Admins</h3>

    <p>
      <?= $totalAdmins ?>
    </p>

  </div>


  <div>

    <h3>Total Categories</h3>

    <p>
      <?= $totalCategories ?>
    </p>

  </div>


  <div>

    <h3>Total Products</h3>

    <p>
      <?= $totalProducts ?>
    </p>

  </div>


  <div>

    <h3>Total Orders</h3>

    <p>
      <?= $totalOrders ?>
    </p>

  </div>


  <hr>


  <h2>Navigation</h2>


  <p>
    <a href="admins/list.php">
      Manage Admins
    </a>
  </p>


  <p>
    <a href="users/list.php">
      Manage Users
    </a>
  </p>


  <p>
    <a href="categories/list.php">
      Manage Categories
    </a>
  </p>


  <p>
    <a href="../logout.php">
      Logout
    </a>
  </p>

</body>

</html>
<?php
// C:\xampp\htdocs\ecommerce\login.php

require_once 'config/database.php';
require_once 'includes/functions.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($email === '') {

    $message = 'Email is required.';
    $messageType = 'error';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $message = 'Please enter a valid email address.';
    $messageType = 'error';
  } elseif ($password === '') {

    $message = 'Password is required.';
    $messageType = 'error';
  } else {

    $stmt = $pdo->prepare(
      "SELECT id, name, email, password, role, status
             FROM users
             WHERE email = ?
             LIMIT 1"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if (!$user) {

      $message = 'Invalid email or password.';
      $messageType = 'error';
    } elseif (!password_verify($password, $user['password'])) {

      $message = 'Invalid email or password.';
      $messageType = 'error';
    } elseif ($user['status'] !== 'active') {

      $message = 'Your account has been blocked.';
      $messageType = 'error';
    } else {

      session_regenerate_id(true);

      $_SESSION['user_id'] = $user['id'];
      $_SESSION['name'] = $user['name'];
      $_SESSION['email'] = $user['email'];
      $_SESSION['role'] = $user['role'];

      if ($user['role'] === 'superadmin') {

        redirect('super-admin/index.php');
      } elseif ($user['role'] === 'admin') {

        redirect('admin/index.php');
      } else {

        redirect('index.php');
      }
    }
  }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

  <title>Login</title>

</head>

<body>

  <h1>Login</h1>

  <?php if ($message !== ''): ?>

    <p>
      <?= htmlspecialchars($message) ?>
    </p>

  <?php endif; ?>

  <form method="POST" action="">

    <div>

      <label for="email">
        Email
      </label>

      <input
        type="email"
        id="email"
        name="email"
        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

    </div>

    <br>

    <div>

      <label for="password">
        Password
      </label>

      <input
        type="password"
        id="password"
        name="password">

    </div>

    <br>

    <button type="submit">
      Login
    </button>

  </form>

  <p>
    Don't have an account?
    <a href="register.php">Register</a>
  </p>

</body>

</html>
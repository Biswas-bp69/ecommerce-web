<?php
// C:\xampp\htdocs\ecommerce\register.php

require_once 'config/database.php';
require_once 'includes/functions.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $password = $_POST['password'] ?? '';
  $confirmPassword = $_POST['confirm_password'] ?? '';

  if ($name === '') {

    $message = 'Name is required.';
    $messageType = 'error';
  } elseif ($email === '') {

    $message = 'Email is required.';
    $messageType = 'error';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $message = 'Please enter a valid email address.';
    $messageType = 'error';
  } elseif ($phone === '') {

    $message = 'Phone number is required.';
    $messageType = 'error';
  } elseif ($password === '') {

    $message = 'Password is required.';
    $messageType = 'error';
  } elseif (strlen($password) < 6) {

    $message = 'Password must be at least 6 characters.';
    $messageType = 'error';
  } elseif ($password !== $confirmPassword) {

    $message = 'Passwords do not match.';
    $messageType = 'error';
  } else {

    $stmt = $pdo->prepare(
      "SELECT id
             FROM users
             WHERE email = ?
             LIMIT 1"
    );

    $stmt->execute([$email]);

    $existingUser = $stmt->fetch();

    if ($existingUser) {

      $message = 'Email already exists.';
      $messageType = 'error';
    } else {

      $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
      );

      $stmt = $pdo->prepare(
        "INSERT INTO users
                (name, email, phone, password, role, status)
                VALUES (?, ?, ?, ?, 'user', 'active')"
      );

      $stmt->execute([
        $name,
        $email,
        $phone,
        $hashedPassword
      ]);

      $message = 'Registration successful.';
      $messageType = 'success';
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

  <title>Register</title>

</head>

<body>

  <h1>Register</h1>

  <?php if ($message !== ''): ?>

    <p>
      <?= htmlspecialchars($message) ?>
    </p>

  <?php endif; ?>

  <form method="POST" action="">

    <div>

      <label for="name">
        Name
      </label>

      <input
        type="text"
        id="name"
        name="name"
        value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">

    </div>

    <br>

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

      <label for="phone">
        Phone
      </label>

      <input
        type="text"
        id="phone"
        name="phone"
        value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">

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

    <div>

      <label for="confirm_password">
        Confirm Password
      </label>

      <input
        type="password"
        id="confirm_password"
        name="confirm_password">

    </div>

    <br>

    <button type="submit">
      Register
    </button>

  </form>

  <p>
    Already have an account?
    <a href="login.php">Login</a>
  </p>

</body>

</html>
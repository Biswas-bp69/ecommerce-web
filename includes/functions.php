<?php
// C:\xampp\htdocs\ecommerce\includes\functions.php

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

function redirect($page)
{
  header("Location: " . $page);
  exit();
}

function isLoggedIn()
{
  return isset($_SESSION['user_id']);
}

function requireLogin($loginPage = 'login.php')
{
  if (!isLoggedIn()) {
    redirect($loginPage);
  }
}

function requireAdmin($loginPage = 'login.php')
{
  if (!isLoggedIn()) {
    redirect($loginPage);
  }

  if ($_SESSION['role'] !== 'admin') {
    die("Access Denied");
  }
}

function requireSuperAdmin($loginPage = 'login.php')
{
  if (!isLoggedIn()) {
    redirect($loginPage);
  }

  if ($_SESSION['role'] !== 'superadmin') {
    die("Access Denied");
  }
}

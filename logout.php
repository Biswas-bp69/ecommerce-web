<?php
// C:\xampp\htdocs\ecommerce\logout.php

require_once 'includes/functions.php';

$_SESSION = [];

session_destroy();

redirect('login.php');

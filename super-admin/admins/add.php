<?php

require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireSuperAdmin();

$message = "";

if($_SERVER['REQUEST_METHOD']=='POST'){

  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $password = $_POST['password'];

  if($name == ""){

    $message = "Name is required";

  }elseif($email == ""){

    $message = "email is required";

  }elseif($password == ""){

    $message = "password is required";

  }elseif(strlen($password)<6){

    $message = "password at least 6 characters";

  }else{

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if($user){

      $message = "Email already exist";

    }else{

      $password = password_hash($password, PASSWORD_DEFAULT);
      $sql = "INSERT INTO users (name,email,phone,password,role,status) VALUES (?,?,?,?,'admin','active')";
      $stmt = $pdo->prepare($sql);
      $stmt->execute([$name,$email,$phone,$password]);
      header("Location:list.php");
      exit();

    }

  }

}

?>

<title>Add admin</title>
<body>

  <h1>Add Admin</h1>

  <?php if ($message != ""): ?>
    <p><?= $message ?></p>
  <?php endif; ?>

  <form action="#" method="post">

    <label for="name">name</label>
    <input type="text" name="name" id="name"><br><br>
    
    <label for="email">Email</label>
    <input type="email" name="email" id="email"><br><br>

    <label for="phone">Phone</label>
    <input type="text" name="phone" id="phone"><br><br>

    <label for="password">Password</label>
    <input type="password" name="password" id="password">

    <button>Create admin</button>
    <hr>
    <hr>
    <a href="list.php">Back to admin list</a>

  </form>

</body>
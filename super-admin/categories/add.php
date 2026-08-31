<?php

require_once "../../config/database.php";
require_once "../../includes/functions.php";

requireSuperAdmin("../../login.php");

$message = "";

if($_SERVER['REQUEST_METHOD']=='POST'){

  $name = $_POST['name'];
  if($name == ""){

    $message = "name is required";

  }else{

    $sql = "SELECT * FROM categories WHERE name = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name]);
    $category = $stmt->fetch();

    if($category){

      $message = "Category already exist";

    }else{

      $slug = strtolower($name);
      $slug = str_replace("", "-", $slug);

      // Insert category 
      $sql = "INSERT INTO categories (name,slug) VALUES (?,?)";
      $stmt = $pdo->prepare($sql);
      $stmt->execute([$name,$slug]);

      header("Location:list.php");

      exit();

    }
  }
}

?>
<title>Add Category</title>

<body>

  <?php if ($message != ""): ?>
    <p><?= $message ?></p>
  <?php endif; ?>

  <form action="#" method="POST">

    <label for="name">Category Name</label>
    <input type="text" name="name" id="name"><br><br>

    <button>add category</button>
    <hr><hr>

    <a href="list.php">Back to category List</a>

  </form>

</body>
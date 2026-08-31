<?php 

require_once "../../config/database.php";
require_once "../../includes/functions.php";

requireSuperAdmin("../../login.php");

$id = $_GET['id'];
$sql = "SELECT * FROM categories WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$category = $stmt->fetch();

if(!$category){

  dir("Category not found.");

}

$message = "";

if($_SERVER['REQUEST_METHOD']=="POST"){

  $name = $_POST['name'];

  if($name == ""){

    $message = "Category name is required";

  } else {

    $slug = strtolower($name);
    $slug = str_replace("","-",$slug);
    $sql = "UPDATE categories SET name = ?, slug = ? WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name,$slug,$id]);

    header("Location: list.php");

    exit();

  }

}

?>

<title>Edit Category</title>
<body>
  <h1>Edit Categories</h1>

  <?php if($message != ""): ?>
    <p><?= $message ?></p>
  <?php endif; ?>

  <form action="#" method="POST">

    <label for="name">Category Name</label>
    <input type="text" name="name" id="name" value="<?= $category['name'] ?>">
    <br><br>

    <button>Update category</button>

  </form>

<a href="list.php">Back to category list</a>

</body>
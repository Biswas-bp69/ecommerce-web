<?php

require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireAdmin('../../login.php');


$message = "";


// Get categories
$sql = "SELECT * FROM categories ORDER BY name ASC";

$result = $pdo->query($sql);


// Form submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

  $name = $_POST['name'];

  $category_id = $_POST['category_id'];

  $description = $_POST['description'];

  $price = $_POST['price'];

  $stock = $_POST['stock'];


  // Basic validation

  if ($name == "") {

    $message = "Product name is required.";
  } elseif ($category_id == "") {

    $message = "Please select a category.";
  } elseif ($price == "") {

    $message = "Price is required.";
  } elseif ($stock == "") {

    $message = "Stock is required.";
  } elseif ($price < 0) {

    $message = "Price cannot be negative.";
  } elseif ($stock < 0) {

    $message = "Stock cannot be negative.";
  } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] != 0) {

    $message = "Product image is required.";
  } else {


    // Image information

    $image_name = $_FILES['image']['name'];

    $image_tmp = $_FILES['image']['tmp_name'];

    $image_size = $_FILES['image']['size'];


    // Get file extension

    $image_extension = strtolower(
      pathinfo($image_name, PATHINFO_EXTENSION)
    );


    // Allowed extensions

    $allowed_extensions = [
      'jpg',
      'jpeg',
      'png',
      'webp'
    ];


    if (!in_array($image_extension, $allowed_extensions)) {

      $message = "Only JPG, JPEG, PNG and WebP images are allowed.";
    } elseif ($image_size > 2 * 1024 * 1024) {

      $message = "Image size must be less than 2MB.";
    } else {


      // Create unique image name

      $new_image_name = uniqid() . "." . $image_extension;


      // Upload path

      $upload_folder = '../../uploads/products/';


      $upload_path = $upload_folder . $new_image_name;


      // Move image

      if (move_uploaded_file($image_tmp, $upload_path)) {


        // Create slug

        $slug = strtolower($name);

        $slug = str_replace(" ", "-", $slug);


        // Logged-in admin ID

        $admin_id = $_SESSION['user_id'];


        // Insert product

        $sql = "INSERT INTO products
                        (category_id, added_by, name, slug, description, price, stock, image, status)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active')";


        $stmt = $pdo->prepare($sql);


        $stmt->execute([
          $category_id,
          $admin_id,
          $name,
          $slug,
          $description,
          $price,
          $stock,
          $new_image_name
        ]);


        // Go to product list

        header("Location: list.php");

        exit();
      } else {

        $message = "Image upload failed.";
      }
    }
  }
}

?>


<!DOCTYPE html>
<html>

<head>

  <title>Add Product</title>

</head>

<body>


  <h1>Add Product</h1>


  <?php if ($message != ""): ?>

    <p>
      <?= $message ?>
    </p>

  <?php endif; ?>


  <form method="POST" enctype="multipart/form-data">


    <!-- Product Name -->

    <label>
      Product Name
    </label>

    <br>

    <input
      type="text"
      name="name">

    <br><br>


    <!-- Category -->

    <label>
      Category
    </label>

    <br>

    <select name="category_id">

      <option value="">
        Select Category
      </option>


      <?php while ($category = $result->fetch()): ?>

        <option value="<?= $category['id'] ?>">

          <?= $category['name'] ?>

        </option>

      <?php endwhile; ?>

    </select>

    <br><br>


    <!-- Description -->

    <label>
      Description
    </label>

    <br>

    <textarea
      name="description"
      rows="5"
      cols="40"></textarea>

    <br><br>


    <!-- Price -->

    <label>
      Price
    </label>

    <br>

    <input
      type="number"
      name="price"
      step="0.01">

    <br><br>


    <!-- Stock -->

    <label>
      Stock
    </label>

    <br>

    <input
      type="number"
      name="stock">

    <br><br>


    <!-- Product Image -->

    <label>
      Product Image
    </label>

    <br>

    <input
      type="file"
      name="image"
      accept=".jpg,.jpeg,.png,.webp">

    <br>

    <small>
      JPG, JPEG, PNG or WebP. Maximum 2MB.
    </small>

    <br><br>


    <!-- Submit -->

    <button type="submit">
      Add Product
    </button>


  </form>


  <br>


  <a href="list.php">
    Back to Product List
  </a>


</body>

</html>
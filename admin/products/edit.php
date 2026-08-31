<?php

require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireAdmin('../../login.php');


// Logged-in admin ID
$admin_id = $_SESSION['user_id'];


// Get product ID
$id = $_GET['id'];


// Get product
$sql = "SELECT * FROM products WHERE id = ? AND added_by = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
  $id,
  $admin_id
]);

$product = $stmt->fetch();


// Product not found
if (!$product) {

  die("Product not found or you do not have permission.");
}


// Get categories
$sql = "SELECT * FROM categories ORDER BY name ASC";

$category_result = $pdo->query($sql);


$message = "";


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
  } else {


    // Create slug

    $slug = strtolower($name);

    $slug = str_replace(" ", "-", $slug);


    /*
            Check whether new image is uploaded
        */

    if (
      isset($_FILES['image']) &&
      $_FILES['image']['error'] == 0
    ) {


      $image_name = $_FILES['image']['name'];

      $image_tmp = $_FILES['image']['tmp_name'];

      $image_size = $_FILES['image']['size'];


      // Get extension

      $image_extension = strtolower(
        pathinfo(
          $image_name,
          PATHINFO_EXTENSION
        )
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


        // Create new image name

        $new_image_name = uniqid() . "." . $image_extension;


        // Upload folder

        $upload_folder = '../../uploads/products/';


        $upload_path = $upload_folder . $new_image_name;


        // Upload new image

        if (move_uploaded_file($image_tmp, $upload_path)) {


          // Delete old image

          if (!empty($product['image'])) {

            $old_image_path =
              '../../uploads/products/' .
              $product['image'];


            if (file_exists($old_image_path)) {

              unlink($old_image_path);
            }
          }


          // Update product with new image

          $sql = "UPDATE products
                            SET category_id = ?,
                                name = ?,
                                slug = ?,
                                description = ?,
                                price = ?,
                                stock = ?,
                                image = ?
                            WHERE id = ?
                            AND added_by = ?";


          $stmt = $pdo->prepare($sql);


          $stmt->execute([
            $category_id,
            $name,
            $slug,
            $description,
            $price,
            $stock,
            $new_image_name,
            $id,
            $admin_id
          ]);


          header("Location: list.php");

          exit();
        } else {

          $message = "Image upload failed.";
        }
      }
    } else {


      // Update without changing image

      $sql = "UPDATE products
                    SET category_id = ?,
                        name = ?,
                        slug = ?,
                        description = ?,
                        price = ?,
                        stock = ?
                    WHERE id = ?
                    AND added_by = ?";


      $stmt = $pdo->prepare($sql);


      $stmt->execute([
        $category_id,
        $name,
        $slug,
        $description,
        $price,
        $stock,
        $id,
        $admin_id
      ]);


      header("Location: list.php");

      exit();
    }
  }
}

?>


<!DOCTYPE html>
<html>

<head>

  <title>Edit Product</title>

</head>

<body>


  <h1>Edit Product</h1>


  <?php if ($message != ""): ?>

    <p>
      <?= $message ?>
    </p>

  <?php endif; ?>


  <form
    method="POST"
    enctype="multipart/form-data">


    <!-- Product Name -->

    <label>
      Product Name
    </label>

    <br>

    <input
      type="text"
      name="name"
      value="<?= $product['name'] ?>">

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


      <?php while ($category = $category_result->fetch()): ?>


        <option
          value="<?= $category['id'] ?>"
          <?php
          if ($category['id'] == $product['category_id']) {
            echo "selected";
          }
          ?>>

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
      cols="40"><?= $product['description'] ?></textarea>

    <br><br>


    <!-- Price -->

    <label>
      Price
    </label>

    <br>

    <input
      type="number"
      name="price"
      step="0.01"
      value="<?= $product['price'] ?>">

    <br><br>


    <!-- Stock -->

    <label>
      Stock
    </label>

    <br>

    <input
      type="number"
      name="stock"
      value="<?= $product['stock'] ?>">

    <br><br>


    <!-- Current Image -->

    <label>
      Current Image
    </label>

    <br>


    <?php if (!empty($product['image'])): ?>

      <img
        src="../../uploads/products/<?= $product['image'] ?>"
        width="150"
        height="150">

    <?php else: ?>

      No Image

    <?php endif; ?>


    <br><br>


    <!-- New Image -->

    <label>
      New Image
    </label>

    <br>

    <input
      type="file"
      name="image"
      accept=".jpg,.jpeg,.png,.webp">

    <br>

    <small>
      Leave empty if you do not want to change the image.
    </small>

    <br><br>


    <!-- Submit -->

    <button type="submit">
      Update Product
    </button>


  </form>


  <br>


  <a href="list.php">
    Back to Product List
  </a>


</body>

</html>
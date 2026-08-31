<?php

require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireAdmin('../../login.php');


// Logged-in admin ID
$admin_id = $_SESSION['user_id'];


// Get admin's products
$sql = "SELECT * FROM products WHERE added_by = ? ORDER BY id DESC";

$stmt = $pdo->prepare($sql);

$stmt->execute([$admin_id]);

?>

<!DOCTYPE html>
<html>

<head>

  <title>My Products</title>

</head>

<body>


  <h1>My Products</h1>


  <a href="../index.php">
    Dashboard
  </a>

  <br><br>


  <a href="add.php">
    Add Product
  </a>

  <br><br>


  <table border="1" cellpadding="10">

    <tr>

      <th>ID</th>

      <th>Image</th>

      <th>Name</th>

      <th>Price</th>

      <th>Stock</th>

      <th>Status</th>

      <th>Action</th>

    </tr>


    <?php while ($product = $stmt->fetch()): ?>

      <tr>


        <!-- Product ID -->

        <td>

          <?= $product['id'] ?>

        </td>


        <!-- Product Image -->

        <td>

          <?php if (!empty($product['image'])): ?>

            <img
              src="../../uploads/products/<?= $product['image'] ?>"
              width="100"
              height="100">

          <?php else: ?>

            No Image

          <?php endif; ?>

        </td>


        <!-- Product Name -->

        <td>

          <?= $product['name'] ?>

        </td>


        <!-- Price -->

        <td>

          Rs. <?= $product['price'] ?>

        </td>


        <!-- Stock -->

        <td>

          <?= $product['stock'] ?>

        </td>


        <!-- Status -->

        <td>

          <?= $product['status'] ?>

        </td>


        <!-- Actions -->

        <td>

          <a href="edit.php?id=<?= $product['id'] ?>">
            Edit
          </a>

          |

          <a href="delete.php?id=<?= $product['id'] ?>">
            Delete
          </a>

        </td>


      </tr>

    <?php endwhile; ?>


  </table>


</body>

</html>
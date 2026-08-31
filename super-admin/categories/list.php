<?php

require_once "../../config/database.php";
require_once "../../includes/functions.php";

requireSuperAdmin("../../login.php");

$sql = "SELECT * FROM categories ORDER BY id DESC";
$result = $pdo->query($sql);


?>
<title>Category list</title>
<body>
  
  <h1>Category List</h1>
  <a href="add.php">Add category</a><br><br>
  <a href="../index.php">Dashboard</a><br><br>

  <table border="1" cellpadding="10">
    <tr>
      <th>Id</th>
      <th>Name</th>
      <th>Slug</th>
      <th>Created At</th>
      <th>Action</th>
    </tr>
    
    <?php $key=1; while ($category = $result->fetch()): ?>
      <tr>
        <td> <?= $key++; ?> </td>
        <td> <?= $category['name']; ?> </td>
        <td> <?= $category['slug']; ?> </td>
        <td> <?= $category['created_at']; ?> </td>
        <td>
          <a href="edit.php?id=<?= $category['id']; ?>">Edit</a>
          <a href="delete.php?id=<?= $category['id']; ?>">Delete</a> 
        </td>
      </tr>
    <?php endwhile; ?>
  </table>



</body>
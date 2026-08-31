<?php 

require_once "../../config/database.php";
require_once "../../includes/functions.php";

requireSuperAdmin();

$sql = "SELECT * FROM users WHERE role = 'admin'";
$result = $pdo->query($sql);



?>

<title>Admin list</title>
<body>
  <h1>Admin list</h1>
  <a href="add.php">Add admin</a>
  <a href="../index.php">Dashboard</a>
  <hr>

  <table border='1' cellpadding="10">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
    
    <?php $key=1; while ($admin = $result->fetch()): ?>
      <tr>
        <td> <?= $key++ ?> </td>
        <td> <?= $admin['name'] ?> </td>
        <td> <?= $admin['email'] ?> </td>
        <td> <?= $admin['phone'] ?> </td>
        <td> <?= $admin['status'] ?> </td>
        <td> 
          <?php if ($admin['status']=='active'): ?>
            <a href="update-status.php?id=<?= $admin['id'] ?>&status=blocked">Block</a>
          <?php else: ?>
            <a href="update-status.php?id=<?= $admin['id'] ?>&status=active">Unblock</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

</body>
<?php

require_once "../../config/database.php";
require_once "../../includes/functions.php";

requireSuperAdmin("../../login.php");

$sql = "SELECT * FROM users WHERE role = 'user'";
$result = $pdo->query($sql);


?>
<title>user list</title>

<body>

  <h1>User List</h1>
  <a href="../index.php">Dashboadr</a>
  <br><br>

  <table border="1" cellpadding="10">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Status</th>
      <th>Action</th>
    </tr>

    <?php $key = 1;
    while ($user = $result->fetch()): ?>
      <tr>
        <td> <?= $key++ ?> </td>
        <td> <?= $user['name'] ?> </td>
        <td> <?= $user['email'] ?> </td>
        <td> <?= $user['phone'] ?> </td>
        <td> <?= $user['status'] ?> </td>
        <td>
          <?php if ($user['status'] == 'active'): ?>
            <a href="update-status.php?id=<?= $user['id'] ?>&status=blocked">Block</a>
          <?php else: ?>
            <a href="update-status.php?id=<?= $user['id'] ?>&status=active">Unblock</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>

  </table>

</body>
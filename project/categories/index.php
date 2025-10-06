<?php
session_start();
require_once("../config.php");

$res = mysqli_query($conn, "SELECT id, name, created_at FROM categories ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>عرض الفئات</title></head>
<body>
<h2>عرض الفئات</h2>
<table border="1" cellpadding="6">
  <tr>
    <th>#</th><th>الاسم</th><th>تاريخ الإنشاء</th>
  </tr>
  <?php while($row = mysqli_fetch_assoc($res)){ ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['name']; ?></td>
      <td><?php echo $row['created_at']; ?></td>
    </tr>
  <?php } ?>
</table>
<p><a href="../dashboard.php">العودة للوحة التحكم</a></p>
</body>
</html>

<?php
session_start();
require_once("../config.php");

$res = mysqli_query($conn, "SELECT n.id, n.title, c.name AS category, n.status, n.created_at
                            FROM news n JOIN categories c ON n.category_id=c.id
                            WHERE n.status='deleted' ORDER BY n.id DESC");
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>الأخبار المحذوفة</title></head>
<body>
<h2>الأخبار المحذوفة</h2>
<table border="1" cellpadding="6">
  <tr>
    <th>#</th><th>العنوان</th><th>الفئة</th><th>الحالة</th>
  </tr>
  <?php while($row = mysqli_fetch_assoc($res)){ ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['title']; ?></td>
      <td><?php echo $row['category']; ?></td>
      <td><?php echo $row['status']; ?></td>
    </tr>
  <?php } ?>
</table>
<p><a href="../dashboard.php">العودة للوحة التحكم</a></p>
</body>
</html>

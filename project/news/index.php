<?php
session_start();
require_once("../config.php");

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit; }

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $q  = "UPDATE news SET status='deleted' WHERE id=?";
    $st = mysqli_prepare($conn, $q);
    mysqli_stmt_bind_param($st, "i", $id);
    mysqli_stmt_execute($st);
    mysqli_stmt_close($st);
    header("Location: index.php");
    exit;
}

$res = mysqli_query($conn, "SELECT n.id, n.title, c.name AS category, n.status, n.created_at
                            FROM news n JOIN categories c ON n.category_id=c.id
                            WHERE n.status='active' ORDER BY n.id DESC");
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>جميع الأخبار</title></head>
<body>
<h2>جميع الأخبار</h2>
<table border="1" cellpadding="6">
  <tr>
    <th>#</th><th>العنوان</th><th>الفئة</th><th>الحالة</th><th>أدوات</th>
  </tr>
  <?php while($row = mysqli_fetch_assoc($res)){ ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['title']; ?></td>
      <td><?php echo $row['category']; ?></td>
      <td><?php echo $row['status']; ?></td>
      <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>">✏️</a>
        <a href="index.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('حذف الخبر؟')">🗑️</a>
      </td>
    </tr>
  <?php } ?>
</table>
<p><a href="../dashboard.php">العودة للوحة التحكم</a></p>
</body>
</html>

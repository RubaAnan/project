<?php
session_start();
require_once("config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$today = date("Y/m/d");
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Dashboard</title></head>
<body>
<h2>Dashboard</h2>
<p>Welcome, <?php echo $_SESSION['name']; ?> | Today: <?php echo $today; ?></p>

<ul>
  <li><a href="categories/add.php">إضافة فئة</a></li>
  <li><a href="categories/index.php">عرض الفئات</a></li>
  <li><a href="news/add.php">إضافة خبر</a></li>
  <li><a href="news/index.php">عرض جميع الأخبار</a></li>
  <li><a href="news/deleted.php">عرض الأخبار المحذوفة</a></li>
  <li><a href="auth/logout.php">تسجيل الخروج</a></li>
</ul>
</body>
</html>

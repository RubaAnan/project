<?php
session_start();
require_once("../config.php");

$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? "";
    if (strlen(trim($name)) > 0) {
        $sql  = "INSERT INTO categories(name) VALUES(?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $name);
        if (mysqli_stmt_execute($stmt)) {
            $msg = "Category added.";
        } else {
            $msg = "Error: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } else {
        $msg = "Please write category name.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>إضافة فئة</title></head>
<body>
<h2>إضافة فئة</h2>
<?php echo $msg; ?>
<form method="post">
  <label>اسم الفئة</label><br>
  <input type="text" name="name"><br><br>
  <button type="submit">حفظ</button>
</form>
<p><a href="../dashboard.php">العودة للوحة التحكم</a></p>
</body>
</html>

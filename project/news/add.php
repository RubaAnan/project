<?php
session_start();
require_once("../config.php");

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit; }

$msg = "";
$cats = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = $_POST['title'] ?? "";
    $cat_id  = (int)($_POST['category_id'] ?? 0);
    $details = $_POST['details'] ?? "";
    $image_path = NULL;

    if (!empty($_FILES['image']['name'])) {
        $fname = time() . "_" . basename($_FILES['image']['name']);
        $dest  = "../uploads/news-images/" . $fname;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
            $image_path = "uploads/news-images/" . $fname;
        }
    }

    if (strlen(trim($title))>0 && $cat_id>0 && strlen(trim($details))>0) {
        $sql  = "INSERT INTO news(title, category_id, details, image_path, user_id) VALUES (?,?,?,?,?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sisss", $title, $cat_id, $details, $image_path, $_SESSION['user_id']);
        if (mysqli_stmt_execute($stmt)) { $msg = "تم إضافة الخبر."; }
        else { $msg = "خطأ: " . mysqli_error($conn); }
        mysqli_stmt_close($stmt);
    } else {
        $msg = "الرجاء إدخال جميع الحقول المطلوبة.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>إضافة خبر</title></head>
<body>
<h2>إضافة خبر</h2>
<?php echo $msg; ?>
<form method="post" enctype="multipart/form-data">
  <label>العنوان</label><br>
  <input type="text" name="title"><br>
  <label>الفئة</label><br>
  <select name="category_id">
    <option value="">اختر</option>
    <?php while($c = mysqli_fetch_assoc($cats)){ ?>
      <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
    <?php } ?>
  </select><br>
  <label>التفاصيل</label><br>
  <textarea name="details" rows="6" cols="50"></textarea><br>
  <label>الصورة (اختياري)</label><br>
  <input type="file" name="image"><br><br>
  <button type="submit">حفظ</button>
</form>
<p><a href="../dashboard.php">العودة للوحة التحكم</a></p>
</body>
</html>

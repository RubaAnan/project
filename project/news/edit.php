<?php
session_start();
require_once("../config.php");

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit; }

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: index.php"); exit; }

$msg = "";
$cats = mysqli_query($conn, "SELECT id,name FROM categories ORDER BY name ASC");

$q = "SELECT id, title, category_id, details, image_path FROM news WHERE id=? LIMIT 1";
$st = mysqli_prepare($conn, $q);
mysqli_stmt_bind_param($st, "i", $id);
mysqli_stmt_execute($st);
$res = mysqli_stmt_get_result($st);
$news = mysqli_fetch_assoc($res);
mysqli_stmt_close($st);

if (!$news) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = $_POST['title'] ?? "";
    $cat_id  = (int)($_POST['category_id'] ?? 0);
    $details = $_POST['details'] ?? "";
    $image_path = $news['image_path'] ?? NULL;

    if (!empty($_FILES['image']['name'])) {
        $fname = time() . "_" . basename($_FILES['image']['name']);
        $dest  = "../uploads/news-images/" . $fname;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
            $image_path = "uploads/news-images/" . $fname;
        }
    }

    if (strlen(trim($title))>0 && $cat_id>0 && strlen(trim($details))>0) {
        $uq  = "UPDATE news SET title=?, category_id=?, details=?, image_path=? WHERE id=?";
        $ust = mysqli_prepare($conn, $uq);
        mysqli_stmt_bind_param($ust, "sissi", $title, $cat_id, $details, $image_path, $id);
        if (mysqli_stmt_execute($ust)) { $msg = "تم التعديل."; }
        else { $msg = "خطأ: " . mysqli_error($conn); }
        mysqli_stmt_close($ust);
    } else {
        $msg = "الرجاء إدخال جميع الحقول المطلوبة.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>تعديل خبر</title></head>
<body>
<h2>تعديل خبر</h2>
<?php echo $msg; ?>
<form method="post" enctype="multipart/form-data">
  <label>العنوان</label><br>
  <input type="text" name="title" value="<?php echo htmlspecialchars($news['title']); ?>"><br>
  <label>الفئة</label><br>
  <select name="category_id">
    <?php while($c = mysqli_fetch_assoc($cats)){ ?>
      <option value="<?php echo $c['id']; ?>" <?php echo ($news['category_id']==$c['id'])?'selected':''; ?>>
        <?php echo $c['name']; ?>
      </option>
    <?php } ?>
  </select><br>
  <label>التفاصيل</label><br>
  <textarea name="details" rows="6" cols="50"><?php echo htmlspecialchars($news['details']); ?></textarea><br>
  <label>الصورة الجديدة (اختياري)</label><br>
  <input type="file" name="image"><br>
  <?php if(!empty($news['image_path'])){ echo "<p>الحالية: ".$news['image_path']."</p>"; } ?>
  <br>
  <button type="submit">حفظ</button>
</form>
<p><a href="index.php">عودة</a></p>
</body>
</html>

<?php
session_start();
require_once("../config.php");
require_once("../helpers.php");

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? "";
    $pass  = $_POST['password'] ?? "";

    if (not_empty($email) && not_empty($pass)) {
        $sql  = "SELECT id, name, email, password FROM users WHERE email=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $res  = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($res)) {
            if (password_verify($pass, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['name']    = $row['name'];
                if (!isset($_COOKIE['theme'])) {
                    setcookie("theme", "light", time() + (86400 * 30), "/");
                }
                header("Location: ../dashboard.php");
                exit;
            } else {
                $msg = "Invalid credentials.";
            }
        } else {
            $msg = "User not found.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $msg = "Please fill all fields.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
<h2>Login</h2>
<?php echo $msg; ?>
<form method="post" action="">
  <label>Email</label><br>
  <input type="email" name="email"><br>
  <label>Password</label><br>
  <input type="password" name="password"><br><br>
  <button type="submit">Login</button>
</form>
<p><a href="register.php">Create an account</a></p>
</body>
</html>

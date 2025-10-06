<?php
session_start();
require_once("../config.php");
require_once("../helpers.php");

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $_POST['name'] ?? "";
    $email = $_POST['email'] ?? "";
    $pass  = $_POST['password'] ?? "";

    if (not_empty($name) && not_empty($email) && not_empty($pass)) {
        $hash = password_hash($pass, PASSWORD_BCRYPT);

        $sql  = "INSERT INTO users(name,email,password) VALUES(?,?,?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hash);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Account created. Please login.";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = "Please fill all fields.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Register</title></head>
<body>
<h2>Register</h2>
<?php echo $message; ?>
<form method="post" action="">
  <label>Name</label><br>
  <input type="text" name="name"><br>
  <label>Email</label><br>
  <input type="email" name="email"><br>
  <label>Password</label><br>
  <input type="password" name="password"><br><br>
  <button type="submit">Create</button>
</form>
<p><a href="login.php">Have an account? Login</a></p>
</body>
</html>

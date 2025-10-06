<?php
// Global configuration and DB connection
date_default_timezone_set("Asia/Gaza");

$host = "localhost";
$user = "root";
$pass = "";
$db   = "news_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
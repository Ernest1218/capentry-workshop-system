<?php
// Database Connection (db_connect.php)
$host = "localhost";
$username = "root";
$password = "";
$dbname = "carpentry_db";

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("Database Connection Error: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>

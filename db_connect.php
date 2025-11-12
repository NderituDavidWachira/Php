<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "employee_db"; // Make sure this matches your actual database name

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

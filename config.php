<?php
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "car_rental_db";

$conn = mysqli_connect($host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
//session_start();
?>
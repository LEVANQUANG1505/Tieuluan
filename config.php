<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "tieuluan";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Kết nối thất bại");
}

mysqli_set_charset($conn, "utf8");

?>
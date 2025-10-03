<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "123456";
$dbname = "qlbanve";
$port = 3306;

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    // Nếu cần, có thể throw hoặc xử lý tại nơi gọi
    die("Kết nối thất bại: " . $conn->connect_error);
}
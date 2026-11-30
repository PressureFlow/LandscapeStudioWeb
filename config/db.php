<?php
require_once __DIR__ . '/app.php';

$host = "mysql-8.0";
$user = "root";
$password = "";
$database = "landscape_studio";

$conn = new mysqli($host, $user, $password, $database);

if($conn->connect_error){
    die("Ошибка подключения: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
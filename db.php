<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "task_penjualan_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["error" => "Database gagal: " . $conn->connect_error]));
}
?>

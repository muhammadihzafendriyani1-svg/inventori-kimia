<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "inventory_kimia"; // pastiin sama kayak nama database di phpMyAdmin kamu

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>

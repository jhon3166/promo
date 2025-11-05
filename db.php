<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "bd_mibollito";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}
$conn->set_charset("utf8");
?>

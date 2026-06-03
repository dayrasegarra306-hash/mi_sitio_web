<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mi_sitio_web";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
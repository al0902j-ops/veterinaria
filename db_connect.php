<?php
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "veterinaria";

// Conectar con la base de datos
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Asegurar que la conexión use UTF-8
$conn->set_charset("utf8mb4");
?>
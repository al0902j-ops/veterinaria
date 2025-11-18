<?php
header('Content-Type: application/json; charset=utf-8');
include 'db_connect.php'; // Incluye la conexión

$sql = "SELECT id_producto, nombre_prod, presentacion, disponibilidad, Imagen FROM catalogo ORDER BY nombre_prod";
$result = $conn->query($sql);

$productos = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $productos[] = $row;
    }
}

echo json_encode($productos);

$conn->close();
?>
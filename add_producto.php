<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
include 'db_connect.php'; // Incluye la conexión

// --- Seguridad: Solo el veterinario puede agregar ---
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'veterinario') {
    echo json_encode(["success" => false, "mensaje" => "❌ Acceso denegado."]);
    exit();
}
// ---------------------------------------------------

// Obtener datos del POST
$nombre = $_POST['nombre_prod'] ?? '';
$presentacion = $_POST['presentacion'] ?? '';
$imagen_url = $_POST['imagen_url'] ?? '';

if (empty($nombre) || empty($presentacion)) {
    echo json_encode(["success" => false, "mensaje" => "❌ El nombre y la presentación son obligatorios."]);
    exit();
}

// El producto se agrega como 'Disponible' por defecto
$sql = "INSERT INTO catalogo (nombre_prod, presentacion, disponibilidad, Imagen) VALUES (?, ?, 'Disponible', ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nombre, $presentacion, $imagen_url);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "id_producto" => $conn->insert_id]);
} else {
    echo json_encode(["success" => false, "mensaje" => "❌ Error al guardar en la BD: " . $conn->error]);
}

$stmt->close();
$conn->close();
?>
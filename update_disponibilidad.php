<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
include 'db_connect.php'; // Incluye la conexión

// --- Seguridad: Solo el veterinario puede actualizar ---
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'veterinario') {
    echo json_encode(["success" => false, "mensaje" => "❌ Acceso denegado."]);
    exit();
}
// ------------------------------------------------------

// Obtener datos (enviados como JSON)
$data = json_decode(file_get_contents('php://input'), true);
$id_producto = $data['id_producto'] ?? 0;
$nuevo_estado = $data['nuevo_estado'] ?? '';

if (empty($id_producto) || !in_array($nuevo_estado, ['Disponible', 'No Disponible'])) {
    echo json_encode(["success" => false, "mensaje" => "❌ Datos inválidos."]);
    exit();
}

$sql = "UPDATE catalogo SET disponibilidad = ? WHERE id_producto = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $nuevo_estado, $id_producto);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "mensaje" => "❌ Error al actualizar: " . $conn->error]);
}

$stmt->close();
$conn->close();
?>
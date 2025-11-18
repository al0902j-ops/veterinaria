<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
include 'db_connect.php'; // Incluye la conexión

// --- Seguridad: Solo el veterinario puede eliminar ---
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'veterinario') {
    echo json_encode(["success" => false, "mensaje" => "❌ Acceso denegado."]);
    exit();
}
// ----------------------------------------------------

// Obtener datos (enviados como JSON)
$data = json_decode(file_get_contents('php://input'), true);
$id_producto = $data['id_producto'] ?? 0;

if (empty($id_producto)) {
    echo json_encode(["success" => false, "mensaje" => "❌ ID de producto no válido."]);
    exit();
}

$sql = "DELETE FROM catalogo WHERE id_producto = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_producto);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "mensaje" => "❌ Error al eliminar: " . $conn->error]);
}

$stmt->close();
$conn->close();
?>
<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
include 'db_connect.php';

// 1. OBTENER DATOS DE LA SESIÓN Y LA SOLICITUD
$id_usuario_sesion = $_SESSION['id_usuario'] ?? null;
$rol_sesion = $_SESSION['rol'] ?? null;

// Recibir JSON
$data = json_decode(file_get_contents('php://input'), true);
$id_cita_a_borrar = $data['id_cita'] ?? null;

if (empty($id_usuario_sesion) || empty($id_cita_a_borrar)) {
    echo json_encode(["success" => false, "mensaje" => "❌ Faltan datos o no has iniciado sesión."]);
    exit();
}

// 2. VERIFICAR PERMISOS
$stmt = $conn->prepare("SELECT id_usuario FROM agendar_citas WHERE id_cita = ?");
$stmt->bind_param("i", $id_cita_a_borrar);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["success" => false, "mensaje" => "❌ La cita no existe."]);
    $stmt->close();
    $conn->close();
    exit();
}

$row = $result->fetch_assoc();
$id_dueno_cita = $row['id_usuario'];
$stmt->close();

// 3. LÓGICA DE ELIMINACIÓN SEGURA
// Permite eliminar si: (A) es veterinario O (B) es el dueño de la cita
if ($rol_sesion === 'veterinario' || $id_usuario_sesion == $id_dueno_cita) {
    
    $delete_stmt = $conn->prepare("DELETE FROM agendar_citas WHERE id_cita = ?");
    $delete_stmt->bind_param("i", $id_cita_a_borrar);
    
    if ($delete_stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "mensaje" => "❌ Error al eliminar la cita."]);
    }
    $delete_stmt->close();
    
} else {
    // No es veterinario NI es el dueño
    echo json_encode(["success" => false, "mensaje" => "❌ No tienes permiso para eliminar esta cita."]);
}

$conn->close();
?>
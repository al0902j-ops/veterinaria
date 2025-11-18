<?php
header('Content-Type: application/json; charset=utf-8');
include 'db_connect.php'; 

// 1. MAPAS INVERSOS (Deben coincidir con la semana actual que usas en agendar_cita.php)
$fecha_map_a_dia_index = [
    '2025-11-17' => 1, // Lunes
    '2025-11-18' => 2, // Martes
    '2025-11-19' => 3, // Miércoles
    '2025-11-20' => 4, // Jueves
    '2025-11-21' => 5, // Viernes
    '2025-11-22' => 6, // Sábado
    '2025-11-23' => 7  // Domingo
];

$time_map_a_hora_index = [
    '08:00:00' => 0, '09:00:00' => 1, '10:00:00' => 2, '11:00:00' => 3,
    '12:00:00' => 4, '13:00:00' => 5, '14:00:00' => 6, '15:00:00' => 7,
    '16:00:00' => 8, '17:00:00' => 9, '18:00:00' => 10, '19:00:00' => 11
];

// 2. OBTENER TODAS LAS CITAS
// Importante: Seleccionamos id_cita para poder borrarla despues
$sql = "SELECT c.id_cita, c.dia, c.hora, c.especie, c.raza, c.edad, c.peso, c.sexo, c.id_usuario, u.username 
        FROM agendar_citas c
        LEFT JOIN users u ON c.id_usuario = u.id_usuario";
        
$result = $conn->query($sql);
$citas = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $fecha_db = $row['dia'];
        $hora_db = $row['hora'];

        // Verificar si esta fecha y hora existen en nuestros mapas actuales
        $dia_index = $fecha_map_a_dia_index[$fecha_db] ?? null;
        $hora_index = $time_map_a_hora_index[$hora_db] ?? null;

        // Solo enviamos al JS si la fecha coincide con nuestra semana visual
        if ($dia_index !== null && $hora_index !== null) {
            $row['dia_index'] = $dia_index;
            $row['hora_index'] = $hora_index;
            $citas[] = $row;
        }
    }
}

echo json_encode($citas);
$conn->close();
?>
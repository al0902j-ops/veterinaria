<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
include 'db_connect.php'; // Reutiliza la conexión de la BD

// 1. MAPAS DE CONVERSIÓN (De Índice de Formulario a Valor de BD)

// Asumimos que la agenda es para la semana del 10 de Nov de 2025
$dias_map_a_fecha = [
    1 => '2025-11-17', // Lunes
    2 => '2025-11-18', // Martes
    3 => '2025-11-19', // Miércoles
    4 => '2025-11-20', // Jueves
    5 => '2025-11-21', // Viernes
    6 => '2025-11-22', // Sábado
    7 => '2025-11-23'  // Domingo
];

$horas_map_a_time = [
    0 => '08:00:00', 1 => '09:00:00', 2 => '10:00:00', 3 => '11:00:00',
    4 => '12:00:00', 5 => '13:00:00', 6 => '14:00:00', 7 => '15:00:00',
    8 => '16:00:00', 9 => '17:00:00', 10 => '18:00:00', 11 => '19:00:00'
];

// 2. RECOLECCIÓN Y VALIDACIÓN DE DATOS
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Índices del formulario
    $dia_index = $_POST["dia"] ?? ""; 
    $hora_index = $_POST["hora"] ?? "";
    
    // Datos de la mascota
    $especie = $_POST["especie"] ?? "";
    $raza = $_POST["raza"] ?? "";
    $edad = $_POST["edad"] ?? "";
    $peso = $_POST["peso"] ?? "";
    $sexo = $_POST["sexo"] ?? "";
    
    // ID del usuario de la sesión
    $id_usuario = $_SESSION["id_usuario"] ?? null;

    // Validación de campos
    if (empty($dia_index) || $hora_index === "" || empty($especie) || empty($edad) || empty($peso) || empty($sexo) || empty($id_usuario)) {
        echo json_encode(["success" => false, "mensaje" => "❌ Por favor, completa todos los datos del formulario."]);
        $conn->close();
        exit();
    }
    
    // Convertir índices a valores de BD
    $fecha_db = $dias_map_a_fecha[intval($dia_index)] ?? null;
    $hora_db = $horas_map_a_time[intval($hora_index)] ?? null;
    
    if (is_null($fecha_db) || is_null($hora_db)) {
        echo json_encode(["success" => false, "mensaje" => "❌ Selección de día u hora no válida."]);
        $conn->close();
        exit();
    }

    // 1. Configurar zona horaria (Ajústala a tu país, ej: America/Mexico_City)
    date_default_timezone_set('America/Mexico_City');

    // 2. Crear objetos de fecha para comparar
    $fecha_hora_cita_str = $fecha_db . ' ' . $hora_db; // Ej: "2025-11-17 14:00:00"
    $momento_cita = new DateTime($fecha_hora_cita_str);
    $ahora = new DateTime(); // La hora exacta en este instante

    // 3. Comparar
    if ($momento_cita < $ahora) {
        echo json_encode([
            "success" => false, 
            "mensaje" => "❌ No puedes agendar en el pasado. Elige una hora futura."
        ]);
        $conn->close();
        exit();
    }    

    // 3. VERIFICAR DISPONIBILIDAD
    $check_stmt = $conn->prepare("SELECT id_cita FROM agendar_citas WHERE dia = ? AND hora = ?");
    $check_stmt->bind_param("ss", $fecha_db, $hora_db);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        echo json_encode(["success" => false, "mensaje" => "❌ Esa hora ya está ocupada."]);
        $check_stmt->close();
        $conn->close();
        exit();
    }
    $check_stmt->close();

    // 4. INSERTAR LA CITA
    $sql = $conn->prepare("INSERT INTO agendar_citas (dia, hora, especie, raza, edad, peso, sexo, id_usuario) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    // Tipos: dia(s), hora(s), especie(s), raza(s), edad(i), peso(d), sexo(s), id_usuario(i)
    $sql->bind_param("ssssidsi", $fecha_db, $hora_db, $especie, $raza, $edad, $peso, $sexo, $id_usuario);

    if ($sql->execute()) {
        echo json_encode([
            "success" => true,
            "mensaje" => "✅ Cita agendada correctamente."
        ]);
    } else {
        echo json_encode([
            "success" => false, 
            "mensaje" => "❌ Error al agendar la cita: " . $sql->error
        ]);
    }

    $sql->close();
    $conn->close();
} else {
     echo json_encode(["success" => false, "mensaje" => "❌ Método de solicitud no válido."]);
}
?>
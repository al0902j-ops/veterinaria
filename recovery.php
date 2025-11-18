<?php
header('Content-Type: application/json; charset=utf-8');

// 1. CONFIGURACIÓN DE LA BASE DE DATOS
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "veterinaria";

$conn = new mysqli($servername, $username_db, $password_db, $dbname);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "mensaje" => "❌ Error de conexión a la base de datos."]);
    exit();
}

// 2. RECOLECCIÓN DE DATOS DEL FORMULARIO
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["recuperar_usuario"] ?? "";
    $pregunta = $_POST["recuperar_pregunta_recuperacion"] ?? ""; // Valor del <select> (ej: primer_empleo)
    $respuesta = $_POST["recuperar_respuesta_recuperacion"] ?? ""; 

    if (empty($usuario) || empty($pregunta) || empty($respuesta)) {
        echo json_encode(["success" => false, "mensaje" => "❌ Por favor, completa todos los campos."]);
        $conn->close();
        exit();
    }

    // 3. CONSULTA SEGURA A LA BASE DE DATOS
    // AHORA SELECCIONAMOS 'preg_recov' para compararla
    $stmt = $conn->prepare("SELECT password, preg_recov, respuesta_recov FROM users WHERE username = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        $pregunta_guardada = $row["preg_recov"];
        $respuesta_guardada = $row["respuesta_recov"];
        
        // ******************************************************
        // 4. VERIFICACIÓN CRÍTICA (Implementando tu condición)
        // ******************************************************
        
        if ($pregunta !== $pregunta_guardada) {
            // Error si la pregunta seleccionada NO coincide con la guardada.
            echo json_encode(["success" => false, "mensaje" => "❌ La pregunta de seguridad seleccionada no coincide con la registrada."]);
            
        } elseif ($respuesta !== $respuesta_guardada) {
            // Error si la respuesta NO coincide con la guardada.
            // (Solo se ejecuta si la pregunta ya fue correcta)
            echo json_encode(["success" => false, "mensaje" => "❌ La respuesta de seguridad no es correcta."]);
            
        } else {
            // ÉXITO: Ambos campos coinciden
            echo json_encode([
                "success" => true,
                "contrasena" => $row["password"],
                "mensaje" => "✅ Tu contraseña es: " . $row["password"] . " - Vuelve a Inicio de Sesión"
            ]);
        }
    } else {
        echo json_encode(["success" => false, "mensaje" => "❌ El usuario no existe."]);
    }
    
    $conn->close();
}
?>
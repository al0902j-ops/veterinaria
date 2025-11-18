<?php
header('Content-Type: application/json; charset=utf-8'); // <-- IMPORTANTE
session_start();

// Datos de conexión
$servername = "localhost";
$username = "root";  // Ajusta si usas otro usuario
$password = "";
$dbname = "veterinaria"; 

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    echo json_encode(["success" => false, "mensaje" => "❌ Error de conexión a la base de datos."]);
    exit();
}

// Verificar que se haya enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nuevo_usuario = $_POST['nuevo_usuario'];
    $nueva_contrasena = $_POST['nueva_contrasena'];
    $confirmar_contrasena = $_POST['confirmar_contrasena'];
    $pregunta_recuperacion = $_POST['crear_pregunta_recuperacion'];
    $respuesta_recuperacion = $_POST['crear_respuesta_recuperacion'];

    // Validar que las contraseñas coincidan
    if ($nueva_contrasena !== $confirmar_contrasena) {
        echo json_encode(["success" => false, "mensaje" => "❌ Las contraseñas no coinciden."]);
        exit();
    }

    // Verificar si el usuario ya existe
    $check = $conn->prepare("SELECT username FROM users WHERE username = ?");
    $check->bind_param("s", $nuevo_usuario);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo json_encode(["success" => false, "mensaje" => "❌ El usuario ya existe."]);
        $check->close();
        exit();
    }
    $check->close();

    // Insertar nuevo usuario (NOTA: Tu DB requiere 'respuesta_recov', no 'preg_recov')
    // Asumo que tu tabla 'users' SÓLO tiene 'respuesta_recov' como en tu script inicial,
    // y tu script 'crear\_usuario.php' está desactualizado respecto a la base de datos.
    // Si la columna es `respuesta_recov`, usa este INSERT:
    $sql = $conn->prepare("INSERT INTO users (username, password, preg_recov, respuesta_recov) VALUES (?, ?, ?, ?)");
    // Ahora el binding es 'ssss' (4 strings)
    $sql->bind_param("ssss", $nuevo_usuario, $nueva_contrasena, $pregunta_recuperacion, $respuesta_recuperacion);


    if ($sql->execute()) {
        echo json_encode(["success" => true, "mensaje" => "✅ Usuario creado correctamente."]);
    } else {
        echo json_encode(["success" => false, "mensaje" => "❌ Error al crear el usuario: " . $conn->error]);
    }

    $sql->close();
    $conn->close();
} else {
     echo json_encode(["success" => false, "mensaje" => "❌ Método no permitido."]);
}
?>
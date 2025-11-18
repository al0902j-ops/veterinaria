<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// Datos de conexión con la base de datos
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "veterinaria";

// Credenciales fijas del superusuario (veterinario)
$super_usuario = "veterinario";
$super_contrasena = "1234";

// Conectar con la base de datos
$conn = new mysqli($servername, $username_db, $password_db, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    echo json_encode([
        "success" => false,
        "mensaje" => "❌ Error de conexión a la base de datos: " . $conn->connect_error
    ]);
    exit();
}

// Verificar si los datos fueron enviados por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"] ?? "";
    $contrasena = $_POST["contrasena"] ?? "";

    // 1. Validar superusuario (veterinario)
    if ($usuario === $super_usuario && $contrasena === $super_contrasena) {
        
        // Asignar variables de sesión para el veterinario
        $_SESSION["usuario"] = $super_usuario;
        $_SESSION["id_usuario"] = -1; // ID temporal para el veterinario
        $_SESSION["rol"] = "veterinario"; // Establecer el rol
        
        echo json_encode([
            "success" => true,
            "usuario" => $super_usuario,
            "rol" => "veterinario", // Incluir rol en la respuesta
            "id_usuario" => -1,
            "mensaje" => "✅ ¡Bienvenido!, Administrador"
        ]);
        exit();
    }

    // 2. Validar usuario normal desde la base de datos
    $stmt = $conn->prepare("SELECT id_usuario, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    // Si existe el usuario
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Comparar contraseñas
        if ($contrasena === $row["password"]) {
            
            // Asignar variables de sesión para el usuario normal
            $_SESSION["usuario"] = $row["username"];
            $_SESSION["id_usuario"] = $row["id_usuario"];
            $_SESSION["rol"] = "usuario"; // Establecer el rol

            echo json_encode([
                "success" => true,
                "usuario" => $row["username"],
                "rol" => "usuario", // Incluir rol en la respuesta
                "id_usuario" => $row["id_usuario"],
                "mensaje" => "✅ ¡Bienvenido! : " . $row["username"]
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "mensaje" => "❌ Contraseña incorrecta."
            ]);
        }
    } else {
        echo json_encode([
            "success" => false,
            "mensaje" => "❌ Usuario no encontrado."
        ]);
    }
    
    $conn->close();

} else {
    echo json_encode([
        "success" => false,
        "mensaje" => "❌ Método de solicitud no válido."
    ]);
}
?>
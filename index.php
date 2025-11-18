<!DOCTYPE html>

<?php
session_start();
$mensaje = "";
if (isset($_SESSION['mensaje_registro'])) {
    $mensaje = $_SESSION['mensaje_registro'];
    // Limpiar la variable de sesión para que el mensaje no se muestre de nuevo
    unset($_SESSION['mensaje_registro']); 
}

// $_SESSION['rol'] no existía antes de iniciar sesión.
$sesion_activa = isset($_SESSION['usuario']);
$usuario_actual = $sesion_activa ? $_SESSION['usuario'] : null;

// CORRECCIÓN: Verifica si la clave 'rol' existe en la sesión antes de asignarla.
$rol_actual = $sesion_activa && isset($_SESSION['rol']) ? $_SESSION['rol'] : null; 
?>

<html lang="es">

    <head>
        <meta charset="UTF-8" />
        <title>Veterinaria Patitas</title>
        <style>

        /* --- Estilos Adicionales para el Catálogo Dinámico --- */
        .page-content {
            display: none;
        }
        .page-content.active {
            display: flex;
            flex-direction: column;
        }

        /* Estilos para el formulario de agregar producto */
        .form-agregar-producto {
            background-color: #444; /* Fondo oscuro para el formulario */
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            width: 100%;
            max-width: 800px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .form-agregar-producto input[type="text"] {
            width: 100%;
            padding: 8px;
            font-size: 16px;
            box-sizing: border-box;
            border-radius: 4px;
            border: 1px solid #666;
            background: #555;
            color: #fff;
        }
        .form-agregar-producto button {
            background: rgb(110, 230, 110);
            padding: 10px 20px;
            font-family: sans-serif;
            font-size: 18px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }
        #catalogo_mensaje_error {
            color: red;
            font-size: 16px;
        }

        /* Estilos para la tarjeta de producto individual */
        .producto-card {
            display: flex;
            flex-direction: row;
            width: 620px;
            align-items: center;
            background: #3e3e3e; /* Fondo ligero para la tarjeta */
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #555;
            padding: 15px;
            box-sizing: border-box;
        }
        .producto-card img {
            width: 200px; /* Tamaño de imagen más pequeño */
            height: 200px;
            object-fit: cover; /* Asegura que la imagen cubra el espacio */
            border-radius: 4px;
        }
        .producto-detalles {
            margin-left: 20px;
            font-size: 18px;
            display: flex;
            flex-direction: column;
            gap: 8px; /* Espacio entre los detalles */
        }
        .producto-detalles p {
            margin: 0; /* Quitar márgenes por defecto de P */
        }
        .producto-nombre {
            font-size: 30px;
            font-weight: bold;
        }
        .producto-presentacion {
            font-size: 18px;
        }
        .producto-disponibilidad {
            font-weight: bold;
        }
        .producto-botones {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }
         .producto-botones button {
            padding: 4px 16px;
            font-family: sans-serif;
            font-size: 12px;
            border: 1px;
            cursor: pointer;
         }
         .btn-disponibilidad {
             background: rgb(110, 230, 110);
         }
         .btn-eliminar {
             background: rgb(230, 110, 110);
             color: white;
         }

         /* Ajustes de estilos de los botones del menú (Tus estilos) */
        .menu-principal-btn-container {
            display: flex;
            flex-direction: row;
            gap: 40px;
            justify-content: center;
            padding: 30px 0;
            width: 100%;
            margin: 0;
        }
        .menu-principal-button {
            display: flex;
            flex-direction: column;
            align-items: center;
            border: none;
            background: none;
            color: inherit;
            cursor: pointer;
            transition: transform 0.2s, color 0.2s;
            text-align: center;
            padding: 10px;
            width: 140px;
        }
        .menu-principal-button:hover {
            color: rgb(93, 255, 93);
            transform: translateY(-5px);
        }
        .menu-principal-icon {
            width: 90px;
            height: 90px;
            border: none;
            filter: invert(100%);
        }
        .menu-principal-text {
            margin-top: 10px;
            font-family: sans-serif;
            font-size: 18px;
            font-weight: normal;
        }

         body {
            display: grid;
            place-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #333;
            color: #fff;
            padding: 20px;
        }
        html, body {
            height: 100%;
            margin: 0;
        }
        .botones_catalogo {
            display: none; /* Ocultos por defecto */
        }
        #signo_veterinaria_patitas {
            position: fixed; top: 20px; right: 20px; padding: 12px 28px;
            background: #ffffffd9; color: #222; font-family: "Poppins", sans-serif;
            font-size: 27px; font-weight: 600; border-radius: 14px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.2); z-index: 9999;
        }
        .decoracion-izquierda {
            position: fixed; top: 0; left: 0; width: 400px; height: 100vh;
            background-image: url('https://images.vexels.com/media/users/3/281834/isolated/preview/292a102156737f48f098728a9f315c4c-medico-veterinario-personas.png');
            background-size: 512px; background-repeat: repeat-x; background-position: center;
            z-index: 9000;
        }
        .decoracion-derecha {
            position: fixed; top: 1; right: 0; width: 500px; height: 100vh;
            background-image: url('https://mivet.pe/wp-content/uploads/2020/06/veterinario.png');
            background-repeat: repeat-x; background-size: 450px; background-position: center;
            z-index: 9000;
        }

        /* ESTILOS PARA LA TABLA DE AGENDA */
        #tabla_agenda {
            width: 100%;
            max-width: 1000px;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 16px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
            background-color: #444; /* Fondo base oscuro */
            color: #fff;
        }

        #tabla_agenda thead tr {
            background-color: rgb(110, 230, 110); /* Verde tema */
            color: #333;
            text-align: center;
            font-weight: bold;
        }

        #tabla_agenda th, 
        #tabla_agenda td {
            padding: 12px 15px;
            border: 1px solid #555; /* Bordes sutiles */
            text-align: center;
            width: 12.5%; /* Distribuir columnas equitativamente */
        }

        #tabla_agenda tbody tr {
            border-bottom: 1px solid #555;
        }

        /* Columna de la hora */
        #tabla_agenda .hour-col {
            background-color: #333;
            font-weight: bold;
            color: #ddd;
        }

        /* Efecto hover en las celdas vacías para indicar que son clickeables */
        #tabla_agenda tbody td:not(.hour-col):hover {
            background-color: #666;
            cursor: pointer;
            transition: 0.2s;
        }

        /* Estilo para celdas ocupadas (se aplicará con JS) */
        .celda-ocupada-mia {
            background-color: rgb(110, 230, 110) !important; /* Verde tuyo */
            color: #000;
            font-weight: bold;
        }
        .celda-ocupada-otra {
            background-color: rgb(230, 110, 110) !important; /* Rojo ocupado */
            color: #fff;
        }
        
        </style>
    </head>

    <body>
        <div id="aspecto_de_la_pagina">
            <div id="signo_veterinaria_patitas">
                🐾 Veterinaria Patitas
            </div>
            
            <div class="decoracion-izquierda">
                <div style="position: absolute; bottom: 10px; right: 10px"> <button style="background:none; border:none;" id="menu_boton_modo_claro" onclick="modoClaro()">
                        <img src=https://imgs.search.brave.com/olS-2BFCmayURIekqUVDSKeFtCtwcs9BFdhmUdxwBxg/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9jZG4t/aWNvbnMtcG5nLmZs/YXRpY29uLmNvbS8x/MjgvMTI2NTcvMTI2/NTcyNDUucG5n style="width: 100px; height: 100px; border: none;">
                    </button>
                    <button style="background:none; border:none;" id="menu_boton_modo_oscuro" onclick="modoOscuro()">
                        <img src=https://imgs.search.brave.com/-D0HRQC0Zj3wDzI1IU8KUxAW_Skzu5LnON8QxL2HwPM/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9jZG4t/aWNvbnMtcG5nLmZy/ZWVwaWsuY29tLzI1/Ni8xMDI3NS8xMDI3/NTIxMS5wbmc_c2Vt/dD1haXNfaHlicmlk style="width: 100px; height: 100px; border: none;">
                    </button>
                </div>
            </div>

            <div class="decoracion-derecha">
            </div>
        </div>


        <div id="principal" style="display: flex; flex-direction: column; align-items: center;">
            <h1 style="text-align: center;">Página principal</h1>

            <br>
            <div class="menu-principal-btn-container"> <button class="menu-principal-button" id="menu_boton_inicio_sesion" onclick="mostrarPagina(inicio_sesion)">
                    <img src="https://marketplace.canva.com/A5alg/MAESXCA5alg/1/tl/canva-user-icon-MAESXCA5alg.png" class="menu-principal-icon">
                    <span class="menu-principal-text">Iniciar Sesion</span>
                </button>
                <button class="menu-principal-button" id="menu_boton_cerrar_sesion" onclick="cerrarSesion()">
                    <img src="https://images.icon-icons.com/2518/PNG/512/login_icon_151220.png" class="menu-principal-icon">
                    <span class="menu-principal-text">Cerrar sesion</span>
                </button>
                <button class="menu-principal-button" id="menu_boton_crear_usuario" onclick="mostrarPagina(crear_usuario)">
                    <img src="https://cdn-icons-png.flaticon.com/512/153/153643.png" class="menu-principal-icon">
                    <span class="menu-principal-text">Crear Usuario</span>
                </button>
                
                <button class="menu-principal-button" id="menu_boton_catalogo" onclick="mostrarPagina(catalogo); cerrarPagina(aspecto_de_la_pagina); cargarCatalogo();">
                    <img src="https://cdn-icons-png.flaticon.com/512/404/404053.png" class="menu-principal-icon">
                    <span class="menu-principal-text">Catalogo</span>
                </button>
                
                <button class="menu-principal-button" id="menu_boton_agenda" onclick="mostrarPagina(agenda); cerrarPagina(aspecto_de_la_pagina); cargarAgenda();">
                    <img src="https://cdn-icons-png.flaticon.com/512/833/833593.png" class="menu-principal-icon">
                    <span class="menu-principal-text">Agenda</span>
                </button>
            </div>


            <p style="position: absolute; bottom: 10px; left: 10px; font-family: sans-serif; font-size: 32px;" id="menu_bienvenido_veterinario"></p>

            <script>
            // ⬇️ NUEVAS VARIABLES GLOBALES SINCRONIZADAS CON PHP ⬇️
            let veterinario = <?php echo $rol_actual === 'veterinario' ? 'true' : 'false'; ?>;
            let id_usuario_sesion = <?php echo $sesion_activa ? ($_SESSION['id_usuario'] ?? 'null') : 'null'; ?>;

            // ... (Las funciones inicializarPagina, configurarInterfaz, cerrarSesion, window.onload) ...
            // (Se omiten por brevedad, van exactamente como las tenías)
            // ----------------------------------------------------
            // FUNCIONES DE CONTROL DE SESIÓN (MÁS ARRIBA PARA 'window.onload')
            // ----------------------------------------------------

            /**
             * Inicializa la página a su estado por defecto (sin sesión activa).
             */
            function inicializarPagina() {
                ocultar('menu_boton_cerrar_sesion');
                ocultar('agenda_boton_agendar_cita');
                ocultarClase('botones_catalogo'); // Esto ocultará el form y botones del catálogo
                document.getElementById('menu_bienvenido_veterinario').innerText = '';

                // Restablecer variables globales
                veterinario = false;
                id_usuario_sesion = null;

                const tabla = document.querySelector('#tabla_agenda');

                for (let i = 0; i < 12; i++) {
                    for (let j = 1; j < 8; j++) {
                        celda = tabla.tBodies[0].rows[i].cells[j];
                        if (!celda.dataset.todos) {
                            continue;
                        }
                        const todos = celda.dataset.todos.split("\n");
                        const [especie, raza, edad, peso, sexo, idUsuarioCreador] = todos;
                        if ((parseInt(idUsuarioCreador) !== id_usuario_sesion) && (veterinario === false)) {
                            cambiarColor(celda, '#d00'); // O el color que desees para cita ocupada
                        } else {
                            cambiarColor(celda, '#0a0'); // Color para tus propias citas
                        }
                    }
                }

                // Restablecer selects del catálogo si es necesario
                document.querySelectorAll(".option_slider").forEach(sel => {
                    sel.selectedIndex = 0;
                });

                // Mostrar los botones por defecto
                mostrar('menu_boton_inicio_sesion');
                mostrar('menu_boton_crear_usuario');

                // Volver al menú principal
                mostrarPagina(principal);
            }

            /**
             * Configura la interfaz cuando una sesión está activa.
             */
            function configurarInterfaz(usuario, rol, id_usuario) {
                ocultar('menu_boton_inicio_sesion');
                ocultar('menu_boton_crear_usuario');
                mostrar('menu_boton_cerrar_sesion');

                // Actualizar variables globales
                id_usuario_sesion = id_usuario;

                const tabla = document.querySelector('#tabla_agenda');

                for (let i = 0; i < 12; i++) {
                    for (let j = 1; j < 8; j++) {
                        celda = tabla.tBodies[0].rows[i].cells[j];
                        if (!celda.dataset.todos) {
                            continue;
                        }
                        const todos = celda.dataset.todos.split("\n");
                        const [especie, raza, edad, peso, sexo, idUsuarioCreador] = todos;
                        if ((parseInt(idUsuarioCreador) !== id_usuario_sesion) && (veterinario === false)) {
                            cambiarColor(celda, '#d00'); //  Cita ocupada
                        } else {
                            cambiarColor(celda, '#0a0'); // Propias citas
                        }
                    }
                }

                if (rol === 'veterinario') {
                    veterinario = true;
                    mostrarClase('botones_catalogo'); // ⬅️ ESTO ES CLAVE (Millei.jpg :p)
                    document.getElementById('menu_bienvenido_veterinario').innerText = '¡Hola! : veterinario';
                } else { // Rol: usuario
                    veterinario = false;
                    mostrar('agenda_boton_agendar_cita');
                    document.getElementById('menu_bienvenido_veterinario').innerText = 'Usuario :  ' + usuario;
                }

                // Ocultar elementos de login/registro si estaban visibles
                document.getElementById('usuario').value = '';
                document.getElementById('contrasena').value = '';
            }

            /**
             * Cierra la sesión enviando una petición al servidor (logout.php).
             */
            function cerrarSesion() {
                fetch("logout.php")
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Resetear la interfaz a estado inicial
                            inicializarPagina();
                        } else {
                            alert('Error al cerrar sesión: ' + data.mensaje);
                        }
                    })
                    .catch(error => {
                        console.error("Error de Fetch en logout:", error);
                        alert("Error al conectar con el servidor para cerrar sesión.");
                    });
            }

            // ----------------------------------------------------
            // INICIALIZACIÓN DE PÁGINA
            // ----------------------------------------------------

            window.onload = function() {
                // 1. Sincroniza la interfaz con la sesión de PHP al cargar
                <?php if ($sesion_activa): ?>
                configurarInterfaz('<?php echo $usuario_actual; ?>', '<?php echo $rol_actual; ?>', <?php echo $sesion_activa ? ($_SESSION['id_usuario'] ?? 'null') : 'null'; ?>);
                <?php else: ?>
                inicializarPagina();
                <?php endif; ?>

                // 2. Ejecuta otras inicializaciones que estaban en tu onload original
                ocultar('menu_boton_modo_oscuro');

                // Asegurar que solo la principal está activa al inicio
                const principal_div = document.getElementById('principal');
                document.querySelectorAll('.page-content').forEach(p => p.classList.remove('active'));
                principal_div.classList.add('active');
                cargarAgenda();
            }

            </script>
        </div>

        <div id="inicio_sesion" class="page-content">
            <h1>Inicio de sesión</h1>

            <div style="display: flex; flex-direction: row">
                <div>
                    <form onsubmit="login(event)">
                        <label style="font-size: 20px" for="usuario">Usuario:</label>
                        <br>
                        <input style="font-size: 20px" type="text" id="usuario" name="usuario" required />
                        <br>
                        <br>

                        <label style="font-size: 20px" for="contrasena">Contraseña:</label>
                        <br>
                        <input style="font-size: 20px" type="password" id="contrasena" name="contrasena" required />
                        <br>
                        <br>

                        <button style="background: rgb(110, 230, 110); padding: 4px 16px; font-family: sans-serif; font-size: 20px; border: 1px" type="submit">Ingresar</button>
                    </form>

                    <p id="resultado" style="font-size: 20px"></p>
                </div>
                <label style="margin-right: 50px;"></label>
                <img src="https://marketplace.canva.com/A5alg/MAESXCA5alg/1/tl/canva-user-icon-MAESXCA5alg.png" style="width: 128px; height: 128px; border: none;">
            </div>

            <div style="display: flex; gap: 10px"> <button style="background: rgb(192, 192, 192); padding: 4px 16px; font-family: sans-serif; font-size: 20px; border: 1px" onclick="mostrarPagina(recuperar_cuenta)">Se me Olvido mi Contraseña</button>
                <button style="background: rgb(192, 192, 192); padding: 4px 16px; font-family: sans-serif; font-size: 20px; border: 1px" onclick="mostrarPagina(principal)">Volver al menú</button>
            </div>
            <script>
            function login(event) {
                event.preventDefault();

                const form = event.target.closest('form');
                const formData = new FormData(form);
                const resultado = document.getElementById("resultado");

                // 1. Mostrar mensaje de "Cargando..." o limpiar resultados previos
                resultado.innerText = 'Cargando...';
                resultado.style.color = 'gray';

                // 2. Enviar datos a login.php
                fetch("login.php", {
                        method: "POST",
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        // 3. Mostrar el mensaje del servidor
                        resultado.innerText = data.mensaje;

                        if (data.success) {
                            resultado.style.color = 'lightgreen';

                            // Limpiar el formulario 
                            document.getElementById('usuario').value = '';
                            document.getElementById('contrasena').value = '';

                            // Guardar la sesión en el navegador (opcional, pero ayuda a JS)
                            sessionStorage.setItem('username', data.usuario);
                            sessionStorage.setItem('rol', data.rol);
                            sessionStorage.setItem('id_usuario', data.id_usuario);

                            // 4. Lógica de navegación y cambio de interfaz (usa la nueva función)
                            configurarInterfaz(data.usuario, data.rol, data.id_usuario);
                            cargarAgenda();

                            // Finalmente, redirigir al menú principal después de un pequeño retraso
                            setTimeout(() => {
                                resultado.innerText = '';
                                mostrarPagina(principal);
                            }, 1000); // 1 segundo para ver el mensaje

                        } else {
                            resultado.style.color = 'red';
                            document.getElementById('contrasena').value = ''; // Limpiar solo contraseña en error
                        }
                    })
                    .catch(error => {
                        resultado.innerText = "❌ Error al conectar con el servidor.";
                        resultado.style.color = 'red';
                        console.error("Error de Fetch:", error);
                    });

            }
            </script>

        </div>

        <div id="recuperar_cuenta" class="page-content">
            <h1>Recuperar cuenta</h1>

            <form onsubmit="recuperarCuenta(event)">
                <label style="font-size: 20px" for="recuperar_usuario">Usuario a recuperar:</label>
                <br>
                <input style="font-size: 20px" type="text" id="recuperar_usuario" name="recuperar_usuario" required />
                <br>
                <br>

                <label style="font-size: 20px" for="recuperar_pregunta_recuperacion">Pregunta de recuperación:</label>
                <br>
                <select id="recuperar_pregunta_recuperacion" class="option_slider" style="font-size: 20px" name="recuperar_pregunta_recuperacion" required>
                    <option value="">-- Selecciona una pregunta --</option>
                    <option value="primer_empleo">¿Cual fue tu primer empleo?</option>
                    <option value="nombre_mascota">¿Cual es el nombre de tu mascota?</option>
                    <option value="platillo_favorito">¿Cual es tu platillo favorito?</option>
                    <option value="profesor_favorito">¿Cual es el nombre de tu profesor favorito?</option>
                    <option value="hospital_nacimiento">¿En que hospital naciste?</option>
                    <option value="artista_favorito">¿Que musico te gustaba en la adolescencia?</option>
                    <option value="lugar_vacaciones">¿Cual es tu destino de vacaciones favoritos?</option>
                </select>
                <br>
                <textarea style="font-size: 20px; display: none" id="recuperar_respuesta_recuperacion" name="recuperar_respuesta_recuperacion" placeholder="Escribe tu respuesta aquí..."></textarea>
                <br>
                <br>
                <br>
                <button style="background: rgb(110, 230, 110); padding: 4px 16px; font-family: sans-serif; font-size: 20px; border: 1px" type="submit">Recuperar</button>

                <p id="resultado_recuperar"></p>
            </form>

            <button style="background: rgb(192, 192, 192); padding: 4px 16px; font-family: sans-serif; font-size: 20px; border: 1px" onclick="mostrarPagina(inicio_sesion)">Volver</button>

            <script>
            const recuperar_select = document.getElementById("recuperar_pregunta_recuperacion");
            const recuperar_textarea = document.getElementById("recuperar_respuesta_recuperacion");

            recuperar_select.addEventListener("change", () => {
                if (recuperar_select.value) {
                    recuperar_textarea.style.display = "block"; // Mostrar si hay selección
                } else {
                    recuperar_textarea.style.display = "none"; // Ocultar si vuelve a "-- Selecciona una pregunta --"
                }
            });

            function recuperarCuenta(event) {
                event.preventDefault();

                const form = event.target.closest('form');
                const formData = new FormData(form);
                const resultado = document.getElementById("resultado_recuperar");

                // Validaciones básicas de campos vacíos (aunque PHP también lo hace)
                const usuario = document.getElementById('recuperar_usuario').value.trim();
                const pregunta = document.getElementById('recuperar_pregunta_recuperacion').value.trim();
                const respuesta = document.getElementById('recuperar_respuesta_recuperacion').value.trim();

                if (!usuario || !pregunta || !respuesta) {
                    resultado.innerText = '❌ Por favor, completa todos los campos.';
                    resultado.style.color = 'red';
                    return;
                }

                // 1. Mostrar mensaje de "Cargando..."
                resultado.innerText = 'Cargando...';
                resultado.style.color = 'gray';

                // 2. Enviar datos a recovery.php
                fetch("recovery.php", {
                        method: "POST",
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        // 3. Mostrar el mensaje del servidor
                        resultado.innerText = data.mensaje;

                        if (data.success) {
                            resultado.style.color = 'lightgreen';

                            // Opcional: limpiar los campos
                            form.reset();
                            document.getElementById("recuperar_respuesta_recuperacion").style.display = "none";

                            // Redirigir al inicio de sesión después de un pequeño retraso para ver la contraseña
                            setTimeout(() => {
                                const recuperar_cuenta_div = document.getElementById('recuperar_cuenta');
                                const inicio_sesion_div = document.getElementById('inicio_sesion');

                                // Muestra la página de inicio de sesión
                                mostrarPagina(inicio_sesion_div);
                                resultado.innerText = ''; // Limpia el mensaje de resultado
                            }, 5000); // 5 segundos para que el usuario anote la contraseña

                        } else {
                            resultado.style.color = 'red';
                        }
                    })
                    .catch(error => {
                        resultado.innerText = "❌ Error al conectar con el servidor.";
                        resultado.style.color = 'red';
                        console.error("Error de Fetch:", error);
                    });
            }
            </script>
        </div>

        <div id="crear_usuario" class="page-content">
            <h3>Crear Nuevo Usuario</h3>

            <div style="display: flex; flex-direction: row">
                <form action="crear_usuario.php" method="post" id="form_crear_usuario" onsubmit="crearUsuario(event)"> <label style="font-size: 20px" for="nuevo_usuario">Nuevo usuario:</label>
                    <br>
                    <input style="font-size: 20px" type="text" id="nuevo_usuario" name="nuevo_usuario" required />
                    <br>
                    <br>

                    <label style="font-size: 20px" for="nueva_contrasena">Contraseña:</label>
                    <br>
                    <input style="font-size: 20px" type="password" id="nueva_contrasena" name="nueva_contrasena" required />
                    <br>
                    <br>

                    <label style="font-size: 20px" for="confirmar_contrasena">Confirmar contraseña:</label>
                    <br>
                    <input style="font-size: 20px" type="password" id="confirmar_contrasena" name="confirmar_contrasena" required />
                    <br>
                    <br>

                    <label style="font-size: 20px" for="crear_pregunta_recuperacion">Pregunta de recuperación:</label>
                    <br>
                    <select id="crear_pregunta_recuperacion" class="option_slider" style="font-size: 20px" name="crear_pregunta_recuperacion" required>
                        <option value="">-- Selecciona una pregunta --</option>
                        <option value="primer_empleo">¿Cual fue tu primer empleo?</option>
                        <option value="nombre_mascota">¿Cual es el nombre de tu mascota?</option>
                        <option value="platillo_favorito">¿Cual es tu platillo favorito?</option>
                        <option value="profesor_favorito">¿Cual es el nombre de tu profesor favorito?</option>
                        <option value="hospital_nacimiento">¿En que hospital naciste?</option>
                        <option value="artista_favorito">¿Que musico te gustaba en la adolescencia?</option>
                        <option value="lugar_vacaciones">¿Cual es tu destino de vacaciones favoritos?</option>
                    </select>
                    <br>
                    <textarea id="crear_respuesta_recuperacion" name="crear_respuesta_recuperacion" style="font-size: 20px; display: none" placeholder="Escribe tu respuesta aquí..."></textarea>
                    <br>
                    <br>
                    <button style="background: rgb(110, 230, 110); padding: 4px 16px; font-family: sans-serif; font-size: 20px; border: 1px" type="submit">Crear</button>
                </form>

                <img src="https://cdn-icons-png.flaticon.com/512/153/153643.png" style="width: 128px; height: 128px; border: none; margin-top: 50px;">
            </div>

            <br>
            <button style="background: rgb(192, 192, 192); padding: 4px 16px; font-family: sans-serif; font-size: 20px; border: 1px" onclick="mostrarPagina(principal)">Volver al Menu</button>

            <p id="resultado_crear" style="font-size: 20px"></p> <?php echo $mensaje; ?></p>

            <script>
            // 1. Lógica para mostrar/ocultar el campo de respuesta de recuperación
            document.addEventListener("DOMContentLoaded", () => {
                const crear_select = document.getElementById("crear_pregunta_recuperacion");
                const crear_textarea = document.getElementById("crear_respuesta_recuperacion");

                // La textarea debe estar oculta al inicio
                if (crear_textarea) crear_textarea.style.display = "none";

                if (crear_select) {
                    crear_select.addEventListener("change", () => {
                        if (crear_select.value) {
                            crear_textarea.style.display = "block"; // Mostrar si hay selección
                        } else {
                            crear_textarea.style.display = "none"; // Ocultar si vuelve a "-- Selecciona una pregunta --"
                        }
                    });
                }
            });

            // 2. Función de envío del formulario (corregida previamente para usar AJAX/JSON)
            function crearUsuario(event) {
                event.preventDefault();

                // 🔹 Obtener valores y referencias
                const nuevo_usuario = document.getElementById("nuevo_usuario").value.trim();
                const nueva_contrasena = document.getElementById("nueva_contrasena").value.trim();
                const confirmar_contrasena = document.getElementById("confirmar_contrasena").value.trim();
                const pregunta = document.getElementById("crear_pregunta_recuperacion").value.trim();
                const respuesta = document.getElementById("crear_respuesta_recuperacion").value.trim();
                const resultado = document.getElementById("resultado_crear");

                // 🔹 Validaciones
                if (!nuevo_usuario || !nueva_contrasena || !confirmar_contrasena || !pregunta || !respuesta) {
                    resultado.innerText = "❌ Por favor, completa todos los campos.";
                    resultado.style.color = 'red';
                    return;
                }

                if (nueva_contrasena !== confirmar_contrasena) {
                    resultado.innerText = "❌ Las contraseñas no coinciden.";
                    resultado.style.color = 'red';
                    return;
                }

                // 🔹 Crear objeto FormData para enviar al backend PHP
                const formData = new FormData(document.getElementById("form_crear_usuario"));

                // 🔹 Enviar los datos al servidor y esperar JSON
                fetch("crear_usuario.php", {
                        method: "POST",
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        resultado.innerText = data.mensaje;
                        if (data.success) {
                            resultado.style.color = 'lightgreen';
                            // Limpiar los campos si el usuario se crea correctamente
                            document.getElementById("form_crear_usuario").reset();
                            document.getElementById("crear_respuesta_recuperacion").style.display = "none";
                        } else {
                            resultado.style.color = 'red';
                        }
                    })
                    .catch(error => {
                        resultado.innerText = "❌ Error en la conexión con el servidor.";
                        resultado.style.color = 'red';
                        console.error("Error de Fetch:", error);
                    });
            }
            </script>

        </div>


        <div id="catalogo" class="page-content">
            <h1>Catalogo</h1>

            <form id="form_agregar_producto" class="form-agregar-producto botones_catalogo" onsubmit="submitNuevoProducto(event)">
                <h3 style="margin: 0; text-align: center;">Añadir Nuevo Producto</h3>
                <input type="text" id="nuevo_nombre_prod" name="nombre_prod" placeholder="Nombre del producto" required>
                <input type="text" id="nueva_presentacion" name="presentacion" placeholder="Presentación (Ej: 50 Piezas de 50mg)" required>
                <input type="text" id="nueva_imagen_url" name="imagen_url" placeholder="URL de la imagen (opcional)">
                <button type="submit">Guardar Producto</button>
                <p id="catalogo_mensaje_error"></p>
            </form>

            <div id="catalogo-lista" style="display: flex; flex-wrap: wrap; justify-content: flex-start; gap: 20px">
                </div>

            <br>
            <button style="background: rgb(192, 192, 192); padding: 4px 16px; font-family: sans-serif; font-size: 20px; border: 1px" onclick=" mostrarPagina(aspecto_de_la_pagina);
            mostrarPagina(principal);">Volver al Menu</button>
            
            </div>
        <div id="agenda" class="page-content">
            <h1>Agenda</h1>
            <table id="tabla_agenda">
                <thead>
                    <tr>
                        <th class="hour-col">Hora</th>
                        <th>Lunes</th>
                        <th>Martes</th>
                        <th>Miércoles</th>
                        <th>Jueves</th>
                        <th>Viernes</th>
                        <th>Sábado</th>
                        <th>Domingo</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="hour-col">08:00 - 09:00</td>
                        <td onclick="verDetallesCelda(0,1)"></td>
                        <td onclick="verDetallesCelda(0,2)"></td>
                        <td onclick="verDetallesCelda(0,3)"></td>
                        <td onclick="verDetallesCelda(0,4)"></td>
                        <td onclick="verDetallesCelda(0,5)"></td>
                        <td onclick="verDetallesCelda(0,6)"></td>
                        <td onclick="verDetallesCelda(0,7)"></td>
                    </tr>
                    <tr>
                        <td class="hour-col">09:00 - 10:00</td>
                        <td onclick="verDetallesCelda(1,1)"></td>
                        <td onclick="verDetallesCelda(1,2)"></td>
                        <td onclick="verDetallesCelda(1,3)"></td>
                        <td onclick="verDetallesCelda(1,4)"></td>
                        <td onclick="verDetallesCelda(1,5)"></td>
                        <td onclick="verDetallesCelda(1,6)"></td>
                        <td onclick="verDetallesCelda(1,7)"></td>
                    </tr>
                    <tr>
                        <td class=" hour-col">10:00 - 11:00</td>
                        <td onclick="verDetallesCelda(2,1)"></td>
                        <td onclick="verDetallesCelda(2,2)"></td>
                        <td onclick="verDetallesCelda(2,3)"></td>
                        <td onclick="verDetallesCelda(2,4)"></td>
                        <td onclick="verDetallesCelda(2,5)"></td>
                        <td onclick="verDetallesCelda(2,6)"></td>
                        <td onclick="verDetallesCelda(2,7)"></td>
                    </tr>
                    <tr>
                        <td class="hour-col">11:00 - 12:00</td>
                        <td onclick="verDetallesCelda(3,1)"></td>
                        <td onclick="verDetallesCelda(3,2)"></td>
                        <td onclick="verDetallesCelda(3,3)"></td>
                        <td onclick="verDetallesCelda(3,4)"></td>
                        <td onclick="verDetallesCelda(3,5)"></td>
                        <td onclick="verDetallesCelda(3,6)"></td>
                        <td onclick="verDetallesCelda(3,7)"></td>
                    </tr>
                    <tr>
                        <td class="hour-col">12:00 - 13:00</td>
                        <td onclick="verDetallesCelda(4,1)"></td>
                        <td onclick="verDetallesCelda(4,2)"></td>
                        <td onclick="verDetallesCelda(4,3)"></td>
                        <td onclick="verDetallesCelda(4,4)"></td>
                        <td onclick="verDetallesCelda(4,5)"></td>
                        <td onclick="verDetallesCelda(4,6)"></td>
                        <td onclick="verDetallesCelda(4,7)"></td>
                    </tr>
                    <tr>
                        <td class="hour-col">13:00 - 14:00</td>
                        <td onclick="verDetallesCelda(5,1)"></td>
                        <td onclick="verDetallesCelda(5,2)"></td>
                        <td onclick="verDetallesCelda(5,3)"></td>
                        <td onclick="verDetallesCelda(5,4)"></td>
                        <td onclick="verDetallesCelda(5,5)"></td>
                        <td onclick="verDetallesCelda(5,6)"></td>
                        <td onclick="verDetallesCelda(5,7)"></td>
                    </tr>
                    <tr>
                        <td class="hour-col">14:00 - 15:00</td>
                        <td onclick="verDetallesCelda(6,1)"></td>
                        <td onclick="verDetallesCelda(6,2)"></td>
                        <td onclick="verDetallesCelda(6,3)"></td>
                        <td onclick="verDetallesCelda(6,4)"></td>
                        <td onclick="verDetallesCelda(6,5)"></td>
                        <td onclick="verDetallesCelda(6,6)"></td>
                        <td onclick="verDetallesCelda(6,7)"></td>
                    </tr>
                    <tr>
                        <td class="hour-col">15:00 - 16:00</td>
                        <td onclick="verDetallesCelda(7,1)"></td>
                        <td onclick="verDetallesCelda(7,2)"></td>
                        <td onclick="verDetallesCelda(7,3)"></td>
                        <td onclick="verDetallesCelda(7,4)"></td>
                        <td onclick="verDetallesCelda(7,5)"></td>
                        <td onclick="verDetallesCelda(7,6)"></td>
                        <td onclick="verDetallesCelda(7,7)"></td>
                    </tr>
                    <tr>
                        <td class="hour-col">16:00 - 17:00</td>
                        <td onclick="verDetallesCelda(8,1)"></td>
                        <td onclick="verDetallesCelda(8,2)"></td>
                        <td onclick="verDetallesCelda(8,3)"></td>
                        <td onclick="verDetallesCelda(8,4)"></td>
                        <td onclick="verDetallesCelda(8,5)"></td>
                        <td onclick="verDetallesCelda(8,6)"></td>
                        <td onclick="verDetallesCelda(8,7)"></td>
                    </tr>
                    <tr>
                        <td class="hour-col">17:00 - 18:00</td>
                        <td onclick="verDetallesCelda(9,1)"></td>
                        <td onclick="verDetallesCelda(9,2)"></td>
                        <td onclick="verDetallesCelda(9,3)"></td>
                        <td onclick="verDetallesCelda(9,4)"></td>
                        <td onclick="verDetallesCelda(9,5)"></td>
                        <td onclick="verDetallesCelda(9,6)"></td>
                        <td onclick="verDetallesCelda(9,7)"></td>
                    </tr>
                    <tr>
                        <td class="hour-col">18:00 - 19:00</td>
                        <td onclick="verDetallesCelda(10,1)"></td>
                        <td onclick="verDetallesCelda(10,2)"></td>
                        <td onclick="verDetallesCelda(10,3)"></td>
                        <td onclick="verDetallesCelda(10,4)"></td>
                        <td onclick="verDetallesCelda(10,5)"></td>
                        <td onclick="verDetallesCelda(10,6)"></td>
                        <td onclick="verDetallesCelda(10,7)"></td>
                    </tr>
                    <tr>
                        <td class="hour-col">19:00 - 20:00</td>
                        <td onclick="verDetallesCelda(11,1)"></td>
                        <td onclick="verDetallesCelda(11,2)"></td>
                        <td onclick="verDetallesCelda(11,3)"></td>
                        <td onclick="verDetallesCelda(11,4)"></td>
                        <td onclick="verDetallesCelda(11,5)"></td>
                        <td onclick="verDetallesCelda(11,6)"></td>
                        <td onclick="verDetallesCelda(11,7)"></td>
                    </tr>
                </tbody>
            </table>

            <br>
            <div style="display: flex; flex-direction: column; gap: 10px; align-items: flex-start">

                <button id="agenda_boton_agendar_cita" style="background: rgb(110, 230, 110); padding: 4px 16px; font-family: sans-serif; font-size: 20px; border: 1px" onclick="mostrarPagina(aspecto_de_la_pagina); mostrarPagina(agendar_cita)">Agendar Cita</button>
                <button id="agenda_boton_volver_menu" style="background: rgb(192, 192, 192); padding: 4px 16px; font-family: sans-serif; font-size: 20px; border: 1px" onclick="mostrarPagina(aspecto_de_la_pagina); mostrarPagina(principal); document.getElementById('alerta_agendar_cita').innerText = ''">Volver al Menu</button>
            </div>

        </div>

        <div id="agendar_cita" class="page-content">
            <h2>Agendar cita</h2>


            <form onsubmit="agendarCita(event)">
                <select id="dia" class="option_slider" style="font-size: 20px;" name="dia">
                    <option value="">-- Elige un dia --</option>
                    <option value="1">Lunes</option>
                    <option value="2">Martes</option>
                    <option value="3">Miércoles</option>
                    <option value="4">Jueves</option>
                    <option value="5">Viernes</option>
                    <option value="6">Sábado</option>
                    <option value="7">Domingo</option>
                </select>
                <br>
                <br>

                <select id="hora" class="option_slider" style="font-size: 20px;" name="hora">
                    <option value="">-- Elige la hora --</option>
                    <option value="0">08:00 - 09:00</option>
                    <option value="1">09:00 - 10:00</option>
                    <option value="2">10:00 - 11:00</option>
                    <option value="3">11:00 - 12:00</option>
                    <option value="4">12:00 - 13:00</option>
                    <option value="5">13:00 - 14:00</option>
                    <option value="6">14:00 - 15:00</option>
                    <option value="7">15:00 - 16:00</option>
                    <option value="8">16:00 - 17:00</option>
                    <option value="9">17:00 - 18:00</option>
                    <option value="10">18:00 - 19:00</option>
                    <option value="11">19:00 - 20:00</option>
                </select>
                <br>
                <br>

                <label style="font-size: 20px;" for="especie">Especie:</label>
                <br>
                <input style="font-size: 20px;" type="text" id="especie" name="especie" />
                <br>
                <br>
                <label style="font-size: 20px;" for="raza">Raza:</label>
                <br>
                <input style="font-size: 20px;" type="text" id="raza" name="raza" />
                <br>
                <br>
                <label style="font-size: 20px;" for="edad">Edad:</label>
                <br>
                <input style="font-size: 20px;" type="text" id="edad" name="edad" />
                <br>
                <br>
                <label style="font-size: 20px;" for="peso">Peso:</label>
                <br>
                <input style="font-size: 20px;" type="text" id="peso" name="peso" />
                <br>
                <br>

                <select id="sexo" style="font-size: 20px;" name="sexo">
                    <option value>-- Sexo --</option>
                    <option value="Macho">Macho</option>
                    <option value="Hembra">Hembra</option>
                </select>

                <br>
                <br>
                <button style="background: rgb(110, 230, 110); padding: 4px 16px; font-family: sans-serif; font-size: 20px; border: 1px" type="submit">Agregar</button>
            </form>
            <br>
            <button style="background: rgb(192, 192, 192); padding: 4px 16px; font-family: sans-serif; font-size: 20px; border: 1px" onclick="cerrarPagina(aspecto_de_la_pagina); mostrarPagina(agenda); mostrar('agenda_boton_agendar_cita'); mostrar('agenda_boton_volver_menu')">Cancelar</button>
            <br>
            <br>
            <p id="alerta_agendar_cita"></p>
        </div>

        <div id="modalDetalles" style="
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #555;
            border: 2px solid #333;
            padding: 20px;
            z-index: 1000;
            width: 300px;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
        ">
            <div id="contenidoDetalles"></div>
            <button onclick="cerrarModalDetalles()" style="margin-top: 10px;">Volver</button>
            <button onclick="eliminarCita()" style="margin-top: 10px;">Eliminar</button>
        </div>

        <div id="fondoModal" style="
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
            z-index: 900;
        "></div>

        <p id="alerta_agendar_cita"></p>
        </div>

        <script>
        // ... (Todas las variables globales originales: temp, temp_contrasena, etc.) ...
        let temp = ''
        let temp_contrasena = ''
        let pregunta_recuperacion = ''
        let vet_usuario = 'veterinario'
        let vet_contrasena = '1234'
        
        celda = null

        // ... (Funciones modoOscuro, modoClaro) ...
        function modoOscuro() {
            document.body.style.backgroundColor = '#333'
            document.body.style.color = '#fff'
            modalDetalles.style.backgroundColor = '#555'

            // Aplicar filtro de inversión (hacer íconos blancos)
            document.querySelectorAll('.menu-principal-icon').forEach(icon => {
                icon.style.filter = 'invert(100%)';
            });
            document.querySelectorAll('.form-agregar-producto').forEach(form => {
                 form.style.backgroundColor = '#444';
                 form.style.color = '#fff';
            });
            document.querySelectorAll('.form-agregar-producto input').forEach(input => {
                 input.style.backgroundColor = '#555';
                 input.style.color = '#fff';
                 input.style.border = '1px solid #666';
            });
            document.querySelectorAll('.producto-card').forEach(card => {
                 card.style.backgroundColor = '#3e3e3e';
                 card.style.border = '1px solid #555';
            });


            // Asegurarse de que los elementos existen antes de cambiarles el estilo
            if (document.getElementById('menu_boton_inicio_sesion')) document.getElementById('menu_boton_inicio_sesion').style.color = '#fff'
            if (document.getElementById('menu_boton_cerrar_sesion')) document.getElementById('menu_boton_cerrar_sesion').style.color = '#fff'
            if (document.getElementById('menu_boton_crear_usuario')) document.getElementById('menu_boton_crear_usuario').style.color = '#fff'
            if (document.getElementById('menu_boton_catalogo')) document.getElementById('menu_boton_catalogo').style.color = '#fff'
            if (document.getElementById('menu_boton_agenda')) document.getElementById('menu_boton_agenda').style.color = '#fff'

            ocultar('menu_boton_modo_oscuro')
            mostrar('menu_boton_modo_claro')
        }

        function modoClaro() {
            document.body.style.backgroundColor = '#fff'
            document.body.style.color = '#000'
            modalDetalles.style.backgroundColor = '#fff'

            // Eliminar filtro de inversión (dejar íconos en su color original, negro)
            document.querySelectorAll('.menu-principal-icon').forEach(icon => {
                icon.style.filter = 'invert(0%)'; /* O simplemente '' para removerlo */
            });
            document.querySelectorAll('.form-agregar-producto').forEach(form => {
                 form.style.backgroundColor = '#eee';
                 form.style.color = '#000';
            });
             document.querySelectorAll('.form-agregar-producto input').forEach(input => {
                 input.style.backgroundColor = '#fff';
                 input.style.color = '#000';
                 input.style.border = '1px solid #ccc';
            });
             document.querySelectorAll('.producto-card').forEach(card => {
                 card.style.backgroundColor = '#f4f4f4';
                 card.style.border = '1px solid #ddd';
            });


            // Asegurarse de que los elementos existen antes de cambiarles el estilo
            if (document.getElementById('menu_boton_inicio_sesion')) document.getElementById('menu_boton_inicio_sesion').style.color = '#000'
            if (document.getElementById('menu_boton_cerrar_sesion')) document.getElementById('menu_boton_cerrar_sesion').style.color = '#000'
            if (document.getElementById('menu_boton_crear_usuario')) document.getElementById('menu_boton_crear_usuario').style.color = '#000'
            if (document.getElementById('menu_boton_catalogo')) document.getElementById('menu_boton_catalogo').style.color = '#000'
            if (document.getElementById('menu_boton_agenda')) document.getElementById('menu_boton_agenda').style.color = '#000'

            ocultar('menu_boton_modo_claro')
            mostrar('menu_boton_modo_oscuro')
        }

        // ... (Las funciones auxiliares: ocultar, mostrar, ocultarClase, mostrarClase, cambiarColor, quitarColor) ...
        function ocultar(id) {
            const el = document.getElementById(id);
            if (el) { // Añadir verificación de existencia
                el.disabled = true;
                el.style.display = 'none';
            }
        }
        function mostrar(id) {
            const el = document.getElementById(id);
            if (el) { // Añadir verificación de existencia
                el.disabled = false;
                // MODIFICACIÓN: Tus botones de menú son 'flex'
                if (el.classList.contains('menu-principal-button')) {
                    el.style.display = 'flex';
                } else if (el.classList.contains('page-content')) {
                     el.style.display = 'flex'; // Tus páginas también usan flex
                } else {
                     el.style.display = 'block'; // Por defecto
                }
            }
        }
        function ocultarClase(clase) {
            const elementos = document.querySelectorAll('.' + clase); 
            elementos.forEach(el => {
                el.disabled = true;
                el.style.display = 'none';
            });
        }
        function mostrarClase(clase) {
            const elementos = document.querySelectorAll('.' + clase); 
            elementos.forEach(el => {
                el.disabled = false;
                // MODIFICACIÓN: Asumimos que los botones de catálogo usan 'flex' o 'block'
                // Si son 'inline' o 'inline-block', ajusta esto.
                // Basado en 'form-agregar-producto', 'flex' es correcto.
                el.style.display = 'flex'; 
            });
        }
        function cambiarColor(elemento, color) {
            elemento.style.backgroundColor = color
        }
        function quitarColor(elemento) {
            elemento.style.backgroundColor = ''
        }

        // ... (Funciones mostrarPagina, cerrarPagina) ...
        function mostrarPagina(abrir) {
            const todasLasPaginas = [
                document.getElementById('principal'),
                document.getElementById('inicio_sesion'),
                document.getElementById('recuperar_cuenta'),
                document.getElementById('crear_usuario'),
                document.getElementById('catalogo'),
                document.getElementById('agenda'),
                document.getElementById('agendar_cita') 
            ].filter(e => e !== null); 

            todasLasPaginas.forEach(p => {
                if (p !== abrir) {
                    p.style.display = 'none';
                    p.classList.remove('active');
                }
            });

            if (abrir) {
                abrir.style.display = 'flex'; // Usamos 'flex' para las páginas
                abrir.classList.add('active');
            }
        }
        function cerrarPagina(elemento) {
            elemento.style.display = 'none'
        }


        // ===================================================
        // ⬇️ FUNCIONES PARA EL CATÁLOGO DINÁMICO ⬇️
        // ===================================================

        /**
         * Carga los productos desde la BD y los muestra en el HTML.
         */
        async function cargarCatalogo() {
            const listaDiv = document.getElementById('catalogo-lista');
            listaDiv.innerHTML = '<p>Cargando productos...</p>'; // Mensaje de carga

            try {
                const response = await fetch('get_catalogo.php');
                const productos = await response.json();

                listaDiv.innerHTML = ''; // Limpiar "Cargando..."

                if (productos.length === 0) {
                    listaDiv.innerHTML = '<p>No hay productos en el catálogo. Agrega uno nuevo (si eres veterinario).</p>';
                    return;
                }

                productos.forEach(prod => {
                    const colorDisp = prod.disponibilidad === 'Disponible' ? '#0f0' : '#f00';
                    const textoBotonDisp = prod.disponibilidad === 'Disponible' ? 'Marcar como Agotado' : 'Marcar como Disponible';
                    
                    // Imagen por defecto si no hay URL
                    const imagenSrc = prod.Imagen || 'https://via.placeholder.com/200x200.png?text=Sin+Imagen';

                    const productoHTML = `
                        <div class="producto-card" id="prod-${prod.id_producto}">
                            <a>
                                <img src="${imagenSrc}" alt="${prod.nombre_prod}" />
                            </a>
                            <div class="producto-detalles">
                                <p class="producto-nombre">${prod.nombre_prod}</p>
                                <p class="producto-presentacion">${prod.presentacion}</p>
                                <p class="producto-disponibilidad" id="disp-${prod.id_producto}" style="color: ${colorDisp}">${prod.disponibilidad}</p>
                                
                                <div class="producto-botones botones_catalogo">
                                    <button class="btn-disponibilidad" onclick="toggleDisponibilidad(this, ${prod.id_producto}, '${prod.disponibilidad}')">${textoBotonDisp}</button>
                                    <button class="btn-eliminar" onclick="eliminarProducto(${prod.id_producto})">Eliminar</button>
                                </div>
                            </div>
                        </div>
                    `;
                    listaDiv.innerHTML += productoHTML;
                });
                
                // Después de añadir el HTML, nos aseguramos de que los botones
                // del catálogo (que acabamos de crear) se muestren si es vet.
                if (veterinario) {
                    mostrarClase('botones_catalogo');
                }

            } catch (error) {
                console.error("Error al cargar catálogo:", error);
                listaDiv.innerHTML = '<p style="color: red;">❌ Error al cargar productos. Intenta de nuevo.</p>';
            }
        }

        /**
         * Maneja el envío del formulario para agregar un nuevo producto.
         */
        async function submitNuevoProducto(event) {
            event.preventDefault();
            const form = document.getElementById('form_agregar_producto');
            const formData = new FormData(form);
            const mensajeError = document.getElementById('catalogo_mensaje_error');

            mensajeError.innerText = 'Guardando...';

            try {
                const response = await fetch('add_producto.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.success) {
                    mensajeError.innerText = '';
                    form.reset(); // Limpiar el formulario
                    cargarCatalogo(); // Recargar la lista de productos
                } else {
                    mensajeError.innerText = data.mensaje;
                }
            } catch (error) {
                console.error("Error al agregar producto:", error);
                mensajeError.innerText = '❌ Error de conexión al guardar.';
            }
        }

        /**
         * Cambia la disponibilidad de un producto (Disponible / No Disponible).
         */
        async function toggleDisponibilidad(button, id_producto, estado_actual) {
            const nuevo_estado = (estado_actual === 'Disponible') ? 'No Disponible' : 'Disponible';
            
            try {
                const response = await fetch('update_disponibilidad.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        id_producto: id_producto,
                        nuevo_estado: nuevo_estado
                    })
                });
                const data = await response.json();

                if (data.success) {
                    // Actualizar el DOM sin recargar todo
                    const pDisp = document.getElementById(`disp-${id_producto}`);
                    if (nuevo_estado === 'Disponible') {
                        pDisp.innerText = 'Disponible';
                        pDisp.style.color = '#0f0';
                        button.innerText = 'Marcar como Agotado';
                    } else {
                        pDisp.innerText = 'No Disponible';
                        pDisp.style.color = '#f00';
                        button.innerText = 'Marcar como Disponible';
                    }
                    // Actualizar el atributo onclick del botón
                    button.setAttribute('onclick', `toggleDisponibilidad(this, ${id_producto}, '${nuevo_estado}')`);
                } else {
                    alert('Error al actualizar: ' + data.mensaje);
                }
            } catch (error) {
                console.error("Error al cambiar disponibilidad:", error);
                alert('❌ Error de conexión al actualizar.');
            }
        }

        /**
         * Elimina un producto de la base de datos.
         */
        async function eliminarProducto(id_producto) {
            if (!confirm('¿Estás seguro de que quieres eliminar este producto? Esta acción no se puede deshacer.')) {
                return;
            }

            try {
                const response = await fetch('delete_producto.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id_producto: id_producto })
                });
                const data = await response.json();

                if (data.success) {
                    // Eliminar el producto del DOM
                    document.getElementById(`prod-${id_producto}`).remove();
                } else {
                    alert('Error al eliminar: ' + data.mensaje);
                }
            } catch (error) {
                console.error("Error al eliminar producto:", error);
                alert('❌ Error de conexión al eliminar.');
            }
        }


        // ... (Las Funciones de Agenda: agendarCita, verDetallesCelda, cerrarModalDetalles, eliminarCita) ...
        function agendarCita(event) {
            event.preventDefault();

            // 1. Verificar sesión
            if (!id_usuario_sesion && !veterinario) {
                alert("Debes iniciar sesión para agendar.");
                return;
            }

            const form = event.target; // El formulario
            const formData = new FormData(form);
            const alerta = document.getElementById('alerta_agendar_cita');

            alerta.innerText = "Guardando cita...";

            // 2. Enviar a PHP mediante AJAX
            fetch('agendar_cita.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // 3. Éxito: Actualizar interfaz y limpiar
                    alerta.innerText = data.mensaje;
                    alerta.style.color = 'lightgreen';
                    
                    // Recargar la visualización de la agenda
                    cargarAgenda(); 

                    // Volver a la tabla después de 1 segundo
                    setTimeout(() => {
                        cerrarPagina(document.getElementById('agendar_cita'));
                        mostrarPagina(document.getElementById('agenda'));
                        mostrar('agenda_boton_agendar_cita');
                        mostrar('agenda_boton_volver_menu');
                        form.reset(); // Limpiar formulario
                        alerta.innerText = '';
                    }, 1000);

                } else {
                    // Error del servidor (ej: hora ocupada)
                    alerta.innerText = data.mensaje;
                    alerta.style.color = 'red';
                }
            })
            .catch(error => {
                console.error("Error:", error);
                alerta.innerText = "❌ Error de conexión.";
            });
        }

        function cargarAgenda() {
            fetch('get_citas.php')
                .then(response => response.json())
                .then(citas => {
                    const tabla = document.querySelector('#tabla_agenda');
                    
                    // 1. Limpiar TODA la tabla primero (para no duplicar)
                    for (let i = 0; i < 12; i++) {
                        for (let j = 1; j < 8; j++) {
                            let celda = tabla.tBodies[0].rows[i].cells[j];
                            celda.innerHTML = '';
                            celda.style.backgroundColor = ''; // Quitar color
                            delete celda.dataset.todos;
                            delete celda.dataset.idCita; // Limpiar ID viejo
                        }
                    }

                    // 2. Pintar las citas traídas de la BD
                    citas.forEach(cita => {
                        let fila = cita.hora_index; // Asegúrate que get_citas devuelve esto (encaragado del Frontend)
                        let col = cita.dia_index;

                        if (fila !== undefined && col !== undefined) {
                            let celda = tabla.tBodies[0].rows[fila].cells[col];
                            
                            // GUARDAR DATOS CRÍTICOS EN LA CELDA
                            // Importante: Guardamos id_cita para poder borrarla luego
                            celda.dataset.idCita = cita.id_cita; 
                            
                            celda.dataset.todos = [
                                cita.especie, cita.raza, cita.edad, cita.peso, cita.sexo, cita.id_usuario
                            ].join('\n');
                            
                            // LÓGICA DE COLORES CORREGIDA
                            let esMia = (parseInt(cita.id_usuario) === id_usuario_sesion);
                            
                            if (veterinario) {
                                // El veterinario ve todo verde y con nombre
                                celda.textContent = cita.especie + " (" + cita.username + ")";
                                cambiarColor(celda, '#0a0'); // Verde
                            } else if (esMia) {
                                // El dueño ve su cita verde
                                celda.textContent = cita.especie;
                                cambiarColor(celda, '#0a0'); // Verde
                            } else {
                                // Los demás ven rojo y "Reservado"
                                celda.textContent = "Reservado";
                                cambiarColor(celda, '#d00'); // Rojo
                            }
                        }
                    });
                })
                .catch(err => console.error("Error cargando agenda:", err));
        }

        function verDetallesCelda(hora, dia) {
            const tabla = document.querySelector('#tabla_agenda');

            celda = tabla.tBodies[0].rows[hora].cells[dia];

            if (!celda.dataset.todos) {
                alert("No hay detalles en esta celda.");
                return;
            }

            const todos = celda.dataset.todos.split("\n");
            const [especie, raza, edad, peso, sexo, idUsuarioCreador] = todos;

            if ((parseInt(idUsuarioCreador) !== id_usuario_sesion) && (veterinario === false)) {
                alert("❌ Solo puedes ver los detalles de tus propias citas.");
                return;
            }

            const detalles = `
                <strong>Especie:</strong> ${especie} <br>
                <strong>Raza:</strong> ${raza} <br>
                <strong>Edad:</strong> ${edad} <br>
                <strong>Peso:</strong> ${peso} <br>
                <strong>Sexo:</strong> ${sexo}
            `;

            // Mostrar el modal
            document.getElementById('contenidoDetalles').innerHTML = detalles;
            document.getElementById('modalDetalles').style.display = 'block';
            document.getElementById('fondoModal').style.display = 'block';
        }

        // Función para cerrar modal
        function cerrarModalDetalles() {
            document.getElementById('modalDetalles').style.display = 'none';
            document.getElementById('fondoModal').style.display = 'none';
        }

        function eliminarCita() {
            // 1. Obtener el ID de la cita que guardamos en cargarAgenda
            const idCita = celda.dataset.idCita;

            if (!idCita) {
                alert("Error: No se encontró el ID de la cita.");
                return;
            }

            if (!confirm("¿Seguro que deseas eliminar esta cita?")) {
                return;
            }

            // 2. Enviar petición al servidor
            fetch('delete_cita.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id_cita: idCita })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("✅ Cita eliminada correctamente.");
                    
                    // 3. Cerrar modal y recargar la tabla
                    cerrarModalDetalles();
                    cargarAgenda(); 
                } else {
                    alert("❌ Error: " + data.mensaje);
                }
            })
            .catch(error => {
                console.error("Error:", error);
                alert("Error de conexión al eliminar.");
            });
        }
        </script>
    </body>

</html>
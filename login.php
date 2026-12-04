<?php
// Mensajes de resultado del registro (llegan por la URL)
$mostrar_registro = isset($_GET['reg_ok']) || isset($_GET['reg_error']);

$reg_mensaje = '';
$reg_tipo = '';
if (isset($_GET['reg_ok'])) {
    $reg_tipo = 'success';
    $reg_mensaje = 'Tu cuenta fue creada correctamente. Ya puedes iniciar sesión.';
} elseif (isset($_GET['reg_error'])) {
    $reg_tipo = 'error';
    $codigos = [
        'datos'      => 'Revisa los datos: completa los campos requeridos y usa una contraseña de al menos 6 caracteres.',
        'password'   => 'Las contraseñas no coinciden.',
        'email'      => 'Ese correo ya está registrado.',
        'duplicado'  => 'La matrícula o el número de empleado ya están registrados.',
        'db'         => 'Ocurrió un error al guardar. Inténtalo de nuevo.',
    ];
    $reg_mensaje = $codigos[$_GET['reg_error']] ?? 'Ocurrió un error inesperado.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Residencias ITTLA</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .login-container {
            max-width: 420px;
            margin: 50px auto;
            padding: 2rem;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .btn-submit {
            background: var(--azul-marino);
            color: white;
            border: none;
            width: 100%;
            padding: 1rem;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: bold;
        }
        .error-msg {
            color: red;
            background: #ffe6e6;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 1rem;
            display: none;
        }
        .msg {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        .msg-success { background: #d4edda; color: #155724; }
        .msg-error { background: #ffe6e6; color: #b00020; }
        .panel-link {
            text-align: center;
            margin-top: 1rem;
        }
        .panel-link a {
            color: var(--azul-marino);
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }
        .rol-fields { display: none; }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
    </style>
</head>
<body>
    <header>
        <div class="logos-container">
            <a href="index.php"><img src="assets/docs/ittlalogo.png" alt="ITTLA" class="logo-img" style="height: 40px;"></a>
            <h2 style="border: none; margin: 0;">Portal Residencias</h2>
        </div>
    </header>

    <div class="login-container">
        <!-- Panel: Iniciar sesión -->
        <div id="login-panel" style="<?php echo $mostrar_registro ? 'display:none;' : ''; ?>">
            <h2 style="border: none; text-align: center;">Iniciar Sesión</h2>
            <br>
            <div id="error-box" class="error-msg"></div>
            <form action="php/auth.php" method="POST">
                <div class="form-group">
                    <label for="email">Correo Institucional</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn-submit">Ingresar</button>
            </form>
            <p class="panel-link">
                ¿No tienes cuenta? <a href="#" id="show-registro">Regístrate aquí</a>
            </p>
        </div>

        <!-- Panel: Crear cuenta -->
        <div id="registro-panel" style="<?php echo $mostrar_registro ? '' : 'display:none;'; ?>">
            <h2 style="border: none; text-align: center;">Crear cuenta</h2>
            <br>
            <?php if ($reg_mensaje): ?>
                <div class="msg msg-<?php echo $reg_tipo; ?>"><?php echo $reg_mensaje; ?></div>
            <?php endif; ?>
            <form action="php/registro.php" method="POST" id="registro-form">
                <div class="form-group">
                    <label for="nombre">Nombre completo</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>
                <div class="form-group">
                    <label for="reg-email">Correo Institucional</label>
                    <input type="email" id="reg-email" name="email" required>
                </div>
                <div class="grid-2">
                    <div class="form-group">
                        <label for="reg-password">Contraseña</label>
                        <input type="password" id="reg-password" name="password" minlength="6" required>
                    </div>
                    <div class="form-group">
                        <label for="confirmar_password">Confirmar contraseña</label>
                        <input type="password" id="confirmar_password" name="confirmar_password" minlength="6" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="rol">Tipo de usuario</label>
                    <select id="rol" name="rol" required>
                        <option value="">Selecciona una opción</option>
                        <option value="alumno">Alumno</option>
                        <option value="docente">Docente</option>
                        <option value="administrativo">Administrativo</option>
                    </select>
                </div>

                <!-- Campos para Alumno -->
                <div id="campos-alumno" class="rol-fields">
                    <div class="grid-2">
                        <div class="form-group">
                            <label for="matricula">Matrícula</label>
                            <input type="text" id="matricula" name="matricula">
                        </div>
                        <div class="form-group">
                            <label for="semestre">Semestre</label>
                            <input type="number" id="semestre" name="semestre" min="1" max="12">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="carrera">Carrera</label>
                        <input type="text" id="carrera" name="carrera" placeholder="Ej. Ingeniería en Sistemas Computacionales">
                    </div>
                    <div class="form-group">
                        <label for="turno">Turno</label>
                        <select id="turno" name="turno">
                            <option value="">Selecciona una opción</option>
                            <option value="matutino">Matutino</option>
                            <option value="vespertino">Vespertino</option>
                        </select>
                    </div>
                </div>

                <!-- Campos para Docente -->
                <div id="campos-docente" class="rol-fields">
                    <div class="form-group">
                        <label for="numero_empleado">Número de empleado</label>
                        <input type="text" id="numero_empleado" name="numero_empleado">
                    </div>
                    <div class="form-group">
                        <label for="area">Área</label>
                        <input type="text" id="area" name="area" placeholder="Ej. Sistemas y Computación">
                    </div>
                </div>

                <button type="submit" class="btn-submit">Registrarme</button>
            </form>
            <p class="panel-link">
                ¿Ya tienes cuenta? <a href="#" id="show-login">Inicia sesión</a>
            </p>
        </div>
    </div>

    <script>
        // Cambiar entre los paneles de inicio de sesión y registro
        const loginPanel = document.getElementById('login-panel');
        const registroPanel = document.getElementById('registro-panel');

        document.getElementById('show-registro').addEventListener('click', function (e) {
            e.preventDefault();
            loginPanel.style.display = 'none';
            registroPanel.style.display = 'block';
        });
        document.getElementById('show-login').addEventListener('click', function (e) {
            e.preventDefault();
            registroPanel.style.display = 'none';
            loginPanel.style.display = 'block';
        });

        // Mostrar/ocultar campos adicionales según el rol seleccionado
        const rolSelect = document.getElementById('rol');
        const camposAlumno = document.getElementById('campos-alumno');
        const camposDocente = document.getElementById('campos-docente');

        function actualizarCamposRol() {
            const rol = rolSelect.value;
            camposAlumno.style.display = (rol === 'alumno') ? 'block' : 'none';
            camposDocente.style.display = (rol === 'docente') ? 'block' : 'none';

            // Solo se exigen los campos del rol elegido
            document.querySelectorAll('#campos-alumno input, #campos-alumno select').forEach(el => el.required = (rol === 'alumno'));
            document.querySelectorAll('#campos-docente input').forEach(el => el.required = (rol === 'docente'));
        }
        rolSelect.addEventListener('change', actualizarCamposRol);
        actualizarCamposRol();

        // Si el usuario intentó iniciar sesión con datos incorrectos
        <?php if (isset($_GET['error'])): ?>
        document.getElementById('error-box').innerText = "Usuario o contraseña incorrectos";
        document.getElementById('error-box').style.display = 'block';
        <?php endif; ?>
    </script>
</body>
</html>

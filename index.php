<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Residencias Profesionales - ITTLA</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="logos-container">
            <img src="assets/docs/seplogo.png" alt="SEP" class="logo-img">
            <img src="assets/docs/tecnmlogo.png" alt="TecNM" class="logo-img">
            <img src="assets/docs/ittlalogo.png" alt="ITTLA" class="logo-img">
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#proceso">Proceso</a></li>
            <li><a href="#planteles">Planteles</a></li>
            <li><a href="#contacto">Contacto</a></li>
            <li><a href="login.php" class="btn-login"><i class="fas fa-user"></i> Iniciar Sesión</a></li>
        </ul>
    </nav>

    <main id="inicio">
        <section class="hero">
            <h1>Residencias Profesionales ITTLA</h1>
            <p>Portal Institucional para la Gestión y Seguimiento de Residencias</p>
            <br>
            <a href="http://www.tlalnepantla.tecnm.mx/" target="_blank" class="card" style="text-decoration: none; color: inherit; padding: 10px 20px;">Portal Oficial TecNM</a>
        </section>

        <section id="proceso">
            <h2>Explicación y Consultas del Proceso</h2>
            <div class="grid-container">
                <div class="card">
                    <h3><i class="fas fa-list-check"></i> Requisitos</h3>
                    <ul>
                        <li>Servicio Social liberado.</li>
                        <li>Actividades complementarias aprobadas.</li>
                        <li>80% de créditos cursados.</li>
                        <li>Sin cursos especiales pendientes.</li>
                        <li>500 horas totales (4 a 6 meses).</li>
                    </ul>
                </div>
                <div class="card">
                    <h3><i class="fas fa-file-arrow-down"></i> Formatos y Descargas</h3>
                    <ul>
                        <li><a href="assets/docs/GuiaUsuarioAlumno.pdf" download>Manual de Usuario del TecNM (Alumno)</a></li>
                    </ul>
                </div>
                <div class="card">
                    <h3><i class="fas fa-route"></i> Proceso General</h3>
                    <p>1. Registro de anteproyecto.<br>2. Asignación de asesores.<br>3. Desarrollo del proyecto.<br>4. Evaluaciones parciales y finales.</p>
                </div>
            </div>
        </section>

        <section id="planteles" style="background-color: var(--gris-claro);">
            <h2>Ubicación de Planteles</h2>
            <div class="grid-container">
                <div class="card">
                    <h3>Campus Central</h3>
                    <p>Av. Instituto Tecnológico s/n, Col. La Comunidad, Tlalnepantla de Baz, Edo. de México.</p>
                    <br>
                    <a href="https://maps.app.goo.gl/3A7fP6K5x8K8G6K87" target="_blank" class="btn-maps" style="color: var(--azul-marino); text-decoration: none; font-weight: bold;"><i class="fas fa-map-marker-alt"></i> Ver en Google Maps</a>
                </div>
                <div class="card">
                    <h3>Campus Oriente</h3>
                    <p>Av. Mario Colín s/n, Col. San José Puente de Vigas, Tlalnepantla de Baz, Edo. de México.</p>
                    <br>
                    <a href="https://maps.app.goo.gl/6K8G6K873A7fP6K5x" target="_blank" class="btn-maps" style="color: var(--azul-marino); text-decoration: none; font-weight: bold;"><i class="fas fa-map-marker-alt"></i> Ver en Google Maps</a>
                </div>
            </div>
        </section>

        <section id="contacto">
            <h2>Contacto</h2>
            <div class="grid-container">
                <div class="card">
                    <h3>Gestión Tecnológica y Vinculación</h3>
                    <p><i class="fas fa-phone"></i> Tel: 55 53 90 02 09 Ext. 226</p>
                    <p><i class="fas fa-envelope"></i> martha.es@tlalnepantla.tecnm.mx</p>
                </div>
                <div class="card">
                    <h3>Redes Sociales</h3>
                    <div style="font-size: 1.5rem; display: flex; gap: 1rem; margin-top: 1rem;">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Chatbot -->
    <div id="chatbot-toggle">
        <i class="fas fa-comments"></i>
    </div>
    <div id="chatbot-container">
        <div id="chatbot-header">
            <span>Asistente ITTLA</span>
            <i class="fas fa-times" id="close-chatbot" style="cursor: pointer;"></i>
        </div>
        <div id="chatbot-messages">
            <div class="bot-msg">¡Hola! Soy tu asistente virtual. ¿En qué puedo ayudarte hoy?</div>
        </div>
        <div id="chatbot-input">
            <input type="text" placeholder="Escribe tu duda aquí...">
            <button id="send-msg"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <footer>
        <div class="footer-content">
            <div>
                <h4>ITTLA</h4>
                <p>Instituto Tecnológico de Tlalnepantla</p>
            </div>
            <div>
                <h4>Enlaces</h4>
                <a href="http://www.tlalnepantla.tecnm.mx/" style="color: white;">Portal Oficial</a><br>
                <a href="#" style="color: white;">Aviso de Privacidad</a>
            </div>
        </div>
        <p>&copy; 2026 Instituto Tecnológico de Tlalnepantla - Todos los derechos reservados</p>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>

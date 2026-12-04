<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'php/config.php';
$rol = $_SESSION['user_rol'];
$nombre = $_SESSION['user_nombre'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Residencias ITTLA</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .dashboard-container {
            display: flex;
            min-height: calc(100vh - 100px);
        }
        .sidebar {
            width: 250px;
            background: var(--azul-marino);
            color: white;
            padding: 2rem 1rem;
        }
        .sidebar ul {
            list-style: none;
            margin-top: 2rem;
        }
        .sidebar ul li {
            margin-bottom: 1rem;
        }
        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.8rem;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .sidebar ul li a:hover, .sidebar ul li a.active {
            background: rgba(255,255,255,0.1);
        }
        .main-content {
            flex: 1;
            padding: 2rem;
            background: var(--gris-claro);
        }
        .user-info {
            background: white;
            padding: 1rem 2rem;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .module-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        @media (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                padding: 1rem;
            }
            .sidebar ul {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-top: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="user-info">
        <div>
            <strong><i class="fas fa-user-circle"></i> <?php echo $nombre; ?></strong> 
            <span class="badge" style="background: var(--dorado-tecnm); color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.8rem;"><?php echo ucfirst($rol); ?></span>
        </div>
        <a href="php/logout.php" style="color: var(--azul-marino); text-decoration: none;"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
    </div>

    <div class="dashboard-container">
        <aside class="sidebar">
            <h3 style="text-align: center;">ITTLA Residencias</h3>
            <ul>
                <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> Inicio</a></li>
                <?php if ($rol === 'alumno'): ?>
                    <li><a href="control_proyecto.php"><i class="fas fa-file-contract"></i> Control de Proyecto</a></li>
                    <li><a href="seguimiento.php"><i class="fas fa-tasks"></i> Mi Seguimiento</a></li>
                <?php endif; ?>
                
                <?php if ($rol === 'docente' || $rol === 'administrativo'): ?>
                    <li><a href="gestion_proyectos.php"><i class="fas fa-folder-open"></i> Gestión de Proyectos</a></li>
                <?php endif; ?>

                <?php if ($rol === 'administrativo'): ?>
                    <li><a href="reportes.php"><i class="fas fa-chart-bar"></i> Generación de Datos</a></li>
                <?php endif; ?>
            </ul>
        </aside>

        <main class="main-content">
            <div class="module-card">
                <h2>Bienvenido al Sistema de Residencias</h2>
                <p>Selecciona una opción del menú lateral para comenzar con tus trámites.</p>
                <hr style="margin: 2rem 0; opacity: 0.2;">
                
                <div class="grid-container">
                    <div class="card">
                        <h3>Estatus Actual</h3>
                        <p>No tienes trámites pendientes en este momento.</p>
                    </div>
                    <div class="card">
                        <h3>Notificaciones</h3>
                        <p><i class="fas fa-info-circle"></i> Recuerda subir tu reporte mensual antes del día 5 de cada mes.</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

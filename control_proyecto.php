<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'alumno') {
    header("Location: dashboard.php");
    exit();
}
require_once 'php/config.php';

$mensaje = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $empresa = $_POST['empresa'];
    $area = $_POST['area'];
    $id_alumno = $_SESSION['user_id'];
    $fecha = date('Y-m-d');

    try {
        $stmt = $pdo->prepare("INSERT INTO proyectos (id_alumno, titulo, empresa, area_empresa, fecha_registro) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$id_alumno, $titulo, $empresa, $area, $fecha]);
        $mensaje = "Proyecto registrado exitosamente.";
    } catch (PDOException $e) {
        $mensaje = "Error al registrar el proyecto: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Proyecto - Residencias ITTLA</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .dashboard-container { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: var(--azul-marino); color: white; padding: 2rem 1rem; }
        .sidebar ul { list-style: none; margin-top: 2rem; }
        .sidebar ul li a { color: white; text-decoration: none; display: flex; align-items: center; gap: 10px; padding: 0.8rem; border-radius: 5px; }
        .sidebar ul li a.active { background: rgba(255,255,255,0.1); }
        .main-content { flex: 1; padding: 2rem; background: var(--gris-claro); }
        .form-card { background: white; padding: 2rem; border-radius: 10px; max-width: 800px; margin: 0 auto; }
        .form-group { margin-bottom: 1.2rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px; }
        .btn-save { background: var(--azul-marino); color: white; border: none; padding: 1rem 2rem; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .alert { padding: 1rem; border-radius: 5px; margin-bottom: 1rem; }
        .alert-success { background: #d4edda; color: #155724; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <h3 style="text-align: center;">ITTLA Residencias</h3>
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Inicio</a></li>
                <li><a href="control_proyecto.php" class="active"><i class="fas fa-file-contract"></i> Control de Proyecto</a></li>
                <li><a href="seguimiento.php"><i class="fas fa-tasks"></i> Mi Seguimiento</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <div class="form-card">
                <h2>Registro de Anteproyecto</h2>
                <p>Completa los datos de tu proyecto de residencias profesionales.</p>
                <br>
                <?php if ($mensaje): ?>
                    <div class="alert alert-success"><?php echo $mensaje; ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="form-group">
                        <label>Título del Proyecto</label>
                        <input type="text" name="titulo" required placeholder="Ej. Sistema de Gestión de Inventarios">
                    </div>
                    <div class="grid-container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label>Empresa o Institución</label>
                            <input type="text" name="empresa" required placeholder="Nombre de la empresa">
                        </div>
                        <div class="form-group">
                            <label>Área de la Empresa</label>
                            <input type="text" name="area" required placeholder="Ej. Departamento de TI">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Breve Descripción</label>
                        <textarea name="descripcion" rows="4" placeholder="Describe los objetivos principales del proyecto"></textarea>
                    </div>
                    <button type="submit" class="btn-save">Registrar Proyecto</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>

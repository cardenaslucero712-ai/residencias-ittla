<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'alumno') {
    header("Location: dashboard.php");
    exit();
}
require_once 'php/config.php';

$id_alumno = $_SESSION['user_id'];
$proyecto = null;
$seguimientos = [];

try {
    $stmt = $pdo->prepare("SELECT * FROM proyectos WHERE id_alumno = ? ORDER BY fecha_registro DESC LIMIT 1");
    $stmt->execute([$id_alumno]);
    $proyecto = $stmt->fetch();

    if ($proyecto) {
        $stmtSeg = $pdo->prepare("SELECT * FROM seguimiento WHERE id_proyecto = ? ORDER BY fecha_actualizacion DESC");
        $stmtSeg->execute([$proyecto['id']]);
        $seguimientos = $stmtSeg->fetchAll();
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento - Residencias ITTLA</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .dashboard-container { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: var(--azul-marino); color: white; padding: 2rem 1rem; }
        .sidebar ul { list-style: none; margin-top: 2rem; }
        .sidebar ul li a { color: white; text-decoration: none; display: flex; align-items: center; gap: 10px; padding: 0.8rem; border-radius: 5px; }
        .sidebar ul li a.active { background: rgba(255,255,255,0.1); }
        .main-content { flex: 1; padding: 2rem; background: var(--gris-claro); }
        .status-card { background: white; padding: 2rem; border-radius: 10px; margin-bottom: 2rem; }
        .progress-bar { background: #eee; border-radius: 20px; height: 20px; margin: 1rem 0; overflow: hidden; }
        .progress-fill { background: var(--azul-marino); height: 100%; transition: width 0.5s; }
        .timeline { border-left: 3px solid var(--azul-marino); padding-left: 20px; margin-left: 10px; }
        .timeline-item { position: relative; margin-bottom: 1.5rem; }
        .timeline-item::before { content: ''; position: absolute; left: -27px; top: 5px; width: 12px; height: 12px; background: var(--azul-marino); border-radius: 50%; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <h3 style="text-align: center;">ITTLA Residencias</h3>
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Inicio</a></li>
                <li><a href="control_proyecto.php"><i class="fas fa-file-contract"></i> Control de Proyecto</a></li>
                <li><a href="seguimiento.php" class="active"><i class="fas fa-tasks"></i> Mi Seguimiento</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <h2>Estatus de mi Residencia</h2>
            <br>
            <?php if ($proyecto): ?>
                <div class="status-card">
                    <h3>Proyecto: <?php echo $proyecto['titulo']; ?></h3>
                    <p><strong>Empresa:</strong> <?php echo $proyecto['empresa']; ?></p>
                    <p><strong>Estatus:</strong> <?php echo ucfirst($proyecto['estatus']); ?></p>
                    
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 25%;"></div>
                    </div>
                    <p>Avance estimado: 25%</p>
                </div>

                <h3>Línea de Tiempo de Avances</h3>
                <div class="timeline">
                    <?php if (empty($seguimientos)): ?>
                        <div class="timeline-item">
                            <strong>Proyecto Registrado</strong>
                            <p>Tu solicitud ha sido recibida y está en espera de revisión. (<?php echo $proyecto['fecha_registro']; ?>)</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($seguimientos as $s): ?>
                            <div class="timeline-item">
                                <strong><?php echo $s['fase']; ?> (<?php echo $s['progreso']; ?>%)</strong>
                                <p><?php echo $s['comentarios']; ?></p>
                                <small><?php echo $s['fecha_actualizacion']; ?></small>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="status-card">
                    <p>Aún no has registrado ningún proyecto. Ve al módulo de <a href="control_proyecto.php">Control de Proyecto</a> para iniciar.</p>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['user_rol'] !== 'docente' && $_SESSION['user_rol'] !== 'administrativo')) {
    header("Location: dashboard.php");
    exit();
}
require_once 'php/config.php';

$proyectos = [];
try {
    $stmt = $pdo->query("SELECT p.*, u.nombre as alumno_nombre FROM proyectos p JOIN usuarios u ON p.id_alumno = u.id ORDER BY p.fecha_registro DESC");
    $proyectos = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Proyectos - Residencias ITTLA</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .dashboard-container { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: var(--azul-marino); color: white; padding: 2rem 1rem; }
        .sidebar ul { list-style: none; margin-top: 2rem; }
        .sidebar ul li a { color: white; text-decoration: none; display: flex; align-items: center; gap: 10px; padding: 0.8rem; border-radius: 5px; }
        .sidebar ul li a.active { background: rgba(255,255,255,0.1); }
        .main-content { flex: 1; padding: 2rem; background: var(--gris-claro); }
        .table-container { background: white; padding: 1.5rem; border-radius: 10px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { text-align: left; padding: 1rem; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; color: var(--azul-marino); }
        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        .status-pendiente { background: #fff3cd; color: #856404; }
        .status-en_proceso { background: #d1ecf1; color: #0c5460; }
        .status-finalizado { background: #d4edda; color: #155724; }
        .btn-action { padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; color: white; }
        .btn-view { background: var(--azul-marino); }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <h3 style="text-align: center;">ITTLA Residencias</h3>
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Inicio</a></li>
                <li><a href="gestion_proyectos.php" class="active"><i class="fas fa-folder-open"></i> Gestión de Proyectos</a></li>
                <?php if ($_SESSION['user_rol'] === 'administrativo'): ?>
                    <li><a href="reportes.php"><i class="fas fa-chart-bar"></i> Generación de Datos</a></li>
                <?php endif; ?>
            </ul>
        </aside>

        <main class="main-content">
            <h2>Gestión de Proyectos de Residencia</h2>
            <br>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Alumno</th>
                            <th>Proyecto</th>
                            <th>Empresa</th>
                            <th>Estatus</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($proyectos)): ?>
                            <tr><td colspan="6" style="text-align: center;">No hay proyectos registrados</td></tr>
                        <?php else: ?>
                            <?php foreach ($proyectos as $p): ?>
                                <tr>
                                    <td><?php echo $p['alumno_nombre']; ?></td>
                                    <td><?php echo $p['titulo']; ?></td>
                                    <td><?php echo $p['empresa']; ?></td>
                                    <td><span class="status-badge status-<?php echo $p['estatus']; ?>"><?php echo ucfirst($p['estatus']); ?></span></td>
                                    <td><?php echo $p['fecha_registro']; ?></td>
                                    <td>
                                        <button class="btn-action btn-view"><i class="fas fa-eye"></i></button>
                                        <button class="btn-action" style="background: #28a745;"><i class="fas fa-check"></i></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>

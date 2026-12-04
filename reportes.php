<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'administrativo') {
    header("Location: dashboard.php");
    exit();
}
require_once 'php/config.php';

// Simulación de exportación
if (isset($_GET['export'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="reporte_residencias_'.date('Y-m-d').'.csv"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Alumno', 'Proyecto', 'Empresa', 'Estatus', 'Fecha Registro']);
    
    try {
        $stmt = $pdo->query("SELECT p.id, u.nombre, p.titulo, p.empresa, p.estatus, p.fecha_registro FROM proyectos p JOIN usuarios u ON p.id_alumno = u.id");
        while ($row = $stmt->fetch()) {
            fputcsv($output, $row);
        }
    } catch (PDOException $e) {}
    fclose($output);
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes - Residencias ITTLA</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .dashboard-container { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: var(--azul-marino); color: white; padding: 2rem 1rem; }
        .sidebar ul { list-style: none; margin-top: 2rem; }
        .sidebar ul li a { color: white; text-decoration: none; display: flex; align-items: center; gap: 10px; padding: 0.8rem; border-radius: 5px; }
        .sidebar ul li a.active { background: rgba(255,255,255,0.1); }
        .main-content { flex: 1; padding: 2rem; background: var(--gris-claro); }
        .report-card { background: white; padding: 2rem; border-radius: 10px; text-align: center; }
        .btn-export { background: #28a745; color: white; border: none; padding: 1rem 2rem; border-radius: 5px; cursor: pointer; font-size: 1.1rem; text-decoration: none; display: inline-block; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <h3 style="text-align: center;">ITTLA Residencias</h3>
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Inicio</a></li>
                <li><a href="gestion_proyectos.php"><i class="fas fa-folder-open"></i> Gestión de Proyectos</a></li>
                <li><a href="reportes.php" class="active"><i class="fas fa-chart-bar"></i> Generación de Datos</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <h2>Generación de Datos y Reportes</h2>
            <br>
            <div class="report-card">
                <i class="fas fa-file-excel" style="font-size: 4rem; color: #28a745; margin-bottom: 1rem;"></i>
                <h3>Exportar Base de Datos de Residencias</h3>
                <p>Descarga un archivo CSV con toda la información de los proyectos registrados hasta la fecha.</p>
                <br>
                <a href="?export=1" class="btn-export"><i class="fas fa-download"></i> Descargar Reporte CSV</a>
            </div>
        </main>
    </div>
</body>
</html>

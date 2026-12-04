<?php
session_start();
require_once 'config.php';

// Solo se acepta POST; cualquier otro método regresa al login
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit();
}

$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmar = $_POST['confirmar_password'] ?? '';
$rol = $_POST['rol'] ?? '';

// Campos específicos por rol
$matricula = trim($_POST['matricula'] ?? '');
$carrera = trim($_POST['carrera'] ?? '');
$semestre = $_POST['semestre'] ?? '';
$turno = $_POST['turno'] ?? '';
$numero_empleado = trim($_POST['numero_empleado'] ?? '');
$area = trim($_POST['area'] ?? '');

$roles_validos = ['alumno', 'docente', 'administrativo'];

// Validaciones básicas
if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6 || !in_array($rol, $roles_validos, true)) {
    header("Location: ../login.php?reg_error=datos#registro");
    exit();
}

if ($password !== $confirmar) {
    header("Location: ../login.php?reg_error=password#registro");
    exit();
}

// Validaciones por rol
if ($rol === 'alumno' && ($matricula === '' || $carrera === '' || $semestre === '' || $turno === '')) {
    header("Location: ../login.php?reg_error=datos#registro");
    exit();
}
if ($rol === 'docente' && ($numero_empleado === '' || $area === '')) {
    header("Location: ../login.php?reg_error=datos#registro");
    exit();
}

try {
    // Evitar correos duplicados
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        header("Location: ../login.php?reg_error=email#registro");
        exit();
    }

    $pdo->beginTransaction();

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nombre, $email, $hash, $rol]);
    $id_usuario = (int) $pdo->lastInsertId();

    if ($rol === 'alumno') {
        $stmt = $pdo->prepare("INSERT INTO alumnos (id_usuario, matricula, carrera, semestre, turno) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$id_usuario, $matricula, $carrera, (int) $semestre, $turno]);
    } elseif ($rol === 'docente') {
        $stmt = $pdo->prepare("INSERT INTO docentes (id_usuario, numero_empleado, area) VALUES (?, ?, ?)");
        $stmt->execute([$id_usuario, $numero_empleado, $area]);
    }

    $pdo->commit();
    header("Location: ../login.php?reg_ok=1#registro");
    exit();
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    // 23000 = violación de restricción (matrícula o número de empleado duplicado)
    $codigo = ($e->getCode() === '23000') ? 'duplicado' : 'db';
    header("Location: ../login.php?reg_error=" . $codigo . "#registro");
    exit();
}
?>

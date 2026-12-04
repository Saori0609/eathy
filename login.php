<?php
session_start();

$conexion = new mysqli("localhost", "root", "", "eathy");
if($conexion->connect_error) {
    die("Error de conexion: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $USER = trim($_POST['usuario'] ?? '');
    $PASS = $_POST['password'] ?? '';

    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt ->bind_param("s", $USER);
    $stmt ->execute();
    $resultado = $stmt->get_result();

    $valido = false;
    if($row = $resultado->fetch_assoc()) {
        $guardada = trim($row['password']);

        if(password_verify($PASS, $guardada)){
            $valido = true;
        } elseif (strtolower($guardada) === md5($PASS)) {
            $valido = true;
        }elseif ($guardada === $PASS) {
            $valido = true;
        }
    }
    $stmt->close();
    $conexion->close();

    if($valido){
        session_regenerate_id(true);
        $_SESSION['nombre'] = $row['nombre'];
        $_SESSION['id'] = $row['id'];
        header("Location: PRINCIPAL.php");
        exit();
    }

    $_SESSION['error'] = "Usuario o contraseña incorrectos.";
    header("Location: SESION.php");
    exit();
}

$conexion->close();
header("Location: SESION.php");
exit();
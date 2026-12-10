<?php
session_start();

$conexion = new mysqli("localhost", "root", "", "eathy");
if ($conexion->connect_error) {
    die("Error de conexion: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");
$receta_id = $_GET['id'] ?? null;
$user_id = $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $stmt = $conexion->prepare("INSERT INTO `eathy`.`usuarios-favoritos` (`usuario-id`, `receta-id`) 
                                SELECT ?, ? WHERE NOT EXISTS ( 
                                SELECT 1 FROM `eathy`.`usuarios-favoritos` WHERE `receta-id` = ? 
                                ) 
                                ");
    if (!empty($receta_id) && !empty($user_id)) {
        $stmt->bind_param("iii", $user_id, $receta_id, $receta_id);
        $stmt->execute();
        $_SESSION['error'] = "T.";
    } else {
        $_SESSION['error'] = "algo hiciste mal bro";
    }
    $stmt->close();
    $conexion->close();
    header("Location: " . "RECETA.php?id=" . $receta_id);
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {
    $stmt = $conexion->prepare("DELETE FROM `eathy`.`usuarios-favoritos` WHERE `usuario-id` = ? AND `receta-id` = ? ");
    if (!empty($receta_id) && !empty($user_id)) {
        $stmt->bind_param("ii", $user_id, $receta_id);
        $stmt->execute();
        $_SESSION['error'] = "Receta agregada exitosamente";
    } else {
        $_SESSION['error'] = "Error al agregar la receta";
    }
    $stmt->close();
    $conexion->close();
    header("Location: " . "RECETA.php?id=" . $receta_id);
    exit();
}
$conexion->close();
$_SESSION['error'] = "";
header("Location: " . "RECETA.php?id=" . $receta_id);
exit();

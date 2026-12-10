<?php
session_start();

$conexion = new mysqli("localhost", "root", "", "eathy");
if ($conexion->connect_error) {
    die("Error de conexion: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");
$receta_id = $_GET['id'] ?? null;
$user_id = $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['nombre'] ?? '');
    $comment = trim($_POST['comentario'] ?? '');
    $rating = $_POST['rating'] ?? '';
    $stmt = $conexion->prepare("INSERT INTO `eathy`.`recetas-reseñas` (nombre, contenido, rating, `receta-id`, `usuario-id`) 
                                VALUES (?, ?, ?, ?, ?)");

    if (!empty($name) && !empty($comment) && !is_null($receta_id)) {
        $stmt->bind_param("ssii", $name, $comment, $rating, $receta_id, $user_id);
        $stmt->execute();
        $_SESSION['error'] = "Tu reseña ha sido publicada.";
    } else {
        $_SESSION['error'] = "nombre: " . $name . "contenido: " . $comment . "rating: " . $rating . "id: " . $receta_id;
    }
    $stmt->close();
    $conexion->close();
    header("Location: " . "RECETA.php?id=" . $receta_id);
    exit();
}
$conexion->close();
$_SESSION['error'] = "sepa we";
header("Location: " . "RECETA.php?id=" . $receta_id);
exit();

<?php
session_start();

if (!isset($_SESSION['id'])) {
    header('Location: SESION.php');
    exit();
}

if ((int) $_SESSION['id'] !== 2) {
    http_response_code(403);
    exit('Acceso denegado.');
}

$conexion = new mysqli('localhost', 'root', '', 'eathy');
if ($conexion->connect_error) {
    die('Error de conexion: ' . $conexion->connect_error);
}
$conexion->set_charset('utf8mb4');

function admin_h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function admin_navigation()
{
    echo '<nav class="menu">';
    echo '<a href="admin_recipes.php">Administrar recetas</a>';
    echo '<a href="admin_reviews.php">Reseñas</a>';
    echo '<a href="admin_users.php">Usuarios</a>';
    echo '<a href="PRINCIPAL.php">Volver a eathy</a>';
    echo '<a href="logout.php">Cerrar sesión</a>';
    echo '</nav>';
}
?>

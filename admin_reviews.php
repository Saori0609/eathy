<?php
require 'admin_common.php';

$error = '';
$recipe_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $review_id = filter_var($_POST['review_id'] ?? null, FILTER_VALIDATE_INT);
    $recipe_id = filter_var($_POST['recipe_id'] ?? null, FILTER_VALIDATE_INT);
    if ($review_id && $recipe_id) {
        $stmt = $conexion->prepare('DELETE FROM `recetas-reseñas` WHERE id = ? AND `receta-id` = ?');
        $stmt->bind_param('ii', $review_id, $recipe_id);
        $stmt->execute();
        $stmt->close();
        header('Location: admin_reviews.php?id=' . $recipe_id);
        exit();
    }
    $error = 'Selecciona una reseña válida.';
}

$reviews = null;
if ($recipe_id) {
    $stmt = $conexion->prepare('SELECT r.id, r.`receta-id`, r.contenido, r.rating, r.nombre, r.`usuario-id`, u.email
        FROM `recetas-reseñas` AS r
        LEFT JOIN usuarios AS u ON u.id = r.`usuario-id`
        WHERE r.`receta-id` = ? ORDER BY r.id');
    $stmt->bind_param('i', $recipe_id);
    $stmt->execute();
    $reviews = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reseñas - eathy</title>
    <link rel="stylesheet" href="estilo_principal.css">
</head>
<body>
    <header><h1>Reseñas</h1></header>
    <?php admin_navigation(); ?>
    <main>
        <?php if ($error !== ''): ?><p><?= admin_h($error) ?></p><?php endif; ?>
        <form method="get">
            <label for="id">ID de receta</label>
            <input id="id" name="id" type="number" min="1" required value="<?= admin_h($recipe_id ?? '') ?>">
            <button type="submit">Mostrar reseñas</button>
        </form>
        <?php if ($reviews): ?>
            <h2>Reseñas de la receta <?= (int) $recipe_id ?></h2>
            <?php if ($reviews->num_rows === 0): ?><p>No hay reseñas para esta receta.</p><?php endif; ?>
            <?php while ($row = $reviews->fetch_assoc()): ?>
                <article>
                    <p><strong>ID:</strong> <?= (int) $row['id'] ?></p>
                    <p><strong>Receta:</strong> <?= (int) $row['receta-id'] ?></p>
                    <p><strong>Usuario:</strong> <?= admin_h($row['usuario-id'] ?? '') ?></p>
                    <p><strong>Email:</strong> <?= admin_h($row['email'] ?? 'Usuario eliminado') ?></p>
                    <p><strong>Nombre:</strong> <?= admin_h($row['nombre'] ?? '') ?></p>
                    <p><strong>Calificación:</strong> <?= admin_h($row['rating']) ?></p>
                    <p><strong>Contenido:</strong> <?= nl2br(admin_h($row['contenido'])) ?></p>
                    <form method="post">
                        <input type="hidden" name="recipe_id" value="<?= (int) $recipe_id ?>">
                        <input type="hidden" name="review_id" value="<?= (int) $row['id'] ?>">
                        <button type="submit">Eliminar reseña</button>
                    </form>
                </article>
                <hr>
            <?php endwhile; ?>
        <?php endif; ?>
    </main>
</body>
</html>

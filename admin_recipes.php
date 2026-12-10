<?php
require 'admin_common.php';

$error = '';
$selected_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $selected_id = filter_var($_POST['recipe_id'] ?? null, FILTER_VALIDATE_INT);

    if ($action === 'delete' && $selected_id) {
        $conexion->begin_transaction();
        try {
            foreach (['recetas-ingredientes' => 'receta-id', 'recetas-reseñas' => 'receta-id', 'usuarios-favoritos' => 'receta-id'] as $table => $column) {
                $stmt = $conexion->prepare("DELETE FROM `$table` WHERE `$column` = ?");
                $stmt->bind_param('i', $selected_id);
                $stmt->execute();
                $stmt->close();
            }
            $stmt = $conexion->prepare('DELETE FROM recetas WHERE id = ?');
            $stmt->bind_param('i', $selected_id);
            $stmt->execute();
            $stmt->close();
            $conexion->commit();
            header('Location: admin_recipes.php');
            exit();
        } catch (mysqli_sql_exception $exception) {
            $conexion->rollback();
            $error = 'No se pudo eliminar la receta.';
        }
    } elseif ($action === 'save') {
        $title = trim($_POST['title'] ?? '');
        $author = trim($_POST['author'] ?? '');
        $rating = filter_var($_POST['rating'] ?? null, FILTER_VALIDATE_FLOAT);
        $content = trim($_POST['content'] ?? '');
        $thumbnail = trim($_POST['thumbnail'] ?? '');
        $comment = trim($_POST['comment'] ?? '');
        $ingredient_ids = $_POST['ingredient_ids'] ?? [];

        if ($title === '' || $author === '' || $rating === false || $rating < 0 || $rating > 5 || !is_array($ingredient_ids)) {
            $error = 'Completa los campos obligatorios y verifica la calificación.';
        } else {
            $ingredient_ids = array_values(array_unique(array_filter(array_map('intval', $ingredient_ids), function ($id) {
                return $id > 0;
            })));
            $conexion->begin_transaction();
            try {
                if ($selected_id) {
                    $stmt = $conexion->prepare('UPDATE recetas SET title = ?, author = ?, rating = ?, content = ?, thumbnail = ?, `comment` = ? WHERE id = ?');
                    $stmt->bind_param('ssdsssi', $title, $author, $rating, $content, $thumbnail, $comment, $selected_id);
                    $stmt->execute();
                    $stmt->close();
                    $stmt = $conexion->prepare('DELETE FROM `recetas-ingredientes` WHERE `receta-id` = ?');
                    $stmt->bind_param('i', $selected_id);
                    $stmt->execute();
                    $stmt->close();
                    $recipe_id = $selected_id;
                } else {
                    $stmt = $conexion->prepare('INSERT INTO recetas (title, author, rating, content, thumbnail, `comment`) VALUES (?, ?, ?, ?, ?, ?)');
                    $stmt->bind_param('ssdsss', $title, $author, $rating, $content, $thumbnail, $comment);
                    $stmt->execute();
                    $recipe_id = $conexion->insert_id;
                    $stmt->close();
                }

                $stmt = $conexion->prepare('INSERT INTO `recetas-ingredientes` (`receta-id`, `ingrediente-id`) SELECT ?, id FROM ingredientes WHERE id = ?');
                foreach ($ingredient_ids as $ingredient_id) {
                    $stmt->bind_param('ii', $recipe_id, $ingredient_id);
                    $stmt->execute();
                }
                $stmt->close();
                $conexion->commit();
                header('Location: admin_recipes.php?id=' . $recipe_id);
                exit();
            } catch (mysqli_sql_exception $exception) {
                $conexion->rollback();
                $error = 'No se pudo guardar la receta.';
            }
        }
    }
}

$recipes = $conexion->query('SELECT id, title FROM recetas ORDER BY title');
$ingredients = $conexion->query('SELECT id, nombre FROM ingredientes ORDER BY nombre');
$recipe = null;
$selected_ingredients = [];
if ($selected_id) {
    $stmt = $conexion->prepare('SELECT * FROM recetas WHERE id = ?');
    $stmt->bind_param('i', $selected_id);
    $stmt->execute();
    $recipe = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($recipe) {
        $stmt = $conexion->prepare('SELECT `ingrediente-id` FROM `recetas-ingredientes` WHERE `receta-id` = ?');
        $stmt->bind_param('i', $selected_id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $selected_ingredients[] = (int) $row['ingrediente-id'];
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar recetas - eathy</title>
    <link rel="stylesheet" href="estilo_principal.css">
</head>
<body>
    <header><h1>Administrar recetas</h1></header>
    <?php admin_navigation(); ?>
    <main>
        <?php if ($error !== ''): ?><p><?= admin_h($error) ?></p><?php endif; ?>
        <form method="get">
            <label for="recipe_id">Seleccionar receta</label>
            <select id="recipe_id" name="id">
                <option value="">Nueva receta</option>
                <?php while ($row = $recipes->fetch_assoc()): ?>
                    <option value="<?= (int) $row['id'] ?>" <?= $selected_id === (int) $row['id'] ? 'selected' : '' ?>><?= admin_h($row['title']) ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit">Cargar</button>
        </form>

        <?php if ($recipe): ?>
            <form method="post">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="recipe_id" value="<?= (int) $recipe['id'] ?>">
                <button type="submit">Eliminar receta</button>
            </form>
        <?php endif; ?>

        <h2><?= $recipe ? 'Editar receta' : 'Crear receta' ?></h2>
        <form method="post">
            <input type="hidden" name="action" value="save">
            <?php if ($recipe): ?><input type="hidden" name="recipe_id" value="<?= (int) $recipe['id'] ?>"><?php endif; ?>
            <p><label>Título <input name="title" maxlength="50" required value="<?= admin_h($recipe['title'] ?? '') ?>"></label></p>
            <p><label>Autor <input name="author" maxlength="50" required value="<?= admin_h($recipe['author'] ?? 'Eathy Devs') ?>"></label></p>
            <p><label>Calificación <input name="rating" type="number" min="0" max="5" step="0.1" required value="<?= admin_h($recipe['rating'] ?? '0') ?>"></label></p>
            <p><label>Contenido <textarea name="content" required><?= admin_h($recipe['content'] ?? '') ?></textarea></label></p>
            <p><label>Imagen (URL) <input name="thumbnail" value="<?= admin_h($recipe['thumbnail'] ?? '') ?>"></label></p>
            <p><label>Descripción <textarea name="comment"><?= admin_h($recipe['comment'] ?? '') ?></textarea></label></p>
            <p>
                <label for="ingredient_ids">Ingredientes (puedes seleccionar varios con Ctrl/Cmd)</label><br>
                <select id="ingredient_ids" name="ingredient_ids[]" multiple size="10">
                    <?php while ($row = $ingredients->fetch_assoc()): ?>
                        <option value="<?= (int) $row['id'] ?>" <?= in_array((int) $row['id'], $selected_ingredients, true) ? 'selected' : '' ?>><?= admin_h($row['nombre']) ?></option>
                    <?php endwhile; ?>
                </select>
            </p>
            <button type="submit">Guardar receta</button>
        </form>
    </main>
</body>
</html>

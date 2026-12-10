<?php
require 'admin_common.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = filter_var($_POST['user_id'] ?? null, FILTER_VALIDATE_INT);
    if ($user_id && $user_id !== 2) {
        $conexion->begin_transaction();
        try {
            $stmt = $conexion->prepare('DELETE FROM `recetas-reseñas` WHERE `usuario-id` = ?');
            $stmt->bind_param('i', $user_id);
            $stmt->execute();
            $stmt->close();
            $stmt = $conexion->prepare('DELETE FROM `usuarios-favoritos` WHERE `usuario-id` = ?');
            $stmt->bind_param('i', $user_id);
            $stmt->execute();
            $stmt->close();
            $stmt = $conexion->prepare('DELETE FROM usuarios WHERE id = ?');
            $stmt->bind_param('i', $user_id);
            $stmt->execute();
            $stmt->close();
            $conexion->commit();
        } catch (mysqli_sql_exception $exception) {
            $conexion->rollback();
            $error = 'No se pudo eliminar el usuario.';
        }
    } else {
        $error = 'No se puede eliminar el administrador.';
    }
}

$users = $conexion->query('SELECT id, email FROM usuarios ORDER BY id');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios - eathy</title>
    <link rel="stylesheet" href="estilo_principal.css">
</head>
<body>
    <header><h1>Usuarios</h1></header>
    <?php admin_navigation(); ?>
    <main>
        <?php if ($error !== ''): ?><p><?= admin_h($error) ?></p><?php endif; ?>
        <table>
            <thead><tr><th>ID</th><th>Email</th><th>Acción</th></tr></thead>
            <tbody>
                <?php while ($row = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?= (int) $row['id'] ?></td>
                        <td><?= admin_h($row['email']) ?></td>
                        <td>
                            <?php if ((int) $row['id'] !== 2): ?>
                                <form method="post">
                                    <input type="hidden" name="user_id" value="<?= (int) $row['id'] ?>">
                                    <button type="submit">Eliminar usuario</button>
                                </form>
                            <?php else: ?>Administrador<?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>

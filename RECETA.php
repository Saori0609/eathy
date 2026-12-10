<?php
session_start();

//Proteger la pagina: solo con sesion iniciada

//testeando diddybluda
if (!isset($_SESSION['id'])) {
    header("Location: SESION.php");
    exit();
}

$receta_id = $_GET['id'] ?? '2';
$user_id = $_SESSION['id'];

$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>eathy</title>
    <link rel="stylesheet" href="estilo_principal.css">
    <script src="scrolling.js" defer></script>
</head>

<body>
    <header>
        <h1>eathy</h1>
    </header>

    <nav class="menu">

        <a href="PRINCIPAL.php"> <svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px" viewBox="0 0 21 21">
                <title>home</title>
                <path fill="#4C8564" d="M10 20v-6h4v6h5v-8h3L12 3L2 12h3v8z" />
            </svg> Inicio</a>
        <a href="FILTRO.php"> <svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px" viewBox="0 0 21 21"
                fill="#4C8564">
                <title fill="#4C8564">filter-variant</title>
                <path fill="#4C8564" d="M6 13h12v-2H6M3 6v2h18V6M10 18h4v-2h-4z" />
            </svg> Filtrado</a>
        <a href="FAVORITOS.php"><svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px" viewBox="0 0 21 21"
                fill="#4C8564">
                <title fill="#4C8564">star</title>
                <path fill="#4C8564"
                    d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.62L12 2L9.19 8.62L2 9.24l5.45 4.73L5.82 21z" />
            </svg> Favoritos</a>
        <a href="logout.php"><svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px" viewBox="0 0 21 21"
                fill="#4C8564">
                <title fill="#4C8564">exit-to-app</title>
                <path fill="#4C8564"
                    d="M19 3H5c-1.11 0-2 .89-2 2v4h2V5h14v14H5v-4H3v4a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2m-8.92 12.58L11.5 17l5-5l-5-5l-1.42 1.41L12.67 11H3v2h9.67z" />
            </svg> Cerrar sesión</a>
    </nav>
    <main>
        <!--EVERYTHING IN HERE IS A PLACEHOLDER-->
        <?php if ($error) : ?>
            <?= htmlspecialchars($error) ?>
        <?php endif; ?>
        <?php
        $conexion = new mysqli("localhost", "root", "", "eathy");
        if ($conexion->connect_error) {
            die("Error de conexion: " . $conexion->connect_error);
        }
        $conexion->set_charset("utf8mb4");

        $stmt = $conexion->prepare("SELECT * FROM `recetas`
                LEFT JOIN `recetas-ingredientes` ON `recetas`.`id` = `recetas-ingredientes`.`receta-id` 
                LEFT JOIN `ingredientes` ON `recetas-ingredientes`.`ingrediente-id` = `ingredientes`.`id`
                WHERE `recetas`.`id` = ?;");
        $stmt->bind_param("i", $receta_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_row();
        //echo json_encode($row);

        $titulo = trim($row[1]);
        $autor = trim($row[2]);
        $calificacion = trim($row[3]);
        $contenido = trim($row[4]);
        $imagen = trim($row[5]);
        $descripcion = trim($row[6]);
        ?>

        <div class="receta">
            <h1><?= htmlspecialchars($titulo) ?></h2>
                <h2><?= htmlspecialchars($autor) ?></h2>
                <p><?= htmlspecialchars($descripcion) ?></p>
                <img src="<?= htmlspecialchars($imagen) ?>" alt="alternatetext">
                <div class="stars-display" style="--rating: <?= $calificacion ?>;"></div>
                <span><?= $calificacion ?></span>
                <h3>Ingredientes</h3>
                <ul>
                    <?php
                    $stmt->execute();
                    $res = $stmt->get_result();
                    while ($row = $res->fetch_row()):
                    ?>
                        <?php
                        $ingrediente = $row[11];
                        ?>
                        <li><?= $ingrediente ?></li>
                    <?php
                    endwhile;

                    ?>
                </ul>
                <p class="contenido"><?= htmlspecialchars($contenido) ?></p>

                <?php
                $stmt = $conexion->prepare("SELECT * FROM `usuarios-favoritos` WHERE `usuario-id` = ? AND `receta-id` = ? ");
                $stmt->bind_param("ii", $user_id, $receta_id);
                $stmt->execute();
                $res = $stmt->get_result();
                ?>

                <?php if ($res->fetch_row()) : ?>

                    <button type="submit" name="remove" form="update-favorite">Eliminar de Favoritos ☆</button>

                <?php else : ?>

                    <button type="submit" name="add" form="update-favorite">Guardar en Favoritos ★</button>
                <?php endif; ?>

                <form id="update-favorite" action=<?= 'favorite.php?id=' . $receta_id ?> method="POST" hidden>
                </form>

        </div>

        <div class="formulario">
            <h2>Reseña</h2>
            <form action=<?= 'post_review.php?id=' . $receta_id ?> method="POST">
                <label for="nombre">Nombre</label>
                <input id="nombre" class="nombre" name="nombre" type="text" autocomplete="name" required>

                <label for="comentario">Comentario</label>
                <textarea id="comentario" class="comentario" name="comentario" rows="4" required></textarea>

                <label for="rating">Rate this item:</label><br>
                <input id="rating" class="star-slider" name="rating" type="range" min="0.5" max="5" step="0.5"
                    value="5" style="--val: 5" oninput="this.style.setProperty('--val', this.value)">
                <br>
                <button type="submit">Enviar Formulario</button>

            </form>

        </div>
        <?php
        $stmt = $conexion->prepare("SELECT * FROM `recetas-reseñas` WHERE `receta-id` = ? ORDER BY id DESC");
        $stmt->bind_param("i", $receta_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $stmt->close();
        $conexion->close();
        ?>
        <?php while($row=$res->fetch_assoc()): ?>
        <div class="comentarios">
            <h3><?= $row['nombre'] ?></h3>
            <p><?= $row['contenido'] ?></p>
            <div class="stars-display" style="--rating: <?= $row['rating'] ?>;"></div>
            <span><?= $row['rating'] ?></span>
        </div>
        <?php endwhile ?>
    </main>

</body>

</html>
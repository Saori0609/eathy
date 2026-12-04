<?php
session_start();
//Proteger la pagina: solo con sesion iniciada

//testeando diddybluda
if (!isset($_SESSION['nombre'])) {
    header("Location: SESION.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="5">
    <title>eathy</title>
    <link rel="stylesheet" href="estilo_principal.css">
    <script src="scrolling.js" defer></script>
</head>

<body>
    <header>
        <h1>eathy</h1>
    </header>

    <nav class="menu">

        <a href="#"> <svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px" viewBox="0 0 21 21">
                <title>home</title>
                <path fill="#4C8564" d="M10 20v-6h4v6h5v-8h3L12 3L2 12h3v8z" />
            </svg> Inicio</a>
        <a href="#"> <svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px" viewBox="0 0 21 21"
                fill="#4C8564">
                <title fill="#4C8564">filter-variant</title>
                <path fill="#4C8564" d="M6 13h12v-2H6M3 6v2h18V6M10 18h4v-2h-4z" />
            </svg> Filtrado</a>
        <a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px" viewBox="0 0 21 21"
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
        <h2>Recetas más populares</h2>
        <section class="contenedor">
            <button id="btn-izq" type="button">ᐸ</button>

            <div class="contenedor2">
                <?php
                $conexion = new mysqli("localhost", "root", "", "eathy");
                $hits = 0;

                $stmt_receta = $conexion->prepare("SELECT * FROM recetas WHERE id = ?");
                //$stmt_ingredientes = $conexion->prepare("SELECT * FROM recetas-ingredientes WHERE receta-id = ? LIMIT 2");

                ?>

                <?php for ($x = 100; $x >= 0;): ?>

                <?php
                    $stmt_receta->bind_param("i", $x);
                    $stmt_receta->execute();
                    $res_receta = $stmt_receta->get_result();
                    $row_receta = $res_receta->fetch_assoc();

                    //$stmt_ingredientes ->bind_param("s", $USER);
                    //$stmt_ingredientes->execute();
                    //$res_ingredientes = $stmt_ingredientes->get_result();
                    //$row_ingredientes = $res_ingredientes->fetch_assoc();

                    if ($row_receta === null) {
                        $x--;
                        continue;
                    }

                    $thumbnail = htmlspecialchars($row_receta['thumbnail']);
                    $title = htmlspecialchars($row_receta['title']);
                    $rating = $row_receta['rating'];

                    ?>

                <div class="tarjeta">
                    <img src="<?= $thumbnail ?>">
                    <h3><?= $title ?> </h3>
                    <span><?= $x ?></span>
                    <span><?= $x ?> </span>
                    <div class="stars-display" style="--rating: <?= $rating ?>;"></div>
                    <p> <?= $rating ?> / 5</p>
                </div>

                <?php
                    $hits++;
                    if ($hits >= 5) {
                        break;
                    }
                    $x--;
                    ?>

                <?php
                endfor;
                $stmt_receta->close();
                //$stmt_ingredientes->close();
                $conexion->close();
                ?>
            </div>

            <button id="btn-der" type="button">ᐳ</button>
        </section>
    </main>

</body>

</html>
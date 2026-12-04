<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo_principal.css">
    <title>Document</title>
</head>

<body>
    <?php

    $placeholderstuff = 2; // receta id 
    $conexion = new mysqli("localhost", "root", "", "eathy");
    $hits = 0;
    $stmt = $conexion->prepare("SELECT * FROM `eathy`.`recetas-reseñas` WHERE receta_id = $placeholderstuff AND id = ?");
    ?>

    <?php for ($x = 100; $x >= 0;): ?>

        <?php
        $stmt->bind_param("i", $x);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $row = $resultado->fetch_assoc();

        if ($row === null) {
            $x--;
            continue;
        }
        ?>

        <?php
        $contenido = htmlspecialchars($row['contenido']);
        $rating = $row['rating'];
        $nombre_usuario = htmlspecialchars($row['nombre']);
        ?>

        <div class="tarjeta">

            <h1> <?= $nombre_usuario ?></p>

            <p> <?= $contenido ?></p>
            
            <div class="stars-display" style="--rating: <?= $rating ?>;"></div>
            
            <p> <?= $rating ?></p>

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
    $stmt->close();
    $conexion->close();
    ?>
</body>

</html>
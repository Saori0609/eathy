<!DOCTYPE html>
<html lang="en">

<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="refresh" content="60">
        <title>eathy</title>
        <link rel="stylesheet" href="estilo_filtro.css">
        <script src="filtro_script.js" defer></script>
</head>

<body>
        <header>
                <h1>eathy</h1>
        </header>

        <nav class="menu">

                <a href="PRINCIPAL.php"> <svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px"
                                viewBox="0 0 21 21">
                                <title>home</title>
                                <path fill="#4C8564" d="M10 20v-6h4v6h5v-8h3L12 3L2 12h3v8z" />
                        </svg> Inicio</a>
                <a href="#"> <svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px" viewBox="0 0 21 21"
                                fill="#4C8564">
                                <title fill="#4C8564">filter-variant</title>
                                <path fill="#4C8564" d="M6 13h12v-2H6M3 6v2h18V6M10 18h4v-2h-4z" />
                        </svg> Filtrado</a>
                <a href="FAVORITOS.php"><svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px"
                                viewBox="0 0 21 21" fill="#4C8564">
                                <title fill="#4C8564">star</title>
                                <path fill="#4C8564"
                                        d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.62L12 2L9.19 8.62L2 9.24l5.45 4.73L5.82 21z" />
                        </svg> Favoritos</a>
                <a href="logout.php"><svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px"
                                viewBox="0 0 21 21" fill="#4C8564">
                                <title fill="#4C8564">exit-to-app</title>
                                <path fill="#4C8564"
                                        d="M19 3H5c-1.11 0-2 .89-2 2v4h2V5h14v14H5v-4H3v4a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2m-8.92 12.58L11.5 17l5-5l-5-5l-1.42 1.41L12.67 11H3v2h9.67z" />
                        </svg> Cerrar sesión</a>
        </nav>
        <main class="main">
                <h2>Filtro de ingredientes</h2>
                <div class="top bar">
                        <div class="search-container">
                                <form action="/action_page.php">
                                        <input type="text" placeholder="Search.." name="search">
                                        <button type="submit"><svg xmlns="http://www.w3.org/2000/svg" width="1em"
                                                        height="1em" viewBox="0 0 24 24" fill="#b9b9b9">
                                                        <title fill="#b9b9b9">search</title>
                                                        <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                                stroke-linejoin="round" stroke-width="2"
                                                                d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0-14 0m18 11l-6-6" />
                                                </svg></button>
                                </form>
                        </div>
                        <select class="drop-filtro" id="categoria">
                                <?php
                                        $stmt = $conexion->prepare(
                                        "SELECT * FROM `categorias`");
                                        $stmt->execute();
                                        $res = $stmt->get_result();
                                        
                                ?>
                                <?php while ($row = $res->fetch_assoc())?>
                                <option value= <? $row['nombre']?> ><? $row['nombre'] ?></option>
                                <?php endwhile ?>
                        </select>
                        <button class="btn-filtrar">Buscar</button>
                </div>

                <div class="botton-part">
                        <div class="container-squared">
                        <?php
                                        $stmt = $conexion->prepare(
                                        "SELECT * FROM `categorias` LEFT JOIN `categoria-ingredientes` ON `categorias`.id = `categoria-ingredientes`.id
                                        LEFT JOIN `ingredientes` ON `categoria-ingredientes`.id = `ingredientes`.id");
                                        $stmt->execute();
                                        $res = $stmt->get_result();
                                        
                        ?>
                        <?php while ($row = $res->fetch_row())?>
                        <section class="contenedor-opciones">
                        <?php 
                        
                        $categoria = $row[2];
                        ?>
                                <h3><?$categoria?></h3>
                                <div class="filtro">
                                        <?php while ()?>
                                        <div class="ingr-opt"><input type="checkbox" id="opcion1" name="opcion1">
                                                <label for="opcion1">
                                                        <? ?>
                                                </label>
                                        </div>
                                        <?php endwhile ?>
                                </div>
                        </section>
                        <?php endwhile ?>
                        </div>


                        <section class="contenedor-selecc">
                                <h3>Ingredientes seleccionados</h3>
                                <div class="ingr-select">

                                </div>
                        </section>
                </div>
        </main>

</body>

</html>
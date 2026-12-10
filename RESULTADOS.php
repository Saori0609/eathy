<?php
session_start();

//Proteger la pagina: solo con sesion iniciada

//testeando diddybluda
if (!isset($_SESSION['id'])) {
    header("Location: SESION.php");
    exit();
}

$search = $_GET['search'] ?? '';
$search = is_string($search) ? trim($search) : '';

$postedIngredients = $_GET['ingredientes'] ?? [];
$ingredients = [];
if (is_array($postedIngredients)) {
    foreach ($postedIngredients as $ingredient) {
        if (is_string($ingredient) && trim($ingredient) !== '') {
            $ingredients[] = trim($ingredient);
        }
    }
    $ingredients = array_values(array_unique($ingredients));
}

$hasFilters = $search !== '' || $ingredients !== [];
$results = null;
$stmt_ingredientes = null;
$conexion = null;

if ($hasFilters) {
    $conexion = new mysqli("localhost", "root", "", "eathy");
    if ($conexion->connect_error) {
        die("Error de conexion: " . $conexion->connect_error);
    }
    $conexion->set_charset("utf8mb4");

    $conditions = [];
    $params = [];
    $types = '';

    if ($search !== '') {
        $conditions[] = "(
            r.title LIKE ?
            OR r.content LIKE ?
            OR r.comment LIKE ?
            OR EXISTS (
                SELECT 1
                FROM `recetas-ingredientes` AS ri
                JOIN `ingredientes` AS i ON i.id = ri.`ingrediente-id`
                WHERE ri.`receta-id` = r.id AND i.nombre LIKE ?
            )
        )";
        $searchTerm = '%' . $search . '%';
        array_push($params, $searchTerm, $searchTerm, $searchTerm, $searchTerm);
        $types .= 'ssss';
    }

    foreach ($ingredients as $ingredient) {
        $conditions[] = "EXISTS (
            SELECT 1
            FROM `recetas-ingredientes` AS ri
            JOIN `ingredientes` AS i ON i.id = ri.`ingrediente-id`
            WHERE ri.`receta-id` = r.id AND i.nombre = ?
        )";
        $params[] = $ingredient;
        $types .= 's';
    }

    $sql = "SELECT r.*
            FROM `recetas` AS r
            WHERE " . implode(' AND ', $conditions) . "
            ORDER BY r.id DESC";
    $stmt = $conexion->prepare($sql);
    if (!$stmt) {
        die("Error al preparar la busqueda: " . $conexion->error);
    }

    $bindParams = [$types];
    foreach ($params as $index => $value) {
        $bindParams[] = &$params[$index];
    }
    call_user_func_array([$stmt, 'bind_param'], $bindParams);

    if (!$stmt->execute()) {
        die("Error al buscar recetas: " . $stmt->error);
    }
    $results = $stmt->get_result();
    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="60">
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
        <a href="FILTRO.php"> <svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px" viewBox="0 0 21 21" fill="#4C8564">
                <title fill="#4C8564">filter-variant</title>
                <path fill="#4C8564" d="M6 13h12v-2H6M3 6v2h18V6M10 18h4v-2h-4z" />
            </svg> Filtrado</a>
        <a href="FAVORITOS.php"><svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px" viewBox="0 0 21 21" fill="#4C8564">
                <title fill="#4C8564">star</title>
                <path fill="#4C8564" d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.62L12 2L9.19 8.62L2 9.24l5.45 4.73L5.82 21z" />
            </svg> Favoritos</a>
        <a href="logout.php"><svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px" viewBox="0 0 21 21" fill="#4C8564">
                <title fill="#4C8564">exit-to-app</title>
                <path fill="#4C8564" d="M19 3H5c-1.11 0-2 .89-2 2v4h2V5h14v14H5v-4H3v4a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2m-8.92 12.58L11.5 17l5-5l-5-5l-1.42 1.41L12.67 11H3v2h9.67z" />
            </svg> Cerrar sesión</a>
    </nav>
    <main>
        <h2>Resultados</h2>

        <div class="contenedor3">
            <?php if (!$hasFilters): ?>
                <p>Ingresa un texto o selecciona al menos un ingrediente para buscar recetas.</p>
            <?php elseif ($results->num_rows === 0): ?>
                <p>No se encontraron recetas con esos filtros.</p>
            <?php else: ?>
                <?php while ($row = $results->fetch_assoc()): ?>
                    <?php
                    $rating = htmlspecialchars($row['rating']);
                    $params = [
                        'id' => $row['id'],
                    ];

                    $queryString = http_build_query($params);

                    $url = 'RECETA.php?' . $queryString;

                    $stmt_ingredientes = $conexion->prepare("SELECT * FROM `recetas-ingredientes`
                    LEFT JOIN `ingredientes` ON `recetas-ingredientes`.`ingrediente-id` = `ingredientes`.`id`
                    WHERE `receta-id` = ? ORDER BY `recetas-ingredientes`.`id` ASC LIMIT 3 ;");

                    $stmt_ingredientes->bind_param('i', $row['id']);
                    $stmt_ingredientes->execute();
                    $res_ingredientes = $stmt_ingredientes->get_result();
                    ?>
                    <div class="tarjeta">
                        <img src="<?= htmlspecialchars($row['thumbnail']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
                        <h3><?= htmlspecialchars($row['title']) ?></h3>
                        <?php while ($row_ingredientes = $res_ingredientes->fetch_assoc()): ?>
                            <span><?= htmlspecialchars($row_ingredientes['nombre']) ?></span>
                        <?php endwhile; ?>
                        <div class="stars-display" style="--rating: <?= $rating ?>;"></div>
                        <p><?= $rating ?> / 5</p>
                        <button type="button" onclick="window.location.href='<?= htmlspecialchars($url) ?>'">Ver receta</button>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>

    </main>

</body>

</html>
<?php
if ($stmt_ingredientes) {
    $stmt_ingredientes->close();
}
if ($conexion) {
    $conexion->close();
}
?>
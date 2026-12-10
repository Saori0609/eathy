<?php
session_start();

//Proteger la pagina: solo con sesion iniciada

//testeando diddybluda
if (!isset($_SESSION['id'])) {
	header("Location: SESION.php");
	exit();
}

$user_id = $_SESSION['id'];

$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);

?>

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

		<a href="PRINCIPAL.php"> <svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px" viewBox="0 0 21 21">
				<title>home</title>
				<path fill="#4C8564" d="M10 20v-6h4v6h5v-8h3L12 3L2 12h3v8z" />
			</svg> Inicio</a>
		<a href="#"> <svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px" viewBox="0 0 21 21"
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
	<main class="main">
		<h2>Filtro de ingredientes</h2>
		<form method="post" action="search.php">
		<div class="top bar">
			<div class="search-container">
					<input type="text" placeholder="Search.." name="search">
					<button type="submit"><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
							viewBox="0 0 24 24" fill="#b9b9b9">
							<title fill="#b9b9b9">search</title>
							<path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
								stroke-width="2" d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0-14 0m18 11l-6-6" />
						</svg></button>
			</div>
			<select class="drop-filtro" id="categoria">
				<?php
				$conexion = new mysqli("localhost", "root", "", "eathy");
				$stmt = $conexion->prepare(
					"SELECT * FROM `categoria`"
				);
				$stmt->execute();
				$res = $stmt->get_result();

				?>
				<option value="">
				</option>
				<?php while ($row = $res->fetch_assoc()): ?>
					<option value=<?= $row['nombre'] ?>>
						<?= $row['nombre'] ?>
					</option>
				<?php endwhile ?>
			</select>
			<button class="btn-filtrar" type="submit">Buscar</button>
		</div>

		<div class="botton-part">
			<div class="container-squared">
				<?php
				// imma be so fr. copilot did this stuff. i couldnt figure it out LMAO
				$stmt = $conexion->prepare(
					"SELECT `categoria`.id AS categoria_id, `categoria`.nombre AS categoria_nombre,
						`ingredientes`.id AS ingrediente_id, `ingredientes`.nombre AS ingrediente_nombre
					FROM `categoria`
					LEFT JOIN `categoria-ingredientes`
						ON `categoria`.id = `categoria-ingredientes`.`categoria-id`
					LEFT JOIN `ingredientes`
						ON `categoria-ingredientes`.`ingrediente-id` = `ingredientes`.id
					ORDER BY `categoria`.id, `ingredientes`.id"
				);
				$stmt->execute();
				$res = $stmt->get_result();
				$categoriaActual = null;
				?>
				<?php while ($row = $res->fetch_assoc()): ?>
					<?php if ($categoriaActual !== $row['categoria_id']): ?>
						<?php if ($categoriaActual !== null): ?>
			</div>
			</section>
		<?php endif; ?>
		<?php $categoriaActual = $row['categoria_id']; ?>
		<section class="contenedor-opciones">
			<h3>
				<?= htmlspecialchars($row['categoria_nombre']) ?>
			</h3>
			<div class="filtro">
			<?php endif; ?>
			<?php if ($row['ingrediente_id'] !== null): ?>
				<div class="ingr-opt">
					<input type="checkbox" id="ingrediente-<?= (int) $row['ingrediente_id'] ?>"
						name="ingredientes[]"
						value="<?= htmlspecialchars($row['ingrediente_nombre'], ENT_QUOTES, 'UTF-8') ?>">
					<label for="ingrediente-<?= (int) $row['ingrediente_id'] ?>">
						<?= htmlspecialchars($row['ingrediente_nombre']) ?>
					</label>
				</div>
			<?php endif; ?>
		<?php endwhile; ?>
		<?php if ($categoriaActual !== null): ?>
			</div>
		</section>
	<?php endif; ?>
	<?php
	$stmt->close();
	$conexion->close();
	?>
		</div>


		<section class="contenedor-selecc">
			<h3>Ingredientes seleccionados</h3>
			<div class="ingr-select">
				<ul class="ingr-list"></ul>
			</div>
		</section>
		</form>
		</div>
	</main>

</body>

</html>
<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$search = $_POST['search'] ?? '';
	$search = is_string($search) ? trim($search) : '';
	$posted_ingredients = $_POST['ingredientes'] ?? [];
	$ingredientes = [];

	if (is_array($posted_ingredients)) {
		foreach ($posted_ingredients as $ingrediente) {
			if (is_string($ingrediente) && trim($ingrediente) !== '') {
				$ingredientes[] = trim($ingrediente);
			}
		}
	}

	$params = [];
	if ($search !== '') {
		$params['search'] = $search;
	}
	if ($ingredientes !== []) {
		$params['ingredientes'] = $ingredientes;
	}

	$queryString = http_build_query($params);
	header('Location: RESULTADOS.php' . ($queryString !== '' ? '?' . $queryString : ''));
	exit();
}
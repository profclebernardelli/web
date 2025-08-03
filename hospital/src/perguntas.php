<?php
	require_once 'db.php';

	$pdo = conectarBanco();

	if ($_SERVER['REQUEST_METHOD'] == 'POST') {
		$nova_pergunta = $_POST['nova_pergunta'];
		$stmt = $pdo->prepare('INSERT INTO perguntas (pergunta) VALUES (:pergunta)');
		$stmt->execute(['pergunta' => $nova_pergunta]);
		header('Location: admin.php');
	}

	if (isset($_GET['delete'])) {
		$id = $_GET['delete'];
		$stmt = $pdo->prepare('DELETE FROM perguntas WHERE id = :id');
		$stmt->execute(['id' => $id]);
		header('Location: admin.php');
}
?>

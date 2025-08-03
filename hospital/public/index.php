<?php
	require_once '../src/db.php';

	$pdo = conectarBanco();
	$perguntas = $pdo->query('SELECT id, pergunta FROM perguntas WHERE ativo = TRUE')->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Avaliação de Serviços - HRAV</title>
		<link rel="stylesheet" href="css/style.css">
	</head>
	<body>

		<h1>Avaliação dos Serviços do HRAV</h1>
		<form action="respostas.php" method="POST">
			<?php foreach ($perguntas as $pergunta): ?>
				<label for="pergunta_<?= $pergunta['id'] ?>"><?= $pergunta['pergunta'] ?></label>
				<input type="number" id="pergunta_<?= $pergunta['id'] ?>" name="respostas[<?= $pergunta['id'] ?>]" min="0" max="10" required>
				<br>
			<?php endforeach; ?>
			
			<label for="comentario">Deixe um comentário (opcional):</label>
			<textarea id="comentario" name="comentario"></textarea>
			
			<button type="submit">Enviar Avaliação</button>
		</form>
		<script src="js/script.js"></script>
	</body>
</html>

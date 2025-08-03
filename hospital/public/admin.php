<?php
	include '../src/db.php';
	include '../src/auth.php';

	verificaAutenticacao();  // Função para verificar autenticação do administrador

	$pdo = conectarBanco();
	$perguntas = $pdo->query('SELECT * FROM perguntas')->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Painel Administrativo</title>
		<link rel="stylesheet" href="css/style.css">
	</head>
	<body>

	<h1>Painel Administrativo - HRAV</h1>

	<h2>Cadastro de Perguntas</h2>
	<form action="perguntas.php" method="POST">
		<label for="nova_pergunta">Nova Pergunta:</label>
		<input type="text" id="nova_pergunta" name="nova_pergunta" required>
		<button type="submit">Adicionar Pergunta</button>
	</form>

	<h2>Lista de Perguntas</h2>
	<ul>
		<?php foreach ($perguntas as $pergunta): ?>
			<li><?= $pergunta['pergunta'] ?> - <a href="perguntas.php?delete=<?= $pergunta['id'] ?>">Remover</a></li>
		<?php endforeach; ?>
	</ul>

	<h2>Relatório de Avaliações</h2>
	<!-- Gráficos e tabelas com resultados das avaliações -->

	</body>
</html>

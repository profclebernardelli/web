<?php
	include '../src/auth.php';

	$erro = '';

	if ($_SERVER['REQUEST_METHOD'] == 'POST') {
		$usuario = sanitizeInput($_POST['usuario']);
		$senha = sanitizeInput($_POST['senha']);
		$erro = login($usuario, $senha);
	}
?>

<!DOCTYPE html>
<html lang="pt-BR">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Login Administrativo</title>
		<link rel="stylesheet" href="css/style.css">
	</head>
	<body>
		<h1>Login Administrativo</h1>

		<?php if ($erro): ?>
			<p style="color: red;"><?= $erro ?></p>
		<?php endif; ?>

		<form action="login.php" method="POST">
			<label for="usuario">Usuário:</label>
			<input type="text" id="usuario" name="usuario" required>
			
			<label for="senha">Senha:</label>
			<input type="password" id="senha" name="senha" required>
			
			<button type="submit">Entrar</button>
		</form>
	</body>
</html>

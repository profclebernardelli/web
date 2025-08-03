<?php
	session_start();
	include 'db.php';

	// Função para verificar se o usuário está autenticado
	function verificaAutenticacao() {
		if (!isset($_SESSION['usuario'])) {
			header('Location: login.php');
			exit;
		}
	}

	// Função para realizar o login do administrador
	function login($usuario, $senha) {
		$pdo = conectarBanco();
		$stmt = $pdo->prepare('SELECT * FROM admin WHERE usuario = :usuario');
		$stmt->execute(['usuario' => $usuario]);
		$admin = $stmt->fetch(PDO::FETCH_ASSOC);

		if ($admin && password_verify($senha, $admin['senha_hash'])) {
			$_SESSION['usuario'] = $admin['usuario'];
			header('Location: admin.php');
			exit;
		} else {
			return "Usuário ou senha incorretos.";
		}
	}

	// Função para realizar o logout do administrador
	function logout() {
		session_destroy();
		header('Location: login.php');
		exit;
	}
?>

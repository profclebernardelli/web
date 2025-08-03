<?php
	function conectarBanco() {
		$host = 'localhost';
		$dbname = 'avaliacao_hospital';
		$user = 'postgres';
		$password = '123456';

		$dsn = "pgsql:host=$host;dbname=$dbname";
		try {
			$pdo = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
			return $pdo;
		} catch (PDOException $e) {
			die('Erro ao conectar: ' . $e->getMessage());
		}
	}
?>

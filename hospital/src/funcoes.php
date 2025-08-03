<?php

	// Função para sanitizar entrada de dados (evita ataques XSS)
	function sanitizeInput($data) {
		return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
	}

	// Função para verificar se a string contém apenas números (para validar notas de 0 a 10)
	function isValidScore($score) {
		return is_numeric($score) && $score >= 0 && $score <= 10;
	}

?>

<!DOCTYPE html>
<html lang="pt-BR">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Avaliação Enviada</title>
		<link rel="stylesheet" href="css/style.css">
		<script>
			// Função para redirecionar automaticamente após o timer expirar
			function redirecionar() {
				window.location.href = 'index.php';  // URL para a página de perguntas
			}

			// Definir um timer para redirecionar após 10 segundos
			setTimeout(redirecionar, 10000);
		</script>
	</head>
	<body>

	<h1>Obrigado por sua Avaliação!</h1>
	<p>Sua opinião é muito importante para nós e nos ajuda a melhorar nossos serviços.</p>
	<p>Você será redirecionado para a próxima avaliação em <span id="timer">10</span> segundos.</p>

	<a href="index.php">Clique aqui se não for redirecionado automaticamente.</a>

	<script>
		// Função para atualizar o timer na tela
		let tempoRestante = 10;
		const timerElemento = document.getElementById('timer');

		const atualizarTimer = setInterval(function() {
			tempoRestante--;
			timerElemento.textContent = tempoRestante;

			if (tempoRestante <= 0) {
				clearInterval(atualizarTimer);  // Limpar o intervalo quando chegar a 0
			}
		}, 1000);  // Atualiza o timer a cada 1 segundo
	</script>

	</body>
</html>

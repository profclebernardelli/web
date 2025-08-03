<?php
require_once 'db.php';
require_once 'funcoes.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pdo = conectarBanco();
    $respostas = $_POST['respostas'];
    $comentario = sanitizeInput($_POST['comentario']);

    $stmt = $pdo->prepare('INSERT INTO respostas (id_pergunta, resposta, comentario) VALUES (:id_pergunta, :resposta, :comentario)');
    foreach ($respostas as $id_pergunta => $resposta) {
        $stmt->execute(['id_pergunta' => $id_pergunta, 'resposta' => $resposta, 'comentario' => $comentario]);
    }

    header('Location: obrigado.php');
}
?>

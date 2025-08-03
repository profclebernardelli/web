<?php 
    require_once 'lib/session.php';

    //Inicializar a aplicação, sendo a sessão controlada pela classe session
    //1 - Criar uma instância da classe session que será utilizada na aplicação toda.
    if(!isset($session)) {
        $session = new session();
    }
    echo($session->getStatus() . "<br>");
    $session->iniciaSessao();
    echo "userName: " . $session->buscaDadoSessao("userName") . "<br>";
    $session->gravaDadoSessao("userName", "Cleber");

    $session->getUsuario()->setUserName($session->buscaDadoSessao("userName"));
    echo($session->getStatus() . "<br>");
    echo("Usuário Sessão: " . $session->getUsuarioSessao() . "<br>");
    
    $session->finalizaSessao();

    echo($session->getStatus() . "<br>");
?>
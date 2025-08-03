<!--
    Esta é a primeira parte de um mecanismo de controle de sessão no PHP.
    Ele normalmente será constituído de uma parte inicial - estabelecer a sessão - e requisições subsequentes que irão buscar dados armazenados na sessão
    
    OBS: Por padrão o PHP (quando instalação default), armazena os dados de sessão em arquivo, conforme definido no PHP.INI na chave session.save_handler = files
    Mais informações podem ser obtidas em: http://php.net/session.save-handler
-->
<?php
    /* Etapa 1 - Tentar iniciar uma sessão e validar se ela já está estabelecida */
    session_start();
    $sessionStarted = true;

    /* Caso não exista o dado "usuário" na global $_SESSION então vamos criar */
    if(!isset($_SESSION['usuario'])) {
        /* Caso tenha sido enviado do cliente pelo método POST o identificador do usuário, então vamos armazenar ele na sessão */
        if(isset($_POST['campo_login'])) {
            $_SESSION['usuario'] = $_POST['campo_login'];
            /* Armazenar o timestamp (data/hora) do início da sessão */
            $_SESSION['started'] = time();

            echo "Sessão iniciada e usuário registrado.<br>";
            echo '<a href="01_form_login.php"> Cliqui aqui para continuar<br></a>';
        } else {
            $sessionStarted = false;
        }
    } 
    if($sessionStarted) {
        /* Armazenar o timestamp da última requisição realizada */
        $_SESSION['last_request'] = time();
        /* Calcular o tempo de sessão ativa do usuário */
        $lastReq = strtotime(gmdate("Y-m-d\TH:i:s\Z", $_SESSION['last_request']));
        if(isset($_SESSION['started'])) {
            $startSess =  strtotime(gmdate("Y-m-d\TH:i:s\Z", $_SESSION['started']));
            $timeElapsed = $lastReq-$startSess;
        }
         
        echo "O seu identificador de sessão é: " . session_id()."<br>";
        echo "Dados da sessão:<br>" . print_r($_SESSION) . "<br>";
        if(isset($timeElapsed)) {
            echo "Sua sessão iniciou a: ".$timeElapsed."s<br>";
        }
        echo '<a href="01_form_login.php">Continuar</a>';
    }
?>
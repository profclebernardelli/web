<!--
    Neste exemplo de implementação dados serão armazenados na sessão (server side) e também retornandos para o front-end por meio de 
    dados de cookie.

    Mais informações podem ser obtidas em: https://www.w3schools.com/php/php_cookies.asp
-->
<?php
    /* Etapa 1 - Tentar iniciar uma sessão e validar se ela já está estabelecida */
    session_start();
    $sessionStarted = true;

    if(!isset($_COOKIE["usuario"])) {
        echo "O valor do COOKIE usuário não foi definido! <br>";
    }
    if(!isset($_COOKIE["started"])) {
        echo "O valor do COOKIE time não foi definido! <br>";
    }

    /* Também enviar os dados via cookie */
    setcookie("usuario", "teste", time()+60*5, "/");
    
    /* Caso não exista o dado "usuário" na global $_SESSION então vamos criar */
    if(!isset($_SESSION['usuario'])) {
        /* Caso tenha sido enviado do cliente pelo método POST o identificador do usuário, então vamos armazenar ele na sessão */
        if(isset($_POST['campo_login'])) {
            $_SESSION['usuario'] = $_POST['campo_login'];
            /* Armazenar o timestamp (data/hora) do início da sessão */
            $_SESSION['started'] = time();

            /* Também enviar os dados via cookie */
            setcookie("usuario", $_POST['campo_login'], time()+60*5, "/");
            setcookie("started", $_SESSION['started'], time()+60*5, "/");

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
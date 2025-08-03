<?php 

    /* Função de controle para conectar no banco de dados */
    define("sgbd_host", "localhost");
    define("sgbd_porta", "5432");
    define("sgbd_database", "local");
    define("sgbd_user", "postgre");
    define("sgbd_password", "123456");
    
    $dbconn = null;
    function conectaBancoDados() {
        global $dbconn;
        
        try {
            if($dbconn == null) {
                $connectionString = ' host=' . sgbd_host . 
                                    ' port=' . sgbd_porta .
                                    ' dbname=' . sgbd_database .
                                    ' user=' . sgbd_user .
                                    ' password=' . sgbd_password;

                $dbconn = pg_connect($connectionString);
                if(!$dbconn) {
                    throw new Exception("Erro ao tentar conectar com os parâmetros: $connectionString");
                }
            }
        } catch (\Throwable $e) {
            $dbconn = null;

            exibeMensagem("Houve erro ao tentar conectar no SGBD $e->getMessage()");
        } finally {
            return $dbconn;
        }
    }

    function executaQuery($SQL, $aParams, $connection = null) {
        $result = null;
        try {
            if(!defined($connection)) {
                $connection = conectaBancoDados();
            }
            $result = pg_query_params($connection, $SQL, $aParams);
        } catch (\Throwable $e) {
            exibeMensagem("Houve erro ao executar a Query $e->getMessage()");
        } finally {
            return $result;
        }
    }

    /* Função para exibir mensagem */
    function exibeMensagem($mensagem, $navigateTo = null) {
        echo "<script>
               alert('$mensagem'); " .
             $navigateTo <> null ? "location.href = '$navigateTo';" : "" .
             "</script>";
    }


?>
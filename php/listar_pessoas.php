<?php

    $dbconn = null;

    function conectaBd() {
        global $dbconn;
        
        if(!defined($dbconn)) {
            $dbconn = pg_connect("host=localhost 
                                    port=5432
                                    dbname=local 
                                    user=postgres 
                                    password=123456");
        }    
        return $dbconn;
    }

    function escreveLinhaTabela($dados) {
        var_dump($dados);
    }
    
    if(filter_var($_POST['campo_pesquisa'], FILTER_VALIDATE_INT)) {
        echo "conteudo ok";
    };

    /* É uma boa prática fazer a conexão com o SGBD e qualquer outra operação subsequente dentro de um bloco de exceção */
    try {
        $dbconn = conectaBd();

        /* Etapa 1 - Criar uma instância da classe de conexão e definir os parâmetros de conexão */
        if($dbconn) {
            /* Etapa 2 - Retornar dados pessoa */
            $pesquisa = filter_var($_POST['campo_pesquisa'], FILTER_SANITIZE_SPECIAL_CHARS);

            $result = pg_query($dbconn, "SELECT * FROM TBPESSOA
                                                 WHERE PESNOME ILIKE $pesquisa"
                                      );

            /* Etapa 3 - Buscar os dados da query e percorrer as linhas */
            if(pg_num_rows($result) > 0) {
                while($pessoa = pg_fetch_assoc($result)) {
                    escreveLinhaTabela($pessoa);
                }
            } else {
                echo "Nada encontrado";
            }
        }
    } catch (Exception $e){
        /* Caso ocorra algum erro, então exibir mensagem */
        echo $e->getMessage();
    }
?>
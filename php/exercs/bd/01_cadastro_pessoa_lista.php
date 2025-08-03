<!--
    Obter os dados do formulário e armazenar no SGBD Postgres.
-->
<?php
    try {
        /* Etapa 1 - Criar uma instância da classe de conexão e definir os parâmetros de conexão */
        $dbconn = pg_connect("host=localhost port=5432 dbname=local user=postgres password=123456");
        if($dbconn) {
            /* Etapa 2 - Fazer query para buscar os dados */
            $termoBusca = $_POST["campo_primeiro_nome"];    

            $result = pg_query_params($dbconn, "SELECT * FROM  TBPESSOA
                                          WHERE PESNOME ILIKE $1",
                                      array($termoBusca));

            if(pg_num_rows($result) == 0) { 
               echo "NAda encontrado";     
            } else {
                while($row = pg_fetch_assoc($result)) {
                    echo print_r($row) . "<br>";
                }
            }
        }
    } catch (Exception $e){
        /* Caso ocorra algum erro, então exibir mensagem */
        echo $e->getMessage();
    }
?>
<!--
    Para conectar ao SGBD postgres iremos utilizar a extensão PDO do PHP.

    Mais informações podem ser obtidas em: https://www.php.net/manual/en/function.pg-connect.php
-->
<?php
    /* É uma boa prática fazer a conexão com o SGBD e qualquer outra operação subsequente dentro de um bloco de exceção */
    try {
        /* Etapa 1 - Criar uma instância da classe de conexão e definir os parâmetros de conexão */
        $dbconn = pg_connect("host=localhost 
                              port=5432
                              dbname=local 
                              user=postgres 
                              password=123456");
        if($dbconn) {
            echo "database conectado..";

            /* Etapa 2 - Fazer uma query simples - retornará a quantidade de tabelas no database */
            $result = pg_query($dbconn, "SELECT COUNT(*) AS QTDTABS FROM PG_TABLES");

            /* Etapa 3 - Buscar os dados da query e percorrer as linhas */
            while($row = pg_fetch_assoc($result)) {
                echo "<br>Result: ".$row['qtdtabs'];
            }
        }
    } catch (Exception $e){
        /* Caso ocorra algum erro, então exibir mensagem */
        echo $e->getMessage();
    }
?>
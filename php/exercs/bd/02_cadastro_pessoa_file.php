<!--
    Obter os dados do formulário e armazenar no SGBD Postgres.
-->
<?php
    if(isset($_POST['campo_primeiro_nome'])) {
        try {
            /* Etapa 1 - Criar um objeto apontando para um arquivo JSON de saída 
                Mais info: https://www.php.net/manual/pt_BR/function.fopen.php */
            $file = fopen("cad_pessoa.json", "a+");
            if($file) {
                /* Etapa 2 - Preparar o array de dados para ser gravado no formato JSON */
                $dados = json_encode(array("primeiro_nome" => $_POST['campo_primeiro_nome'],
                                            "sobrenome" => $_POST['campo_sobrenome'],
                                            "email" => $_POST['campo_email'],
                                            "password" => $_POST['campo_password'],
                                            "cidade" => $_POST['campo_cidade'],
                                            "estado" => $_POST['campo_estado'])) . PHP_EOL;

                /* Etapa 3 - Escrever a linha no arquivo (retorna o número de bytes escritos ou FALSE) */
                $result = fwrite($file, $dados);
                if($result) {
                    echo "<br>Dados inseridos com sucesso. <a href='02_cadastro_pessoa_file.html'>Clique para voltar</a>";
                } else {
                    echo "<br>Result: ".$row['qtdtabs'];
                };
            }   
        } catch (Exception $e){
            /* Caso ocorra algum erro, então exibir mensagem */
            echo $e->getMessage();
        } finally {
            fclose($file);
        }
    } else {
        echo "<script>alert('Dados não foram passados')</script>";
    }
?>
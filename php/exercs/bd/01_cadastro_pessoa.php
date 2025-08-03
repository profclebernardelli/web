<!--
    Obter os dados do formulário e armazenar no SGBD Postgres.
-->
<?php
    require_once "funcoes.php";

    try {
        /* Etapa 1 - Conectar no SGBD */
        $dbconn = conectaBancoDados();

        /* Etapa 2 - Preparar o array de dados para ser enviado ao SGBD */
        $aDados = array($_POST['campo_primeiro_nome'],
                        $_POST['campo_sobrenome'],
                        $_POST['campo_email'],
                        $_POST['campo_password'],
                        $_POST['campo_cidade'],
                        $_POST['campo_estado']);

        /* Etapa 3 - Fazer a query de inserção dos dados (DML) com o array de valores */
        $result = executaQuery("INSERT INTO TBPESSOA 
                                    (PESNOME, PESSOBRENOME, PESEMAIL, PESPASSWORD, PESCIDADE, PESESTADO)
                                VALUES 
                                    ($1, $2, $3, $4, $5, $6)",
                                $aDados); 
        if($result) {
            exibeMensagem("Dados inseridos com sucesso", "/php/exercs/bd/01_cadastro_pessoa.html");
        } else {
            exibeMensagem("Houve falha ao processar a inclusão. Tente novamente");
        }
    } catch (Exception $e){
        /* Caso ocorra algum erro, então exibir mensagem */
        exibeMensagem("Houve falha ao processar a inclusão. " . $e->getMessage());
    }
?>
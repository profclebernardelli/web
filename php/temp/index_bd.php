<?php 

    require_once "lib/conexaobd.php";
    require_once "lib/query.php";
    
    $bd = new Conexaobd();
    $bd->setHost("127.0.0.1");
    $bd->setPorta(5432);
    $bd->setDatabase("postgres");
    $bd->setUser("postgres");
    $bd->setPassword("123456");
    if(!$bd->conecta()) {
        echo "Erro de conexão";
    } else {
        $query = new Query($bd);
        $query->setSql("SELECT * FROM TESTE");
        $query->update("teste", 
                       Array("nome"), 
                       Array("Cleber"),
                       "codigo = 1");
        if($query->Open()) {
            if($query->getQuantidadeLinhas() > 0) {
                while($linha = $query->getNextRow()) {
                    var_dump($linha);
                }    
            } else {
                echo "Nenhum registro encontrado";
            }
        } else {
            echo "Erro ao execuar query.";
        }
    }

?>
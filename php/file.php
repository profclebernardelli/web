<?php 

    define("arquivo", "labs/dados.txt");
    
    if(file_exists(arquivo)) {

        $conteudoArquivo = file(arquivo);

        $conteudoArquivoJSON = json_encode($conteudoArquivo);

        file_put_contents("dados2.json", $conteudoArquivoJSON);
    } else {
        echo "Arquivo não existe";
    }


?>
<?php

    require_once "01_pessoa.php";

    $nome = "Cleber";
    $sobreNome = "Nardelli";

    $nomeCompleto = getNomeCompleto($nome, $sobreNome);

    echo $nomeCompleto;

?>
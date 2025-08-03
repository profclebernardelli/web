<?php

    require_once "model\\pessoa.php";
    require_once "model\\contato.php";
    require_once "model\\endereco.php";

    $pessoa1 = new \app\model\Pessoa;
    $pessoa1->setNome("Cleber");
    $pessoa1->setSobreNome("Nardelli");
    $pessoa1->setDataNascimento(new DateTime("1981-11-01"));
    $pessoa1->setCpfCnpj("000.000.000-00");

    //Definindo os dados de contato
    $pessoa1->getTelefone()->setTipo(1);
    $pessoa1->getTelefone()->setNome("Telefone Celular");
    $pessoa1->getTelefone()->setValor("47 989888899");

    //Definindo os dados de endereço
    $pessoa1->getEndereco()->setLogradouro("Rua Xv de Novembro");
    $pessoa1->getEndereco()->setBairro("Centro");

    $pessoa2 = new \app\model\Pessoa;
    $pessoa2->setNome("Pai");
    $pessoa2->setSobreNome("Nardelli");
    $pessoa2->setDataNascimento(new DateTime("1970-11-01"));
    $pessoa2->setCpfCnpj("000.000.000-00");

    //Definindo os dados de contato
    $pessoa2->getTelefone()->setTipo(1);
    $pessoa2->getTelefone()->setNome("Telefone Celular");
    $pessoa2->getTelefone()->setValor("47 989a2112312");

    //Definindo os dados de endereço
    $pessoa2->getEndereco()->setLogradouro("Rua 7 de Setembro");
    $pessoa2->getEndereco()->setBairro("Centro");

    $aPessoas = Array("Pessoa1" => $pessoa1, "Pessoa2" => $pessoa2);
    file_put_contents("dados_pessoas.txt", $aPessoas);

    //echo retornaNomeCompletoPessoa("Cleber", "Nardelli");

?>
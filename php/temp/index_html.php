<?php 
    require_once "lib/htmlelement.php";
    require_once "lib/htmltable.php";
    require_once "lib/htmlinput.php";

    $table = new htmlTable();
    $table->setName("tabl");
    $table->setId("idTabl");
    $table->setNumColunas(3);
    $table->setNumLinhas(4);
    $table->setStyle("background-color:green");

    $input = new htmlInput();
    $input->setTitulo("Senha");
    $input->setValorDefault("1234");

    $form = new htmlForm();
    $form->addElement($table);
    $form->addElement($input);

    $html = $table->renderHtml() . "<br>" .
            $input->renderHtml();
    
    echo $html;
?>
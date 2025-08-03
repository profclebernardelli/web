<!--
    Criar um array bidimensional de 10x4 com valores aleatório (rand(0,100)) e exibir os valores identificando cada uma das posições do Array
-->
<?php
    for ($linha=0; $linha < 10; $linha++) {
        for ($coluna=0; $coluna < 4; $coluna++) { 
            $array[$linha][$coluna] = rand(0, 100);    
        }        
    }
    print_r($array);
?>
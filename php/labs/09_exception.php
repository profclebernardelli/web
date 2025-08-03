<?php 

    function calculaPercentual(int $valor, int $desconto) {
        if($desconto > 0) { 
            $valorFinal = $valor - $desconto;
            return $valorFinal;    
        } else {
            throw new Exception("Desconto deve ser maior que zero.", 2);
        }
    }

    try {
        if(isset($_REQUEST["valor"]) && isset($_REQUEST["desconto"])) {
            $valorFinal = calculaPercentual($_REQUEST["valor"], $_REQUEST["desconto"]);
            echo "Valor Final: " . $valorFinal;
        } else {
            throw new Exception("Parâmetros inválidos", 1);            
        }
    } catch (\Throwable $excecao) {
        echo $excecao->getMessage();
    }

?>
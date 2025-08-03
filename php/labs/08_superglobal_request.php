<?php 

    function calculaPercentual($valor, $desconto) {
        $valorFinal = $valor - $desconto;
        return $valorFinal;
    }

    if(isset($_REQUEST["valor"]) && isset($_REQUEST["desconto"])) {
        $valorFinal = calculaPercentual($_REQUEST["valor"], $_REQUEST["desconto"]);
        echo "Valor Final: " . $valorFinal;
    }

?>
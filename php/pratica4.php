<?php 

    function getDesconto() {
        try {
            if(isset($_REQUEST["desconto"])) {
                if(is_numeric($_REQUEST["desconto"])) {
                    return $_REQUEST["desconto"];
                }
            }
        } catch (\Throwable $e) {
            exibeMensagem("Erro ao Obter Valor: " . $e->getMessage());
            return 0;
        }
    }

    function getValor() {
        try {
            if(isset($_REQUEST["valor"])) {
                if(is_numeric($_REQUEST["valor"])) {
                    return $_REQUEST["valor"];
                }
            }
            return 0;
        } catch (\Throwable $e) {
            exibeMensagem("Erro ao Obter Valor: " . $e->getMessage());
            return 0;
        }
    }

    function calculaValorFinal() {
        try {
            $valor = getValor() - getDesconto();
            return $valor;
        } catch (\Throwable $e) {
            exibeMensagem("Erro ao Calcular Valor: " . $e->getMessage());
            return 0;
        }
    }

    function exibeMensagem($mensagem) {
        echo $mensagem;
    }

    exibeMensagem("Valor Final: " . calculaValorFinal());

?>
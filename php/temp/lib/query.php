<?php 
    class Query {
        private $conexaoBd;
        private $sql;
        private $lastQuery;
        private $quantidadeLinhas;
        public function __construct($bd) {
            $this->conexaoBd = $bd;
        }
        public function setSql($sql) {
            $this->sql = $sql;
        }
        public function Open() {
            $this->lastQuery = pg_query($this->conexaoBd->getInternalConnection(), $this->sql);
            if($this->lastQuery) {
                $this->quantidadeLinhas = pg_num_rows($this->lastQuery);
                return true;
            }
        }
        public function getquantidadeLinhas() {
            return $this->quantidadeLinhas;
        }
        public function getNextRow() {
            if($this->lastQuery) {
                return pg_fetch_assoc($this->lastQuery);
            } else {
                throw new Exception("Não existe query aberta.", 1);
            }
        }
        public function update($stabela, $aColunas, $aValores, $sWhere) {
            for ($iCampo = 1; $iCampo <= count($aColunas); $iCampo++) {
                $varCol = "$".$iCampo;
            }

            $result = pg_query_params($this->conexaoBd->getInternalConnection(), 
                                      "UPDATE " . $stabela . " SET " . $aColunas . " = " . $varCol . " WHERE " . $sWhere, 
                                      $aValores);
            return $result;
        }


    }

?>
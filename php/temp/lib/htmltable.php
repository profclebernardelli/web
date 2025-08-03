<?php 

    class htmlTable extends htmlElement {
        private $numColunas;
        private $numLinhas;

        public function setNumColunas($num) {
            $this->numColunas = $num;
        }
        public function setNumLinhas($num) {
            $this->numLinhas = $num;
        }
        public function renderHtml() {
            $html = "<table " . $this->getElementBase() . "> " . 
                      $this->getTableBody() .            
                    "</table>";
            return $html;
        }

        private function getTableBody() {
            $html = "";
            for($linha = 0; $linha < $this->numLinhas; $linha++) {
                $html .= "<tr>";
                for($coluna = 0; $coluna < $this->numColunas; $coluna++) {
                    $html .= "<td>" . $linha . "->" . $coluna . "</td>";
                }
                $html .= "</tr>";
            }
            return $html;
        }
        
    }

?>
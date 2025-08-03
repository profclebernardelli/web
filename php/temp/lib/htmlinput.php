<?php 

    class htmlInput extends htmlElement {
        private $titulo;
        private $valorDefault;
        private $senha;
        public function setTitulo($titulo) {
            $this->titulo = $titulo;
        }
        public function setValorDefault($valor) {
            $this->valorDefault = $valor;
        }
        public function renderHtml() {
            $html = $this->getLabel().
                    '<input type="password">'. 
                      $this->valorDefault.   
                    '</input>';
            return $html;
        }
        
        private function getLabel() {
            $html = '<label for=' . $this->getName() . '>' . $this->titulo . ':</label>';
            return $html; 
        }

    }

?>
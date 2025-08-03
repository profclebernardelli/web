<?php 

    abstract class htmlElement {
        private $name;
        private $id;
        private $style;

        abstract function renderHtml();

        public function setName($name) {
            $this->name = $name;
        }
        public function getName() {
            return $this->name;
        }
        public function setId($id) {
            $this->id = $id;
        }
        public function setStyle($style) {
            $this->style = $style;
        }
        public function getElementBase() {
            $html = 'name="' . $this->name . '"' .
                    'id="' . $this->id . '"' .
                    'style="' . $this->style . '"';
            return $html;
        }
    }

?>
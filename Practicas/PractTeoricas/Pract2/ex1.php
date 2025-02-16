<?php

class Cotxe {
    public $marca;
    public $model;

    public function __construct($marca, $model) {
        $this->marca = $marca;
        $this->model = $model;
    }

    public function descripcio() {
        return "El cotxe és un " . $this->marca . " model " . $this->model . ".";
    }
}

$cotxe = new Cotxe("Toyota", "Corolla");

echo $cotxe->descripcio();
?>

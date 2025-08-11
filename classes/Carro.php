<?php
class Carro {
    public $marca;
    public $modelo;
    public $ano;
    public $placa;
    public $cor;

    public function __construct($marca, $modelo, $ano, $placa, $cor) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->ano = $ano;
        $this->placa = $placa;
        $this->cor = $cor;
    }
}
?>
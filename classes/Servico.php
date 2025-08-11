<?php
class Servico {
    public $tipo;
    public $descricao;
    public $tecnico;
    public $duracao;
    public $preco;

    public function __construct($tipo, $descricao, $tecnico, $duracao, $preco) {
        $this->tipo = $tipo;
        $this->descricao = $descricao;
        $this->tecnico = $tecnico;
        $this->duracao = $duracao;
        $this->preco = $preco;
    }
}
?>
<?php
class Produto {
    public $nome;
    public $marca;
    public $modelo;
    public $preco;
    public $quantidade;
    public $fornecedor;
    public $codigo;
    public $descricao;
    public $peso;
    public $categoria;

    public function __construct($nome, $marca, $modelo, $preco, $quantidade, $fornecedor, $codigo, $descricao, $peso, $categoria) {
        $this->nome = $nome;
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->preco = $preco;
        $this->quantidade = $quantidade;
        $this->fornecedor = $fornecedor;
        $this->codigo = $codigo;
        $this->descricao = $descricao;
        $this->peso = $peso;
        $this->categoria = $categoria;
    }
}
?>
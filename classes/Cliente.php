<?php
class Cliente {
    public $nome;
    public $cpf;
    public $telefone;
    public $email;
    public $endereco;
    public $cidade;
    public $estado;
    public $cep;
    public $genero;
    public $dataNascimento;

    public function __construct($nome, $cpf, $telefone, $email, $endereco, $cidade, $estado, $cep, $genero, $dataNascimento) {
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->telefone = $telefone;
        $this->email = $email;
        $this->endereco = $endereco;
        $this->cidade = $cidade;
        $this->estado = $estado;
        $this->cep = $cep;
        $this->genero = $genero;
        $this->dataNascimento = $dataNascimento;
    }
}
?>
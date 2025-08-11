<?php
class Cliente{
    public $nome;
    public $telefone;
    public $email;
    public $idade;
    public $genero;
    public $cpf;
    public $rg;
    public $tamanho;
    public $cidade;
    public $estado;

    public function __construct($nome, $telefone, $email,$idade, $genero, $cpf, $rg, $tamanho, $cidade, $estado) {
        $this->nome = $nome;
        $this->telefone = $telefone;
        $this->email = $email;
        $this->idade = $idade;
        $this->genero = $genero;
        $this-> cpf= $cpf;
        $this->rg = $rg;
        $this-> tamanho= $tamanho;
        $this->cidade = $cidade;
        $this->estado = $estado;
    }
}
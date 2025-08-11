<?php
class Produto {
    public $nome;
    public $preco;
    public $tamanho;
    public $qualidade;
    public $marca;
    public $cor;
    public $funcao;
    public $fornecedor;
    public $garantia;
    public $complexidade;

    public function __construct($nome, $preco, $tamanho,$qualidade, $marca, $cor, $funcao, $fornecedor, $garantia, $complexidade) {
        $this->nome = $nome;
        $this->preco = $preco;
        $this->tamanho = $tamanho;
        $this->qualidade = $qualidade;
        $this->marca = $marca;
        $this->cor = $cor;
        $this->funcao = $funcao;
        $this->fornecedor = $fornecedor;
        $this-> garantia= $garantia;
        $this-> complexidade= $complexidade;
    }







public function somarProdutos($produto, $produtos2): mixed
 {

 return $total = $produto + $produtos2;
 }

}
?>
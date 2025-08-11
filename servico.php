<?php
class Servico {
    public $descricao;
    public $preco;
    public $tempo;
    public $qualidade;
    public $adicional;

    public function __construct($descricao, $preco,$tempo, $qualidade, $adicional) {
        $this->descricao = $descricao;
        $this->preco = $preco;
        $this->tempo = $tempo;
        $this->qualidade = $qualidade;
        $this->adicional = $adicional;
    }
}
?>
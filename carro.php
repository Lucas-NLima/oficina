
<?php
class Carro {
    public $marca;
    public $modelo;
     public $ano;
     public $cor;
     public $placa;



    public function __construct($modelo, $marca, $ano,$cor, $placa) {
        $this->modelo =$modelo;
        $this->marca =$marca;
        $this->ano =$ano;
        $this->cor =$cor;
        $this->placa =$placa;
       
    }

    public function mostrarDados() {
        return "Modelo: $this->modelo <br/>Marca: $this->marca <br/>Ano: $this->ano";
    }
}

echo "voce esta no carro";
?>
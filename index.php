
    
​

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php


require_once('index.php');
require_once('cliente.php');
require_once('carro.php');
require_once('produto.php');
require_once('servico.php');

echo "<div class='container'>";


$cliente = new Cliente("livia", "996454469","luizgustavo3@gmail.com","24","masculino","43520987865","5768378748376","1,70","assis","são paulo");


echo '<div class "echo">' . $cliente->nome . '</div>';
echo '<div class "echo">' . $cliente->telefone. '</div>';
echo '<div class "echo">' . $cliente->email. '</div>';
echo '<div class "echo">' . $cliente->idade. '</div>';
echo '<div class "echo">' . $cliente->genero. '</div>';
echo '<div class "echo">' . $cliente->cpf. '</div>';
echo '<div class "echo">' . $cliente->rg. '</div>';
echo '<div class "echo">' . $cliente->tamanho. '</div>';
echo '<div class "echo">' . $cliente->cidade. '</div>';
echo '<div class "echo">' . $cliente->estado. '</div>';

echo "</div>";

echo "<div class='container'>";


$carro = new Carro("mercedes amg gt63 s e-perfomance","mercedes","2019","branco","bn235jkmk" );

echo '<div class "echo">' .  $carro->modelo . "</div>";
echo '<div class "echo">' .  $carro->marca . "</div>";
echo '<div class "echo">' .  $carro->ano . "</div>";
echo '<div class "echo">' .  $carro->cor . "</div>";
echo '<div class "echo">' .  $carro->placa . "</div>";

echo "</div>";


echo "<div class='container'>";


$produto = new produto("artwax",250,"30cm", "media", "btb","cinza","designe","aik","4 meses","média"  );

echo '<div class "echo">' . $produto->nome ."</div>";
echo '<div class "echo">' . $produto->preco ."</div>";
echo '<div class "echo">' . $produto -> preco. "</div>";
echo '<div class "echo">' . $produto -> tamanho ."</div>";
echo '<div class "echo">' . $produto -> qualidade. "</div>";
echo '<div class "echo">' . $produto -> marca . "</div>";
echo '<div class "echo">' . $produto -> cor . "</div>";
echo '<div class "echo">' . $produto -> funcao . "</div>";
echo '<div class "echo">' . $produto -> fornecedor ."</div>";
echo '<div class "echo">' . $produto -> garantia ."</div>";
echo '<div class "echo">' . $produto -> complexidade ."</div>";

echo "</div>";



echo "<div class='container'>";

$servico = new servico("rapido e bom",30.000,"6 meses", "completo","lavagem");

echo '<div class "echo">' .  $servico->descricao . "</div>";
echo '<div class "echo">' .  $servico->preco . "</div>";
echo '<div class "echo">' .  $servico->tempo . "</div>";
echo '<div class "echo">' .  $servico->qualidade . "</div>";
echo '<div class "echo">' .  $servico->adicional . "</div>";

echo "</div>";



echo "<div class='container'>";

echo " o valor final é: R$" . $produto ->somarProdutos($produto -> preco, $servico -> preco);

echo "</div>";


?>

   
</body>
</html>



</body>
</html>
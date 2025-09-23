<?php

$produtos = [
    "Arroz" => 25.90,
    "Feijão" => 9.50,
    "Macarrão" => 6.30,
    "Óleo" => 8.70,
    "Açúcar" => 5.20
];


$total = 0;


echo "<h2>Lista de Produtos</h2>";
foreach ($produtos as $nome => $preco) {
    echo "Produto: $nome - Preço: R$ " . number_format($preco, 2, ',', '.') . "<br>";
    $total += $preco;
}


echo "<strong>Valor total: R$ " . number_format($total, 2, ',', '.') . "</strong>";
?>

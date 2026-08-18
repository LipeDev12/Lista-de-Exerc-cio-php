<?php

$preco = 50.00;
$quantidade = 5;

$total = $preco * $quantidade;

if ($total >= 200.00) {
    $totalFinal = $total * 0.90; // Aplica 10% de desconto
    echo "Valor total: R$ " . number_format($total, 2, ',', '.') . "<br>";
    echo "Valor com desconto (10%): R$ " . number_format($totalFinal, 2, ',', '.');
} else {
    echo "Valor final da compra: R$ " . number_format($total, 2, ',', '.');
}

?>
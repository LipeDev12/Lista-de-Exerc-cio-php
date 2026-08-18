<?php

$notas = [7, 8.5, 6, 9, 5.5];

$soma = 0;
$maior = $notas[0];
$menor = $notas[0];

foreach ($notas as $nota) {
    $soma += $nota;

    if ($nota > $maior) {
        $maior = $nota;
    }

    if ($nota < $menor) {
        $menor = $nota;
    }
}

$media = $soma / count($notas);

echo "Média da turma: " . number_format($media, 1, ",", ".") . "<br>";
echo "Maior nota: " . $maior . "<br>";
echo "Menor nota: " . $menor;

?>
<?php

$n = [
    "Ana" => 8,
    "Bruno" => 6,
    "Carlos" => 9,
    "Mariana" => 5,
    "João" => 7
];

$t = 0; 
$qtd = 5;  

echo "<h2>Notas dos Alunos</h2>";

foreach ($n as $a => $n) {
    $t += $n;

    if ($n >= 7) {
        echo "$a: $n - <span style='color:blue;'>APROVADO</span><br>";
    } else {
        echo "$a: $n - <span style='color:red;'>REPROVADO</span><br>";
    }
}

$m = $t / $qtd;
echo "<br><strong>Média da turma: $m</strong>";
?>
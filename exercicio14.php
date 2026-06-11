<?php

$alunos = [
    "Eduardo" => 8.5,
    "Felipe" => 7.0,
    "Ana" => 9.5,
    "Bruno" => 6.0
];

$soma = 0;
$totalAlunos = count($alunos);

echo "Notas dos Alunos:";


foreach ($alunos as $nome => $nota) {
    echo "Aluno: $nome | Nota: $nota<br>";
    $soma += $nota;
}


$mediaGeral = $soma / $totalAlunos;

echo "<br><b>Média Geral da Turma: " . number_format($mediaGeral, 2) . "</b>";
?>
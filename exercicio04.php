 <?php
$alunos = [
    "Lucas" => 8,
    "Ana" => 7,
    "Pedro" => 9,
    "Julia" => 6,
    "Clara" => 10
];
$soma = 0;
foreach ($alunos as $nota) {
    $soma += $nota;
}
$media = $soma / count($alunos);

echo "A média da turma é: <b>$media</b><br><br>";

foreach ($alunos as $nome => $nota) {
    if ($nota >= $media) {
        $situacao = "acima da média";
    } else {
        $situacao = "abaixo da média";
    }
     echo "$nome está $situacao com nota $nota.<br>";
}
?>
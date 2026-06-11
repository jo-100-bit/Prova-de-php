 <?php
$nota1 = 6.5;
$nota2 = 5.5;
$faltas = 4;

$media = ($nota1 + $nota2) / 2;

echo "Média: $media | Faltas: $faltas<br>";

if ($media >= 7 && $faltas <= 3) {
    echo "Situação: <b>Aprovado</b>";
} 
elseif ($media >= 5 && $media <= 6.9) {
    
    if ($faltas > 5) {
        echo "Situação: <b>Reprovado</b> (Muitas faltas na recuperação)";
    } else {
        echo "Situação: <b>Em recuperação</b>";
    }
} 
else {
    
    echo "Situação: <b>Reprovado</b>";
}
?>
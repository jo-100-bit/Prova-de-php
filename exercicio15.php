<?php
// Número para calcular o fatorial
$n = 5; 
$resultado = 1;
$contador = $n;

// O loop acontece enquanto o contador for maior que 1
while ($contador > 1) {
    $resultado *= $contador; // Multiplica o resultado pelo valor atual do contador
    $contador--;            // Diminui o contador para a próxima rodada
}

echo "O fatorial de $n é: <b>$resultado</b>";
?>
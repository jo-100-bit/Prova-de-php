<?php
/**
 * Função para calcular a potência
 * @param number $base
 * @param number $expoente
 * @return number
 */
function calculaPotencia($base, $expoente) {
    // Opção 1: Usando o operador de exponenciação (mais moderno)
    $resultado = $base ** $expoente;
    
    // Opção 2: Usando a função nativa pow()
    // $resultado = pow($base, $expoente);
    
    return $resultado;
}

// Valores escolhidos para teste
$b = 2;
$e = 3;

$resultadoFinal = calculaPotencia($b, $e);

echo "O resultado de $b elevado a $e é: <b>$resultadoFinal</b>";
?>
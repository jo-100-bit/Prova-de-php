<?php
/**
 * Função para converter graus Celsius para Fahrenheit
 * @param number $celsius
 * @return number
 */
function celsiusParaFahrenheit($celsius) {
    // A fórmula matemática é: (Celsius * 9/5) + 32
    $fahrenheit = ($celsius * 9 / 5) + 32;
    
    return $fahrenheit;
}

// Exemplo de uso para teste
$tempC = 25;
$tempF = celsiusParaFahrenheit($tempC);

echo "A temperatura de $tempC °C equivale a <b>$tempF °F</b>.";
?>
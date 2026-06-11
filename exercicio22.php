<?php
/**
 * Função para verificar se um número é Par ou Ímpar
 * @param int $numero
 * @return string
 */
function parOuImpar($numero) {
    // O operador % (módulo) retorna o resto da divisão por 2
    // Se o resto for 0, o número é par
    if ($numero % 2 == 0) {
        return "Par";
    } else {
        return "Ímpar";
    }
}

// Exemplos de teste
$num1 = 10;
$num2 = 7;

echo "O número $num1 é: <b>" . parOuImpar($num1) . "</b><br>";
echo "O número $num2 é: <b>" . parOuImpar($num2) . "</b>";
?>
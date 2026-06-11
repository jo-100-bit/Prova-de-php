<?php
/**
 * Função para somar todos os elementos de um array
 * @param array $numeros
 * @return number
 */
function somarArray($numeros) {
    $somaTotal = 0;

    // Percorre cada elemento do array e acumula o valor
    foreach ($numeros as $valor) {
        $somaTotal += $valor;
    }

    return $somaTotal;
}

// Exemplo de uso para validar a função
$meuArray = [10, 20, 30, 40, 50];
$resultado = somarArray($meuArray);

echo "A soma de todos os elementos do array é: <b>$resultado</b>";
?>
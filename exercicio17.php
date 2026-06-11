<?php
/**
 * Função para calcular a média de um array de números
 * @param array $notas
 * @return float
 */
function calculaMedia($notas) {
    // 1. Verifica se o array não está vazio para evitar divisão por zero
    if (count($notas) === 0) {
        return 0;
    }

    $soma = 0;
    // 2. Soma todos os valores do array fornecido
    foreach ($notas as $nota) {
        $soma += $nota;
    }

    // 3. Calcula a média e retorna o resultado
    $media = $soma / count($notas);
    return $media;
}

// Exemplo de uso para testar a função
$listaDeNotas = [8.5, 7, 10, 6.5, 9];
$resultadoFinal = calculaMedia($listaDeNotas);

echo "A média das notas fornecidas é: <b>" . number_format($resultadoFinal, 2) . "</b>";
?>
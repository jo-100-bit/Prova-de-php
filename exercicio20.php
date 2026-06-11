<?php
/**
 * Função recursiva para encontrar o maior valor em arrays multidimensionais
 * @param array $array
 * @return number|null
 */
function encontraMaior($array) {
    $maiorValor = null;

    foreach ($array as $item) {
        // Se o item atual for um array, chama a função novamente (recursão)
        if (is_array($item)) {
            $valorCandidato = encontraMaior($item);
        } else {
            // Se for um número, usa o próprio valor
            $valorCandidato = $item;
        }

        // Atualiza o maior valor encontrado até agora
        if ($maiorValor === null || $valorCandidato > $maiorValor) {
            $maiorValor = $valorCandidato;
        }
    }

    return $maiorValor;
}

// Exemplo de teste com profundidades diferentes
$dados = [3, 5, [10, 45, [99, 2]], 15];
$resultado = encontraMaior($dados);

echo "O maior valor encontrado no array é: <b>$resultado</b>";
?>
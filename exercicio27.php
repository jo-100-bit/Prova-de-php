<?php
/**
 * Exercício 27: Calcula a média e arredonda para duas casas decimais
 * @param array $notas
 * @return float
 */
function calcularMedia($notas) {
    // Verifica se o array está vazio para evitar divisão por zero
    if (empty($notas)) {
        return 0.00;
    }

    $soma = array_sum($notas);
    $quantidade = count($notas);
    $media = $soma / $quantidade;

    // Retorna a média arredondada para duas casas decimais
    return round($media, 2);
}

// Exemplo de teste
$notasAluno = [8.5, 7.25, 9.0, 6.8];
$mediaFinal = calcularMedia($notasAluno);

echo "A média final arredondada é: <b>$mediaFinal</b>";
?>
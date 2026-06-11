<?php
/**
 * Função que retorna o menor e o maior valor de um array
 * @param array $numeros
 * @return array
 */
function minimoMaximo($numeros) {
    if (empty($numeros)) return ["minimo" => null, "maximo" => null];

    // Usando as funções nativas do PHP para maior eficiência
    return [
        "minimo" => min($numeros),
        "maximo" => max($numeros)
    ];
}

// Teste
$valores = [45, 12, 89, 3, 27];
$resultado = minimoMaximo($valores);

echo "Mínimo: " . $resultado['minimo'] . " | Máximo: " . $resultado['maximo'];
?>
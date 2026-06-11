<?php
/**
 * Função para filtrar números maiores que 10
 * @param array $numeros
 * @return array
 */
function filtrarMaioresQueDez($numeros) {
    $resultado = [];

    foreach ($numeros as $num) {
        // Verifica se o número atual é maior que 10
        if ($num > 10) {
            // Adiciona o número ao array de resultados
            $resultado[] = $num;
        }
    }

    return $resultado;
}

// Exemplo de uso para teste
$meuArray = [2, 15, 8, 21, 10, 33, 5];
$numerosFiltrados = filtrarMaioresQueDez($meuArray);

echo "Números maiores que 10: <b>" . implode(", ", $numerosFiltrados) . "</b>";
?>
<?php
/**
 * Função para contar quantas vezes um valor aparece em um array
 * @param array $array
 * @param mixed $valorBusca
 * @return int
 */
function contarOcorrencias($array, $valorBusca) {
    $contador = 0;

    foreach ($array as $item) {
        // Se o item atual for igual ao valor procurado, incrementa o contador
        if ($item === $valorBusca) {
            $contador++;
        }
    }

    return $contador;
}

// Exemplo de uso para teste
$lista = [1, 5, 2, 5, 8, 5, 10];
$valor = 5;
$total = contarOcorrencias($lista, $valor);

echo "O valor $valor aparece <b>$total</b> vezes no array.";
?>
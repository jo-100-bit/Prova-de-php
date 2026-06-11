<?php
/**
 * Função para verificar se um valor existe no array
 * @param array $array
 * @param mixed $valor
 * @return boolean
 */
function contemValor($array, $valor) {
    // Percorre o array em busca do valor
    foreach ($array as $item) {
        if ($item === $valor) {
            return true; // Retorna true assim que encontrar
        }
    }

    // Se percorrer todo o loop e não encontrar, retorna false
    return false;
}

// Exemplo de uso para teste
$frutas = ["Maçã", "Banana", "Morango", "Uva"];
$busca = "Banana";

if (contemValor($frutas, $busca)) {
    echo "O valor '$busca' <b>foi encontrado</b> no array.";
} else {
    echo "O valor '$busca' <b>não existe</b> no array.";
}
?>
<?php
/**
 * Exercício 30: Ordenar array associativo pelas idades (valores)
 * @param array $pessoas
 * @return array
 */
function ordenarAssociativo($pessoas) {
    // asort() ordena o array pelos valores mantendo a associação das chaves
    asort($pessoas);
    
    return $pessoas;
}

// Exemplo de uso para teste
$turma = [
    "Eduardo" => 20,
    "Ana"     => 18,
    "Bruno"   => 22,
    "Felipe"  => 19
];

$turmaOrdenada = ordenarAssociativo($turma);

echo "Lista ordenada por idade:<br>";
foreach ($turmaOrdenada as $nome => $idade) {
    echo "$nome: <b>$idade anos</b><br>";
}
?>
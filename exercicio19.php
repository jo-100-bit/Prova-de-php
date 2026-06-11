<?php
/**
 * Função que verifica se uma string é um palíndromo
 * @param string $texto
 * @return boolean
 */
function ehPalindromo($texto) {
    // 1. Limpeza da string: remove espaços e converte para minúsculas
    // Isso garante que "Arara" ou "Ame a ema" sejam validados corretamente
    $textoLimpo = str_replace(' ', '', strtolower($texto));
    
    // 2. Inverte a string limpa
    $textoInvertido = strrev($textoLimpo);
    
    // 3. Compara a string original (limpa) com a invertida
    if ($textoLimpo === $textoInvertido) {
        return true;
    } else {
        return false;
    }
}

// Exemplo de uso para testar
$palavra = "Radar";

if (ehPalindromo($palavra)) {
    echo "A palavra '$palavra' <b>é um palíndromo</b>.";
} else {
    echo "A palavra '$palavra' <b>não é um palíndromo</b>.";
}
?>
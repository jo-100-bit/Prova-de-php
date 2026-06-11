 <?php
/**
 * Função para verificar se um número é primo
 * @param int $n
 * @return boolean
 */
function verificarPrimo($n) {
    if ($n <= 1) return false;
    
    // Testa divisores de 2 até a raiz quadrada do número
    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i == 0) {
            return false;
        }
    }
    return true;
}

// Teste
$num = 17;
echo "O número $num " . (verificarPrimo($num) ? "é primo" : "não é primo") . ".";
?>
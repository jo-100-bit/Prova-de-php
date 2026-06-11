<?php
/**
 * Exercício 37: Contador de visitas persistente por 1 hora
 */

$nomeCookie = "contador";
$tempoExpiracao = time() + 3600; // 1 hora (3600 segundos)

// 1. Verifica se o cookie já existe
if (isset($_COOKIE[$nomeCookie])) {
    // Incrementa o valor atual em 1
    $visitas = $_COOKIE[$nomeCookie] + 1;
} else {
    // Se expirou ou não existe, reinicia a contagem
    $visitas = 1;
}

// 2. Salva o novo valor no cookie
setcookie($nomeCookie, $visitas, $tempoExpiracao, "/");

// 3. Exibe a mensagem ao usuário
echo "Você visitou esta página <b>" . $visitas . "</b> vez(es) na última hora.";
?>
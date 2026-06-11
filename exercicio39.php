<?php
/**
 * Exercício 39: Registro de data e hora do último acesso
 */

$nomeCookie = "ultimo_acesso";
$agora = date("d/m/Y H:i:s");
$expiracao = time() + (30 * 24 * 60 * 60); // 30 dias

// 1. Exibe o último acesso se o cookie existir
if (isset($_COOKIE[$nomeCookie])) {
    echo "Seu último acesso foi em: <b>" . $_COOKIE[$nomeCookie] . "</b><br>";
} else {
    echo "Este é o seu primeiro acesso!<br>";
}

// 2. Atualiza o cookie com a data/hora atual
setcookie($nomeCookie, $agora, $expiracao, "/");
echo "Horário de acesso atualizado.";
?>
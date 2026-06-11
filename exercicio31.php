 <?php
/**
 * Exercício 31: Manipulação de Cookies em PHP
 */

$nomeUsuario = "Jo"; // Exemplo de nome
$tempoExpiracao = time() + (24 * 60 * 60); // 24 horas em segundos

// 1. Criar o cookie chamado 'usuario'
// setcookie(nome, valor, expiração, caminho)
setcookie("usuario", $nomeUsuario, $tempoExpiracao, "/");

// 2. Verificar se o cookie existe e exibir a mensagem correspondente
if (isset($_COOKIE["usuario"])) {
    echo "Bem-vindo(a), <b>" . $_COOKIE["usuario"] . "</b>! Que bom ter você de volta.";
} else {
    echo "Por favor, defina o cookie para receber as boas-vindas.";
}
?>
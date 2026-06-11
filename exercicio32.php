<?php
/**
 * Exercício 32: Manipulação de Sessões em PHP
 */

// 1. Inicia a sessão (deve ser a primeira coisa no script)
session_start();

// 2. Armazena o nome do usuário na sessão com a chave 'username'
$_SESSION['username'] = "Jo";

// 3. Exibe a mensagem de boas-vindas usando o dado da sessão
if (isset($_SESSION['username'])) {
    echo "Bem-vindo(a), <b>" . $_SESSION['username'] . "</b>! Sua sessão está ativa.";
}
?>
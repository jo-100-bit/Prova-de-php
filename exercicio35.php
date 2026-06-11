<?php
/**
 * Exercício 35: Criar, exibir e apagar um cookie
 */

$nomeCookie = "idioma";
$valorCookie = "pt"; // Exemplo: Português

// 1. Criar o cookie com duração até o navegador ser fechado
// Definindo o tempo como 0, o cookie expira ao fim da sessão do navegador
setcookie($nomeCookie, $valorCookie, 0, "/");

// 2. Exibir o idioma escolhido
// Nota: O cookie só estará disponível no array $_COOKIE na próxima requisição
if (isset($_COOKIE[$nomeCookie])) {
    echo "Idioma preferido: <b>" . $_COOKIE[$nomeCookie] . "</b><br>";
    
    // 3. Apagar o cookie
    // Para remover, define-se uma data de expiração no passado
    setcookie($nomeCookie, "", time() - 3600, "/");
    echo "O cookie '$nomeCookie' foi removido com sucesso.";
} else {
    echo "Atualize a página para visualizar e remover o cookie recém-criado.";
}
?>
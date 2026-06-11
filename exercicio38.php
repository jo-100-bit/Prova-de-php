 <?php
session_start();

// Armazena um valor qualquer
$_SESSION['teste'] = "Valor Ativo";

// Verifica se o botão de logout foi clicado
if (isset($_POST['btn_destruir'])) {
    session_unset();
    session_destroy();
    $mensagem = "Sessão destruída com sucesso!";
}
?>

<form method="post">
    <button type="submit" name="btn_destruir">Destruir Sessão</button>
</form>

<?php if (isset($mensagem)) echo $mensagem; ?>
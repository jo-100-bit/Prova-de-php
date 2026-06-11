 <?php
$nomeCookie = "tema";
$valorCookie = "escuro"; // ou "claro"
$duracao = time() + (7 * 24 * 60 * 60); // 7 dias

setcookie($nomeCookie, $valorCookie, $duracao, "/");

if (isset($_COOKIE[$nomeCookie])) {
    echo "Tema definido como: <b>" . $_COOKIE[$nomeCookie] . "</b>";
} else {
    echo "Por favor, defina a sua preferência de tema.";
}
?>
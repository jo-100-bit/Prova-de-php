<?php
session_start();

// Armazena o array na sessão
$_SESSION['produtos'] = ["Notebook ThinkPad", "Mouse Gamer", "Monitor 4K"];

echo "<h3>Produtos no carrinho:</h3><ul>";
foreach ($_SESSION['produtos'] as $produto) {
    echo "<li>$produto</li>";
}
echo "</ul>";
?>
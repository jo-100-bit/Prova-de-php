<?php

$produto = "Smartphone";
$categoria = "Eletrônicos";
$precoOriginal = 1000.00;

$descontoPercentual = 0;
$categoriaValida = true;

switch ($categoria) {
    case "Eletrônicos":
        $descontoPercentual = 15;
        break;
    case "Roupas":
        $descontoPercentual = 10;
        break;
    case "Alimentos":
        $descontoPercentual = 5;
        break;
    default:
        
        if (!empty($categoria)) {
            $descontoPercentual = 2;
        } else {
            $categoriaValida = false;
        }
        break;
}


if (!$categoriaValida) {
    echo "Categoria inválida";
} else {
    
    $valorDesconto = $precoOriginal * ($descontoPercentual / 100);
    $precoFinal = $precoOriginal - $valorDesconto;

    echo "Produto: <b>$produto</b><br>";
    echo "Categoria: $categoria<br>";
    echo "Valor Original: R$ " . number_format($precoOriginal, 2, ',', '.') . "<br>";
    echo "Desconto Aplicado: $descontoPercentual%<br>";
    echo "Valor Final com Desconto: <b>R$ " . number_format($precoFinal, 2, ',', '.') . "</b>";
}
?>
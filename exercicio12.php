<?php
$soma = 0;
$numero = 1;

while ($soma <= 100) {
    $soma += $numero;
    $ultimo_somado = $numero;
    $numero++;
}

echo "Último número somado: <b>$ultimo_somado</b><br>";
echo "Valor total da soma: <b>$soma</b>";
?>
<?php
$soma = 0;


for ($i = 1; $i <= 50; $i++) {
    
    if ($i % 2 == 0) {
        $soma += $i;
    }
}

echo "A soma de todos os números pares entre 1 e 50 é: <b>$soma</b>";
?>
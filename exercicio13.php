<?php
$anterior = 0;
$atual = 1;
$termos = 15;

echo "Os primeiros $termos números da série de Fibonacci são:<br>";

for ($i = 1; $i <= $termos; $i++) {
    
    echo $anterior . ( $i < $termos ? ", " : "" );

    
    $proximo = $anterior + $atual;
    
    $anterior = $atual;
    $atual = $proximo;
}
?>
<?php

$dia = 15;
$mes = 4;

if ($mes < 1 || $mes > 12 || $dia < 1 || $dia > 31) {
    echo "Data inválida";
} else {
    $estacao = "";

    if (($mes == 12 && $dia >= 21) || ($mes == 1) || ($mes == 2) || ($mes == 3 && $dia <= 20)) {
        $estacao = "Verão";
    } 
    elseif (($mes == 3 && $dia >= 21) || ($mes == 4) || ($mes == 5) || ($mes == 6 && $dia <= 20)) {
        $estacao = "Outono";
    } 
    elseif (($mes == 6 && $dia >= 21) || ($mes == 7) || ($mes == 8) || ($mes == 9 && $dia <= 20)) {
        $estacao = "Inverno";
    } 
    elseif (($mes == 9 && $dia >= 21) || ($mes == 10) || ($mes == 11) || ($mes == 12 && $dia <= 20)) {
        $estacao = "Primavera";
    }

    echo "Dia $dia do mês $mes: <b>$estacao</b>";
}
?>
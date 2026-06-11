<?php
// Defina aqui a altura para testar (em cm)
$altura = 185; 

echo "Altura informada: $altura cm<br>";

// Lógica de decisão baseada nas faixas de altura
if ($altura < 160) {
    echo "Esporte recomendado: Jockey";
} 
elseif ($altura >= 160 && $altura <= 175) {
    echo "Esporte recomendado: Futebol";
} 
elseif ($altura >= 176 && $altura <= 190) {
    echo "Esporte recomendado: Vôlei";
} 
else {
    // Acima de 190 cm
    echo "Esporte recomendado: Basquete";
}
?>
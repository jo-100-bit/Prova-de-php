<?php
// Senha pré-definida no sistema
$senhaCorreta = "1234";

// Simulação de tentativas do usuário
// Em um sistema real, esses valores viriam de um formulário ($_POST)
$tentativas = ["0000", "9999", "1234"]; 
$i = 0;

do {
    $senhaInformada = $tentativas[$i];
    
    echo "Tentativa: $senhaInformada... ";
    
    if ($senhaInformada === $senhaCorreta) {
        echo "<b>Acesso Permitido!</b><br>";
    } else {
        echo "Senha incorreta. Tente novamente.<br>";
    }
    
    $i++;

// O loop continua enquanto a senha informada for diferente da correta
} while ($senhaInformada !== $senhaCorreta);

?>
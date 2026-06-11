<?php
/**
 * Exercício 36: Expiração de Sessão por Tempo (10 minutos)
 */
session_start();

// Tempo limite em segundos (10 minutos * 60 segundos)
$tempoLimite = 600; 

if (isset($_SESSION['hora_inicio'])) {
    // Calcula quanto tempo passou desde o início da sessão
    $tempoDecorrido = time() - $_SESSION['hora_inicio'];

    if ($tempoDecorrido > $tempoLimite) {
        // Sessão expirou: Limpa e destrói
        session_unset();
        session_destroy();
        echo "Erro: Sua sessão expirou por inatividade. Por favor, faça login novamente.";
        exit;
    }
}

// Se a sessão é nova ou ainda é válida, atualiza o marcador de tempo
$_SESSION['hora_inicio'] = time();
echo "Sessão ativa! Você ainda tem 10 minutos de acesso.";
?>
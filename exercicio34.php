<?php
session_start();

// Simulação de login: $_SESSION['loggedIn'] = true;

if (isset($_SESSION['loggedIn']) && $_SESSION['loggedIn'] === true) {
    echo "Você está logado";
} else {
    echo "Você não está logado";
}
?>
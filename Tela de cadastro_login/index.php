<?php
/**
 * Redirecionamento para index.html
 * Este arquivo serve como ponto de entrada principal
 */

// Verificar se o usuário já está logado
session_start();

if (isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
    // Se já estiver logado, redireciona para o dashboard
    header('Location: dashboard.php');
    exit;
} else {
    // Se não estiver logado, redireciona para a página inicial
    header('Location: index.html');
    exit;
}
?>